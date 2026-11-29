<?php

namespace App\Livewire\Transfer;

use App\Models\Transfer;
use App\Models\UserTransaction;
use App\Services\HashIdService;
use App\Services\TransferService;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class Receipt extends Component
{
    public $transfer;

    public function mount($hash_id)
    {
        $this->transfer = (new HashIdService)->getRecord($hash_id, Transfer::class);

        if ($this->transfer && $this->transfer->status === Transfer::STATUS_PENDING) {
            $this->checkAndRefreshStatus();
        }
    }

    public function checkAndRefreshStatus()
    {
        if (!$this->transfer || $this->transfer->status !== Transfer::STATUS_PENDING) {
            return;
        }

        $transferService = new TransferService();
        $provider = strtolower((string) data_get($this->transfer->response_data, 'provider', 'palmpay'));

        try {
            $res = null;
            if ($provider === 'palmpay') {
                $res = $transferService->checkPalmPayTransferStatus((string) $this->transfer->transfer_id, (string) $this->transfer->reference);
            } elseif ($provider === 'flutterwave') {
                $res = $transferService->checkFlutterwaveTransferStatus((string) $this->transfer->transfer_id, (string) $this->transfer->reference);
            } else {
                $res = $transferService->checkDotTransferStatus((string) $this->transfer->transfer_id, (string) $this->transfer->reference);
            }

            $newState = null;
            if ($provider === 'dot') {
                if (isset($res['status']) && $res['status'] === 'success') {
                    $newState = Transfer::STATUS_SUCCESS;
                } elseif (isset($res['status']) && $res['status'] === 'failed') {
                    $newState = Transfer::STATUS_FAILED;
                }
            } else {
                if (isset($res['state']) && in_array($res['state'], [Transfer::STATUS_SUCCESS, Transfer::STATUS_FAILED], true)) {
                    $newState = $res['state'];
                }
            }

            if ($newState) {
                $syncResult = Transfer::syncStatusAndRefund(
                    (int) $this->transfer->id,
                    $newState,
                    ['status_check' => $res]
                );

                $this->transfer = $syncResult['transfer'] ?? $this->transfer->fresh();
            }
        } catch (\Throwable $e) {
            // silent fail
        }
    }

    public function render()
    {
        return view('livewire.transfer.receipt')->title('Bank Transfer Receipt');
    }
}
