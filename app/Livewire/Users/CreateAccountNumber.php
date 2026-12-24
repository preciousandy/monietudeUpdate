<?php

namespace App\Livewire\Users;

use App\Helpers\SettingHelper;
use App\Services\UserService;
use Illuminate\Support\Facades\DB;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class CreateAccountNumber extends Component
{
    use LivewireAlert;

    public $email, $bvn;

    public function mount()
    {

        if (auth()->user()->virtual_account_number) {
            return redirect()->route('home')->with('error', 'Account number already created');
        }
        $this->fill([
            'email' => auth()->user()->email,
            'bvn' => SettingHelper::getFallbackBvn(),
        ]);
    }

    public function submit(UserService $userService)
    {
        $this->validate([
            'email' => 'required|email',
            'bvn' => 'nullable|digits:11',
        ]);

        $user = auth()->user();
        $resolvedBvn = trim((string) $this->bvn) !== ''
            ? trim((string) $this->bvn)
            : SettingHelper::getFallbackBvn();

        $res = $userService->generatePalmPayVirtualAccount($user, $resolvedBvn, [
            'name' => $user->first_name . ' ' . $user->last_name,
            'email' => $this->email,
            'phone' => $user->phone ?? $user->contact ?? '',
            'merchant_ref' => 'user_va_' . $user->id,
        ]);

        if (($res['status'] ?? 'error') === 'error') {
            $res = $userService->generateAccountNumber($user, $resolvedBvn);
        }

        if (($res['status'] ?? 'error') === 'error') {
            return $this->alert('error', $res['message'] ?? 'Unable to create virtual account');
        }

        $data = $res['data'] ?? [];
        $account_number = $data['account_number'] ?? $data['accountNo'] ?? $data['virtualAccountNo'] ?? null;
        $bank_name = $data['bank_name'] ?? $data['bankName'] ?? 'PalmPay';
        $bank_code = $data['bank_code'] ?? $data['bankCode'] ?? '100033';

        \App\Models\UserVirtualAccount::updateOrCreate(
            ['user_id' => $user->id],
            [
                'account_number' => $account_number,
                'bank_name' => $bank_name,
                'bank_code' => $bank_code,
                'account_name' => $data['account_name'] ?? ($user->first_name . ' ' . $user->last_name),
                'external_id' => $data['order_ref'] ?? $user->email,
            ]
        );

        \App\Models\VirtualAccount::updateOrCreate(
            [
                'user_id' => $user->id,
                'account_number' => $account_number,
            ],
            [
                'customer_email' => $user->email,
                'customer_phone' => $user->phone ?? '',
                'bank_name' => $bank_name,
                'bank_code' => $bank_code,
                'account_name' => $data['account_name'] ?? ($user->first_name . ' ' . $user->last_name),
                'account_reference' => $data['order_ref'] ?? ('va_' . time()),
                'provider' => 'palmpay',
                'merchant_ref' => 'user_va_' . $user->id,
            ]
        );

        $user->update([
            'virtual_account_number' => $account_number,
            'virtual_bank_name' => $bank_name,
        ]);

        return $this->flash('success', 'PalmPay virtual account created successfully', [], route('home'));
    }

    public function render()
    {
        return view('livewire.users.create-account-number')->extends('layouts.auth')->title('Create Account Number');
    }
}
