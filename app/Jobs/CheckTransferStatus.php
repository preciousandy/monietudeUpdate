<?php

namespace App\Jobs;

use App\Models\Transfer;
use App\Models\UserTransaction;
use App\Services\TransferService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;

class CheckTransferStatus implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $transferService;

    /**
     * Create a new job instance.
     */
    public function __construct(public Transfer $transfer)
    {
        $this->transferService = new TransferService();
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $provider = strtolower((string) data_get($this->transfer->response_data, 'provider', 'dot'));

        if ($provider === 'palmpay') {
            $response = $this->transferService->checkPalmPayTransferStatus($this->transfer->transfer_id, $this->transfer->reference);
        } elseif ($provider === 'flutterwave') {
            $response = $this->transferService->checkFlutterwaveTransferStatus($this->transfer->transfer_id, $this->transfer->reference);
        } else {
            $response = $this->transferService->checkDotTransferStatus($this->transfer->transfer_id, $this->transfer->reference);
        }

        if (($response['status'] ?? null) === 'success' && ($response['state'] ?? null) === Transfer::STATUS_SUCCESS) {
            Transfer::syncStatusAndRefund(
                (int) $this->transfer->id,
                Transfer::STATUS_SUCCESS,
                [
                    'provider' => $provider,
                    'status_check' => $response['data'] ?? $response['raw'] ?? $response,
                ]
            );
        } elseif (($response['status'] ?? null) === 'failed' || ($response['state'] ?? null) === Transfer::STATUS_FAILED) {
            Transfer::syncStatusAndRefund(
                (int) $this->transfer->id,
                Transfer::STATUS_FAILED,
                [
                    'provider' => $provider,
                    'status_check' => $response['data'] ?? $response['raw'] ?? $response,
                ]
            );
        } else {
            // still pending, optionally update last_checked_at
            $this->transfer->update([
                'last_status_check_at' => now(),
                'response_data' => array_merge($this->transfer->response_data ?? [], [
                    'provider' => $provider,
                    'status_check' => $response['data'] ?? $response['raw'] ?? null,
                ]),
            ]);
        }
    }
}
