<div class="p-4 lg:p-8 max-w-5xl mx-auto space-y-6">
    <!-- Top Header & Filter Controls -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="flex items-center gap-3.5">
            <div class="h-11 w-11 rounded-2xl bg-emerald-50 text-emerald-600 border border-emerald-200/60 flex items-center justify-center text-lg shrink-0">
                <span class="fa fa-clock-rotate-left"></span>
            </div>
            <div>
                <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900">Wallet Transaction History</h2>
                <p class="text-xs sm:text-sm text-slate-500">Complete credit and debit statement for your wallet balance</p>
            </div>
        </div>

        <div class="flex items-center gap-2.5">
            {{-- Filter Modal Trigger --}}
            <div x-data="{ showFilterBySourceModal: @entangle('showFilterBySourceModal') }">
                <button
                    type="button"
                    @click="showFilterBySourceModal = true"
                    class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-extrabold transition cursor-pointer shadow-sm"
                >
                    <span class="fa fa-filter text-emerald-600"></span>
                    <span>Filter Category</span>
                </button>

                <div x-show="showFilterBySourceModal" x-cloak x-transition class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-[999999] flex items-end lg:items-center lg:p-4 lg:justify-center">
                    <div class="bg-white rounded-t-3xl p-5 w-full lg:max-w-lg md:p-6 lg:rounded-3xl shadow-2xl" @click.outside="showFilterBySourceModal = false">
                        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                            <h3 class="font-extrabold text-base text-slate-900">Filter By Category</h3>
                            <button type="button" @click="showFilterBySourceModal = false" class="w-8 h-8 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 flex items-center justify-center">
                                <span class="fa fa-xmark"></span>
                            </button>
                        </div>
                        <div class="flex gap-2.5 flex-wrap my-5">
                            @php
                                $categoryLabels = [
                                    'virtual_account' => 'Virtual Account',
                                    'checkout' => 'Checkout',
                                    'card_payment' => 'Card Payment',
                                    'bank_transfer' => 'Bank Transfer / Payout',
                                    'gateway_charge' => 'Gateway Charges',
                                    'wallet_funded' => 'Wallet Funded',
                                ];
                            @endphp
                            <button
                                type="button"
                                class="px-3.5 py-2 rounded-xl text-xs font-extrabold transition cursor-pointer {{ $source == '' ? 'bg-emerald-600 text-white shadow-sm' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}"
                                wire:click="filterBySource('')"
                            >
                                All Categories
                            </button>
                            @foreach ($sources as $sourceItem)
                                <button
                                    type="button"
                                    class="px-3.5 py-2 rounded-xl text-xs font-extrabold transition cursor-pointer {{ $source == $sourceItem ? 'bg-emerald-600 text-white shadow-sm' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}"
                                    wire:click="filterBySource('{{ $sourceItem }}')"
                                >
                                    {{ $categoryLabels[$sourceItem] ?? ucfirst(str_replace('_', ' ', $sourceItem)) }}
                                </button>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            {{-- Sort Modal Trigger --}}
            <div x-data="{ showSortModal: @entangle('showSortModal') }">
                <button
                    type="button"
                    @click="showSortModal = true"
                    class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-extrabold transition cursor-pointer shadow-sm"
                >
                    <span class="fa fa-sort text-emerald-600"></span>
                    <span>Sort Order</span>
                </button>

                <div x-show="showSortModal" x-cloak x-transition class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-[999999] flex items-end lg:items-center lg:p-4 lg:justify-center">
                    <div class="bg-white rounded-t-3xl p-5 w-full lg:max-w-md md:p-6 lg:rounded-3xl shadow-2xl" @click.outside="showSortModal = false">
                        <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
                            <h3 class="font-extrabold text-base text-slate-900">Sort Transactions</h3>
                            <button type="button" @click="showSortModal = false" class="w-8 h-8 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 flex items-center justify-center">
                                <span class="fa fa-xmark"></span>
                            </button>
                        </div>

                        <div class="space-y-5">
                            <div>
                                <h4 class="text-xs font-extrabold uppercase tracking-wider text-slate-400">Sort By Date</h4>
                                <div class="grid grid-cols-2 gap-3 mt-2">
                                    <button type="button" class="px-4 py-3 rounded-xl text-xs font-extrabold transition cursor-pointer {{ $order == 'asc' ? 'bg-emerald-600 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}" wire:click="sortByDate('asc')">
                                        <span class="fa fa-arrow-up mr-1.5"></span> Oldest First
                                    </button>
                                    <button type="button" class="px-4 py-3 rounded-xl text-xs font-extrabold transition cursor-pointer {{ $order == 'desc' ? 'bg-emerald-600 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}" wire:click="sortByDate('desc')">
                                        <span class="fa fa-arrow-down mr-1.5"></span> Newest First
                                    </button>
                                </div>
                            </div>

                            <div>
                                <h4 class="text-xs font-extrabold uppercase tracking-wider text-slate-400">Sort By Amount</h4>
                                <div class="grid grid-cols-2 gap-3 mt-2">
                                    <button type="button" class="px-4 py-3 rounded-xl text-xs font-extrabold transition cursor-pointer {{ $amount == 'asc' ? 'bg-emerald-600 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}" wire:click="sortByAmount('asc')">
                                        <span class="fa fa-arrow-up mr-1.5"></span> Lowest First
                                    </button>
                                    <button type="button" class="px-4 py-3 rounded-xl text-xs font-extrabold transition cursor-pointer {{ $amount == 'desc' ? 'bg-emerald-600 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}" wire:click="sortByAmount('desc')">
                                        <span class="fa fa-arrow-down mr-1.5"></span> Highest First
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Transactions List -->
    <div class="space-y-3">
        @forelse ($transactions as $transaction)
            <x-user-transaction-item :transaction="$transaction" />
        @empty
            <div class="bg-white rounded-3xl border border-slate-200/80 p-14 text-center shadow-sm">
                <div class="h-14 w-14 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3 text-xl">
                    <span class="fa fa-clock-rotate-left"></span>
                </div>
                <p class="font-bold text-slate-700 text-sm">You have no wallet transactions yet</p>
                <p class="text-xs text-slate-400 mt-1">Credits and withdrawals will be recorded here automatically.</p>
            </div>
        @endforelse
    </div>

    @if ($transactions->hasMorePages())
        <div class="pt-4 flex justify-center">
            <x-primary-button wire:click="loadMore" class="!rounded-2xl !px-8 !py-3.5 font-extrabold text-sm">
                Load More Transactions
            </x-primary-button>
        </div>
    @endif

    <x-slot:headerTitle>
        Wallet Ledger
    </x-slot:headerTitle>
</div>
