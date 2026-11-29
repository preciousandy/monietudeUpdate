<?php

namespace App\Services;

use App\Helpers\SettingHelper;
use App\Models\GatewayTransaction;
use App\Models\Transfer;
use App\Models\User;
use App\Models\UserTransaction;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class MerchantReconciliationService
{
    /**
     * Perform a fast, aggregated forensic reconciliation across all merchants
     * who have gateway transactions, bank transfers, or non-zero wallet balances.
     *
     * @param  string|null  $search
     * @param  string       $filter  'all' | 'flagged' | 'over_withdrawn' | 'excess_balance' | 'refund_issue' | 'balanced'
     * @return array{
     *     rows: Collection,
     *     summary: array{
     *         total_audited: int,
     *         over_withdrawn_count: int,
     *         over_withdrawn_total: float,
     *         excess_balance_count: int,
     *         excess_balance_total: float,
     *         total_positive_leakage: float,
     *         double_refund_count: int,
     *         double_refund_total: float,
     *         unrefunded_failed_count: int,
     *         unrefunded_failed_total: float,
     *         downgraded_paid_count: int,
     *         downgraded_paid_total: float,
     *         flagged_merchants_count: int
     *     }
     * }
     */
    public function auditAllMerchants(?string $search = null, string $filter = 'all'): array
    {
        // 1. Aggregate paid gateway transactions per merchant (status = 'success' OR paid_at IS NOT NULL)
        $gatewayStats = GatewayTransaction::query()
            ->select([
                'merchant_id',
                DB::raw("COUNT(*) as paid_count"),
                DB::raw("COALESCE(SUM(amount), 0) / 100 as gross_inflow"),
                DB::raw("COALESCE(SUM(CASE WHEN COALESCE(charge_mode, 'merchant') = 'merchant' THEN fee ELSE 0 END), 0) / 100 as gateway_fees"),
                DB::raw("COALESCE(SUM(amount - CASE WHEN COALESCE(charge_mode, 'merchant') = 'merchant' THEN fee ELSE 0 END), 0) / 100 as net_inflow"),
                DB::raw("SUM(CASE WHEN status != 'success' AND paid_at IS NOT NULL THEN 1 ELSE 0 END) as downgraded_paid_count"),
                DB::raw("COALESCE(SUM(CASE WHEN status != 'success' AND paid_at IS NOT NULL THEN (amount - CASE WHEN COALESCE(charge_mode, 'merchant') = 'merchant' THEN fee ELSE 0 END) ELSE 0 END), 0) / 100 as downgraded_paid_net"),
            ])
            ->where(function ($q) {
                $q->where('status', 'success')
                    ->orWhereNotNull('paid_at');
            })
            ->groupBy('merchant_id')
            ->get()
            ->keyBy('merchant_id');

        // 2. Aggregate direct wallet_funded credits (non-gateway funding) per user
        $directFundingStats = UserTransaction::query()
            ->select([
                'user_id',
                DB::raw("COALESCE(SUM(amount - COALESCE(fee, 0)), 0) as direct_funded"),
            ])
            ->where('type', UserTransaction::TYPE_CREDIT)
            ->where('status', UserTransaction::STATUS_SUCCESSFUL)
            ->where('source', UserTransaction::SOURCE_WALLET_FUNDED)
            ->groupBy('user_id')
            ->get()
            ->keyBy('user_id');

        // 3. Aggregate transfers per user by status
        $transferStats = Transfer::query()
            ->select([
                'user_id',
                DB::raw("SUM(CASE WHEN status = 'success' THEN 1 ELSE 0 END) as success_count"),
                DB::raw("COALESCE(SUM(CASE WHEN status = 'success' THEN amount ELSE 0 END), 0) as success_principal"),
                DB::raw("COALESCE(SUM(CASE WHEN status = 'success' THEN fee ELSE 0 END), 0) as success_fee"),
                DB::raw("COALESCE(SUM(CASE WHEN status = 'success' THEN (amount + fee) ELSE 0 END), 0) as success_total"),
                DB::raw("SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending_count"),
                DB::raw("COALESCE(SUM(CASE WHEN status = 'pending' THEN (amount + fee) ELSE 0 END), 0) as pending_total"),
                DB::raw("SUM(CASE WHEN status = 'failed' THEN 1 ELSE 0 END) as failed_count"),
                DB::raw("COALESCE(SUM(CASE WHEN status = 'failed' THEN (amount + fee) ELSE 0 END), 0) as failed_total"),
            ])
            ->groupBy('user_id')
            ->get()
            ->keyBy('user_id');

        // 4. Aggregate transfer refund credits in user_transactions per user
        $refundStats = UserTransaction::query()
            ->select([
                'user_id',
                DB::raw("COUNT(*) as refund_count"),
                DB::raw("COALESCE(SUM(amount), 0) as refund_total"),
            ])
            ->where('type', UserTransaction::TYPE_CREDIT)
            ->where('status', UserTransaction::STATUS_SUCCESSFUL)
            ->where(function ($q) {
                $q->where('reference', 'like', 'RF_%')
                    ->orWhere('message', 'like', '%Refund%')
                    ->orWhere('message', 'like', '%reversed%');
            })
            ->groupBy('user_id')
            ->get()
            ->keyBy('user_id');

        // 5. Detect exact duplicate refund references per user
        $duplicateRefundsByUser = UserTransaction::query()
            ->select([
                'user_id',
                'reference',
                DB::raw("COUNT(*) as ref_count"),
                DB::raw("COALESCE(SUM(amount), 0) as total_amount"),
                DB::raw("COALESCE(MAX(amount), 0) as single_amount"),
            ])
            ->where('type', UserTransaction::TYPE_CREDIT)
            ->where('status', UserTransaction::STATUS_SUCCESSFUL)
            ->where('reference', 'like', 'RF_%')
            ->groupBy('user_id', 'reference')
            ->havingRaw('COUNT(*) > 1')
            ->get()
            ->groupBy('user_id');

        // Collect all candidate merchant user IDs
        $userIds = collect()
            ->merge($gatewayStats->keys())
            ->merge($transferStats->keys())
            ->merge($refundStats->keys())
            ->unique()
            ->filter()
            ->values();

        $usersQuery = User::query()
            ->with('merchantKyb:id,user_id,business_name')
            ->where(function ($q) use ($userIds) {
                $q->whereIn('id', $userIds)
                    ->orWhere('wallet_balance', '!=', 0);
            });

        $users = $usersQuery->get();

        $summary = [
            'total_audited' => 0,
            'over_withdrawn_count' => 0,
            'over_withdrawn_total' => 0.0,
            'excess_balance_count' => 0,
            'excess_balance_total' => 0.0,
            'total_positive_leakage' => 0.0,
            'double_refund_count' => 0,
            'double_refund_total' => 0.0,
            'unrefunded_failed_count' => 0,
            'unrefunded_failed_total' => 0.0,
            'downgraded_paid_count' => 0,
            'downgraded_paid_total' => 0.0,
            'flagged_merchants_count' => 0,
        ];

        $rows = collect();

        foreach ($users as $user) {
            $uid = $user->id;
            $gw = $gatewayStats->get($uid);
            $df = $directFundingStats->get($uid);
            $tf = $transferStats->get($uid);
            $rf = $refundStats->get($uid);
            $dupRfs = $duplicateRefundsByUser->get($uid, collect());

            $paidGatewayCount = (int) ($gw->paid_count ?? 0);
            $grossInflow = round((float) ($gw->gross_inflow ?? 0), 2);
            $gatewayFees = round((float) ($gw->gateway_fees ?? 0), 2);
            $gatewayNetInflow = round((float) ($gw->net_inflow ?? 0), 2);
            $downgradedPaidCount = (int) ($gw->downgraded_paid_count ?? 0);
            $downgradedPaidNet = round((float) ($gw->downgraded_paid_net ?? 0), 2);
            $directFunded = round((float) ($df->direct_funded ?? 0), 2);

            $totalNetInflow = round($gatewayNetInflow + $directFunded, 2);

            $successTransferCount = (int) ($tf->success_count ?? 0);
            $successTransferPrincipal = round((float) ($tf->success_principal ?? 0), 2);
            $successTransferFee = round((float) ($tf->success_fee ?? 0), 2);
            $successTransferTotal = round((float) ($tf->success_total ?? 0), 2);

            $pendingTransferCount = (int) ($tf->pending_count ?? 0);
            $pendingTransferTotal = round((float) ($tf->pending_total ?? 0), 2);

            $failedTransferCount = (int) ($tf->failed_count ?? 0);
            $failedTransferTotal = round((float) ($tf->failed_total ?? 0), 2);

            $totalDeductedOutflow = round($successTransferTotal + $pendingTransferTotal, 2);

            $refundCount = (int) ($rf->refund_count ?? 0);
            $refundTotal = round((float) ($rf->refund_total ?? 0), 2);

            // Double refund extra amount
            $doubleRefundExtra = 0.0;
            $doubleRefundRefs = [];
            foreach ($dupRfs as $dup) {
                $extra = round((float) $dup->total_amount - (float) $dup->single_amount, 2);
                $doubleRefundExtra = round($doubleRefundExtra + $extra, 2);
                $doubleRefundRefs[] = $dup->reference . ' (×' . $dup->ref_count . ')';
            }

            // Net refund discrepancy vs failed transfers
            $refundDiscrepancy = round($refundTotal - $failedTransferTotal, 2);

            // Pure Expected Balance = Total Net Inflow - Total Deducted Withdrawals (Success + Pending)
            $expectedBalance = round($totalNetInflow - $totalDeductedOutflow, 2);
            $actualBalance = round((float) $user->wallet_balance, 2);
            $withdrawableBalance = round((float) $user->withdrawable_balance, 2);

            // Variance / Leakage = Actual Wallet Balance - Pure Expected Balance
            // Positive variance means the user has more balance (or withdrew more) than their legitimate net inflow allows.
            $variance = round($actualBalance - $expectedBalance, 2);

            // Over-withdrawn amount: when total withdrawals exceed total net inflow (Expected Balance < 0)
            $isOverWithdrawn = $expectedBalance < -0.50;
            $overWithdrawnAmount = $isOverWithdrawn ? round(abs($expectedBalance), 2) : 0.0;
            $isNegativeWallet = $actualBalance < -0.50;
            $isAutoDebitedNegative = $isOverWithdrawn && $isNegativeWallet && abs($variance) <= 0.50;

            // Excess wallet balance: when actual wallet balance is higher than expected balance (and expected >= 0),
            // OR when user is over-withdrawn AND still has a positive wallet balance
            $hasPositiveLeakage = $variance > 0.50;
            $isExcessBalance = !$isOverWithdrawn && $variance > 0.50;
            $excessBalanceAmount = $isExcessBalance ? $variance : ($isOverWithdrawn && $actualBalance > 0 ? $actualBalance : 0.0);

            // Unrefunded failed transfer amount (when failed transfers > refunds credited, after accounting for any double refunds)
            $expectedSingleRefunds = round($refundTotal - $doubleRefundExtra, 2);
            $unrefundedFailedAmount = max(0.0, round($failedTransferTotal - $expectedSingleRefunds, 2));
            $hasUnrefundedFailed = $unrefundedFailedAmount > 0.50;
            $hasDoubleRefund = $doubleRefundExtra > 0.50;

            // Determine primary status & flags
            $flags = [];
            if ($isOverWithdrawn) {
                $flags[] = 'OVER_WITHDRAWN';
            }
            if ($isExcessBalance) {
                $flags[] = 'EXCESS_BALANCE';
            }
            if ($hasDoubleRefund) {
                $flags[] = 'DOUBLE_REFUND';
            }
            if ($hasUnrefundedFailed) {
                $flags[] = 'UNREFUNDED_FAILED_TF';
            }
            if ($downgradedPaidCount > 0) {
                $flags[] = 'PAID_TX_STATUS_MISMATCH';
            }
            if ($variance < -0.50) {
                $flags[] = 'UNDER_CREDITED';
            }

            $isFlagged = !empty($flags);

            $statusType = 'balanced';
            $statusLabel = 'Balanced';
            if ($isAutoDebitedNegative) {
                $statusType = 'over_withdrawn_debited';
                $statusLabel = 'Negative Balance Applied';
            } elseif ($isOverWithdrawn) {
                $statusType = 'over_withdrawn';
                $statusLabel = 'Over-Withdrawn';
            } elseif ($isExcessBalance) {
                $statusType = 'excess_balance';
                $statusLabel = 'Excess Balance';
            } elseif ($hasDoubleRefund || $hasUnrefundedFailed || $downgradedPaidCount > 0) {
                $statusType = 'refund_issue';
                $statusLabel = 'Ledger Anomaly';
            } elseif ($variance < -0.50) {
                $statusType = 'under_credited';
                $statusLabel = 'Shortfall / Under-Credited';
            }

            // Skip completely inactive users (0 inflow, 0 outflow, 0 balance)
            if ($totalNetInflow == 0.0 && $totalDeductedOutflow == 0.0 && $actualBalance == 0.0 && $failedTransferCount === 0) {
                continue;
            }

            // Update global summary counters (before search/tab filtering)
            $summary['total_audited']++;
            if ($isOverWithdrawn) {
                $summary['over_withdrawn_count']++;
                $summary['over_withdrawn_total'] = round($summary['over_withdrawn_total'] + $overWithdrawnAmount, 2);
            }
            if ($isExcessBalance) {
                $summary['excess_balance_count']++;
                $summary['excess_balance_total'] = round($summary['excess_balance_total'] + $variance, 2);
            }
            if ($hasPositiveLeakage) {
                $summary['total_positive_leakage'] = round($summary['total_positive_leakage'] + $variance, 2);
            }
            if ($hasDoubleRefund) {
                $summary['double_refund_count']++;
                $summary['double_refund_total'] = round($summary['double_refund_total'] + $doubleRefundExtra, 2);
            }
            if ($hasUnrefundedFailed) {
                $summary['unrefunded_failed_count']++;
                $summary['unrefunded_failed_total'] = round($summary['unrefunded_failed_total'] + $unrefundedFailedAmount, 2);
            }
            if ($downgradedPaidCount > 0) {
                $summary['downgraded_paid_count'] += $downgradedPaidCount;
                $summary['downgraded_paid_total'] = round($summary['downgraded_paid_total'] + $downgradedPaidNet, 2);
            }
            if ($isFlagged) {
                $summary['flagged_merchants_count']++;
            }

            $businessName = $user->merchantKyb->business_name ?? null;
            $fullName = trim(($user->first_name ?? '') . ' ' . ($user->last_name ?? ''));

            $row = [
                'user_id' => $uid,
                'hash_id' => $user->hash_id ?? $uid,
                'name' => $fullName !== '' ? $fullName : 'User #' . $uid,
                'business_name' => $businessName,
                'email' => $user->email,
                'paid_gateway_count' => $paidGatewayCount,
                'gross_inflow' => $grossInflow,
                'gateway_fees' => $gatewayFees,
                'gateway_net_inflow' => $gatewayNetInflow,
                'direct_funded' => $directFunded,
                'total_net_inflow' => $totalNetInflow,
                'downgraded_paid_count' => $downgradedPaidCount,
                'downgraded_paid_net' => $downgradedPaidNet,
                'success_transfer_count' => $successTransferCount,
                'success_transfer_principal' => $successTransferPrincipal,
                'success_transfer_fee' => $successTransferFee,
                'success_transfer_total' => $successTransferTotal,
                'pending_transfer_count' => $pendingTransferCount,
                'pending_transfer_total' => $pendingTransferTotal,
                'total_deducted_outflow' => $totalDeductedOutflow,
                'failed_transfer_count' => $failedTransferCount,
                'failed_transfer_total' => $failedTransferTotal,
                'refund_count' => $refundCount,
                'refund_total' => $refundTotal,
                'refund_discrepancy' => $refundDiscrepancy,
                'double_refund_extra' => $doubleRefundExtra,
                'double_refund_refs' => $doubleRefundRefs,
                'unrefunded_failed_amount' => $unrefundedFailedAmount,
                'expected_balance' => $expectedBalance,
                'actual_balance' => $actualBalance,
                'withdrawable_balance' => $withdrawableBalance,
                'variance' => $variance,
                'is_over_withdrawn' => $isOverWithdrawn,
                'over_withdrawn_amount' => $overWithdrawnAmount,
                'is_negative_wallet' => $isNegativeWallet,
                'is_auto_debited_negative' => $isAutoDebitedNegative,
                'is_excess_balance' => $isExcessBalance,
                'excess_balance_amount' => $excessBalanceAmount,
                'has_positive_leakage' => $hasPositiveLeakage,
                'has_double_refund' => $hasDoubleRefund,
                'has_unrefunded_failed' => $hasUnrefundedFailed,
                'is_flagged' => $isFlagged,
                'flags' => $flags,
                'status_type' => $statusType,
                'status_label' => $statusLabel,
            ];

            // Apply filter
            if ($filter === 'flagged' && !$isFlagged) {
                continue;
            }
            if ($filter === 'over_withdrawn' && !$isOverWithdrawn) {
                continue;
            }
            if ($filter === 'excess_balance' && !$isExcessBalance && !$hasPositiveLeakage) {
                continue;
            }
            if ($filter === 'refund_issue' && !$hasDoubleRefund && !$hasUnrefundedFailed && $downgradedPaidCount === 0) {
                continue;
            }
            if ($filter === 'balanced' && $isFlagged) {
                continue;
            }

            // Apply search
            if ($search !== null && trim($search) !== '') {
                $needle = strtolower(trim($search));
                $haystack = strtolower(implode(' ', [
                    $row['user_id'],
                    $row['name'],
                    $row['business_name'] ?? '',
                    $row['email'] ?? '',
                    $row['status_label'],
                ]));
                if (!str_contains($haystack, $needle)) {
                    continue;
                }
            }

            $rows->push($row);
        }

        // Sort flagged / highest positive variance / over-withdrawn first
        $sortedRows = $rows->sortByDesc(function (array $r) {
            $priority = 0;
            if ($r['is_over_withdrawn']) {
                $priority = 3000000000;
            } elseif ($r['is_excess_balance']) {
                $priority = 2000000000;
            } elseif ($r['is_flagged']) {
                $priority = 1000000000;
            }

            return $priority + abs($r['variance']) + $r['total_net_inflow'];
        })->values();

        return [
            'rows' => $sortedRows,
            'summary' => $summary,
        ];
    }

    /**
     * Audit a single user in full detail for the Admin User Show page.
     */
    public function auditUser(User $user): array
    {
        $result = $this->auditAllMerchants(null, 'all');
        $row = $result['rows']->firstWhere('user_id', $user->id);

        if (!$row) {
            $actualBalance = round((float) $user->wallet_balance, 2);
            $row = [
                'user_id' => $user->id,
                'hash_id' => $user->hash_id ?? $user->id,
                'name' => trim(($user->first_name ?? '') . ' ' . ($user->last_name ?? '')),
                'business_name' => $user->merchantKyb->business_name ?? null,
                'email' => $user->email,
                'paid_gateway_count' => 0,
                'gross_inflow' => 0.0,
                'gateway_fees' => 0.0,
                'gateway_net_inflow' => 0.0,
                'direct_funded' => 0.0,
                'total_net_inflow' => 0.0,
                'downgraded_paid_count' => 0,
                'downgraded_paid_net' => 0.0,
                'success_transfer_count' => 0,
                'success_transfer_principal' => 0.0,
                'success_transfer_fee' => 0.0,
                'success_transfer_total' => 0.0,
                'pending_transfer_count' => 0,
                'pending_transfer_total' => 0.0,
                'total_deducted_outflow' => 0.0,
                'failed_transfer_count' => 0,
                'failed_transfer_total' => 0.0,
                'refund_count' => 0,
                'refund_total' => 0.0,
                'refund_discrepancy' => 0.0,
                'double_refund_extra' => 0.0,
                'double_refund_refs' => [],
                'unrefunded_failed_amount' => 0.0,
                'expected_balance' => 0.0,
                'actual_balance' => $actualBalance,
                'withdrawable_balance' => round((float) $user->withdrawable_balance, 2),
                'variance' => $actualBalance,
                'is_over_withdrawn' => false,
                'over_withdrawn_amount' => 0.0,
                'is_negative_wallet' => $actualBalance < -0.50,
                'is_auto_debited_negative' => false,
                'is_excess_balance' => $actualBalance > 0.50,
                'excess_balance_amount' => $actualBalance > 0.50 ? $actualBalance : 0.0,
                'has_positive_leakage' => $actualBalance > 0.50,
                'has_double_refund' => false,
                'has_unrefunded_failed' => false,
                'is_flagged' => $actualBalance > 0.50,
                'flags' => $actualBalance > 0.50 ? ['EXCESS_BALANCE'] : [],
                'status_type' => $actualBalance > 0.50 ? 'excess_balance' : 'balanced',
                'status_label' => $actualBalance > 0.50 ? 'Excess Balance' : 'Balanced',
            ];
        }

        // Also fetch specific unrefunded failed transfers for this user
        $failedTransfers = Transfer::where('user_id', $user->id)
            ->where('status', Transfer::STATUS_FAILED)
            ->orderByDesc('id')
            ->get();

        $refundCredits = UserTransaction::where('user_id', $user->id)
            ->where('type', UserTransaction::TYPE_CREDIT)
            ->where('status', UserTransaction::STATUS_SUCCESSFUL)
            ->where(function ($q) {
                $q->where('reference', 'like', 'RF_%')
                    ->orWhere('message', 'like', '%Refund%')
                    ->orWhere('message', 'like', '%reversed%');
            })
            ->orderByDesc('id')
            ->get();

        $unrefundedTransfers = [];
        foreach ($failedTransfers as $ft) {
            $rfRef = 'RF_' . $ft->reference;
            $hasRefund = $refundCredits->contains(function ($rc) use ($ft, $rfRef) {
                return $rc->reference === $rfRef || $rc->reference === $ft->reference;
            });
            if (!$hasRefund) {
                $unrefundedTransfers[] = [
                    'id' => $ft->id,
                    'reference' => $ft->reference,
                    'amount' => (float) $ft->amount,
                    'fee' => (float) $ft->fee,
                    'total' => round((float) $ft->amount + (float) $ft->fee, 2),
                    'account_name' => $ft->account_name,
                    'bank_name' => $ft->bank_name,
                    'created_at' => $ft->created_at?->format('M d, Y H:i'),
                ];
            }
        }

        $row['unrefunded_transfers_list'] = $unrefundedTransfers;

        return $row;
    }

    /**
     * Auto-debit a single user's leaked / excess / failed-refund balance.
     * Removes the excess amount from their wallet, and if their wallet balance is not up to
     * the amount owed, sets their wallet_balance to the negative shortfall amount.
     */
    public function autoDebitUser(int $userId, ?string $actorName = null): array
    {
        $user = User::find($userId);
        if (!$user) {
            return [
                'debited' => false,
                'message' => 'User not found.',
            ];
        }

        $auditRow = $this->auditUser($user);
        $variance = round((float) ($auditRow['variance'] ?? 0), 2);
        $expectedBalance = round((float) ($auditRow['expected_balance'] ?? 0), 2);

        if ($variance <= 0.50) {
            return [
                'debited' => false,
                'message' => 'This user has no unrecovered excess or failed-refund balance to debit.',
            ];
        }

        return DB::transaction(function () use ($userId, $expectedBalance, $actorName) {
            $lockedUser = User::where('id', $userId)->lockForUpdate()->first();
            if (!$lockedUser) {
                return [
                    'debited' => false,
                    'message' => 'User not found.',
                ];
            }

            $oldBalance = round((float) $lockedUser->wallet_balance, 2);
            $debitAmount = round($oldBalance - $expectedBalance, 2);

            if ($debitAmount <= 0.50) {
                return [
                    'debited' => false,
                    'message' => 'User balance is already aligned with expected balance.',
                ];
            }

            // Deduct the full leaked/excess amount; if oldBalance < debitAmount, newBalance becomes negative!
            $newBalance = round($oldBalance - $debitAmount, 2);
            $newWithdrawable = max(0.0, min((float) $lockedUser->withdrawable_balance, $newBalance));

            $lockedUser->update([
                'wallet_balance' => $newBalance,
                'withdrawable_balance' => $newWithdrawable,
            ]);

            $formattedNew = $newBalance < 0
                ? '-₦' . number_format(abs($newBalance), 2)
                : '₦' . number_format($newBalance, 2);

            $message = "Auto-debit of ₦" . number_format($debitAmount, 2) . " for failed transfer / excess balance recovery (Wallet adjusted from ₦" . number_format($oldBalance, 2) . " to {$formattedNew})";

            UserTransaction::create([
                'user_id' => $lockedUser->id,
                'amount' => $debitAmount,
                'fee' => 0,
                'type' => UserTransaction::TYPE_DEBIT,
                'status' => UserTransaction::STATUS_SUCCESSFUL,
                'source' => UserTransaction::SOURCE_BANK_TRANSFER,
                'message' => $message,
                'reference' => 'AUTODEBIT_' . $lockedUser->id . '_' . time(),
            ]);

            try {
                $actor = $actorName ?: (auth()->user()->name ?? 'System Auto-Debit');
                (new UserActivityService())->logActivity("{$actor} auto-debited ₦" . number_format($debitAmount, 2) . " from {$lockedUser->email} (Wallet: ₦" . number_format($oldBalance, 2) . " -> {$formattedNew})");
            } catch (\Throwable $e) {
                // ignore activity log failure
            }

            return [
                'debited' => true,
                'user_id' => $lockedUser->id,
                'email' => $lockedUser->email,
                'name' => trim(($lockedUser->first_name ?? '') . ' ' . ($lockedUser->last_name ?? '')),
                'debit_amount' => $debitAmount,
                'old_balance' => $oldBalance,
                'new_balance' => $newBalance,
                'is_negative' => $newBalance < 0,
                'message' => $message,
            ];
        });
    }

    /**
     * Run auto-debit across all merchants who currently have positive unrecovered variance (failed / excess balances).
     */
    public function autoDebitAllFlaggedMerchants(?string $actorName = null): array
    {
        $audit = $this->auditAllMerchants(null, 'all');
        $candidates = $audit['rows']->filter(fn (array $r) => ($r['variance'] ?? 0) > 0.50);

        $debitedCount = 0;
        $negativeCount = 0;
        $totalDebited = 0.0;
        $details = [];

        foreach ($candidates as $row) {
            $res = $this->autoDebitUser((int) $row['user_id'], $actorName);
            if (!empty($res['debited'])) {
                $debitedCount++;
                $totalDebited = round($totalDebited + (float) $res['debit_amount'], 2);
                if (!empty($res['is_negative'])) {
                    $negativeCount++;
                }
                $details[] = $res;
            }
        }

        return [
            'count' => $debitedCount,
            'negative_count' => $negativeCount,
            'total_debited' => $totalDebited,
            'details' => $details,
        ];
    }
}
