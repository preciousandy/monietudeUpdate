<?php

namespace App\Http\Controllers;

use App\Helpers\SettingHelper;
use App\Models\GatewayTransaction;
use App\Models\Transfer;
use App\Models\UserTransaction;
use App\Models\UserVirtualAccount;
use App\Models\VirtualAccount;
use App\Services\GatewayWebhookService;
use App\Services\PalmPayService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class PalmPayWebhookController extends Controller
{
    public function handle(Request $request, PalmPayService $palmPay, GatewayWebhookService $webhooks)
    {
        $payload = $request->all();
        if (empty($payload)) {
            $rawContent = $request->getContent();
            if (!empty($rawContent)) {
                $decoded = json_decode($rawContent, true);
                if (is_array($decoded)) {
                    $payload = $decoded;
                }
            }
        }

        try {
            $logData = [
                'time' => date('Y-m-d H:i:s'),
                'ip' => $request->ip(),
                'headers' => $request->headers->all(),
                'payload' => $payload,
                'raw_body' => $request->getContent(),
            ];
            @file_put_contents(
                storage_path('logs/palmpay_raw.log'),
                json_encode($logData, JSON_PRETTY_PRINT) . PHP_EOL . PHP_EOL,
                FILE_APPEND
            );
        } catch (\Throwable $e) {
            // Ignore log write errors
        }

        Log::info('=================== PALMPAY WEBHOOK RECEIVED ===================', [
            'ip' => $request->ip(),
            'payload' => $payload,
            'headers' => $request->headers->all(),
        ]);

        $signature = $payload['sign'] 
            ?? $payload['signature'] 
            ?? $payload['signMsg'] 
            ?? $request->header('Signature') 
            ?? $request->header('sign') 
            ?? $request->header('X-Palmpay-Signature') 
            ?? null;

        unset($payload['sign'], $payload['signature'], $payload['signMsg']);

        $publicKey = (string) env('PALMPAY_PLATFORM_PUBLIC_KEY', '');
        if ($signature && $publicKey !== '') {
            try {
                $ok = $palmPay->verifyWebhook($payload, (string) $signature);
                if (!$ok) {
                    Log::warning('PalmPay webhook signature verification returned false', [
                        'payload' => $payload,
                        'signature' => $signature,
                    ]);
                    if (!app()->isLocal()) {
                        return response()->json(['respCode' => '99', 'respMsg' => 'Invalid webhook signature'], 401);
                    }
                } else {
                    Log::info('PalmPay webhook signature verified successfully');
                }
            } catch (\Throwable $e) {
                Log::warning('PalmPay webhook signature verification exception: ' . $e->getMessage());
                if (!app()->isLocal()) {
                    return response()->json(['respCode' => '99', 'respMsg' => 'Signature verification error'], 401);
                }
            }
        } else {
            Log::info('PalmPay webhook signature check skipped (no public key or signature header provided)');
        }

        $orderId = $payload['orderId'] ?? $payload['merchantTxRef'] ?? $payload['order_id'] ?? null;
        $orderNo = $payload['orderNo'] ?? $payload['palmpayOrderNo'] ?? $payload['order_no'] ?? null;
        $accountRef = $payload['accountReference'] ?? $payload['accountRef'] ?? $payload['reference'] ?? null;
        $vaNo = $payload['virtualAccountNo'] ?? $payload['payeeAccountNo'] ?? $payload['accountNo'] ?? $payload['account_number'] ?? $payload['virtualAccount'] ?? $payload['payeeNo'] ?? null;
        $transId = $payload['transId'] ?? $payload['transactionId'] ?? $payload['provider_reference'] ?? null;

        // Search for specific order transaction first (do NOT match generic bank_transfer_account here because dedicated VAs handle multiple transfers)
        $query = GatewayTransaction::query();
        $query->where(function ($q) use ($orderId, $orderNo, $accountRef, $transId) {
            $hasCondition = false;
            if ($orderId) {
                $q->orWhere('palmpay_order_id', $orderId)
                  ->orWhere('reference', $orderId);
                $hasCondition = true;
            }
            if ($orderNo) {
                $q->orWhere('palmpay_order_no', $orderNo)
                  ->orWhere('reference', 'VA_TX_' . $orderNo);
                $hasCondition = true;
            }
            if ($accountRef) {
                $q->orWhere('reference', $accountRef)
                  ->orWhere('provider_reference', $accountRef);
                if (preg_match('/^(GTW|TX)(\d+)_/i', (string) $accountRef, $matches)) {
                    $q->orWhere('id', $matches[2]);
                }
                $hasCondition = true;
            }
            if ($transId) {
                $q->orWhere('provider_reference', $transId)
                  ->orWhere('palmpay_order_no', $transId);
                $hasCondition = true;
            }

            if (!$hasCondition) {
                $q->whereRaw('1 = 0');
            }
        });

        $tx = $query->first();

        $rawStatus = $payload['orderStatus'] ?? $payload['paymentStatus'] ?? $payload['status'] ?? $payload['respCode'] ?? null;
        $isCashier = ($tx !== null);
        $status = $this->mapPalmPayStatus($rawStatus, $isCashier);

        Log::info('PalmPay webhook extracted values & status mapping', [
            'orderId' => $orderId,
            'orderNo' => $orderNo,
            'accountRef' => $accountRef,
            'vaNo' => $vaNo,
            'transId' => $transId,
            'rawStatus' => $rawStatus,
            'mappedStatus' => $status,
            'isCashier' => $isCashier,
            'foundExistingTx' => $tx ? $tx->id : null,
        ]);

        // If no existing transaction matches this specific order, check if incoming deposit belongs to a Dedicated Virtual Account
        if (!$tx) {
            $vaObj = null;
            if ($vaNo) {
                $cleanVaNo = preg_replace('/[^0-9]/', '', (string)$vaNo);
                $unpaddedVaNo = !empty($cleanVaNo) ? ltrim($cleanVaNo, '0') : '';
                $paddedVaNo = !empty($unpaddedVaNo) ? ('0' . $unpaddedVaNo) : '';

                $vaObj = VirtualAccount::where(function ($q) use ($vaNo, $cleanVaNo, $unpaddedVaNo, $paddedVaNo) {
                    $q->where('account_number', $vaNo);
                    if ($cleanVaNo !== '') {
                        $q->orWhere('account_number', $cleanVaNo)
                          ->orWhere('account_number', $unpaddedVaNo)
                          ->orWhere('account_number', $paddedVaNo);
                    }
                })->first();
            }
            if (!$vaObj && $accountRef) {
                $vaObj = VirtualAccount::where('account_reference', $accountRef)
                    ->orWhere('merchant_ref', $accountRef)
                    ->first();
            }
            if (!$vaObj && $vaNo) {
                $cleanVaNo = preg_replace('/[^0-9]/', '', (string)$vaNo);
                $unpaddedVaNo = !empty($cleanVaNo) ? ltrim($cleanVaNo, '0') : '';
                $paddedVaNo = !empty($unpaddedVaNo) ? ('0' . $unpaddedVaNo) : '';

                $userVa = UserVirtualAccount::where(function ($q) use ($vaNo, $cleanVaNo, $unpaddedVaNo, $paddedVaNo) {
                    $q->where('account_number', $vaNo);
                    if ($cleanVaNo !== '') {
                        $q->orWhere('account_number', $cleanVaNo)
                          ->orWhere('account_number', $unpaddedVaNo)
                          ->orWhere('account_number', $paddedVaNo);
                    }
                })->first();

                if ($userVa) {
                    $vaObj = (object) [
                        'user_id' => $userVa->user_id,
                        'account_number' => $userVa->account_number,
                        'bank_name' => $userVa->bank_name,
                        'bank_code' => $userVa->bank_code,
                        'account_name' => $userVa->account_name,
                        'customer_email' => $userVa->user?->email,
                        'customer_phone' => $userVa->user?->phone ?? $userVa->user?->contact,
                        'provider' => 'palmpay',
                    ];
                }
            }

            if ($vaObj) {
                Log::info('PalmPay webhook matched Dedicated VirtualAccount', [
                    'account_number' => $vaObj->account_number,
                    'user_id' => $vaObj->user_id,
                    'bank_name' => $vaObj->bank_name ?? null,
                ]);

                $orderAmountRaw = $payload['orderAmount'] ?? $payload['amount'] ?? $payload['transAmount'] ?? $payload['settlementAmount'] ?? 0;
                $rawAmtFloat = (float) $orderAmountRaw;
                if (is_numeric($orderAmountRaw) && (strpos((string)$orderAmountRaw, '.') !== false || ($rawAmtFloat > 0 && $rawAmtFloat < 10000))) {
                    $amountKobo = (int) round($rawAmtFloat * 100);
                } else {
                    $amountKobo = (int) round($rawAmtFloat);
                }

                $txRef = 'VA_TX_' . ($orderNo ?? ($orderId ?? (time() . '_' . Str::lower(Str::random(6)))));

                $tx = DB::transaction(function () use ($txRef, $orderNo, $orderId, $accountRef, $vaNo, $vaObj, $amountKobo, $request) {
                    $found = GatewayTransaction::where('reference', $txRef)
                        ->orWhere(function ($q) use ($orderNo) {
                            if (is_string($orderNo) && $orderNo !== '') {
                                $q->where('palmpay_order_no', $orderNo);
                            } else {
                                $q->whereRaw('1 = 0');
                            }
                        })
                        ->lockForUpdate()
                        ->first();

                    if ($found) {
                        return $found;
                    }

                    $vaFixedFee = SettingHelper::get(SettingHelper::VIRTUAL_ACCOUNT_FIXED_FEE, 0);
                    $vaPercentageFee = SettingHelper::get(SettingHelper::VIRTUAL_ACCOUNT_PERCENTAGE_FEE, 0);
                    $vaChargeNgn = getTotalFee($amountKobo / 100, $vaFixedFee, $vaPercentageFee);
                    $vaChargeKobo = (int) round($vaChargeNgn * 100);

                    return GatewayTransaction::create([
                        'merchant_id' => $vaObj->user_id,
                        'reference' => $txRef,
                        'amount' => $amountKobo,
                        'charged_amount' => $amountKobo,
                        'fee' => $vaChargeKobo,
                        'charge_mode' => 'merchant',
                        'currency' => 'NGN',
                        'status' => 'pending', // Will be updated to success below to trigger wallet credit & webhook
                        'method' => 'transfer',
                        'provider' => 'palmpay',
                        'provider_reference' => $orderNo ?? $accountRef ?? $vaNo,
                        'bank_transfer_account' => $vaObj->account_number,
                        'bank_transfer_bank' => $vaObj->bank_name,
                        'bank_transfer_name' => $vaObj->account_name,
                        'customer_email' => $vaObj->customer_email,
                        'customer_phone' => $vaObj->customer_phone,
                        'customer_name' => $vaObj->account_name,
                        'palmpay_order_id' => is_string($orderId) && $orderId !== '' ? $orderId : null,
                        'palmpay_order_no' => is_string($orderNo) && $orderNo !== '' ? $orderNo : null,
                        'raw_provider_webhook' => $request->all(),
                    ]);
                });
            }
        }

        if ($tx) {
            $payChannel = $payload['payChannel'] ?? $payload['paymentMethod'] ?? $payload['payType'] ?? null;
            $mappedMethod = null;
            if ($payChannel) {
                $payChannelLower = strtolower((string) $payChannel);
                if (str_contains($payChannelLower, 'card')) {
                    $mappedMethod = 'card';
                } elseif (str_contains($payChannelLower, 'transfer') || str_contains($payChannelLower, 'vbas')) {
                    $mappedMethod = 'transfer';
                } elseif (str_contains($payChannelLower, 'ussd')) {
                    $mappedMethod = 'ussd';
                }
            }

            $credited = false;
            if ($status === 'success') {
                DB::transaction(function () use ($tx, $request, $status, $orderId, $orderNo, $transId, $mappedMethod, &$credited) {
                    // Lock the transaction row to prevent concurrent workers from race conditions
                    $lockedTx = GatewayTransaction::where('id', $tx->id)->lockForUpdate()->first();
                    if (!$lockedTx) {
                        return;
                    }

                    // Check if already credited in ledger to prevent double-crediting
                    $alreadyCredited = UserTransaction::where('reference', $lockedTx->reference)
                        ->where('type', UserTransaction::TYPE_CREDIT)
                        ->exists();

                    $needsCredit = ($lockedTx->status !== 'success' && !$alreadyCredited);

                    $lockedTx->update([
                        'status' => $status,
                        'paid_at' => $lockedTx->paid_at ?? now(),
                        'palmpay_order_id' => is_string($orderId) && $orderId !== '' ? $orderId : $lockedTx->palmpay_order_id,
                        'palmpay_order_no' => is_string($orderNo) && $orderNo !== '' ? $orderNo : $lockedTx->palmpay_order_no,
                        'provider_transaction_id' => is_string($transId) && $transId !== '' ? $transId : $lockedTx->provider_transaction_id,
                        'provider_reference' => is_string($orderNo) && $orderNo !== '' ? $orderNo : ($lockedTx->provider_reference ?? $orderId),
                        'method' => $lockedTx->method ?? ($mappedMethod ?? 'card'),
                        'raw_provider_webhook' => $request->all(),
                    ]);

                    if ($needsCredit) {
                        $merchant = \App\Models\User::where('id', $lockedTx->merchant_id)->lockForUpdate()->first();
                        if ($merchant) {
                            $amountNgn = $lockedTx->amount / 100;
                            $chargeKobo = $lockedTx->fee;
                            $chargeNgn = $chargeKobo / 100;

                            $netCredit = $amountNgn;
                            if ($lockedTx->charge_mode === 'merchant') {
                                $netCredit -= $chargeNgn;
                            }

                            $merchant->wallet_balance += $netCredit;
                            $merchant->save();

                            \App\Models\DepositSettlement::create([
                                'user_id' => $merchant->id,
                                'amount' => $netCredit,
                                'status' => \App\Models\DepositSettlement::STATUS_PENDING,
                                'reference' => $lockedTx->reference,
                                'matures_at' => now()->addHours(24),
                            ]);

                            $merchant->transactions()->create([
                                'amount' => $amountNgn,
                                'type' => UserTransaction::TYPE_CREDIT,
                                'status' => UserTransaction::STATUS_SUCCESSFUL,
                                'source' => UserTransaction::SOURCE_BANK_TRANSFER,
                                'message' => 'Gateway payment received: ₦' . number_format($amountNgn, 2),
                                'reference' => $lockedTx->reference,
                            ]);

                            if ($chargeKobo > 0 && $lockedTx->charge_mode === 'merchant') {
                                $merchant->transactions()->create([
                                    'amount' => $chargeNgn,
                                    'type' => UserTransaction::TYPE_DEBIT,
                                    'status' => UserTransaction::STATUS_SUCCESSFUL,
                                    'source' => UserTransaction::SOURCE_BANK_TRANSFER,
                                    'message' => 'Gateway payment charge: ₦' . number_format($chargeNgn, 2),
                                    'reference' => $lockedTx->reference,
                                    'fee' => $chargeNgn,
                                ]);
                            }

                            $credited = true;
                        }
                    }
                });

                if ($credited) {
                    $webhooks->dispatch($tx->fresh(), 'payment.success');
                    Log::info('PalmPay webhook successfully credited merchant balance & dispatched merchant webhook notification', ['tx_ref' => $tx->reference]);
                }
            } else {
                // Never downgrade a finalized / paid GatewayTransaction when an out-of-order webhook arrives
                $preserveSuccess = $tx->status === 'success' || $tx->paid_at !== null;
                $nextStatus = $preserveSuccess
                    ? 'success'
                    : ($status !== 'unknown' ? $status : $tx->status);

                $tx->update([
                    'status' => $nextStatus,
                    'raw_provider_webhook' => $request->all(),
                ]);
            }
        } else {
            Log::warning('PalmPay webhook: No matching GatewayTransaction or VirtualAccount found', ['payload' => $payload]);
        }

        $transferQuery = Transfer::query();
        if (is_string($orderId) && $orderId !== '') {
            $transferQuery->where('reference', $orderId);
        }
        if (is_string($orderNo) && $orderNo !== '') {
            if (is_string($orderId) && $orderId !== '') {
                $transferQuery->orWhere('transfer_id', $orderNo);
            } else {
                $transferQuery->where('transfer_id', $orderNo);
            }
        }

        $transfer = $transferQuery->first();

        if ($transfer) {
            $this->applyTransferStatus($transfer, $this->mapPalmPayTransferStatus($rawStatus), $request->all());
        }

        return response('success', 200);
    }

    private function mapPalmPayStatus($orderStatus, bool $isCashier = false): string
    {
        if ($orderStatus === null) {
            return 'unknown';
        }

        $statusStr = strtoupper(trim((string) $orderStatus));

        // In PalmPay Virtual Account System (vbas_virtual_bank_account), orderStatus 1 or 2 represents successful pay-in!
        $successStatuses = ['2', '00', '00000000', 'SUCCESS', 'SUCCESSFUL', 'PAY_SUCCESS', 'FINISHED', 'COMPLETED', 'PASSED'];
        if (!$isCashier) {
            $successStatuses[] = '1';
        }

        if (in_array($statusStr, $successStatuses, true)) {
            return 'success';
        }

        if (in_array($statusStr, ['0', 'UNPAID', 'INIT'], true)) {
            return 'unpaid';
        }

        if ($isCashier && $statusStr === '1') {
            return 'paying';
        }

        if (in_array($statusStr, ['3', 'FAILED', 'REJECTED'], true)) {
            return 'failed';
        }

        if (in_array($statusStr, ['4', 'CLOSED', 'EXPIRED', 'CANCELED', 'CANCELLED'], true)) {
            return 'closed';
        }

        return 'unknown';
    }

    private function mapPalmPayTransferStatus($orderStatus): string
    {
        if ($orderStatus === null) {
            return Transfer::STATUS_PENDING;
        }

        $statusStr = strtoupper(trim((string) $orderStatus));

        if (in_array($statusStr, ['1', '2', '00', '00000000', 'SUCCESS', 'SUCCESSFUL', 'FINISHED', 'COMPLETED'], true)) {
            return Transfer::STATUS_SUCCESS;
        }

        if (in_array($statusStr, ['3', '4', 'FAILED', 'REJECTED', 'CLOSED', 'EXPIRED'], true)) {
            return Transfer::STATUS_FAILED;
        }

        return Transfer::STATUS_PENDING;
    }

    private function applyTransferStatus(Transfer $transfer, string $status, array $payload): void
    {
        Transfer::syncStatusAndRefund(
            (int) $transfer->id,
            $status,
            [
                'provider' => 'palmpay',
                'webhook' => $payload,
            ]
        );
    }
}
