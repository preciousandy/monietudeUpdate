<?php

namespace App\Livewire\Admin\Users;

use App\Models\Kyc;
use App\Models\MerchantApiKey;
use App\Models\MerchantKyb;
use App\Models\OTP;
use App\Models\User;
use App\Models\UserVirtualAccount;
use App\Notifications\KycVerification;
use App\Services\HashIdService;
use App\Services\MerchantReconciliationService;
use App\Services\UserActivityService;
use App\Services\UserService;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class Show extends Component
{
    use LivewireAlert;

    public $user;
    public $transactions = [];
    public $userBalance;
    public $rejectReason;
    public $incompleteComment;
    public $merchantWebhookUrl = '';
    public $newApiKeyName = '';

    protected $listeners = ['userUpdated' => 'refreshUser'];

    public function mount($hash_id)
    {
        $this->user = (new HashIdService)->getRecord($hash_id, User::class);
        $this->user->load(['merchantKyb', 'merchantApiKeys', 'bankAccounts']);
        $this->userBalance = $this->user->wallet_balance;
        $this->incompleteComment = (string) ($this->user->merchantKyb?->admin_comment ?? '');
        $this->merchantWebhookUrl = (string) ($this->user->merchant_webhook_url ?? '');
        $this->transactions = $this->user->transactions()->latest()->get();
    }

    public function refreshUser()
    {
        $this->user = $this->user->fresh(['merchantKyb', 'merchantApiKeys', 'bankAccounts']);
        $this->userBalance = $this->user->wallet_balance;
        $this->merchantWebhookUrl = (string) ($this->user->merchant_webhook_url ?? '');
    }

    public function updateBalance()
    {
        $this->validate([
            'userBalance' => 'required|numeric'
        ]);

        $newBalance = round((float) $this->userBalance, 2);
        $oldBalance = round((float) $this->user->wallet_balance, 2);
        $delta = round($newBalance - $oldBalance, 2);

        $newWithdrawable = $this->user->withdrawable_balance !== null
            ? max(0.0, min($newBalance, round((float) $this->user->withdrawable_balance + $delta, 2)))
            : $newBalance;

        $this->user->update([
            'wallet_balance' => $newBalance,
            'withdrawable_balance' => $newWithdrawable,
        ]);

        $activityService = new UserActivityService();
        $activityService->logActivity(auth()->user()->name . ' updated ' . $this->user->name . ' balance from ' . $oldBalance . ' to ' . $newBalance);

        $this->refreshUser();
        $this->alert('success', 'Wallet & withdrawable balance updated successfully');
    }

    public function autoDebitThisUser()
    {
        $res = (new MerchantReconciliationService())->autoDebitUser((int) $this->user->id, auth()->user()->name ?? 'Admin');

        if (!empty($res['debited'])) {
            $this->refreshUser();
            $this->transactions = $this->user->transactions()->latest()->get();

            $formattedNew = $res['new_balance'] < 0
                ? '-₦' . number_format(abs($res['new_balance']), 2)
                : '₦' . number_format($res['new_balance'], 2);

            $this->alert(
                'success',
                "Auto-debited ₦" . number_format($res['debit_amount'], 2) . ". New wallet balance: {$formattedNew}"
            );
        } else {
            $this->alert('info', $res['message'] ?? 'No excess or failed-refund balance to debit.');
        }
    }

    public function approveKyc()
    {
        $userService = new UserService();
        $userVirtualAccount = UserVirtualAccount::where('user_id', $this->user->id)->first();

        if (!$userVirtualAccount) {
            try {
                $bvn = $this->user->merchantKyb?->bvn ?? $this->user->bvn ?? null;
                $customerDetails = [
                    'email' => $this->user->email,
                    'name' => $this->user->first_name . ' ' . $this->user->last_name,
                    'phone' => $this->user->phone,
                ];
                $data = $userService->generatePalmPayVirtualAccount($this->user, $bvn, $customerDetails);
                $virtual_account = $data['data'] ?? null;

                if (isset($data['status']) && $data['status'] === 'success' && $virtual_account) {
                    $accNo = $virtual_account['accountNo'] ?? $virtual_account['virtualAccountNo'] ?? $virtual_account['account_number'] ?? null;
                    $accName = $virtual_account['virtualAccountName'] ?? $virtual_account['account_name'] ?? ($this->user->first_name . ' ' . $this->user->last_name);
                    $bankCode = $virtual_account['bankCode'] ?? $virtual_account['bank_code'] ?? '100033';
                    $bankName = $virtual_account['bankName'] ?? $virtual_account['bank_name'] ?? 'PalmPay';
                    $extId = $virtual_account['accountReference'] ?? $virtual_account['order_ref'] ?? ('palmpay_' . time());

                    if ($accNo) {
                        UserVirtualAccount::create([
                            'user_id' => $this->user->id,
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

        $this->user->update([
            'kyc_status' => Kyc::STATUS_VERIFIED,
        ]);

        if ($this->user->merchantKyb) {
            try {
                $this->user->merchantKyb->update([
                    'admin_comment' => null,
                    'reviewed_at' => now(),
                ]);
            } catch (\Throwable $e) {
                // ignore
            }
        }

        DB::commit();

        try {
            if ($this->user->merchantKyb) {
                $this->user->notify(new KycVerification($this->user->merchantKyb->fresh()));
            }
        } catch (\Throwable $e) {
            logger('Notification failed: ' . $e->getMessage());
        }

        $activityService = new UserActivityService();
        $activityService->logActivity(auth()->user()->name . ' approved KYC for ' . $this->user->name);

        $this->refreshUser();
        $this->alert('success', "KYC approved successfully");
    }

    public function markKycIncomplete()
    {
        $this->validate([
            'incompleteComment' => 'required|string|max:1000',
        ]);

        MerchantKyb::ensureReviewColumns();

        $this->user->update([
            'kyc_status' => Kyc::STATUS_INCOMPLETE,
        ]);

        if ($this->user->merchantKyb) {
            try {
                $this->user->merchantKyb->update([
                    'admin_comment' => trim($this->incompleteComment),
                    'reviewed_at' => now(),
                    'submitted_at' => null,
                ]);
            } catch (\Throwable $e) {
                logger('Could not save admin_comment on merchant_kybs: ' . $e->getMessage());
            }
        }

        try {
            if ($this->user->merchantKyb) {
                $this->user->notify(new KycVerification($this->user->merchantKyb->fresh(), trim($this->incompleteComment)));
            }
        } catch (\Throwable $e) {
            logger('Notification failed: ' . $e->getMessage());
        }

        $activityService = new UserActivityService();
        $activityService->logActivity(auth()->user()->name . ' marked KYB as Review Not Complete for ' . $this->user->name . ': ' . trim($this->incompleteComment));

        $this->refreshUser();
        $this->alert('success', "KYB marked as Review Not Complete and merchant notified.");
    }

    public function rejectKyc()
    {
        $this->validate([
            'rejectReason' => 'required|string|max:1000'
        ]);

        MerchantKyb::ensureReviewColumns();

        $this->user->update([
            'kyc_status' => Kyc::STATUS_REJECTED
        ]);

        if ($this->user->merchantKyb) {
            try {
                $this->user->merchantKyb->update([
                    'admin_comment' => trim($this->rejectReason),
                    'reviewed_at' => now(),
                    'submitted_at' => null,
                ]);
            } catch (\Throwable $e) {
                // ignore
            }
        }

        try {
            if ($this->user->merchantKyb) {
                $this->user->notify(new KycVerification($this->user->merchantKyb->fresh(), trim($this->rejectReason)));
            }
        } catch (\Throwable $e) {
            logger('Notification failed: ' . $e->getMessage());
        }

        $activityService = new UserActivityService();
        $activityService->logActivity(auth()->user()->name . ' rejected KYC for ' . $this->user->name);

        $this->refreshUser();
        $this->alert('success', "KYC rejected successfully");
    }

    public function saveMerchantWebhookUrl()
    {
        $validated = $this->validate([
            'merchantWebhookUrl' => 'nullable|url|max:500',
        ]);

        $this->user->update([
            'merchant_webhook_url' => $validated['merchantWebhookUrl'] ?: null,
        ]);

        (new UserActivityService())->logActivity(
            (auth()->user()->name ?? 'Admin') . " updated webhook URL for {$this->user->email} to " . ($validated['merchantWebhookUrl'] ?: 'none')
        );

        $this->refreshUser();
        $this->alert('success', 'Merchant webhook URL updated successfully.');
    }

    public function generateApiKeyForUser()
    {
        $this->validate([
            'newApiKeyName' => 'nullable|string|max:100',
        ]);

        MerchantApiKey::ensureTokenColumn();

        $plain = 'mk_' . Str::random(48);
        $hash = hash('sha256', $plain);

        $payload = [
            'user_id' => $this->user->id,
            'name' => trim((string) $this->newApiKeyName) ?: 'Admin Generated Key',
            'token_prefix' => substr($plain, 0, 12),
            'token_hash' => $hash,
        ];

        try {
            if (Schema::hasColumn('merchant_api_keys', 'token_encrypted')) {
                $payload['token_encrypted'] = Crypt::encryptString($plain);
            }
        } catch (\Throwable $e) {
            // fallback
        }

        MerchantApiKey::create($payload);

        (new UserActivityService())->logActivity(
            (auth()->user()->name ?? 'Admin') . " generated a new API key ({$payload['token_prefix']}...) for {$this->user->email}"
        );

        $this->newApiKeyName = '';
        $this->refreshUser();
        $this->alert('success', 'New API key generated and ready to copy.');
    }

    public function disableApiKey(int $keyId)
    {
        $key = MerchantApiKey::where('user_id', $this->user->id)->where('id', $keyId)->first();
        if (!$key) {
            return $this->alert('error', 'API key not found.');
        }

        $key->update(['revoked_at' => now()]);

        (new UserActivityService())->logActivity(
            (auth()->user()->name ?? 'Admin') . " disabled API key ({$key->token_prefix}...) for {$this->user->email}"
        );

        $this->refreshUser();
        $this->alert('success', 'API key disabled successfully.');
    }

    public function enableApiKey(int $keyId)
    {
        $key = MerchantApiKey::where('user_id', $this->user->id)->where('id', $keyId)->first();
        if (!$key) {
            return $this->alert('error', 'API key not found.');
        }

        $key->update(['revoked_at' => null]);

        (new UserActivityService())->logActivity(
            (auth()->user()->name ?? 'Admin') . " enabled API key ({$key->token_prefix}...) for {$this->user->email}"
        );

        $this->refreshUser();
        $this->alert('success', 'API key enabled successfully.');
    }

    public function deleteApiKey(int $keyId)
    {
        $key = MerchantApiKey::where('user_id', $this->user->id)->where('id', $keyId)->first();
        if (!$key) {
            return $this->alert('error', 'API key not found.');
        }

        $prefix = $key->token_prefix;
        $key->delete();

        (new UserActivityService())->logActivity(
            (auth()->user()->name ?? 'Admin') . " deleted API key ({$prefix}...) for {$this->user->email}"
        );

        $this->refreshUser();
        $this->alert('success', 'API key deleted permanently.');
    }

    public function render()
    {
        $walletAudit = (new MerchantReconciliationService())->auditUser($this->user);
        $userOtps = OTP::where('email', $this->user->email)
            ->orderByDesc('id')
            ->limit(5)
            ->get();
        $merchantApiKeys = MerchantApiKey::where('user_id', $this->user->id)
            ->orderByDesc('id')
            ->get();

        return view('livewire.admin.users.show', [
            'walletAudit' => $walletAudit,
            'userOtps' => $userOtps,
            'merchantApiKeys' => $merchantApiKeys,
        ])->extends('layouts.admin');
    }
}
