<div class="p-4 sm:p-6 bg-gray-50 min-h-screen">
    <div class="max-w-7xl mx-auto">
        <!-- Header -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 flex items-center gap-2">
                    <i class="fa fa-university text-emerald-600"></i>
                    <span>Virtual Accounts Management</span>
                </h1>
                <p class="text-sm text-gray-600 mt-1">Control, search, edit, generate, and manage all virtual bank accounts for users and merchants.</p>
            </div>
            <div>
                <button wire:click="openCreateModal" class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold px-4 py-2.5 rounded-xl text-sm shadow-sm transition-colors cursor-pointer">
                    <i class="fa fa-plus"></i>
                    <span>Create Virtual Account</span>
                </button>
            </div>
        </div>

        <!-- Statistic Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
            <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-200">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-bold text-gray-500 uppercase tracking-wider">Total Virtual Accounts</p>
                        <h3 class="text-2xl font-extrabold text-gray-900 mt-1">{{ number_format($totalAccounts) }}</h3>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl">
                        <i class="fa fa-credit-card"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-200">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-bold text-gray-500 uppercase tracking-wider">PalmPay Accounts</p>
                        <h3 class="text-2xl font-extrabold text-teal-600 mt-1">{{ number_format($palmpayCount) }}</h3>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-teal-50 text-teal-600 flex items-center justify-center text-xl">
                        <i class="fa fa-mobile-alt"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-200">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-bold text-gray-500 uppercase tracking-wider">Flutterwave Accounts</p>
                        <h3 class="text-2xl font-extrabold text-amber-600 mt-1">{{ number_format($flutterwaveCount) }}</h3>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-xl">
                        <i class="fa fa-bolt"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-200">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-bold text-gray-500 uppercase tracking-wider">Linked Merchants</p>
                        <h3 class="text-2xl font-extrabold text-indigo-600 mt-1">{{ number_format($uniqueMerchantsCount) }}</h3>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-xl">
                        <i class="fa fa-users"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filter & Search Bar -->
        <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-200 mb-6 flex flex-col md:flex-row items-center justify-between gap-4">
            <div class="relative w-full md:w-96">
                <input wire:model.live.debounce.300ms="search" type="text" placeholder="Search account no, name, phone, email, ref..." class="w-full pl-10 pr-4 py-2.5 rounded-lg border border-gray-300 text-sm focus:ring-emerald-500 focus:border-emerald-500">
                <i class="fa fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
            </div>

            <div class="flex items-center gap-2 w-full md:w-auto">
                <label class="text-xs text-gray-500 uppercase font-bold tracking-wider">Provider:</label>
                <select wire:model.live="provider_filter" class="rounded-lg border border-gray-300 py-2 px-3 text-sm focus:ring-emerald-500 focus:border-emerald-500">
                    <option value="all">All Providers</option>
                    <option value="palmpay">PalmPay</option>
                    <option value="flutterwave">Flutterwave</option>
                </select>
            </div>
        </div>

        <!-- Table -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-200 text-xs font-bold text-gray-500 uppercase tracking-wider">
                            <th class="py-3.5 px-4">Account Details</th>
                            <th class="py-3.5 px-4">Account Name</th>
                            <th class="py-3.5 px-4">Customer Details</th>
                            <th class="py-3.5 px-4">Merchant / User</th>
                            <th class="py-3.5 px-4">Provider</th>
                            <th class="py-3.5 px-4">Reference</th>
                            <th class="py-3.5 px-4">Created</th>
                            <th class="py-3.5 px-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 text-sm">
                        @forelse($accounts as $account)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <!-- Account Details -->
                                <td class="py-4 px-4">
                                    <div class="font-mono font-bold text-emerald-600 text-base">
                                        {{ $account->account_number }}
                                    </div>
                                    <div class="text-xs text-gray-500 font-medium">
                                        {{ $account->bank_name ?? 'N/A' }} <span class="text-gray-400">({{ $account->bank_code ?? '000000' }})</span>
                                    </div>
                                </td>

                                <!-- Account Name -->
                                <td class="py-4 px-4 font-semibold text-gray-800">
                                    {{ $account->account_name }}
                                </td>

                                <!-- Customer Details -->
                                <td class="py-4 px-4 text-xs">
                                    @if($account->customer_phone || $account->customer_email)
                                        <div class="font-semibold text-gray-900">{{ $account->customer_phone ?: 'No phone' }}</div>
                                        <div class="text-gray-500 truncate max-w-[180px]">{{ $account->customer_email ?: 'No email' }}</div>
                                    @else
                                        <span class="text-gray-400 italic">N/A</span>
                                    @endif
                                </td>

                                <!-- Merchant / User -->
                                <td class="py-4 px-4 text-xs">
                                    @if($account->user)
                                        <a href="{{ route('admin.users.show', ['hash_id' => $account->user->id]) }}" class="font-bold text-emerald-600 hover:underline">
                                            {{ $account->user->first_name }} {{ $account->user->last_name }}
                                        </a>
                                        <div class="text-gray-500 truncate max-w-[160px]">{{ $account->user->email }}</div>
                                    @else
                                        <span class="text-gray-400 italic">Unassigned</span>
                                    @endif
                                </td>

                                <!-- Provider -->
                                <td class="py-4 px-4">
                                    @php
                                        $prov = strtolower($account->provider ?? 'palmpay');
                                    @endphp
                                    @if($prov === 'palmpay')
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-teal-100 text-teal-800">
                                            <i class="fa fa-check-circle text-teal-600 mr-1.5"></i> PalmPay
                                        </span>
                                    @elseif($prov === 'flutterwave')
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800">
                                            <i class="fa fa-bolt text-amber-600 mr-1.5"></i> Flutterwave
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-gray-100 text-gray-800">
                                            {{ ucfirst($prov) }}
                                        </span>
                                    @endif
                                </td>

                                <!-- Reference -->
                                <td class="py-4 px-4 text-xs font-mono text-gray-600">
                                    <div class="truncate max-w-[140px]" title="{{ $account->account_reference ?? $account->merchant_ref }}">
                                        {{ $account->account_reference ?? $account->merchant_ref ?? 'N/A' }}
                                    </div>
                                </td>

                                <!-- Created -->
                                <td class="py-4 px-4 text-xs text-gray-500 whitespace-nowrap">
                                    {{ $account->created_at ? $account->created_at->format('M d, Y H:i') : 'N/A' }}
                                </td>

                                <!-- Actions -->
                                <td class="py-4 px-4 text-right whitespace-nowrap">
                                    <div class="flex items-center justify-end gap-2">
                                        <!-- View Details -->
                                        <button wire:click="openViewModal({{ $account->id }})" class="p-2 bg-blue-50 text-blue-600 rounded-lg hover:bg-blue-100 transition-colors" title="View Account Details">
                                            <i class="fa fa-eye"></i>
                                        </button>
                                        <!-- Edit -->
                                        <button wire:click="openEditModal({{ $account->id }})" class="p-2 bg-indigo-50 text-indigo-600 rounded-lg hover:bg-indigo-100 transition-colors" title="Edit Virtual Account">
                                            <i class="fa fa-edit"></i>
                                        </button>
                                        <!-- Delete -->
                                        <button wire:click="confirmDelete({{ $account->id }})" class="p-2 bg-red-50 text-red-600 rounded-lg hover:bg-red-100 transition-colors" title="Delete Virtual Account">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="py-8 text-center text-gray-500">
                                    <i class="fa fa-university text-3xl mb-2 block text-gray-300"></i>
                                    No virtual accounts found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($accounts->hasPages())
                <div class="p-4 border-t border-gray-200">
                    {{ $accounts->links() }}
                </div>
            @endif
        </div>
    </div>

    <!-- View Details Modal -->
    @if($viewingAccount)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4">
            <div class="bg-white rounded-2xl shadow-xl w-full max-w-lg overflow-hidden border border-gray-200 p-6 text-gray-900">
                <div class="flex items-center justify-between border-b border-gray-100 pb-4 mb-4">
                    <h3 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                        <i class="fa fa-info-circle text-emerald-600"></i>
                        <span>Virtual Account Details</span>
                    </h3>
                    <button wire:click="closeViewModal" class="text-gray-400 hover:text-gray-600 text-lg">
                        <i class="fa fa-times"></i>
                    </button>
                </div>

                <div class="space-y-3.5 text-sm">
                    <div class="bg-emerald-50 p-4 rounded-xl border border-emerald-100">
                        <p class="text-xs text-emerald-800 uppercase font-bold">Account Number</p>
                        <p class="text-2xl font-mono font-extrabold text-emerald-700 mt-0.5">{{ $viewingAccount->account_number }}</p>
                        <p class="text-xs text-emerald-900 font-semibold mt-1">{{ $viewingAccount->bank_name }} (Code: {{ $viewingAccount->bank_code }})</p>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div class="bg-gray-50 p-3 rounded-xl border border-gray-200">
                            <p class="text-xs text-gray-500 font-bold">Account Name</p>
                            <p class="font-semibold text-gray-900 mt-0.5 truncate">{{ $viewingAccount->account_name }}</p>
                        </div>
                        <div class="bg-gray-50 p-3 rounded-xl border border-gray-200">
                            <p class="text-xs text-gray-500 font-bold">Provider</p>
                            <p class="font-semibold text-teal-700 mt-0.5 capitalize">{{ $viewingAccount->provider ?? 'palmpay' }}</p>
                        </div>
                    </div>

                    <div class="bg-gray-50 p-3 rounded-xl border border-gray-200">
                        <p class="text-xs text-gray-500 font-bold">Customer Email & Phone</p>
                        <p class="font-semibold text-gray-900 mt-0.5">{{ $viewingAccount->customer_email ?: 'N/A' }}</p>
                        <p class="text-xs text-gray-600 mt-0.5">{{ $viewingAccount->customer_phone ?: 'N/A' }}</p>
                    </div>

                    <div class="bg-gray-50 p-3 rounded-xl border border-gray-200">
                        <p class="text-xs text-gray-500 font-bold">Linked Merchant / User</p>
                        @if($viewingAccount->user)
                            <p class="font-bold text-gray-900 mt-0.5">{{ $viewingAccount->user->first_name }} {{ $viewingAccount->user->last_name }}</p>
                            <p class="text-xs text-gray-600">{{ $viewingAccount->user->email }} (ID: {{ $viewingAccount->user->id }})</p>
                        @else
                            <p class="text-xs text-gray-400 mt-0.5 italic">None</p>
                        @endif
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div class="bg-gray-50 p-3 rounded-xl border border-gray-200">
                            <p class="text-xs text-gray-500 font-bold">Account Reference</p>
                            <p class="font-mono text-xs text-gray-700 mt-0.5 truncate" title="{{ $viewingAccount->account_reference }}">{{ $viewingAccount->account_reference ?: 'N/A' }}</p>
                        </div>
                        <div class="bg-gray-50 p-3 rounded-xl border border-gray-200">
                            <p class="text-xs text-gray-500 font-bold">Merchant Reference</p>
                            <p class="font-mono text-xs text-gray-700 mt-0.5 truncate" title="{{ $viewingAccount->merchant_ref }}">{{ $viewingAccount->merchant_ref ?: 'N/A' }}</p>
                        </div>
                    </div>

                    <div class="text-xs text-gray-500 pt-2 border-t border-gray-100 flex justify-between">
                        <span>Created: {{ $viewingAccount->created_at ? $viewingAccount->created_at->format('F j, Y g:i A') : 'N/A' }}</span>
                        <span>ID: #{{ $viewingAccount->id }}</span>
                    </div>
                </div>

                <div class="mt-6 text-right">
                    <button wire:click="closeViewModal" class="px-5 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 rounded-xl text-sm font-bold transition-colors">Close</button>
                </div>
            </div>
        </div>
    @endif

    <!-- Edit Modal -->
    @if($editingAccountId)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4">
            <div class="bg-white rounded-2xl shadow-xl w-full max-w-lg overflow-hidden border border-gray-200 p-6 text-gray-900">
                <div class="flex items-center justify-between border-b border-gray-100 pb-4 mb-4">
                    <h3 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                        <i class="fa fa-edit text-indigo-600"></i>
                        <span>Edit Virtual Account</span>
                    </h3>
                    <button wire:click="closeEditModal" class="text-gray-400 hover:text-gray-600 text-lg">
                        <i class="fa fa-times"></i>
                    </button>
                </div>

                <form wire:submit.prevent="saveEdit" class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Account Name</label>
                        <input type="text" wire:model="edit_account_name" class="w-full rounded-lg border border-gray-300 px-3.5 py-2 text-sm text-gray-900 focus:ring-emerald-500 focus:border-emerald-500">
                        @error('edit_account_name') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Bank Name</label>
                            <input type="text" wire:model="edit_bank_name" class="w-full rounded-lg border border-gray-300 px-3.5 py-2 text-sm text-gray-900 focus:ring-emerald-500 focus:border-emerald-500">
                            @error('edit_bank_name') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Bank Code</label>
                            <input type="text" wire:model="edit_bank_code" class="w-full rounded-lg border border-gray-300 px-3.5 py-2 text-sm text-gray-900 focus:ring-emerald-500 focus:border-emerald-500">
                            @error('edit_bank_code') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Customer Email</label>
                        <input type="email" wire:model="edit_customer_email" class="w-full rounded-lg border border-gray-300 px-3.5 py-2 text-sm text-gray-900 focus:ring-emerald-500 focus:border-emerald-500">
                        @error('edit_customer_email') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Customer Phone</label>
                        <input type="text" wire:model="edit_customer_phone" class="w-full rounded-lg border border-gray-300 px-3.5 py-2 text-sm text-gray-900 focus:ring-emerald-500 focus:border-emerald-500">
                        @error('edit_customer_phone') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Provider</label>
                        <select wire:model="edit_provider" class="w-full rounded-lg border border-gray-300 px-3.5 py-2 text-sm text-gray-900 focus:ring-emerald-500 focus:border-emerald-500">
                            <option value="palmpay">PalmPay</option>
                            <option value="flutterwave">Flutterwave</option>
                        </select>
                        @error('edit_provider') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100">
                        <button type="button" wire:click="closeEditModal" class="px-4 py-2 text-sm font-bold text-gray-600 hover:text-gray-800">
                            Cancel
                        </button>
                        <button type="submit" class="px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-sm rounded-xl shadow-sm transition-colors">
                            Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- Create Virtual Account Modal -->
    @if($showCreateModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4">
            <div class="bg-white rounded-2xl shadow-xl w-full max-w-lg overflow-hidden border border-gray-200 p-6 text-gray-900">
                <div class="flex items-center justify-between border-b border-gray-100 pb-4 mb-4">
                    <h3 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                        <i class="fa fa-plus-circle text-emerald-600"></i>
                        <span>Generate Virtual Account</span>
                    </h3>
                    <button wire:click="closeCreateModal" class="text-gray-400 hover:text-gray-600 text-lg">
                        <i class="fa fa-times"></i>
                    </button>
                </div>

                <form wire:submit.prevent="saveCreate" class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Select User / Merchant</label>
                        <select wire:model="create_user_id" class="w-full rounded-lg border border-gray-300 px-3.5 py-2 text-sm text-gray-900 focus:ring-emerald-500 focus:border-emerald-500">
                            <option value="">-- Choose User --</option>
                            @foreach($users as $u)
                                <option value="{{ $u->id }}">{{ $u->first_name }} {{ $u->last_name }} ({{ $u->email }})</option>
                            @endforeach
                        </select>
                        @error('create_user_id') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Customer Full Name</label>
                        <input type="text" wire:model="create_customer_name" placeholder="John Doe" class="w-full rounded-lg border border-gray-300 px-3.5 py-2 text-sm text-gray-900 focus:ring-emerald-500 focus:border-emerald-500">
                        @error('create_customer_name') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Customer Phone</label>
                        <input type="text" wire:model="create_customer_phone" placeholder="08012345678" class="w-full rounded-lg border border-gray-300 px-3.5 py-2 text-sm text-gray-900 focus:ring-emerald-500 focus:border-emerald-500">
                        @error('create_customer_phone') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Customer Email (Optional)</label>
                        <input type="email" wire:model="create_customer_email" placeholder="customer@example.com" class="w-full rounded-lg border border-gray-300 px-3.5 py-2 text-sm text-gray-900 focus:ring-emerald-500 focus:border-emerald-500">
                        @error('create_customer_email') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Provider</label>
                            <select wire:model="create_provider" class="w-full rounded-lg border border-gray-300 px-3.5 py-2 text-sm text-gray-900 focus:ring-emerald-500 focus:border-emerald-500">
                                <option value="palmpay">PalmPay</option>
                                <option value="flutterwave">Flutterwave</option>
                            </select>
                            @error('create_provider') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">BVN (Optional)</label>
                            <input type="text" wire:model="create_bvn" placeholder="11 digits" class="w-full rounded-lg border border-gray-300 px-3.5 py-2 text-sm text-gray-900 focus:ring-emerald-500 focus:border-emerald-500">
                            @error('create_bvn') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100">
                        <button type="button" wire:click="closeCreateModal" class="px-4 py-2 text-sm font-bold text-gray-600 hover:text-gray-800">
                            Cancel
                        </button>
                        <button type="submit" class="px-6 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm rounded-xl shadow-sm transition-colors">
                            Generate Account
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- Delete Modal -->
    @if($deletingAccountId)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4">
            <div class="bg-white rounded-2xl shadow-xl w-full max-w-md p-6 text-center">
                <div class="w-16 h-16 bg-red-100 text-red-600 rounded-full flex items-center justify-center mx-auto mb-4 text-2xl">
                    <i class="fa fa-exclamation-triangle"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Delete Virtual Account?</h3>
                <p class="text-sm text-gray-600 mb-6">Are you sure you want to delete this virtual account record? This action cannot be undone.</p>

                <div class="flex items-center justify-center gap-3">
                    <button wire:click="closeDeleteModal" class="px-5 py-2.5 rounded-xl border border-gray-300 font-bold text-gray-700 hover:bg-gray-50 text-sm">
                        Cancel
                    </button>
                    <button wire:click="deleteVirtualAccount" class="px-5 py-2.5 rounded-xl bg-red-600 hover:bg-red-700 text-white font-bold text-sm">
                        Yes, Delete
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
