<?php

namespace App\Livewire\Admin;

use App\Models\User;
use App\Models\VirtualAccount;
use App\Services\UserService;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use Livewire\WithPagination;

class VirtualAccounts extends Component
{
    use LivewireAlert;
    use WithPagination;

    public $search = '';
    public $provider_filter = 'all';

    // View Modal
    public $viewingAccountId = null;

    // Edit Modal
    public $editingAccountId = null;
    public $edit_account_name = '';
    public $edit_bank_name = '';
    public $edit_bank_code = '';
    public $edit_customer_email = '';
    public $edit_customer_phone = '';
    public $edit_provider = '';

    // Create Modal
    public $showCreateModal = false;
    public $create_user_id = '';
    public $create_customer_name = '';
    public $create_customer_email = '';
    public $create_customer_phone = '';
    public $create_provider = 'palmpay';
    public $create_bvn = '';

    // Delete Modal
    public $deletingAccountId = null;

    protected $paginationTheme = 'tailwind';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingProviderFilter()
    {
        $this->resetPage();
    }

    // View details
    public function openViewModal($id)
    {
        $this->viewingAccountId = $id;
    }

    public function closeViewModal()
    {
        $this->viewingAccountId = null;
    }

    // Edit virtual account
    public function openEditModal($id)
    {
        $va = VirtualAccount::find($id);
        if (!$va) {
            $this->alert('error', 'Virtual account not found.');
            return;
        }

        $this->editingAccountId = $va->id;
        $this->edit_account_name = $va->account_name ?? '';
        $this->edit_bank_name = $va->bank_name ?? '';
        $this->edit_bank_code = $va->bank_code ?? '';
        $this->edit_customer_email = $va->customer_email ?? '';
        $this->edit_customer_phone = $va->customer_phone ?? '';
        $this->edit_provider = $va->provider ?? 'palmpay';
    }

    public function closeEditModal()
    {
        $this->editingAccountId = null;
        $this->reset(['edit_account_name', 'edit_bank_name', 'edit_bank_code', 'edit_customer_email', 'edit_customer_phone', 'edit_provider']);
    }

    public function saveEdit()
    {
        $this->validate([
            'edit_account_name' => 'required|string|max:255',
            'edit_bank_name' => 'required|string|max:150',
            'edit_bank_code' => 'nullable|string|max:50',
            'edit_customer_email' => 'nullable|email|max:150',
            'edit_customer_phone' => 'nullable|string|max:30',
            'edit_provider' => 'required|string|max:50',
        ]);

        if (!$this->editingAccountId) {
            return;
        }

        $va = VirtualAccount::find($this->editingAccountId);
        if (!$va) {
            $this->alert('error', 'Virtual account record not found.');
            return;
        }

        $va->update([
            'account_name' => $this->edit_account_name,
            'bank_name' => $this->edit_bank_name,
            'bank_code' => $this->edit_bank_code ?: '000000',
            'customer_email' => $this->edit_customer_email,
            'customer_phone' => $this->edit_customer_phone,
            'provider' => $this->edit_provider,
        ]);

        $this->closeEditModal();
        $this->alert('success', 'Virtual account updated successfully.');
    }

    // Delete Virtual Account
    public function confirmDelete($id)
    {
        $this->deletingAccountId = $id;
    }

    public function closeDeleteModal()
    {
        $this->deletingAccountId = null;
    }

    public function deleteVirtualAccount()
    {
        if (!$this->deletingAccountId) {
            return;
        }

        $va = VirtualAccount::find($this->deletingAccountId);
        if ($va) {
            $va->delete();
        }

        $this->closeDeleteModal();
        $this->alert('success', 'Virtual account deleted successfully.');
    }

    // Create Virtual Account
    public function openCreateModal()
    {
        $this->showCreateModal = true;
    }

    public function closeCreateModal()
    {
        $this->showCreateModal = false;
        $this->reset(['create_user_id', 'create_customer_name', 'create_customer_email', 'create_customer_phone', 'create_provider', 'create_bvn']);
    }

