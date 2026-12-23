<?php

namespace App\Livewire\Admin;

use App\Helpers\SettingHelper;
use App\Models\DepositSettlement;
use App\Models\GatewayTransaction;
use App\Models\User;
use App\Models\UserTransaction;
use App\Services\MerchantReconciliationService;
use App\Services\PalmPayService;
use Carbon\Carbon;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use Livewire\WithPagination;

class CashFlowReconciliation extends Component
{
    use LivewireAlert;
    use WithPagination;

    protected $paginationTheme = 'tailwind';

    // Period Filter
    public $period = 'this_month'; // 'today', 'this_week', 'this_month', 'last_month', 'all_time', 'custom_month'
    public $selectedMonth = '';
    public $availableMonths = [];

    // Active View Tab
    public $activeTab = 'leakage_audit'; // 'leakage_audit', 'pending_settlements', 'inflow', 'outflow', 'merchant_wallets', 'failed_payments'

    // Table search & filters
    public $searchPending = '';
    public $searchInflow = '';
    public $searchOutflow = '';
    public $searchFailed = '';
    public $searchAudit = '';
    public $auditFilter = 'all'; // 'all', 'flagged', 'over_withdrawn', 'excess_balance', 'refund_issue', 'balanced'

    // PalmPay Live Balance (Settled + Non-Settled)
    public $palmpayLiveBalance = 0.00;
    public $palmpayUnsettledBalance = 0.00;
    public $palmpayFrozenBalance = 0.00;
    public $palmpayTotalBalance = 0.00;
    public $palmpayBalanceSource = 'manual'; // 'palmpay_api' | 'manual'
    public $palmpaySyncedAt = null;
    public $palmpayBalanceError = null;
    public $isEditingPalmpayBalance = false;
    public $inputPalmpayBalance = '0.00';
    public $inputPalmpayUnsettled = '0.00';
    public $inputPalmpayMerchantId = '';

    // Auto-debit toggle for failed / excess balances
    public $autoDebitEnabled = false;

    public function mount()
    {
        $requestedTab = request()->query('tab');
        if (is_string($requestedTab) && in_array($requestedTab, ['leakage_audit', 'pending_settlements', 'inflow', 'outflow', 'merchant_wallets', 'failed_payments'], true)) {
            $this->activeTab = $requestedTab;
        }

        $requestedFilter = request()->query('filter');
        if (is_string($requestedFilter) && in_array($requestedFilter, ['all', 'flagged', 'over_withdrawn', 'excess_balance', 'refund_issue', 'balanced'], true)) {
            $this->auditFilter = $requestedFilter;
        }

        $this->selectedMonth = Carbon::now()->format('Y-m');
        $this->autoDebitEnabled = SettingHelper::get(SettingHelper::AUTO_DEBIT_FAILED_BALANCES, '0') === '1';
        $this->inputPalmpayMerchantId = (string) (env('PALMPAY_MERCHANT_ID', '') ?: SettingHelper::get(SettingHelper::PALMPAY_MERCHANT_ID, ''));
        $this->syncPalmpayBalance(false);

        // Populate available months from transactions
        $dbMonths = UserTransaction::selectRaw("DATE_FORMAT(created_at, '%Y-%m') as ym")
            ->whereNotNull('created_at')
            ->distinct()
            ->orderBy('ym', 'desc')
            ->pluck('ym')
            ->toArray();

        $defaultMonths = [];
        for ($i = 0; $i < 12; $i++) {
            $defaultMonths[] = Carbon::now()->subMonths($i)->format('Y-m');
        }

        $allMonths = array_values(array_unique(array_merge($dbMonths, $defaultMonths)));
        rsort($allMonths);

        foreach ($allMonths as $ym) {
            try {
                $this->availableMonths[$ym] = Carbon::createFromFormat('Y-m', $ym)->format('F Y');
            } catch (\Throwable $e) {
                $this->availableMonths[$ym] = $ym;
            }
        }
    }

    public function updatedPeriod()
    {
        $this->resetPage();
    }

