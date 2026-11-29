<div class="p-4 lg:p-8 max-w-7xl mx-auto space-y-6">
    <!-- Top Header & Filter Card -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-5 sm:p-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between pb-5 border-b border-slate-100">
            <div class="flex items-center gap-3.5">
                <div class="h-11 w-11 rounded-2xl bg-emerald-50 text-emerald-600 border border-emerald-200/60 flex items-center justify-center text-lg shrink-0">
                    <span class="fa fa-receipt"></span>
                </div>
                <div>
                    <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900">Gateway Transactions</h1>
                    <p class="text-xs sm:text-sm text-slate-500">Monitor and filter all incoming payment transactions for your merchant account</p>
                </div>
            </div>

            <div class="flex items-center gap-2">
                <button
                    type="button"
                    wire:click="clearFilters"
                    class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200/80 text-slate-700 text-xs font-bold transition cursor-pointer"
                >
                    <span class="fa fa-rotate-left"></span>
                    <span>Reset Filters</span>
                </button>
            </div>
        </div>

        <!-- Filters Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 mt-5">
            <div>
                <x-input-label value="Payment Status" class="text-xs font-bold text-slate-600 uppercase tracking-wider" />
                <select wire:model.live="status" class="w-full mt-1.5 rounded-xl border-slate-200 bg-slate-50/70 text-sm font-medium text-slate-800 focus:bg-white focus:border-emerald-500 focus:ring-emerald-500">
                    <option value="">All Statuses</option>
                    <option value="unpaid">Unpaid</option>
                    <option value="paying">Paying</option>
                    <option value="success">Success</option>
                    <option value="failed">Failed</option>
                    <option value="closed">Closed</option>
                </select>
            </div>

            <div>
                <x-input-label value="Channel / Method" class="text-xs font-bold text-slate-600 uppercase tracking-wider" />
                <select wire:model.live="method" class="w-full mt-1.5 rounded-xl border-slate-200 bg-slate-50/70 text-sm font-medium text-slate-800 focus:bg-white focus:border-emerald-500 focus:ring-emerald-500">
                    <option value="">All Methods</option>
                    <option value="card">Card</option>
                    <option value="transfer">Bank Transfer</option>
                    <option value="ussd">USSD</option>
                </select>
            </div>

            <div>
                <x-input-label value="Provider" class="text-xs font-bold text-slate-600 uppercase tracking-wider" />
                <select wire:model.live="provider" class="w-full mt-1.5 rounded-xl border-slate-200 bg-slate-50/70 text-sm font-medium text-slate-800 focus:bg-white focus:border-emerald-500 focus:ring-emerald-500">
                    <option value="">All Providers</option>
                    <option value="palmpay">PalmPay</option>
                </select>
            </div>

            <div>
                <x-input-label value="From Date" class="text-xs font-bold text-slate-600 uppercase tracking-wider" />
                <x-text-input wire:model.live="from_date" type="date" class="w-full mt-1.5 !rounded-xl !border-slate-200 !bg-slate-50/70 !text-sm !py-2" />
            </div>

            <div>
                <x-input-label value="To Date" class="text-xs font-bold text-slate-600 uppercase tracking-wider" />
                <x-text-input wire:model.live="to_date" type="date" class="w-full mt-1.5 !rounded-xl !border-slate-200 !bg-slate-50/70 !text-sm !py-2" />
            </div>
        </div>
    </div>

    <!-- Transactions Table Card -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-slate-600">
                <thead class="text-[11px] font-extrabold uppercase tracking-wider bg-slate-50/80 text-slate-400 border-b border-slate-100">
                    <tr>
                        <th class="px-6 py-4">Reference</th>
                        <th class="px-5 py-4">Amount</th>
                        <th class="px-5 py-4">Method</th>
                        <th class="px-5 py-4">Status</th>
                        <th class="px-5 py-4">Provider</th>
                        <th class="px-5 py-4">Customer</th>
                        <th class="px-6 py-4 text-right">Date & Time</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($transactions as $tx)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="px-6 py-4 font-bold text-slate-900 font-mono text-xs sm:text-sm whitespace-nowrap">
                                {{ $tx->reference }}
                            </td>
                            <td class="px-5 py-4 font-extrabold text-slate-900 whitespace-nowrap">
                                <x-naira-symbol class="inline-block h-3.5 w-3.5 -mt-0.5 text-slate-500" />{{ formatNumber($tx->amount / 100) }}
                            </td>
                            <td class="px-5 py-4">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-lg text-xs font-bold bg-slate-100 text-slate-700">
                                    {{ strtoupper($tx->method ?: 'N/A') }}
                                </span>
                            </td>
                            <td class="px-5 py-4">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-extrabold
                                    @if($tx->status === 'success') bg-emerald-50 text-emerald-700 border border-emerald-200
                                    @elseif($tx->status === 'failed') bg-rose-50 text-rose-700 border border-rose-200
                                    @elseif(in_array($tx->status, ['unpaid','paying'])) bg-amber-50 text-amber-700 border border-amber-200
                                    @else bg-slate-100 text-slate-700 @endif
                                ">
                                    <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
                                    {{ strtoupper($tx->status) }}
                                </span>
                            </td>
                            <td class="px-5 py-4">
                                <span class="text-xs font-bold text-slate-700 uppercase">
                                    {{ (string) $tx->provider ?: 'Gateway' }}
                                </span>
                            </td>
                            <td class="px-5 py-4">
                                <div class="font-semibold text-slate-900 text-xs sm:text-sm">{{ $tx->customer_email ?: '—' }}</div>
                                @if($tx->customer_phone)
                                    <div class="text-xs text-slate-400 font-mono mt-0.5">{{ $tx->customer_phone }}</div>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right text-xs text-slate-500 whitespace-nowrap">
                                {{ $tx->created_at->format('d M Y, H:i') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-16 text-center">
                                <div class="h-14 w-14 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3 text-xl">
                                    <span class="fa fa-receipt"></span>
                                </div>
                                <p class="font-bold text-slate-700 text-sm">No matching transactions found</p>
                                <p class="text-xs text-slate-400 mt-1">Try adjusting your filters or date range.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($transactions->hasPages())
            <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/50">
                {{ $transactions->links() }}
            </div>
        @endif
    </div>

    <x-slot:headerTitle>
        Transactions
    </x-slot:headerTitle>
</div>
