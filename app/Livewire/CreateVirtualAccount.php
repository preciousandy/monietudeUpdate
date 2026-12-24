<?php

namespace App\Livewire;

use App\Helpers\SettingHelper;
use App\Models\UserVirtualAccount;
use App\Services\UserService;
use Illuminate\Support\Facades\DB;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class CreateVirtualAccount extends Component
{
    use LivewireAlert;

    public function render()
    {
        return view('livewire.create-virtual-account');
    }

    public function create()
    {
        $userService = new UserService();
        $user = auth()->user();
        $bvn = SettingHelper::getFallbackBvn();
        $customerDetails = [
            'email' => $user->email,
            'name' => $user->first_name . ' ' . $user->last_name,
            'phone' => $user->phone,
        ];

        $response = $userService->generatePalmPayVirtualAccount($user, $bvn, $customerDetails);

        if (isset($response['status']) && $response['status'] == 'error') {
            return $this->alert('error', $response['message']);
        }

        $virtual_account = $response['data'] ?? [];
        $accNo = $virtual_account['accountNo'] ?? $virtual_account['virtualAccountNo'] ?? $virtual_account['account_number'] ?? null;
        $accName = $virtual_account['virtualAccountName'] ?? $virtual_account['account_name'] ?? ($user->first_name . ' ' . $user->last_name);
        $bankCode = $virtual_account['bankCode'] ?? $virtual_account['bank_code'] ?? '100033';
        $bankName = $virtual_account['bankName'] ?? $virtual_account['bank_name'] ?? 'PalmPay';
        $extId = $virtual_account['accountReference'] ?? $virtual_account['order_ref'] ?? ('palmpay_' . time());

        DB::beginTransaction();

        UserVirtualAccount::create([
            'user_id' => $user->id,
            'account_number' => $accNo,
            'external_id' => $extId,
            'account_name' => $accName,
            'bank_code' => $bankCode,
            'bank_name' => $bankName,
        ]);

        DB::commit();

        return $this->flash('success', 'PalmPay Virtual Account created successfully', [], route('home'));
    }
}