    public function updatedSelectedMonth()
    {
        $this->period = 'custom_month';
        $this->resetPage();
    }

    public function setPeriod($preset)
    {
        $this->period = $preset;
        if ($preset === 'this_month') {
            $this->selectedMonth = Carbon::now()->format('Y-m');
        $this->autoDebitEnabled = SettingHelper::get(SettingHelper::AUTO_DEBIT_FAILED_BALANCES, '0') === '1';
        $this->inputPalmpayMerchantId = (string) (env('PALMPAY_MERCHANT_ID', '') ?: SettingHelper::get(SettingHelper::PALMPAY_MERCHANT_ID, ''));
        $this->syncPalmpayBalance(false);
        } elseif ($preset === 'last_month') {
            $this->selectedMonth = Carbon::now()->subMonth()->format('Y-m');
        }
        $this->resetPage();
    }

    public function setActiveTab($tab)
    {
        $this->activeTab = $tab;
        $this->resetPage();
    }

    public function setAuditFilter($filter)
    {
        $this->auditFilter = $filter;
        $this->activeTab = 'leakage_audit';
        $this->resetPage();
    }

    public function toggleAutoDebit()
    {
        $this->autoDebitEnabled = !$this->autoDebitEnabled;
        SettingHelper::set(SettingHelper::AUTO_DEBIT_FAILED_BALANCES, $this->autoDebitEnabled ? '1' : '0');

        if ($this->autoDebitEnabled) {
            $result = (new MerchantReconciliationService())->autoDebitAllFlaggedMerchants(auth()->user()->name ?? 'Admin');
            if ($result['count'] > 0) {
                $this->alert(
                    'success',
                    "Auto-Debit ON: Debited ₦" . number_format($result['total_debited'], 2) . " across {$result['count']} user(s) ({$result['negative_count']} placed on negative balance)."
                );
            } else {
                $this->alert('success', 'Auto-Debit ON: Any failed or excess balance will be automatically debited.');
            }
        } else {
            $this->alert('info', 'Auto-Debit for failed/excess balances turned OFF.');
        }
    }

    public function runAutoDebitNow()
    {
        $result = (new MerchantReconciliationService())->autoDebitAllFlaggedMerchants(auth()->user()->name ?? 'Admin');

        if ($result['count'] > 0) {
            $this->alert(
                'success',
                "Debited ₦" . number_format($result['total_debited'], 2) . " across {$result['count']} user(s) ({$result['negative_count']} placed on negative balance)."
            );
        } else {
            $this->alert('info', 'All flagged balances have already been debited or reconciled.');
        }
    }

    public function autoDebitSingleUser($userId)
    {
        $res = (new MerchantReconciliationService())->autoDebitUser((int) $userId, auth()->user()->name ?? 'Admin');

        if (!empty($res['debited'])) {
            $formattedNew = $res['new_balance'] < 0
                ? '-₦' . number_format(abs($res['new_balance']), 2)
                : '₦' . number_format($res['new_balance'], 2);

            $this->alert(
                'success',
                "Debited ₦" . number_format($res['debit_amount'], 2) . " from {$res['email']}. New wallet balance: {$formattedNew}"
            );
        } else {
            $this->alert('info', $res['message'] ?? 'No excess balance to debit.');
        }
    }

    public function syncPalmpayBalance(bool $forceRefresh = false): void
    {
        $bal = (new PalmPayService())->queryMerchantBalance($this->inputPalmpayMerchantId ?: null, $forceRefresh);

        $this->palmpayLiveBalance = (float) ($bal['settled_balance'] ?? 0);
        $this->palmpayUnsettledBalance = (float) ($bal['unsettled_balance'] ?? 0);
        $this->palmpayFrozenBalance = (float) ($bal['frozen_balance'] ?? 0);
        $this->palmpayTotalBalance = (float) ($bal['total_balance'] ?? ($this->palmpayLiveBalance + $this->palmpayUnsettledBalance));
        $this->palmpayBalanceSource = (string) ($bal['source'] ?? 'manual');
        $this->palmpaySyncedAt = $bal['synced_at'] ?? null;
        $this->palmpayBalanceError = $bal['error'] ?? null;
    }

