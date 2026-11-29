<?php

namespace App\Models;

use App\Traits\HashIdTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Transfer extends Model
{
    use HasFactory, HashIdTrait;

    protected $guarded = [];
    protected $casts = [
        'response_data' => 'array',
        'last_status_check_at' => 'datetime',
    ];

    public $appends = ['hash_id'];


    const STATUS_PENDING = 'pending';
    const STATUS_SUCCESS = 'success';
    const STATUS_FAILED = 'failed';

    const DOT_TRANSFER_STATUS_RUNNING = 'RUNNING';
    const DOT_TRANSFER_STATUS_SUCCEEDED = 'SUCCEEDED';
    const DOT_TRANSFER_STATUS_FAILED = 'FAILED';

    const TYPE_BANK = 'bank';

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getFailureReason(): ?string
    {
        if ($this->status !== self::STATUS_FAILED) {
            return null;
        }

        $resData = $this->response_data;
        if (!$resData || !is_array($resData)) {
            return null;
        }

        // 1. Check status_check (Flutterwave/PalmPay status query)
        if (isset($resData['status_check'])) {
            $sc = $resData['status_check'];
            // Flutterwave check details
            if (isset($sc['raw']['data'])) {
                $flwData = $sc['raw']['data'];
                if (is_array($flwData) && array_key_exists(0, $flwData)) {
                    $flwData = $flwData[0];
                }
                if (isset($flwData['complete_message']) && trim((string)$flwData['complete_message']) !== '') {
                    return $flwData['complete_message'];
                }
            }
            // PalmPay check details
            if (isset($sc['raw']['data']['errorMsg']) && trim((string)$sc['raw']['data']['errorMsg']) !== '') {
                return $sc['raw']['data']['errorMsg'];
            }
        }

        // 2. Check initial response (raw)
        if (isset($resData['raw'])) {
            $raw = $resData['raw'];
            // Flutterwave raw details
            if (isset($raw['data']['complete_message']) && trim((string)$raw['data']['complete_message']) !== '') {
                return $raw['data']['complete_message'];
            }
            if (isset($raw['message']) && trim((string)$raw['message']) !== '') {
                return $raw['message'];
            }
            // PalmPay raw details
            if (isset($raw['respMsg']) && trim((string)$raw['respMsg']) !== '') {
                return $raw['respMsg'];
            }
        }

        // 3. Check webhook payload
        if (isset($resData['webhook'])) {
            $wh = $resData['webhook'];
            if (isset($wh['data']['complete_message']) && trim((string)$wh['data']['complete_message']) !== '') {
                return $wh['data']['complete_message'];
            }
            if (isset($wh['complete_message']) && trim((string)$wh['complete_message']) !== '') {
                return $wh['complete_message'];
            }
            if (isset($wh['respMsg']) && trim((string)$wh['respMsg']) !== '') {
                return $wh['respMsg'];
            }
        }

        return 'Transfer failed. Please check with your bank or contact support.';
    }

    /**
     * Atomically update a transfer's status under a row-level lock and issue
     * an idempotent single refund to the user's wallet if the transfer transitions to failed.
     *
     * @param  int     $transferId
     * @param  string  $newStatus
     * @param  array   $responseMeta
     * @return array{transfer: ?self, previous_status: ?string, status_changed: bool, refunded: bool, refund_amount: float}
     */
    public static function syncStatusAndRefund(int $transferId, string $newStatus, array $responseMeta = []): array
    {
        return DB::transaction(function () use ($transferId, $newStatus, $responseMeta) {
            /** @var self|null $lockedTransfer */
            $lockedTransfer = self::where('id', $transferId)->lockForUpdate()->first();
            if (!$lockedTransfer) {
                return [
                    'transfer' => null,
                    'previous_status' => null,
                    'status_changed' => false,
                    'refunded' => false,
                    'refund_amount' => 0.0,
                ];
            }

            $previousStatus = strtolower((string) $lockedTransfer->status);
            $targetStatus = strtolower(trim($newStatus));

            // Never downgrade a finalized transfer status back to pending, or overwrite a failed transfer
            if ($previousStatus === self::STATUS_FAILED && $targetStatus !== self::STATUS_FAILED) {
                $targetStatus = self::STATUS_FAILED;
            } elseif ($previousStatus === self::STATUS_SUCCESS && $targetStatus === self::STATUS_PENDING) {
                $targetStatus = self::STATUS_SUCCESS;
            }

            $existingResponse = is_array($lockedTransfer->response_data) ? $lockedTransfer->response_data : [];
            $mergedResponse = !empty($responseMeta)
                ? array_merge($existingResponse, $responseMeta)
                : $existingResponse;

            $statusChanged = $previousStatus !== $targetStatus;

            $lockedTransfer->update([
                'status' => $targetStatus,
                'response_data' => $mergedResponse,
                'last_status_check_at' => now(),
            ]);

            if ($targetStatus === self::STATUS_SUCCESS || $targetStatus === self::STATUS_FAILED) {
                $txStatus = $targetStatus === self::STATUS_SUCCESS
                    ? UserTransaction::STATUS_SUCCESSFUL
                    : UserTransaction::STATUS_FAILED;

                UserTransaction::where('user_id', $lockedTransfer->user_id)
                    ->where('reference', $lockedTransfer->reference)
                    ->where('type', UserTransaction::TYPE_DEBIT)
                    ->update(['status' => $txStatus]);
            }

            $refunded = false;
            $refundAmount = 0.0;

            if ($targetStatus === self::STATUS_FAILED && $previousStatus !== self::STATUS_FAILED) {
                $refundRef = 'RF_' . $lockedTransfer->reference;

                $alreadyRefunded = UserTransaction::where('user_id', $lockedTransfer->user_id)
                    ->where('type', UserTransaction::TYPE_CREDIT)
                    ->where(function ($q) use ($lockedTransfer, $refundRef) {
                        $q->where('reference', $refundRef)
                            ->orWhere(function ($q2) use ($lockedTransfer) {
                                $q2->where('reference', $lockedTransfer->reference)
                                    ->where(function ($q3) {
                                        $q3->where('message', 'like', '%Refund%')
                                            ->orWhere('message', 'like', '%reversed%');
                                    });
                            });
                    })
                    ->lockForUpdate()
                    ->exists();

                if (!$alreadyRefunded) {
                    $user = User::where('id', $lockedTransfer->user_id)->lockForUpdate()->first();
                    if ($user) {
                        $refundAmount = round((float) $lockedTransfer->amount + (float) $lockedTransfer->fee, 2);
                        if ($refundAmount > 0) {
                            $user->wallet_balance = round((float) $user->wallet_balance + $refundAmount, 2);
                            if ($user->withdrawable_balance !== null) {
                                $user->withdrawable_balance = min(
                                    (float) $user->wallet_balance,
                                    round((float) $user->withdrawable_balance + $refundAmount, 2)
                                );
                            }
                            $user->save();

                            UserTransaction::create([
                                'user_id' => $user->id,
                                'amount' => $refundAmount,
                                'fee' => 0,
                                'message' => "Refund of failed bank transfer to {$lockedTransfer->account_name} ({$lockedTransfer->account_number})",
                                'type' => UserTransaction::TYPE_CREDIT,
                                'status' => UserTransaction::STATUS_SUCCESSFUL,
                                'source' => UserTransaction::SOURCE_BANK_TRANSFER,
                                'reference' => $refundRef,
                            ]);

                            $refunded = true;
                        }
                    }
                }
            }

            return [
                'transfer' => $lockedTransfer->fresh(),
                'previous_status' => $previousStatus,
                'status_changed' => $statusChanged,
                'refunded' => $refunded,
                'refund_amount' => $refundAmount,
            ];
        });
    }
}
