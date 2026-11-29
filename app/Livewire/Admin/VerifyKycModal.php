<?php

namespace App\Livewire\Admin;

use App\Models\Kyc;
use App\Models\MerchantKyb;
use App\Models\User;
use App\Models\UserVirtualAccount;
use App\Notifications\KycVerification;
use App\Services\UserActivityService;
use App\Services\UserService;
use Illuminate\Support\Facades\DB;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class VerifyKycModal extends Component
{
    use LivewireAlert;

    public $kyc;
    public $reason = '';
    public $incompleteComment = '';

    public function mount($kyc)
    {
        $this->kyc = $kyc;
        $this->incompleteComment = (string) ($kyc->admin_comment ?? '');
    }

    public function addIssuePreset(string $preset): void
    {
        $current = trim((string) $this->incompleteComment);
        if ($current === '') {
            $this->incompleteComment = '• ' . $preset;
        } elseif (!str_contains($current, $preset)) {
            $this->incompleteComment = $current . "\n• " . $preset;
        }
    }

    public function render()
    {
        return view('livewire.admin.verify-kyc-modal');
    }

    public function approve()
    {
        $user = $this->kyc->user ?? User::find($this->kyc->user_id);

        if (!$user) {
            return $this->alert('error', 'Associated user account not found.');
        }

        $userService = new UserService();
        $userVirtualAccount = UserVirtualAccount::where('user_id', $user->id)->first();

        if (!$userVirtualAccount) {
            try {
                $bvn = $user->merchantKyb?->bvn ?? $user->bvn ?? null;
                $customerDetails = [
                    'email' => $user->email,
                    'name' => $user->first_name . ' ' . $user->last_name,
                    'phone' => $user->phone,
                ];
                $data = $userService->generatePalmPayVirtualAccount($user, $bvn, $customerDetails);
                $virtual_account = $data['data'] ?? null;

                if (isset($data['status']) && $data['status'] === 'success' && $virtual_account) {
                    $accNo = $virtual_account['accountNo'] ?? $virtual_account['virtualAccountNo'] ?? $virtual_account['account_number'] ?? null;
                    $accName = $virtual_account['virtualAccountName'] ?? $virtual_account['account_name'] ?? ($user->first_name . ' ' . $user->last_name);
                    $bankCode = $virtual_account['bankCode'] ?? $virtual_account['bank_code'] ?? '100033';
                    $bankName = $virtual_account['bankName'] ?? $virtual_account['bank_name'] ?? 'PalmPay';
                    $extId = $virtual_account['accountReference'] ?? $virtual_account['order_ref'] ?? ('palmpay_' . time());

                    if ($accNo) {
                        UserVirtualAccount::create([
                            'user_id' => $user->id,
                            'account_number' => $accNo,
                            "external_id" => $extId,
                            "account_name" => $accName,
                            "bank_code" => $bankCode,
                            "bank_name" => $bankName,
                        ]);
                    }
                }
            } catch (\Throwable $e) {
                logger('PalmPay Virtual account creation error during KYC approval: ' . $e->getMessage());
            }
        }

        MerchantKyb::ensureReviewColumns();

        DB::beginTransaction();

        $user->update([
            'kyc_status' => Kyc::STATUS_VERIFIED,
        ]);

        try {
            $this->kyc->update([
                'admin_comment' => null,
                'reviewed_at' => now(),
            ]);
        } catch (\Throwable $e) {
            // ignore if column unavailable
        }

        DB::commit();

        try {
            $this->kyc->refresh();
            $user->notify(new KycVerification($this->kyc));
        } catch (\Throwable $e) {
            logger('Notification failed: ' . $e->getMessage());
        }

        $activityService = new UserActivityService();
        $activityService->logActivity(auth()->user()->name . ' approved KYC for ' . $user->name);

        $this->flash('success', "KYC approved successfully", [], route('admin.kyc-verification'));
    }

    public function markIncomplete()
    {
        $this->validate([
            'incompleteComment' => 'required|string|max:1000',
        ]);

        $user = $this->kyc->user ?? User::find($this->kyc->user_id);

        if (!$user) {
            return $this->alert('error', 'Associated user account not found.');
        }

        MerchantKyb::ensureReviewColumns();

        $user->update([
            'kyc_status' => Kyc::STATUS_INCOMPLETE,
        ]);

        try {
            $this->kyc->update([
                'admin_comment' => trim($this->incompleteComment),
                'reviewed_at' => now(),
                'submitted_at' => null,
            ]);
        } catch (\Throwable $e) {
            logger('Could not save admin_comment on merchant_kybs: ' . $e->getMessage());
        }

        try {
            $this->kyc->refresh();
            $user->notify(new KycVerification($this->kyc, trim($this->incompleteComment)));
        } catch (\Throwable $e) {
            logger('Notification failed: ' . $e->getMessage());
        }

        $activityService = new UserActivityService();
        $activityService->logActivity(auth()->user()->name . ' marked KYB as Review Not Complete for ' . $user->name . ': ' . trim($this->incompleteComment));

        $this->flash('success', "KYB marked as Review Not Complete and comment sent to merchant.", [], route('admin.kyc-verification'));
    }

    public function reject()
    {
        $this->validate([
            'reason' => 'required|string|max:1000',
        ]);

        $user = $this->kyc->user ?? User::find($this->kyc->user_id);

        if (!$user) {
            return $this->alert('error', 'Associated user account not found.');
        }

        MerchantKyb::ensureReviewColumns();

        $user->update([
            'kyc_status' => Kyc::STATUS_REJECTED,
        ]);

        try {
            $this->kyc->update([
                'admin_comment' => trim($this->reason),
                'reviewed_at' => now(),
                'submitted_at' => null,
            ]);
        } catch (\Throwable $e) {
            logger('Could not save admin_comment on merchant_kybs: ' . $e->getMessage());
        }

        try {
            $this->kyc->refresh();
            $user->notify(new KycVerification($this->kyc, trim($this->reason)));
        } catch (\Throwable $e) {
            logger('Notification failed: ' . $e->getMessage());
        }

        $activityService = new UserActivityService();
        $activityService->logActivity(auth()->user()->name . ' rejected KYC for ' . $user->name);

        $this->flash('success', "KYC rejected successfully", [], route('admin.kyc-verification'));
    }
}