    public function refreshPalmpayBalance(): void
    {
        $this->syncPalmpayBalance(true);

        if ($this->palmpayBalanceSource === 'palmpay_api') {
            $this->alert('success', 'Live PalmPay balance synced: Total ₦' . number_format($this->palmpayTotalBalance, 2));
        } else {
            $this->alert('warning', 'PalmPay API sync unavailable: ' . ($this->palmpayBalanceError ?: 'Showing saved balance.'));
        }
    }

    public function toggleEditPalmpayBalance()
    {
        $this->isEditingPalmpayBalance = !$this->isEditingPalmpayBalance;
        if ($this->isEditingPalmpayBalance) {
            $this->inputPalmpayBalance = (string) $this->palmpayLiveBalance;
            $this->inputPalmpayUnsettled = (string) $this->palmpayUnsettledBalance;
        }
    }

    public function savePalmpayBalance()
    {
        $settled = (float) str_replace([',', ' '], '', (string) $this->inputPalmpayBalance);
        $unsettled = (float) str_replace([',', ' '], '', (string) $this->inputPalmpayUnsettled);
        $merchantId = trim((string) $this->inputPalmpayMerchantId);

        if ($merchantId !== '') {
            SettingHelper::set(SettingHelper::PALMPAY_MERCHANT_ID, $merchantId);
        }

        if ($settled >= 0 && $unsettled >= 0) {
            SettingHelper::set(SettingHelper::PALMPAY_MANUAL_SETTLED_BALANCE, (string) $settled);
            SettingHelper::set(SettingHelper::PALMPAY_MANUAL_UNSETTLED_BALANCE, (string) $unsettled);
            cache()->forget('palmpay_live_merchant_balance_v1');

            $this->isEditingPalmpayBalance = false;
            $this->syncPalmpayBalance(true);

            if ($this->palmpayBalanceSource === 'palmpay_api') {
                $this->alert('success', 'PalmPay Merchant ID saved & live balance synced: ₦' . number_format($this->palmpayTotalBalance, 2));
            } else {
                $this->alert('success', 'PalmPay Settled (₦' . number_format($settled, 2) . ') & Non-Settled (₦' . number_format($unsettled, 2) . ') balances updated.');
            }
        } else {
            $this->alert('error', 'Please enter valid amounts.');
        }
    }

    public function forceSettle($settlementId)
    {
        $settlement = DepositSettlement::find($settlementId);
        if (!$settlement) {
            $this->alert('error', 'Settlement record not found.');
            return;
        }

        if ($settlement->status === DepositSettlement::STATUS_SETTLED) {
            $this->alert('info', 'This deposit is already settled.');
            return;
        }

        $user = $settlement->user;
        if ($user) {
            $user->increment('withdrawable_balance', $settlement->amount);
        }

        $settlement->update([
            'status' => DepositSettlement::STATUS_SETTLED,
            'settled_at' => now(),
        ]);

        $this->alert('success', "Settlement #{$settlement->id} of ₦" . number_format($settlement->amount, 2) . " released to withdrawable balance.");
    }

    protected function getDateRange()
    {
        $now = Carbon::now();
        switch ($this->period) {
            case 'today':
                return [$now->copy()->startOfDay(), $now->copy()->endOfDay(), 'Today'];
            case 'this_week':
                return [$now->copy()->startOfWeek(), $now->copy()->endOfWeek(), 'This Week'];
            case 'last_month':
                $last = $now->copy()->subMonth();
                return [$last->copy()->startOfMonth(), $last->copy()->endOfMonth(), $last->format('F Y')];
            case 'custom_month':
                try {
                    $m = Carbon::createFromFormat('Y-m', $this->selectedMonth);
                    return [$m->copy()->startOfMonth(), $m->copy()->endOfMonth(), $m->format('F Y')];
                } catch (\Throwable $e) {
                    return [$now->copy()->startOfMonth(), $now->copy()->endOfMonth(), $now->format('F Y')];
                }
            case 'all_time':
                return [Carbon::create(2020, 1, 1), $now->copy()->endOfDay(), 'All Time'];
            case 'this_month':
            default:
                return [$now->copy()->startOfMonth(), $now->copy()->endOfMonth(), $now->format('F Y')];
        }
    }

