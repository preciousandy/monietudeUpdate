<div class="p-3 sm:p-5 lg:p-6 bg-slate-50 min-h-screen">
    <div class="max-w-[1600px] mx-auto space-y-6">

        <!-- Top Header & Breadcrumb -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 text-xs font-semibold text-emerald-600 uppercase tracking-wider mb-1">
                    <i class="fa fa-shield-alt"></i>
                    <span>Payment Gateway Monitoring</span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight flex items-center gap-2.5">
                    <span class="w-9 h-9 rounded-xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-600 flex items-center justify-center text-lg shadow-xs">
                        <i class="fa fa-wallet"></i>
                    </span>
                    <span>Payment Transactions</span>
                </h1>
                <p class="text-xs sm:text-sm text-slate-600 mt-1">
                    Monitor, verify, and search upstream provider orders by <strong class="text-slate-800">Transaction Order No.</strong>, <strong class="text-slate-800">Merchant Order No.</strong>, or <strong class="text-slate-800">Connected Merchant</strong>.
                </p>
            </div>

            <!-- Quick Action Info / Active Count -->
            <div class="flex items-center gap-3">
                <span class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-xs font-semibold text-slate-700 shadow-xs">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span>Total Found: <strong class="text-slate-900 font-bold font-mono">{{ number_format($transactions->total()) }}</strong></span>
                </span>
            </div>
        </div>

        <!-- Filter & Search Toolbar (mirrors upstream gateway portal with search by Transaction Order No.) -->
        <div class="bg-white p-4 sm:p-5 rounded-2xl shadow-xs border border-slate-200/90 space-y-4">
            <div class="flex flex-col lg:flex-row items-stretch lg:items-center justify-between gap-3 sm:gap-4">
                
                <!-- Main Search Bar (Search Transaction Order No, Merchant Order No, Merchant, Email) -->
                <div class="relative flex-1 min-w-[280px]">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <i class="fa fa-search text-sm"></i>
                    </div>
                    <input 
                        wire:model.live.debounce.300ms="search" 
                        type="text" 
                        placeholder="Search Transaction Order No (e.g. 2426...), Merchant Order No, Merchant name/business, email..." 
                        class="w-full pl-10 pr-10 py-2.5 rounded-xl border border-slate-300 text-xs sm:text-sm font-medium text-slate-900 placeholder-slate-400 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition shadow-2xs"
                    >
                    @if(!empty($search))
                        <button 
                            type="button" 
                            wire:click="$set('search', '')" 
                            class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 transition"
                            title="Clear search"
                        >
                            <i class="fa fa-times-circle text-sm"></i>
                        </button>
                    @endif
                </div>

                <!-- Action Buttons: Reset & Search -->
                <div class="flex items-center gap-2.5 shrink-0 self-end lg:self-auto">
                    <button 
                        type="button" 
                        wire:click="resetFilters" 
                        class="px-4 py-2.5 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs sm:text-sm transition flex items-center gap-2 shadow-2xs cursor-pointer active:scale-95"
                    >
                        <i class="fa fa-rotate-left text-slate-400"></i>
                        <span>Reset</span>
                    </button>

                    <button 
                        type="button" 
                        class="px-5 py-2.5 rounded-xl bg-purple-600 hover:bg-purple-700 active:scale-95 text-white font-semibold text-xs sm:text-sm transition flex items-center gap-2 shadow-sm cursor-pointer"
                    >
                        <i class="fa fa-search text-xs"></i>
                        <span>Search</span>
                    </button>
                </div>
            </div>

            <!-- Filters Grid: Status, Method, Provider, Date Range -->
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-3 pt-3 border-t border-slate-100">
                <!-- Status Filter -->
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1">
                        Transaction Status
                    </label>
                    <select wire:model.live="status" class="w-full rounded-xl border border-slate-300 py-2 px-3 text-xs sm:text-sm font-medium text-slate-800 bg-white focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                        <option value="all">All Status</option>
                        <option value="success">Successful</option>
                        <option value="pending">Pending</option>
                        <option value="failed">Failed</option>
                    </select>
                </div>

                <!-- Order Method Filter -->
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1">
                        Order Type / Method
                    </label>
                    <select wire:model.live="method" class="w-full rounded-xl border border-slate-300 py-2 px-3 text-xs sm:text-sm font-medium text-slate-800 bg-white focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                        <option value="all">All Types</option>
                        <option value="transfer">Bank Transfer</option>
                        <option value="card">Card Payment</option>
                        <option value="ussd">USSD</option>
                    </select>
                </div>

                <!-- Provider Filter -->
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1">
                        Gateway Provider
                    </label>
                    <select wire:model.live="provider" class="w-full rounded-xl border border-slate-300 py-2 px-3 text-xs sm:text-sm font-medium text-slate-800 bg-white focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                        <option value="all">All Providers</option>
                        <option value="palmpay">PalmPay</option>
                        <option value="flutterwave">Flutterwave</option>
                    </select>
                </div>

                <!-- Date From -->
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1">
                        From Date
                    </label>
                    <input 
                        type="date" 
                        wire:model.live="dateFrom" 
                        class="w-full rounded-xl border border-slate-300 py-2 px-3 text-xs sm:text-sm font-medium text-slate-800 bg-white focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
                    >
                </div>

                <!-- Date To -->
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1">
                        To Date
                    </label>
                    <input 
                        type="date" 
                        wire:model.live="dateTo" 
                        class="w-full rounded-xl border border-slate-300 py-2 px-3 text-xs sm:text-sm font-medium text-slate-800 bg-white focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
                    >
                </div>
            </div>
        </div>

        <!-- Transactions Results Table -->
        <div class="bg-white rounded-2xl shadow-xs border border-slate-200/90 overflow-hidden">
            <div class="p-4 sm:p-5 border-b border-slate-100 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <h2 class="text-base sm:text-lg font-bold text-slate-900 tracking-tight">Results</h2>
                    <span class="text-xs bg-slate-100 text-slate-600 font-semibold px-2.5 py-0.5 rounded-full font-mono">
                        {{ $transactions->total() }} records
                    </span>
                </div>
                <div class="text-xs text-slate-500">
                    Showing {{ $transactions->firstItem() ?? 0 }} - {{ $transactions->lastItem() ?? 0 }} of {{ $transactions->total() }}
                </div>
            </div>

            <div class="overflow-x-auto min-w-full">
                <table class="w-full text-left border-collapse min-w-[1100px]">
                    <thead>
                        <tr class="bg-slate-50/80 border-b border-slate-200 text-[11px] font-extrabold text-slate-500 uppercase tracking-wider">
                            <th class="py-3.5 px-4">Create Time</th>
                            <th class="py-3.5 px-4">Order Type</th>
                            <th class="py-3.5 px-4">Connected Merchant</th>
                            <th class="py-3.5 px-4">Merchant Order No.</th>
                            <th class="py-3.5 px-4 text-center">Currency</th>
                            <th class="py-3.5 px-4 bg-purple-50/40 text-purple-900 border-x border-purple-100/60">
                                <span class="flex items-center gap-1.5">
                                    <i class="fa fa-hashtag text-purple-600"></i>
                                    <span>Transaction Order No.</span>
                                </span>
                            </th>
                            <th class="py-3.5 px-4">Transaction Status</th>
                            <th class="py-3.5 px-4 text-right">Order Amount</th>
                            <th class="py-3.5 px-4 text-center">Settlement</th>
                            <th class="py-3.5 px-4 text-center">Operation</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @forelse($transactions as $transaction)
                            @php
                                $statusLower = strtolower($transaction->status ?? 'pending');
                                $isSuccess = in_array($statusLower, ['success', 'successful']);
                                $isFailed = in_array($statusLower, ['failed', 'cancelled']);
                                $isPending = in_array($statusLower, ['pending', 'unpaid', 'paying']);

                                $orderNo = $transaction->transaction_order_no;
                                $merchantOrderNo = $transaction->reference;
                                $merchant = $transaction->merchant;
                                $businessName = $merchant?->merchantKyb?->business_name;
                                $settlementStatus = $transaction->settlement_status;
                            @endphp
                            <tr class="hover:bg-slate-50/70 transition-colors group">
                                
                                <!-- 1. Create Time -->
                                <td class="py-4 px-4 text-xs whitespace-nowrap text-slate-600">
                                    <div class="font-medium text-slate-800">
                                        {{ $transaction->created_at ? $transaction->created_at->format('M d, Y, H:i:s A') : 'N/A' }}
                                    </div>
                                    <div class="text-[11px] text-slate-400 mt-0.5">
                                        {{ $transaction->created_at ? $transaction->created_at->diffForHumans() : '' }}
                                    </div>
                                </td>

                                <!-- 2. Order Type -->
                                <td class="py-4 px-4 text-xs whitespace-nowrap">
                                    <div class="font-semibold text-slate-800 flex items-center gap-1.5">
                                        @if(str_contains(strtolower($transaction->method ?? ''), 'card'))
                                            <i class="fa fa-credit-card text-blue-500"></i>
                                        @elseif(str_contains(strtolower($transaction->method ?? ''), 'ussd'))
                                            <i class="fa fa-mobile-screen text-amber-500"></i>
                                        @else
                                            <i class="fa fa-university text-emerald-500"></i>
                                        @endif
                                        <span>{{ $transaction->order_type }}</span>
                                    </div>
                                    <div class="text-[11px] text-slate-400 mt-0.5 capitalize flex items-center gap-1">
                                        <span>Provider:</span>
                                        <span class="font-semibold {{ strtolower($transaction->provider ?? '') === 'palmpay' ? 'text-teal-600' : 'text-slate-600' }}">
                                            {{ ucfirst($transaction->provider ?? 'PalmPay') }}
                                        </span>
                                    </div>
                                </td>

                                <!-- 3. Connected Merchant -->
                                <td class="py-4 px-4 text-xs">
                                    @if($merchant)
                                        <div class="flex items-start gap-2.5">
                                            <div class="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-800 font-bold flex items-center justify-center shrink-0 text-xs border border-emerald-200">
                                                {{ strtoupper(substr($businessName ?? $merchant->first_name ?? 'M', 0, 1)) }}
                                            </div>
                                            <div class="min-w-0 max-w-[200px]">
                                                @if($businessName)
                                                    <div class="font-bold text-slate-900 truncate flex items-center gap-1" title="{{ $businessName }}">
                                                        <span>{{ $businessName }}</span>
                                                        <i class="fa fa-check-circle text-[10px] text-emerald-500" title="KYB Verified"></i>
                                                    </div>
                                                    <div class="text-[11px] text-slate-500 truncate" title="{{ $merchant->name }}">
                                                        {{ $merchant->first_name }} {{ $merchant->last_name }}
                                                    </div>
                                                @else
                                                    <div class="font-bold text-slate-900 truncate" title="{{ $merchant->name }}">
                                                        {{ $merchant->first_name }} {{ $merchant->last_name }}
                                                    </div>
                                                @endif
                                                <div class="text-[11px] text-slate-400 truncate mt-0.5" title="{{ $merchant->email }}">
                                                    {{ $merchant->email }}
                                                </div>
                                                <div class="mt-1">
                                                    <a 
                                                        href="{{ route('admin.users.show', $merchant->hash_id) }}" 
                                                        target="_blank"
                                                        class="inline-flex items-center gap-1 text-[10px] font-bold text-emerald-600 hover:text-emerald-700 bg-emerald-50 hover:bg-emerald-100 px-1.5 py-0.5 rounded transition"
                                                    >
                                                        <span>View Merchant</span>
                                                        <i class="fa fa-arrow-up-right-from-square text-[8px]"></i>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    @else
                                        <span class="text-slate-400 italic text-xs">No merchant connected</span>
                                    @endif
                                </td>

                                <!-- 4. Merchant Order No. (with copy button) -->
                                <td class="py-4 px-4 text-xs font-mono whitespace-nowrap">
                                    <div 
                                        x-data="{ copied: false }" 
                                        class="inline-flex items-center gap-1.5 bg-slate-50 border border-slate-200 px-2 py-1 rounded-lg"
                                    >
                                        <span class="text-slate-700 font-semibold" title="{{ $merchantOrderNo }}">
                                            {{ Str::limit($merchantOrderNo, 14, '...') }}
                                        </span>
                                        <button 
                                            type="button"
                                            @click="navigator.clipboard.writeText('{{ $merchantOrderNo }}'); copied = true; setTimeout(() => copied = false, 1500);" 
                                            class="text-slate-400 hover:text-slate-700 p-0.5 transition cursor-pointer relative"
                                            title="Copy Merchant Order No."
                                        >
                                            <i x-show="!copied" class="fa fa-copy text-xs"></i>
                                            <i x-show="copied" class="fa fa-check text-xs text-emerald-600" x-cloak></i>
                                            <span 
                                                x-show="copied" 
                                                x-transition 
                                                class="absolute -top-6 left-1/2 -translate-x-1/2 bg-slate-800 text-white text-[10px] py-0.5 px-1.5 rounded shadow-sm whitespace-nowrap"
                                                x-cloak
                                            >
                                                Copied!
                                            </span>
                                        </button>
                                    </div>
                                </td>

                                <!-- 5. Currency -->
                                <td class="py-4 px-4 text-center text-xs whitespace-nowrap">
                                    <span class="inline-flex px-2 py-0.5 rounded font-mono font-bold text-[11px] bg-slate-100 text-slate-700 border border-slate-200">
                                        {{ $transaction->currency ?? 'NGN' }}
                                    </span>
                                </td>

                                <!-- 6. Transaction Order No. (PROMINENT - PalmPay upstream orderNo) -->
                                <td class="py-4 px-4 text-xs font-mono whitespace-nowrap bg-purple-50/20 border-x border-purple-100/50">
                                    @if(!empty($orderNo))
                                        <div 
                                            x-data="{ copied: false }" 
                                            class="inline-flex items-center gap-1.5 bg-purple-50 border border-purple-200/90 text-purple-950 px-2.5 py-1 rounded-lg shadow-2xs font-bold"
                                        >
                                            <span title="{{ $orderNo }}">
                                                {{ Str::limit($orderNo, 16, '...') }}
                                            </span>
                                            <button 
                                                type="button"
                                                @click="navigator.clipboard.writeText('{{ $orderNo }}'); copied = true; setTimeout(() => copied = false, 1500);" 
                                                class="text-purple-500 hover:text-purple-800 p-0.5 transition cursor-pointer relative ml-0.5"
                                                title="Copy Transaction Order No."
                                            >
                                                <i x-show="!copied" class="fa fa-copy text-xs"></i>
                                                <i x-show="copied" class="fa fa-check text-xs text-emerald-600" x-cloak></i>
                                                <span 
                                                    x-show="copied" 
                                                    x-transition 
                                                    class="absolute -top-6 left-1/2 -translate-x-1/2 bg-slate-800 text-white text-[10px] py-0.5 px-1.5 rounded shadow-sm whitespace-nowrap font-sans font-normal"
                                                    x-cloak
                                                >
                                                    Copied!
                                                </span>
                                            </button>
                                        </div>
                                    @else
                                        <span class="text-slate-400 italic text-xs">Pending / N/A</span>
                                    @endif
                                </td>

                                <!-- 7. Transaction Status (matches PalmPay dot styling) -->
                                <td class="py-4 px-4 text-xs whitespace-nowrap">
                                    @if($isSuccess)
                                        <div class="inline-flex items-center gap-1.5 font-bold text-emerald-700">
                                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                            <span>Successful</span>
                                        </div>
                                    @elseif($isPending)
                                        <div class="inline-flex items-center gap-1.5 font-bold text-amber-700">
                                            <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span>
                                            <span>Pending</span>
                                        </div>
                                    @elseif($isFailed)
                                        <div class="inline-flex items-center gap-1.5 font-bold text-rose-700">
                                            <span class="w-2 h-2 rounded-full bg-rose-500"></span>
                                            <span>Failed</span>
                                        </div>
                                    @else
                                        <div class="inline-flex items-center gap-1.5 font-bold text-slate-700 capitalize">
                                            <span class="w-2 h-2 rounded-full bg-slate-400"></span>
                                            <span>{{ $transaction->status }}</span>
                                        </div>
                                    @endif
                                </td>

                                <!-- 8. Order Amount -->
                                <td class="py-4 px-4 text-right whitespace-nowrap font-mono">
                                    <div class="font-extrabold text-slate-900 text-sm">
                                        {{ number_format(($transaction->amount ?? 0) / 100, 2) }}
                                    </div>
                                    @if(!empty($transaction->fee) || !empty($transaction->charge_fee))
                                        <div class="text-[10px] text-slate-400">
                                            Fee: ₦{{ number_format(($transaction->fee ?? $transaction->charge_fee ?? 0) / 100, 2) }}
                                        </div>
                                    @endif
                                </td>

                                <!-- 9. Settlement (matches PalmPay • Success / -) -->
                                <td class="py-4 px-4 text-center whitespace-nowrap text-xs">
                                    @if($settlementStatus === 'Success')
                                        <span class="inline-flex items-center gap-1 text-emerald-700 font-bold">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                            <span>Success</span>
                                        </span>
                                    @elseif($settlementStatus === 'Pending')
                                        <span class="inline-flex items-center gap-1 text-amber-600 font-semibold">
                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                            <span>Pending</span>
                                        </span>
                                    @else
                                        <span class="text-slate-400 font-mono font-bold">-</span>
                                    @endif
                                </td>

                                <!-- 10. Operation (Detail action) -->
                                <td class="py-4 px-4 text-center whitespace-nowrap">
                                    <button 
                                        type="button" 
                                        wire:click="openDetail({{ $transaction->id }})" 
                                        class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg border border-slate-300 hover:border-emerald-500 bg-white hover:bg-emerald-50/50 text-slate-700 hover:text-emerald-700 text-xs font-semibold transition shadow-2xs active:scale-95 cursor-pointer"
                                        title="View complete transaction data"
                                    >
                                        <i class="fa fa-file-lines text-slate-400 hover:text-emerald-600"></i>
                                        <span>Detail</span>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="py-12 px-4 text-center text-slate-500">
                                    <div class="max-w-md mx-auto space-y-3">
                                        <div class="w-12 h-12 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center text-xl mx-auto">
                                            <i class="fa fa-wallet"></i>
                                        </div>
                                        <div class="font-bold text-slate-800 text-base">No payment transactions found</div>
                                        <p class="text-xs text-slate-500">
                                            @if(!empty($search))
                                                No transactions match your search for "<span class="font-mono font-semibold text-slate-700">{{ $search }}</span>". Try searching by a different Transaction Order No., Merchant Order No., or merchant.
                                            @else
                                                There are currently no transactions matching the selected filters.
                                            @endif
                                        </p>
                                        @if(!empty($search) || $status !== 'all' || $method !== 'all' || $provider !== 'all' || !empty($dateFrom) || !empty($dateTo))
                                            <div>
                                                <button 
                                                    type="button" 
                                                    wire:click="resetFilters" 
                                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-emerald-600 text-white text-xs font-semibold hover:bg-emerald-700 transition"
                                                >
                                                    <i class="fa fa-rotate-left"></i>
                                                    <span>Clear All Filters</span>
                                                </button>
                                            </div>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination Bar -->
            @if($transactions->hasPages())
                <div class="p-4 border-t border-slate-200 bg-slate-50/50">
                    {{ $transactions->links() }}
                </div>
            @endif
        </div>

    </div>

    <!-- TRANSACTION DETAIL MODAL (Opens on Operation > Detail click) -->
    @if($showDetailModal && $selectedTransaction)
        @php
            $tx = $selectedTransaction;
            $txStatusLower = strtolower($tx->status ?? 'pending');
            $txIsSuccess = in_array($txStatusLower, ['success', 'successful']);
            $txIsFailed = in_array($txStatusLower, ['failed', 'cancelled']);
            $txMerchant = $tx->merchant;
            $txOrderNo = $tx->transaction_order_no;
            $txMerchantOrderNo = $tx->reference;
        @endphp
        <div 
            class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-3 sm:p-4" 
            x-transition
            wire:keydown.escape="closeDetail"
        >
            <div 
                class="bg-white w-full max-w-3xl rounded-2xl shadow-2xl border border-slate-200 overflow-hidden my-6 transform transition-all"
                @click.away="$wire.closeDetail()"
            >
                <!-- Modal Header -->
                <div class="flex items-center justify-between p-4 sm:p-5 border-b border-slate-200 bg-slate-50/80">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-purple-100 border border-purple-200 text-purple-700 flex items-center justify-center text-lg font-bold shadow-xs">
                            <i class="fa fa-receipt"></i>
                        </div>
                        <div>
                            <div class="flex items-center gap-2">
                                <h3 class="text-base sm:text-lg font-extrabold text-slate-900 tracking-tight">
                                    Transaction Order Details
                                </h3>
                                @if($txIsSuccess)
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">
                                        <i class="fa fa-check-circle text-xs"></i> Successful
                                    </span>
                                @elseif($txIsFailed)
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-bold bg-rose-100 text-rose-800">
                                        <i class="fa fa-times-circle text-xs"></i> Failed
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-100 text-amber-800">
                                        <i class="fa fa-clock text-xs"></i> Pending
                                    </span>
                                @endif
                            </div>
                            <p class="text-xs text-slate-500 mt-0.5">
                                Created {{ $tx->created_at ? $tx->created_at->format('M d, Y • H:i:s A') : 'N/A' }} ({{ $tx->created_at ? $tx->created_at->diffForHumans() : '' }})
                            </p>
                        </div>
                    </div>
                    <button 
                        type="button" 
                        wire:click="closeDetail" 
                        class="text-slate-400 hover:text-slate-700 p-2 rounded-xl hover:bg-slate-200/60 transition cursor-pointer"
                        title="Close"
                    >
                        <i class="fa fa-times text-lg"></i>
                    </button>
                </div>

                <!-- Modal Body -->
                <div class="p-5 sm:p-6 space-y-6 max-h-[75vh] overflow-y-auto">

                    <!-- Key Identifiers Section: Transaction Order No & Merchant Order No -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3.5">
                        <!-- Transaction Order No (Upstream Provider / PalmPay Order No) -->
                        <div class="p-3.5 rounded-xl bg-purple-50/70 border border-purple-200/90 space-y-1">
                            <div class="flex items-center justify-between text-xs font-bold uppercase tracking-wider text-purple-900">
                                <span class="flex items-center gap-1.5">
                                    <i class="fa fa-hashtag text-purple-600"></i>
                                    <span>Transaction Order No.</span>
                                </span>
                                <span class="text-[10px] font-normal text-purple-600">PalmPay Upstream</span>
                            </div>
                            <div 
                                x-data="{ copied: false }" 
                                class="flex items-center justify-between gap-2 pt-1"
                            >
                                <span class="font-mono text-sm sm:text-base font-extrabold text-purple-950 break-all select-all">
                                    {{ $txOrderNo ?? 'N/A' }}
                                </span>
                                @if(!empty($txOrderNo))
                                    <button 
                                        type="button" 
                                        @click="navigator.clipboard.writeText('{{ $txOrderNo }}'); copied = true; setTimeout(() => copied = false, 1500);" 
                                        class="px-2.5 py-1 rounded-lg bg-purple-200/80 hover:bg-purple-300 text-purple-900 text-xs font-semibold transition shrink-0 flex items-center gap-1 cursor-pointer"
                                        title="Copy Transaction Order No."
                                    >
                                        <i x-show="!copied" class="fa fa-copy text-xs"></i>
                                        <i x-show="copied" class="fa fa-check text-xs text-emerald-700" x-cloak></i>
                                        <span x-text="copied ? 'Copied!' : 'Copy'"></span>
                                    </button>
                                @endif
                            </div>
                        </div>

                        <!-- Merchant Order No / Reference -->
                        <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 space-y-1">
                            <div class="flex items-center justify-between text-xs font-bold uppercase tracking-wider text-slate-600">
                                <span class="flex items-center gap-1.5">
                                    <i class="fa fa-fingerprint text-slate-400"></i>
                                    <span>Merchant Order No.</span>
                                </span>
                                <span class="text-[10px] font-normal text-slate-500">Internal Reference</span>
                            </div>
                            <div 
                                x-data="{ copied: false }" 
                                class="flex items-center justify-between gap-2 pt-1"
                            >
                                <span class="font-mono text-sm sm:text-base font-bold text-slate-900 break-all select-all">
                                    {{ $txMerchantOrderNo }}
                                </span>
                                <button 
                                    type="button" 
                                    @click="navigator.clipboard.writeText('{{ $txMerchantOrderNo }}'); copied = true; setTimeout(() => copied = false, 1500);" 
                                    class="px-2.5 py-1 rounded-lg bg-slate-200/80 hover:bg-slate-300 text-slate-800 text-xs font-semibold transition shrink-0 flex items-center gap-1 cursor-pointer"
                                    title="Copy Merchant Order No."
                                >
                                    <i x-show="!copied" class="fa fa-copy text-xs"></i>
                                    <i x-show="copied" class="fa fa-check text-xs text-emerald-700" x-cloak></i>
                                    <span x-text="copied ? 'Copied!' : 'Copy'"></span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Connected Merchant Card -->
                    <div class="p-4 rounded-xl border border-emerald-200 bg-emerald-50/40 space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-extrabold uppercase tracking-wider text-emerald-800 flex items-center gap-1.5">
                                <i class="fa fa-store"></i>
                                <span>Connected Merchant Details</span>
                            </span>
                            @if($txMerchant)
                                <a 
                                    href="{{ route('admin.users.show', $txMerchant->hash_id) }}" 
                                    target="_blank" 
                                    class="inline-flex items-center gap-1.5 text-xs font-bold text-emerald-700 hover:text-emerald-900 bg-white px-2.5 py-1 rounded-lg border border-emerald-300 hover:border-emerald-400 transition shadow-2xs"
                                >
                                    <span>Open Merchant Profile</span>
                                    <i class="fa fa-external-link text-[10px]"></i>
                                </a>
                            @endif
                        </div>

                        @if($txMerchant)
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-1">
                                <div>
                                    <div class="text-[11px] font-semibold text-slate-500 uppercase">Business Name</div>
                                    <div class="text-sm font-extrabold text-slate-900 mt-0.5">
                                        {{ $txMerchant->merchantKyb?->business_name ?? 'Individual Merchant' }}
                                    </div>
                                </div>
                                <div>
                                    <div class="text-[11px] font-semibold text-slate-500 uppercase">Merchant Contact</div>
                                    <div class="text-sm font-bold text-slate-800 mt-0.5">
                                        {{ $txMerchant->first_name }} {{ $txMerchant->last_name }}
                                    </div>
                                    <div class="text-xs text-slate-500">{{ $txMerchant->email }}</div>
                                </div>
                                <div>
                                    <div class="text-[11px] font-semibold text-slate-500 uppercase">Merchant ID & Phone</div>
                                    <div class="text-sm font-bold text-slate-800 mt-0.5">
                                        ID #{{ $txMerchant->id }}
                                    </div>
                                    <div class="text-xs text-slate-500">{{ $txMerchant->phone ?? 'No phone' }}</div>
                                </div>
                            </div>
                        @else
                            <div class="text-xs text-slate-500 italic">
                                No merchant account linked to this transaction record.
                            </div>
                        @endif
                    </div>

                    <!-- Financial & Amount Breakdown -->
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                        <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                            <div class="text-[11px] font-semibold text-slate-500 uppercase">Order Amount</div>
                            <div class="text-base sm:text-lg font-black text-slate-900 font-mono mt-0.5">
                                ₦{{ number_format(($tx->amount ?? 0) / 100, 2) }}
                            </div>
                        </div>

                        <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                            <div class="text-[11px] font-semibold text-slate-500 uppercase">Charge Fee</div>
                            <div class="text-base sm:text-lg font-black text-slate-700 font-mono mt-0.5">
                                ₦{{ number_format(($tx->fee ?? $tx->charge_fee ?? 0) / 100, 2) }}
                            </div>
                        </div>

                        <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                            <div class="text-[11px] font-semibold text-slate-500 uppercase">Net Settlement</div>
                            <div class="text-base sm:text-lg font-black text-emerald-600 font-mono mt-0.5">
                                ₦{{ number_format((($tx->amount ?? 0) - ($tx->fee ?? $tx->charge_fee ?? 0)) / 100, 2) }}
                            </div>
                        </div>

                        <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                            <div class="text-[11px] font-semibold text-slate-500 uppercase">Settlement Status</div>
                            <div class="text-sm font-black text-slate-900 mt-1 flex items-center gap-1.5">
                                @if($tx->settlement_status === 'Success')
                                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                    <span class="text-emerald-700">Success</span>
                                @elseif($tx->settlement_status === 'Pending')
                                    <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span>
                                    <span class="text-amber-700">Pending</span>
                                @else
                                    <span class="text-slate-400 font-mono">-</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Method & Bank Transfer Details -->
                    <div class="p-4 rounded-xl border border-slate-200 bg-white space-y-3">
                        <span class="text-xs font-extrabold uppercase tracking-wider text-slate-700 flex items-center gap-1.5">
                            <i class="fa fa-university text-slate-500"></i>
                            <span>Payment Channel & Bank Account Information</span>
                        </span>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs pt-1">
                            <div>
                                <div class="text-slate-500 font-medium">Payment Method:</div>
                                <div class="font-bold text-slate-800 capitalize mt-0.5">
                                    {{ $tx->order_type }}
                                </div>
                            </div>
                            <div>
                                <div class="text-slate-500 font-medium">Virtual Account Number:</div>
                                <div class="font-bold font-mono text-slate-900 mt-0.5">
                                    {{ $tx->bank_transfer_account ?? 'N/A' }}
                                </div>
                            </div>
                            <div>
                                <div class="text-slate-500 font-medium">Virtual Bank:</div>
                                <div class="font-bold text-slate-800 mt-0.5">
                                    {{ $tx->bank_transfer_bank ?? 'PalmPay' }}
                                </div>
                            </div>
                            <div>
                                <div class="text-slate-500 font-medium">Customer Name:</div>
                                <div class="font-bold text-slate-800 mt-0.5">
                                    {{ $tx->customer_name ?? 'N/A' }}
                                </div>
                            </div>
                            <div>
                                <div class="text-slate-500 font-medium">Customer Email:</div>
                                <div class="font-bold text-slate-800 mt-0.5 truncate" title="{{ $tx->customer_email }}">
                                    {{ $tx->customer_email ?? 'N/A' }}
                                </div>
                            </div>
                            <div>
                                <div class="text-slate-500 font-medium">Customer Phone:</div>
                                <div class="font-bold text-slate-800 mt-0.5">
                                    {{ $tx->customer_phone ?? 'N/A' }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Upstream Provider Raw Response & Webhook (Collapsible JSON) -->
                    @if(!empty($tx->raw_provider_webhook) || !empty($tx->raw_provider_response))
                        <div x-data="{ openPayload: false }" class="border border-slate-200 rounded-xl overflow-hidden bg-slate-50/50">
                            <button 
                                type="button" 
                                @click="openPayload = !openPayload" 
                                class="w-full flex items-center justify-between p-3.5 text-xs font-bold text-slate-700 hover:bg-slate-100 transition cursor-pointer"
                            >
                                <span class="flex items-center gap-2">
                                    <i class="fa fa-code text-slate-500"></i>
                                    <span>Raw Upstream Provider Webhook & Logs (JSON)</span>
                                </span>
                                <i :class="openPayload ? 'fa-chevron-up' : 'fa-chevron-down'" class="fa text-xs text-slate-400"></i>
                            </button>
                            <div x-show="openPayload" x-transition class="p-3.5 border-t border-slate-200 bg-slate-900 text-slate-200 text-xs font-mono rounded-b-xl overflow-x-auto max-h-60" x-cloak>
                                <pre>{{ json_encode(['webhook' => $tx->raw_provider_webhook, 'response' => $tx->raw_provider_response], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</pre>
                            </div>
                        </div>
                    @endif

                </div>

                <!-- Modal Footer -->
                <div class="p-4 sm:p-5 border-t border-slate-200 bg-slate-50/80 flex items-center justify-between">
                    <div class="text-xs text-slate-500">
                        Record ID: <span class="font-mono font-bold text-slate-700">#{{ $tx->id }}</span>
                    </div>
                    <button 
                        type="button" 
                        wire:click="closeDetail" 
                        class="px-5 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-900 text-white font-semibold text-xs sm:text-sm transition cursor-pointer shadow-xs active:scale-95"
                    >
                        Close
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>