    public function saveCreate(UserService $userService)
    {
        $this->validate([
            'create_user_id' => 'required|exists:users,id',
            'create_customer_name' => 'required|string|max:255',
            'create_customer_phone' => 'required|string|max:20',
            'create_customer_email' => 'nullable|email|max:255',
            'create_provider' => 'required|in:palmpay,flutterwave',
            'create_bvn' => 'nullable|digits:11',
        ]);

        $user = User::find($this->create_user_id);
        if (!$user) {
            $this->alert('error', 'User/Merchant not found.');
            return;
        }

        $bvn = $this->create_bvn ?: ($user->bvn ?? \App\Helpers\SettingHelper::getFallbackBvn());
        $customerDetails = [
            'name' => $this->create_customer_name,
            'phone' => $this->create_customer_phone,
            'email' => $this->create_customer_email ?: $user->email,
            'merchant_ref' => 'admin_manual_va_' . time(),
        ];

        if ($this->create_provider === 'flutterwave') {
            $res = $userService->generateAccountNumber($user, $bvn, $customerDetails);
        } else {
            $res = $userService->generatePalmPayVirtualAccount($user, $bvn, $customerDetails);
        }

        if (($res['status'] ?? null) !== 'success') {
            $this->alert('error', $res['message'] ?? 'Unable to generate virtual account');
            return;
        }

        $data = $res['data'] ?? [];
        $accountNumber = $data['account_number'] ?? $data['accountNo'] ?? $data['accountnumber'] ?? $data['virtualAccountNo'] ?? null;
        $bankName = $data['bank_name'] ?? $data['bankName'] ?? ($data['bank']['name'] ?? null) ?? ($this->create_provider === 'palmpay' ? 'PalmPay' : 'Wema Bank');
        $bankCode = $data['bank_code'] ?? $data['bankCode'] ?? ($data['bank']['code'] ?? null);

        if (!is_string($bankCode) || trim($bankCode) === '') {
            $bankCode = '000000';
        }

        $abbr = getCompanyAbbreviation();
        $accountName = $data['account_name'] ?? $data['virtualAccountName'] ?? $customerDetails['name'];
        if (!str_starts_with($accountName, $abbr)) {
            $accountName = $abbr . ' ' . $accountName;
        }

        VirtualAccount::create([
            'user_id' => $user->id,
            'customer_email' => $customerDetails['email'],
            'customer_phone' => $customerDetails['phone'],
            'account_number' => $accountNumber,
            'bank_name' => $bankName,
            'bank_code' => $bankCode,
            'account_name' => $accountName,
            'account_reference' => $data['accountReference'] ?? $data['order_ref'] ?? $customerDetails['merchant_ref'],
            'provider' => $this->create_provider,
            'merchant_ref' => $customerDetails['merchant_ref'],
        ]);

        $this->closeCreateModal();
        $this->alert('success', 'Virtual account created successfully.');
    }

    public function render()
    {
        $query = VirtualAccount::query()->with('user');

        if (!empty($this->search)) {
            $s = '%' . trim($this->search) . '%';
            $query->where(function ($q) use ($s) {
                $q->where('account_number', 'like', $s)
                  ->orWhere('account_name', 'like', $s)
                  ->orWhere('bank_name', 'like', $s)
                  ->orWhere('customer_email', 'like', $s)
                  ->orWhere('customer_phone', 'like', $s)
                  ->orWhere('account_reference', 'like', $s)
                  ->orWhere('merchant_ref', 'like', $s)
                  ->orWhereHas('user', function ($uq) use ($s) {
                      $uq->where('first_name', 'like', $s)
                        ->orWhere('last_name', 'like', $s)
                        ->orWhereRaw("CONCAT(COALESCE(first_name, ''), ' ', COALESCE(last_name, '')) LIKE ?", [$s])
                        ->orWhere('email', 'like', $s);
                  });
            });
        }

        if ($this->provider_filter !== 'all') {
            $query->where('provider', strtolower($this->provider_filter));
        }

        $accounts = $query->orderByDesc('id')->paginate(15);

        $totalAccounts = VirtualAccount::count();
        $palmpayCount = VirtualAccount::where('provider', 'palmpay')->count();
        $flutterwaveCount = VirtualAccount::where('provider', 'flutterwave')->count();
        $uniqueMerchantsCount = VirtualAccount::distinct('user_id')->count('user_id');

        $viewingAccount = $this->viewingAccountId ? VirtualAccount::with('user')->find($this->viewingAccountId) : null;
        $users = $this->showCreateModal ? User::select('id', 'name', 'first_name', 'last_name', 'email')->orderBy('first_name')->get() : [];

        return view('livewire.admin.virtual-accounts', [
            'accounts' => $accounts,
            'totalAccounts' => $totalAccounts,
            'palmpayCount' => $palmpayCount,
            'flutterwaveCount' => $flutterwaveCount,
            'uniqueMerchantsCount' => $uniqueMerchantsCount,
            'viewingAccount' => $viewingAccount,
            'users' => $users,
        ])->extends('layouts.admin')->title('Manage Virtual Accounts');
    }
}