    public function render()
    {
        [$startDate, $endDate, $periodLabel] = $this->getDateRange();

        // 1. GLOBAL WALLET BALANCES (Current State)
        $totalWalletBalance = (float) User::sum('wallet_balance');
        $totalWithdrawableBalance = (float) User::sum('withdrawable_balance');
        $totalLockedBalance = max(0, $totalWalletBalance - $totalWithdrawableBalance);

        // 2. PALMPAY PENDING SETTLEMENTS (Across whole DB & filtered)
        $pendingSettlementsCount = DepositSettlement::where('status', DepositSettlement::STATUS_PENDING)->count();
        $pendingSettlementsAmount = (float) DepositSettlement::where('status', DepositSettlement::STATUS_PENDING)->sum('amount');

        $settledSettlementsCount = DepositSettlement::where('status', DepositSettlement::STATUS_SETTLED)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->count();
        $settledSettlementsAmount = (float) DepositSettlement::where('status', DepositSettlement::STATUS_SETTLED)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->sum('amount');

        // 3. MONEY IN (Credits / Deposits / Virtual Account Collections)
        $moneyInQuery = UserTransaction::where('type', UserTransaction::TYPE_CREDIT)
            ->where('status', UserTransaction::STATUS_SUCCESSFUL)
            ->whereBetween('created_at', [$startDate, $endDate]);

        $moneyInCount = (clone $moneyInQuery)->count();
        $moneyInVolume = (float) (clone $moneyInQuery)->sum('amount');

        // 4. MONEY OUT (Debits / Payouts / Merchant Bank Withdrawals)
        $moneyOutQuery = UserTransaction::where('type', UserTransaction::TYPE_DEBIT)
            ->where('status', UserTransaction::STATUS_SUCCESSFUL)
            ->whereBetween('created_at', [$startDate, $endDate]);

        $moneyOutCount = (clone $moneyOutQuery)->count();
        $moneyOutVolume = (float) (clone $moneyOutQuery)->sum('amount');

        // Net Cash Flow (In - Out)
        $netCashFlow = $moneyInVolume - $moneyOutVolume;

        // 5. GAIN / REVENUE ANALYSIS
        // Internal fees collected
        $internalFees = (float) UserTransaction::where('status', UserTransaction::STATUS_SUCCESSFUL)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->sum('fee');

        // Gateway profit retained (amount in kobo / 100)
        $gatewayFees = (float) GatewayTransaction::where('status', 'success')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->sum('fee') / 100;

        $totalGain = $internalFees + $gatewayFees;

        // Successful Gateway Volume and Count
        $gatewaySuccessCount = GatewayTransaction::where('status', 'success')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->count();
        $gatewaySuccessVolume = (float) GatewayTransaction::where('status', 'success')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->sum('amount') / 100;

        // 6. LOSS / ESTIMATED PROVIDER COST
        // PalmPay charges ~15 NGN per collection or 0.35% (capped at 25 NGN)
        // Plus payout cost ~10-15 NGN per bank withdrawal
        $estimatedPalmpayCollectionCost = $gatewaySuccessCount * 15.0;
        $payoutCount = UserTransaction::where('type', UserTransaction::TYPE_DEBIT)
            ->where('source', UserTransaction::SOURCE_BANK_TRANSFER)
            ->where('status', UserTransaction::STATUS_SUCCESSFUL)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->count();
        $estimatedPalmpayPayoutCost = $payoutCount * 10.0;
        $totalEstimatedLossOrCost = $estimatedPalmpayCollectionCost + $estimatedPalmpayPayoutCost;

        // Net Realized Profit (Gain minus Provider Cost)
        $netRealizedProfit = max(0, $totalGain - $totalEstimatedLossOrCost);

        // 7. FAILED PAYMENTS
        $failedGatewayQuery = GatewayTransaction::whereIn('status', ['failed', 'cancelled'])
            ->whereBetween('created_at', [$startDate, $endDate]);
        $failedGatewayCount = (clone $failedGatewayQuery)->count();
        $failedGatewayVolume = (float) (clone $failedGatewayQuery)->sum('amount') / 100;
        $failedGatewayFees = (float) (clone $failedGatewayQuery)->sum('fee') / 100;

        $failedInternalQuery = UserTransaction::where('status', UserTransaction::STATUS_FAILED)
            ->whereBetween('created_at', [$startDate, $endDate]);
        $failedInternalCount = (clone $failedInternalQuery)->count();
        $failedInternalVolume = (float) (clone $failedInternalQuery)->sum('amount');
        $failedInternalFees = (float) (clone $failedInternalQuery)->sum('fee');

        $totalFailedCount = $failedGatewayCount + $failedInternalCount;
        $totalFailedVolume = $failedGatewayVolume + $failedInternalVolume;
        $totalFailedFees = $failedGatewayFees + $failedInternalFees;

        // 8. PALMPAY WALLET RECONCILIATION SURPLUS / DEFICIT
        // Combined PalmPay balance (Settled + Non-Settled) minus platform wallet liabilities
        $palmpaySurplus = $this->palmpayTotalBalance - $totalWalletBalance;

        // 9. PAGINATED DATASETS FOR ACTIVE TAB
        $pendingSettlementsList = collect();
        $inflowList = collect();
        $outflowList = collect();
        $failedList = collect();
        $merchantWalletsList = collect();

        if ($this->activeTab === 'pending_settlements') {
            $pendingQuery = DepositSettlement::with('user')
                ->where('status', DepositSettlement::STATUS_PENDING);

            if (!empty($this->searchPending)) {
                $search = $this->searchPending;
                $pendingQuery->where(function ($q) use ($search) {
                    $q->where('reference', 'like', "%{$search}%")
                        ->orWhere('amount', 'like', "%{$search}%")
                        ->orWhereHas('user', function ($uq) use ($search) {
                            $uq->where('first_name', 'like', "%{$search}%")
                                ->orWhere('last_name', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%");
                        });
                });
            }
            $pendingSettlementsList = $pendingQuery->orderBy('created_at', 'desc')->paginate(15);
        } elseif ($this->activeTab === 'inflow') {
            $inQuery = UserTransaction::with('user')
                ->where('type', UserTransaction::TYPE_CREDIT)
                ->where('status', UserTransaction::STATUS_SUCCESSFUL)
                ->whereBetween('created_at', [$startDate, $endDate]);

            if (!empty($this->searchInflow)) {
                $search = $this->searchInflow;
                $inQuery->where(function ($q) use ($search) {
                    $q->where('reference', 'like', "%{$search}%")
                        ->orWhere('message', 'like', "%{$search}%")
                        ->orWhereHas('user', function ($uq) use ($search) {
                            $uq->where('first_name', 'like', "%{$search}%")
                                ->orWhere('last_name', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%");
                        });
                });
            }
            $inflowList = $inQuery->orderBy('created_at', 'desc')->paginate(15);
        } elseif ($this->activeTab === 'outflow') {
            $outQuery = UserTransaction::with('user')
                ->where('type', UserTransaction::TYPE_DEBIT)
                ->where('status', UserTransaction::STATUS_SUCCESSFUL)
                ->whereBetween('created_at', [$startDate, $endDate]);

            if (!empty($this->searchOutflow)) {
                $search = $this->searchOutflow;
                $outQuery->where(function ($q) use ($search) {
                    $q->where('reference', 'like', "%{$search}%")
                        ->orWhere('message', 'like', "%{$search}%")
                        ->orWhereHas('user', function ($uq) use ($search) {
                            $uq->where('first_name', 'like', "%{$search}%")
                                ->orWhere('last_name', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%");
                        });
                });
            }
            $outflowList = $outQuery->orderBy('created_at', 'desc')->paginate(15);
        } elseif ($this->activeTab === 'failed_payments') {
            $fQuery = GatewayTransaction::with('merchant')
                ->whereIn('status', ['failed', 'cancelled'])
                ->whereBetween('created_at', [$startDate, $endDate]);

            if (!empty($this->searchFailed)) {
                $search = $this->searchFailed;
                $fQuery->where(function ($q) use ($search) {
                    $q->where('reference', 'like', "%{$search}%")
                        ->orWhere('palmpay_order_no', 'like', "%{$search}%")
                        ->orWhere('provider_reference', 'like', "%{$search}%");
                });
            }
            $failedList = $fQuery->orderBy('created_at', 'desc')->paginate(15);
        } elseif ($this->activeTab === 'merchant_wallets') {
            $merchantWalletsList = User::where(function ($q) {
                $q->where('wallet_balance', '>', 0)
                    ->orWhere('withdrawable_balance', '>', 0);
            })->orderBy('wallet_balance', 'desc')->paginate(15);
        }

        // 10. MERCHANT WALLET RECONCILIATION, OVER-WITHDRAWN & EXCESS BALANCE FORENSIC AUDIT
        $reconciliationService = new MerchantReconciliationService();
        if ($this->autoDebitEnabled) {
            $reconciliationService->autoDebitAllFlaggedMerchants('System Auto-Debit');
        }
        $leakageAudit = $reconciliationService->auditAllMerchants($this->searchAudit, $this->auditFilter);
        $leakageAuditRows = $leakageAudit['rows'];
        $leakageAuditSummary = $leakageAudit['summary'];

        return view('livewire.admin.cash-flow-reconciliation', [
            'periodLabel' => $periodLabel,
            'totalWalletBalance' => $totalWalletBalance,
            'totalWithdrawableBalance' => $totalWithdrawableBalance,
            'totalLockedBalance' => $totalLockedBalance,
            'pendingSettlementsCount' => $pendingSettlementsCount,
            'pendingSettlementsAmount' => $pendingSettlementsAmount,
            'settledSettlementsCount' => $settledSettlementsCount,
            'settledSettlementsAmount' => $settledSettlementsAmount,
            'moneyInCount' => $moneyInCount,
            'moneyInVolume' => $moneyInVolume,
            'moneyOutCount' => $moneyOutCount,
            'moneyOutVolume' => $moneyOutVolume,
            'netCashFlow' => $netCashFlow,
            'internalFees' => $internalFees,
            'gatewayFees' => $gatewayFees,
            'totalGain' => $totalGain,
            'gatewaySuccessCount' => $gatewaySuccessCount,
            'gatewaySuccessVolume' => $gatewaySuccessVolume,
            'totalEstimatedLossOrCost' => $totalEstimatedLossOrCost,
            'netRealizedProfit' => $netRealizedProfit,
            'totalFailedCount' => $totalFailedCount,
            'totalFailedVolume' => $totalFailedVolume,
            'totalFailedFees' => $totalFailedFees,
            'failedGatewayCount' => $failedGatewayCount,
            'failedGatewayVolume' => $failedGatewayVolume,
            'failedInternalCount' => $failedInternalCount,
            'failedInternalVolume' => $failedInternalVolume,
            'palmpaySurplus' => $palmpaySurplus,
            'pendingSettlementsList' => $pendingSettlementsList,
            'inflowList' => $inflowList,
            'outflowList' => $outflowList,
            'failedList' => $failedList,
            'merchantWalletsList' => $merchantWalletsList,
            'leakageAuditRows' => $leakageAuditRows,
            'leakageAuditSummary' => $leakageAuditSummary,
        ])->extends('layouts.admin');
    }
}
