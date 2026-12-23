<div class="p-2 sm:p-4 lg:p-6 bg-slate-50/70 min-h-screen space-y-6 sm:space-y-8 w-full max-w-full overflow-hidden">

    {{-- Header Banner --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-gradient-to-r from-slate-900 via-slate-800 to-slate-900 text-white p-4 sm:p-6 rounded-2xl sm:rounded-3xl shadow-xl relative overflow-hidden" style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #0f172a 100%); color: #ffffff;">
        <div class="absolute right-0 top-0 translate-x-12 -translate-y-12 w-64 h-64 bg-emerald-500/10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="space-y-1 relative z-10 min-w-0">
            <div class="flex items-center gap-2 text-emerald-400 text-xs font-bold uppercase tracking-wider">
                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span> System Overview
            </div>
            <h1 class="text-xl sm:text-2xl md:text-3xl font-black tracking-tight text-white" style="color: #ffffff;">
                Admin Control Dashboard
            </h1>
            <p class="text-slate-300 text-xs sm:text-sm" style="color: #cbd5e1;">Real-time metrics, analytics, and platform status.</p>
        </div>
        <div class="flex items-center gap-3 relative z-10 shrink-0">
            <span class="text-xs bg-slate-800/90 text-slate-300 px-3 py-1.5 sm:px-3.5 sm:py-2 rounded-2xl border border-slate-700/80 font-mono shadow-inner" style="background-color: rgba(30, 41, 59, 0.9); color: #cbd5e1; border: 1px solid #334155;">
                <i class="fa fa-clock mr-1.5 text-emerald-400"></i> {{ now()->format('M d, Y • H:i') }}
            </span>
        </div>
    </div>

    @can('view_dashboard')

    {{-- USER STATS SECTION --}}
    <section class="space-y-4 w-full min-w-0">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3 min-w-0">
                <div class="w-9 h-9 rounded-xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-600 flex items-center justify-center font-bold text-sm shadow-sm shrink-0">
                    <i class="fa fa-users"></i>
                </div>
                <div class="min-w-0">
                    <h2 class="font-black text-base sm:text-lg text-slate-900 tracking-tight">User Analytics</h2>
                    <p class="text-xs text-slate-500 truncate">Registered users, verification status & web usage</p>
                </div>
            </div>
        </div>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-3 sm:gap-4 w-full min-w-0">
            <x-stats-card title="Total Users" :value="$totalUsers" icon="fa-users" color="indigo" />
            <x-stats-card title="Total Wallet Balance" :value="$totalWalletBalance" if_currency="{{true}}" icon="fa-wallet" color="emerald" />
            <x-stats-card title="KYC Verified Users" :value="$kycVerifiedUsers" icon="fa-check-circle" color="teal" />
            <x-stats-card title="OTP Verified Users" :value="$OtpVerifiedUsers" icon="fa-mobile-alt" color="blue" />
            <x-stats-card title="Users This Month" :value="$usersThisMonth" icon="fa-calendar-alt" color="purple" />
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 w-full min-w-0">
            <x-stats-card title="Users This Week" :value="$usersThisWeek" icon="fa-calendar-week" color="gray" />
            <x-stats-card title="Website Users" :value="$usersOnWeb" icon="fa-globe" color="amber" />
        </div>
    </section>

    {{-- TRANSACTION & PROFIT SECTION --}}
    <section class="space-y-6 pt-2 w-full min-w-0">
        <div class="flex items-center gap-3 min-w-0">
            <div class="w-9 h-9 rounded-xl bg-blue-500/10 border border-blue-500/20 text-blue-600 flex items-center justify-center font-bold text-sm shadow-sm shrink-0">
                <i class="fa fa-chart-line"></i>
            </div>
            <div class="min-w-0">
                <h2 class="font-black text-base sm:text-lg text-slate-900 tracking-tight">Transaction & Revenue Overview</h2>
                <p class="text-xs text-slate-500 truncate">Volume, overall processing, and fee revenues</p>
            </div>
        </div>

        {{-- Transaction Key Metrics --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 sm:gap-4 w-full min-w-0">
            <x-stats-card title="Total Transactions" :value="$totalTransactions" icon="fa-list-alt" color="purple" />
            <x-stats-card title="Total Volume" :value="$totalTransactionsVolume" if_currency="{{true}}" icon="fa-dollar-sign" color="emerald" />
            <x-stats-card title="Active Transacting Users" :value="$totalUsersThatMadeTransaction" icon="fa-user-check" color="blue" />
            <x-stats-card title="All-Time Fees (Success)" :value="$all_time_fees" if_currency="{{true}}" icon="fa-money-bill-wave" color="emerald" />
            <x-stats-card title="All-Time Failed Fees" :value="$all_time_failed_fees" if_currency="{{true}}" icon="fa-times-circle" color="rose" />
        </div>

        {{-- CASH FLOW, PALMPAY SETTLEMENTS & PROFIT OVERVIEW --}}
        <div class="bg-gradient-to-r from-slate-900 via-slate-800 to-slate-900 rounded-2xl sm:rounded-3xl p-5 sm:p-6 text-white shadow-xl relative overflow-hidden" style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #0f172a 100%); color: #ffffff;">
            <div class="absolute right-0 top-0 translate-x-12 -translate-y-12 w-80 h-80 bg-emerald-500/10 rounded-full blur-3xl pointer-events-none"></div>
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 border-b border-slate-700/80 pb-5">
                <div class="space-y-1">
                    <div class="flex items-center gap-2 text-emerald-400 text-xs font-bold uppercase tracking-wider">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                        <span>Reconciliation & Settlement Status</span>
                    </div>
                    <h3 class="text-xl sm:text-2xl font-black text-white">
                        Cash Flow & PalmPay Settlement Engine
                    </h3>
                    <p class="text-xs sm:text-sm text-slate-300">
                        Live breakdown of Money In (Deposits), Money Out (Withdrawals), PalmPay 24-hr pending settlements, and merchant wallet liabilities.
                    </p>
                </div>
                <div>
                    <a href="{{ route('admin.cash-flow') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-black text-xs transition shadow-lg hover:shadow-emerald-500/20">
                        <i class="fa fa-scale-balanced"></i>
                        <span>Open Full Reconciliation Page</span>
                        <i class="fa fa-arrow-right text-[10px]"></i>
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mt-5">
                {{-- Total Amount on PalmPay (Settled + Non-Settled) --}}
                @if(!empty($palmpayBalance))
                    <div class="sm:col-span-2 lg:col-span-4 bg-black/30 rounded-2xl p-4 border border-emerald-500/35 shadow-inner">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-3 border-b border-slate-700/70">
                            <div class="flex items-center gap-2 flex-wrap">
                                <span class="text-xs font-black uppercase tracking-wider text-emerald-300">
                                    <i class="fa fa-building-columns mr-1"></i> Total Amount on PalmPay (Settled + Non-Settled)
                                </span>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold border {{ ($palmpayBalance['source'] ?? '') === 'palmpay_api' ? 'bg-emerald-500/20 text-emerald-300 border-emerald-500/30' : 'bg-amber-500/20 text-amber-300 border-amber-500/30' }}">
                                    {{ ($palmpayBalance['source'] ?? '') === 'palmpay_api' ? 'Live PalmPay API' : 'Saved / Pending Estimate' }}
                                </span>
                            </div>
                            <div class="flex items-center gap-2">
                                @if(!empty($palmpayBalance['synced_at']))
                                    <span class="text-[11px] text-slate-400">Synced: {{ $palmpayBalance['synced_at'] }}</span>
                                @endif
                                <button type="button" wire:click="refreshPalmpayBalance" class="px-2.5 py-1 rounded-lg bg-white/10 hover:bg-white/20 text-white font-bold text-[11px] transition cursor-pointer">
                                    <i class="fa fa-rotate-right mr-1" wire:loading.class="fa-spin" wire:target="refreshPalmpayBalance"></i> Sync Live
                                </button>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 mt-3">
                            <div class="rounded-xl bg-slate-900/80 border border-slate-700 p-3.5">
                                <div class="text-[11px] font-bold uppercase text-slate-400">Total PalmPay Balance</div>
                                <div class="text-2xl font-black text-white mt-0.5">₦{{ number_format($palmpayBalance['total_balance'] ?? 0, 2) }}</div>
                                <div class="text-[10px] text-slate-400 mt-1">Combined Settled + Non-Settled</div>
                            </div>
                            <div class="rounded-xl bg-emerald-500/10 border border-emerald-500/30 p-3.5">
                                <div class="text-[11px] font-bold uppercase text-emerald-300">Settled Balance (Available)</div>
                                <div class="text-2xl font-black text-emerald-400 mt-0.5">₦{{ number_format($palmpayBalance['settled_balance'] ?? 0, 2) }}</div>
                                <div class="text-[10px] text-emerald-200/80 mt-1">Ready for payout on PalmPay</div>
                            </div>
                            <div class="rounded-xl bg-amber-500/10 border border-amber-500/30 p-3.5">
                                <div class="text-[11px] font-bold uppercase text-amber-300">Non-Settled Balance</div>
                                <div class="text-2xl font-black text-amber-400 mt-0.5">₦{{ number_format($palmpayBalance['unsettled_balance'] ?? 0, 2) }}</div>
                                <div class="text-[10px] text-amber-200/80 mt-1">Pending PalmPay settlement cycle</div>
                            </div>
                        </div>
                    </div>
                @endif

                {{-- Inflow --}}
                <div class="bg-slate-800/80 rounded-2xl p-4 border border-slate-700/60 shadow-inner">
                    <div class="flex items-center justify-between text-xs text-slate-400 mb-1">
                        <span class="font-bold uppercase tracking-wider text-emerald-400">Money In ({{ $filteredMonthLabel }})</span>
                        <i class="fa fa-arrow-down-left text-emerald-400"></i>
                    </div>
                    <div class="text-xl sm:text-2xl font-black text-white">
                        ₦{{ number_format($filteredMonthMoneyInVolume, 2) }}
                    </div>
                    <div class="mt-2 text-[11px] text-slate-400">
                        <span class="font-bold text-emerald-400">{{ number_format($filteredMonthMoneyInCount) }}</span> customer collections
                    </div>
                </div>

                {{-- Outflow --}}
                <div class="bg-slate-800/80 rounded-2xl p-4 border border-slate-700/60 shadow-inner">
                    <div class="flex items-center justify-between text-xs text-slate-400 mb-1">
                        <span class="font-bold uppercase tracking-wider text-rose-400">Money Out ({{ $filteredMonthLabel }})</span>
                        <i class="fa fa-arrow-up-right text-rose-400"></i>
                    </div>
                    <div class="text-xl sm:text-2xl font-black text-white">
                        ₦{{ number_format($filteredMonthMoneyOutVolume, 2) }}
                    </div>
                    <div class="mt-2 text-[11px] text-slate-400">
                        <span class="font-bold text-rose-400">{{ number_format($filteredMonthMoneyOutCount) }}</span> payouts & withdrawals
                    </div>
                </div>

                {{-- PalmPay Pending Settlement --}}
                <div class="bg-slate-800/80 rounded-2xl p-4 border border-amber-500/40 shadow-inner relative overflow-hidden">
                    <div class="flex items-center justify-between text-xs text-slate-400 mb-1">
                        <span class="font-bold uppercase tracking-wider text-amber-400">PalmPay Pending</span>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30">
                            {{ number_format($palmpayPendingSettlementCount) }} Locked
                        </span>
                    </div>
                    <div class="text-xl sm:text-2xl font-black text-amber-400">
                        ₦{{ number_format($palmpayPendingSettlementAmount, 2) }}
                    </div>
                    <div class="mt-2 text-[11px] text-slate-400">
                        <span>24hr auto-release into withdrawable</span>
                    </div>
                </div>

                {{-- Wallet Liabilities --}}
                <div class="bg-slate-800/80 rounded-2xl p-4 border border-slate-700/60 shadow-inner">
                    <div class="flex items-center justify-between text-xs text-slate-400 mb-1">
                        <span class="font-bold uppercase tracking-wider text-indigo-400">Withdrawable Balance</span>
                        <i class="fa fa-wallet text-indigo-400"></i>
                    </div>
                    <div class="text-xl sm:text-2xl font-black text-white">
                        ₦{{ number_format($totalWithdrawableBalance, 2) }}
                    </div>
                    <div class="mt-2 text-[11px] text-slate-400 flex items-center justify-between">
                        <span>Total Liability: <strong>₦{{ number_format($totalWalletBalance, 2) }}</strong></span>
                    </div>
                </div>
            </div>

            {{-- OVER-WITHDRAWN & EXCESS WALLET BALANCE LIVE MONITOR ON DASHBOARD --}}
            @if(!empty($leakageAuditSummary))
                <div class="mt-5 pt-5 border-t border-slate-700/80 space-y-4">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <div class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full {{ ($leakageAuditSummary['flagged_merchants_count'] ?? 0) > 0 ? 'bg-rose-500 animate-ping' : 'bg-emerald-400' }}"></span>
                            <h4 class="text-sm sm:text-base font-black text-white">
                                Over-Withdrawn & Excess Wallet Balance Audit
                            </h4>
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-black {{ ($leakageAuditSummary['flagged_merchants_count'] ?? 0) > 0 ? 'bg-rose-500/20 text-rose-300 border border-rose-500/40' : 'bg-emerald-500/20 text-emerald-300' }}">
                                {{ $leakageAuditSummary['flagged_merchants_count'] ?? 0 }} Flagged of {{ $leakageAuditSummary['total_audited'] ?? 0 }} Audited
                            </span>
                        </div>
                        <a href="{{ route('admin.cash-flow', ['tab' => 'leakage_audit', 'filter' => 'flagged']) }}" class="text-xs font-bold text-rose-300 hover:text-white flex items-center gap-1.5">
                            <span>View All Over-Withdrawn & Excess Balance Users</span>
                            <i class="fa fa-arrow-right text-[10px]"></i>
                        </a>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <a href="{{ route('admin.cash-flow', ['tab' => 'leakage_audit', 'filter' => 'over_withdrawn']) }}" class="bg-slate-800/90 hover:bg-slate-800 rounded-xl p-3.5 border border-rose-500/40 transition flex items-center justify-between">
                            <div>
                                <div class="text-[11px] font-bold uppercase text-rose-400">Over-Withdrawn Users ({{ $leakageAuditSummary['over_withdrawn_count'] ?? 0 }})</div>
                                <div class="text-lg font-black text-white mt-0.5">-₦{{ number_format($leakageAuditSummary['over_withdrawn_total'] ?? 0, 2) }}</div>
                            </div>
                            <i class="fa fa-triangle-exclamation text-rose-400 text-lg"></i>
                        </a>
                        <a href="{{ route('admin.cash-flow', ['tab' => 'leakage_audit', 'filter' => 'excess_balance']) }}" class="bg-slate-800/90 hover:bg-slate-800 rounded-xl p-3.5 border border-amber-500/40 transition flex items-center justify-between">
                            <div>
                                <div class="text-[11px] font-bold uppercase text-amber-400">Excess Wallet Balance ({{ $leakageAuditSummary['excess_balance_count'] ?? 0 }})</div>
                                <div class="text-lg font-black text-white mt-0.5">+₦{{ number_format($leakageAuditSummary['excess_balance_total'] ?? 0, 2) }}</div>
                            </div>
                            <i class="fa fa-coins text-amber-400 text-lg"></i>
                        </a>
                        <a href="{{ route('admin.cash-flow', ['tab' => 'leakage_audit', 'filter' => 'flagged']) }}" class="bg-slate-800/90 hover:bg-slate-800 rounded-xl p-3.5 border border-purple-500/40 transition flex items-center justify-between">
                            <div>
                                <div class="text-[11px] font-bold uppercase text-purple-300">Total Positive Leakage</div>
                                <div class="text-lg font-black text-white mt-0.5">+₦{{ number_format($leakageAuditSummary['total_positive_leakage'] ?? 0, 2) }}</div>
                            </div>
                            <i class="fa fa-shield-halved text-purple-300 text-lg"></i>
                        </a>
                    </div>

                    @if(!empty($flaggedMerchantsPreview) && count($flaggedMerchantsPreview) > 0)
                        <div class="overflow-x-auto rounded-xl border border-slate-700/80 bg-slate-900/60">
                            <table class="min-w-[760px] w-full text-left border-collapse text-xs">
                                <thead>
                                    <tr class="bg-slate-800/90 text-slate-300 font-bold uppercase text-[10px] tracking-wider border-b border-slate-700">
                                        <th class="py-2.5 px-3.5">Merchant</th>
                                        <th class="py-2.5 px-3.5 text-emerald-400">Net Paid Inflow</th>
                                        <th class="py-2.5 px-3.5 text-rose-400">Total Withdrawn</th>
                                        <th class="py-2.5 px-3.5">Expected Balance</th>
                                        <th class="py-2.5 px-3.5">Actual Wallet</th>
                                        <th class="py-2.5 px-3.5">Variance / Leakage</th>
                                        <th class="py-2.5 px-3.5">Status</th>
                                        <th class="py-2.5 px-3.5 text-right">Inspect</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-800 text-slate-200">
                                    @foreach($flaggedMerchantsPreview as $fm)
                                        <tr class="hover:bg-slate-800/60 transition">
                                            <td class="py-2.5 px-3.5">
                                                <div class="font-bold text-white">{{ $fm['name'] }} @if($fm['business_name']) <span class="text-emerald-400">({{ $fm['business_name'] }})</span> @endif</div>
                                                <div class="text-[11px] font-mono text-slate-400">{{ $fm['email'] }}</div>
                                            </td>
                                            <td class="py-2.5 px-3.5 font-bold text-emerald-400">₦{{ number_format($fm['total_net_inflow'], 2) }}</td>
                                            <td class="py-2.5 px-3.5 font-bold text-rose-400">₦{{ number_format($fm['total_deducted_outflow'], 2) }}</td>
                                            <td class="py-2.5 px-3.5 font-bold {{ $fm['expected_balance'] < 0 ? 'text-rose-400' : 'text-slate-200' }}">
                                                {{ $fm['expected_balance'] < 0 ? '-₦' . number_format(abs($fm['expected_balance']), 2) : '₦' . number_format($fm['expected_balance'], 2) }}
                                            </td>
                                            <td class="py-2.5 px-3.5 font-bold text-white">₦{{ number_format($fm['actual_balance'], 2) }}</td>
                                            <td class="py-2.5 px-3.5 font-black {{ $fm['variance'] > 0 ? 'text-rose-400' : 'text-amber-400' }}">
                                                {{ $fm['variance'] > 0 ? '+₦' . number_format($fm['variance'], 2) : '-₦' . number_format(abs($fm['variance']), 2) }}
                                            </td>
                                            <td class="py-2.5 px-3.5">
                                                @if($fm['is_over_withdrawn'])
                                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-black uppercase bg-rose-500/20 text-rose-300 border border-rose-500/40">
                                                        Over-Withdrawn
                                                    </span>
                                                @elseif($fm['is_excess_balance'])
                                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-black uppercase bg-amber-500/20 text-amber-300 border border-amber-500/40">
                                                        Excess Balance
                                                    </span>
                                                @else
                                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase bg-purple-500/20 text-purple-300">
                                                        {{ $fm['status_label'] }}
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="py-2.5 px-3.5 text-right">
                                                <a href="{{ route('admin.users.show', $fm['hash_id']) }}" class="text-emerald-400 hover:text-emerald-300 font-bold text-xs">
                                                    Inspect →
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            @endif
        </div>

        {{-- MONTHLY FEE CHARGE & PROFIT FILTER SECTION --}}
        <div class="bg-white rounded-2xl sm:rounded-3xl p-4 sm:p-6 border border-slate-200/80 shadow-sm space-y-6 w-full max-w-full overflow-hidden">
            {{-- Filter Header & Controls --}}
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 pb-4 border-b border-slate-100">
                <div class="flex items-start sm:items-center gap-3 min-w-0">
                    <div class="w-10 h-10 rounded-2xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-600 flex items-center justify-center font-bold text-base shadow-sm shrink-0">
                        <i class="fa fa-filter"></i>
                    </div>
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <h3 class="font-black text-base sm:text-lg text-slate-900 tracking-tight">Monthly Fee & Profit Analytics</h3>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-800 shrink-0">
                                {{ $filteredMonthLabel }}
                            </span>
                        </div>
                        <p class="text-xs text-slate-500">Filter and analyze system fee earnings, gateway profits, and uncollected failed charges by month</p>
                    </div>
                </div>

                {{-- Interactive Filter Toolbar --}}
                <div class="flex flex-col sm:flex-row sm:flex-wrap items-stretch sm:items-center gap-2.5 w-full lg:w-auto">
                    {{-- Quick Buttons --}}
                    <div class="inline-flex rounded-xl bg-slate-100 p-1 border border-slate-200 w-full sm:w-auto">
                        <button type="button" wire:click="setQuickMonth('this_month')" class="flex-1 sm:flex-initial px-3 py-1.5 sm:py-1 text-xs font-bold rounded-lg transition-all text-center {{ $filterMonth === now()->format('Y-m') ? 'bg-white text-emerald-700 shadow-sm' : 'text-slate-600 hover:text-slate-900' }}">
                            This Month
                        </button>
                        <button type="button" wire:click="setQuickMonth('last_month')" class="flex-1 sm:flex-initial px-3 py-1.5 sm:py-1 text-xs font-bold rounded-lg transition-all text-center {{ $filterMonth === now()->subMonth()->format('Y-m') ? 'bg-white text-emerald-700 shadow-sm' : 'text-slate-600 hover:text-slate-900' }}">
                            Last Month
                        </button>
                    </div>

                    {{-- Month Dropdown Selector & Month Picker --}}
                    <div class="flex items-center gap-2 w-full sm:w-auto">
                        <div class="relative flex-1 sm:flex-initial">
                            <select wire:model.live="filterMonth" class="w-full sm:w-auto pl-3 pr-8 py-2 bg-slate-50 hover:bg-slate-100 border border-slate-200 rounded-xl text-xs font-bold text-slate-800 focus:ring-2 focus:ring-emerald-500 focus:bg-white transition-all cursor-pointer">
                                @foreach($availableMonths as $ym => $label)
                                    <option value="{{ $ym }}">{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>

                        {{-- HTML5 Month Picker for arbitrary month --}}
                        <input type="month" wire:model.live="filterMonth" class="flex-1 sm:flex-initial px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-800 focus:ring-2 focus:ring-emerald-500 focus:bg-white transition-all cursor-pointer" />
                    </div>

                    {{-- Live Loading Spinner --}}
                    <div wire:loading wire:target="filterMonth,selectMonth,setQuickMonth" class="flex items-center justify-center gap-1.5 text-xs font-bold text-emerald-600 animate-pulse bg-emerald-50 px-2.5 py-1.5 rounded-xl border border-emerald-200 w-full sm:w-auto">
                        <i class="fa fa-spinner fa-spin"></i>
                        <span>Loading...</span>
                    </div>
                </div>
            </div>

            {{-- Filtered Results Spotlight Cards --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 w-full min-w-0">
                {{-- Total Net Realized Profit for Month --}}
                <div class="bg-gradient-to-br from-emerald-500 to-teal-700 rounded-2xl p-5 text-white shadow-sm flex flex-col justify-between relative overflow-hidden group">
                    <div class="absolute -right-4 -bottom-4 w-24 h-24 bg-white/10 rounded-full blur-xl group-hover:scale-125 transition-transform duration-500"></div>
                    <div>
                        <div class="flex items-center justify-between text-emerald-100 text-xs font-bold uppercase tracking-wider mb-2">
                            <span>Total Net Realized Profit</span>
                            <span class="w-7 h-7 rounded-lg bg-white/20 flex items-center justify-center text-white text-xs">
                                <i class="fa fa-coins"></i>
                            </span>
                        </div>
                        <div class="text-2xl sm:text-3xl font-black tracking-tight text-white mb-1">
                            ₦{{ number_format($filteredMonthTotalNetProfit, 2) }}
                        </div>
                        <div class="text-xs text-emerald-100 font-medium">
                            Combined profit for {{ $filteredMonthLabel }}
                        </div>
                    </div>
                    <div class="mt-4 pt-3 border-t border-white/20 flex flex-wrap items-center justify-between gap-1 text-[11px] text-emerald-100">
                        <span>Internal: ₦{{ number_format($filteredMonthSuccessfulFees, 2) }}</span>
                        <span>Gateway: ₦{{ number_format($filteredMonthGatewayFees, 2) }}</span>
                    </div>
                </div>

                {{-- Internal Successful Fee Charges --}}
                <div class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200 shadow-sm flex flex-col justify-between hover:shadow-md transition-shadow">
                    <div class="flex items-start justify-between gap-2">
                        <div class="min-w-0">
                            <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Internal Fees Profit</span>
                            <h4 class="text-xl sm:text-2xl font-black text-slate-900 mt-1 truncate">
                                ₦{{ number_format($filteredMonthSuccessfulFees, 2) }}
                            </h4>
                        </div>
                        <div class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 border border-emerald-100 flex items-center justify-center text-sm shrink-0">
                            <i class="fa fa-check-circle"></i>
                        </div>
                    </div>
                    <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                        <span>Status: <strong class="text-emerald-600">Collected</strong></span>
                        <span class="text-[11px] text-slate-400">Transfers & Deposits</span>
                    </div>
                </div>

                {{-- Gateway Successful Profit --}}
                <div class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200 shadow-sm flex flex-col justify-between hover:shadow-md transition-shadow">
                    <div class="flex items-start justify-between gap-2">
                        <div class="min-w-0">
                            <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Gateway Profit</span>
                            <h4 class="text-xl sm:text-2xl font-black text-slate-900 mt-1 truncate">
                                ₦{{ number_format($filteredMonthGatewayFees, 2) }}
                            </h4>
                        </div>
                        <div class="w-9 h-9 rounded-xl bg-indigo-50 text-indigo-600 border border-indigo-100 flex items-center justify-center text-sm shrink-0">
                            <i class="fa fa-credit-card"></i>
                        </div>
                    </div>
                    <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                        <span>Status: <strong class="text-indigo-600">Processed</strong></span>
                        <span class="text-[11px] text-slate-400">Cards & Virtual Acct</span>
                    </div>
                </div>

                {{-- Uncollected / Failed Fee Charges --}}
                <div class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200 shadow-sm flex flex-col justify-between hover:shadow-md transition-shadow">
                    <div class="flex items-start justify-between gap-2">
                        <div class="min-w-0">
                            <span class="text-xs font-bold uppercase tracking-wider text-rose-500">Failed / Uncollected Fees</span>
                            <h4 class="text-xl sm:text-2xl font-black text-rose-600 mt-1 truncate">
                                ₦{{ number_format($filteredMonthFailedFees + $filteredMonthFailedGatewayFees, 2) }}
                            </h4>
                        </div>
                        <div class="w-9 h-9 rounded-xl bg-rose-50 text-rose-600 border border-rose-100 flex items-center justify-center text-sm shrink-0">
                            <i class="fa fa-times-circle"></i>
                        </div>
                    </div>
                    <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                        <span>Status: <strong class="text-rose-600">Not Realized</strong></span>
                        <span class="text-[11px] text-slate-400">Failed Transactions</span>
                    </div>
                </div>
            </div>

            {{-- Monthly Historical Performance Table --}}
            @if(!empty($monthlyHistoricalSummary))
                <div class="pt-2 w-full max-w-full overflow-hidden">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1 mb-3">
                        <h4 class="text-xs font-black uppercase tracking-wider text-slate-700 flex items-center gap-1.5">
                            <i class="fa fa-history text-slate-400"></i>
                            <span>Recent Months Fee Comparison</span>
                        </h4>
                        <span class="text-[11px] text-slate-400 flex items-center gap-1.5">
                            <i class="fa fa-arrows-left-right text-emerald-500 sm:hidden"></i>
                            <span class="sm:hidden font-medium text-emerald-600">Swipe table horizontally to see all columns</span>
                            <span class="hidden sm:inline">Click any month to inspect details</span>
                        </span>
                    </div>
                    <div class="overflow-x-auto rounded-2xl border border-slate-200 w-full max-w-full shadow-2xs">
                        <table class="min-w-[680px] w-full text-left border-collapse text-xs">
                            <thead>
                                <tr class="bg-slate-50 text-slate-600 font-bold uppercase border-b border-slate-200 tracking-wider text-[11px]">
                                    <th class="py-3 px-4">Month</th>
                                    <th class="py-3 px-4">Transactions</th>
                                    <th class="py-3 px-4 text-emerald-700">Money In</th>
                                    <th class="py-3 px-4 text-rose-700">Money Out</th>
                                    <th class="py-3 px-4">Total Volume</th>
                                    <th class="py-3 px-4 text-emerald-700">Internal Fees</th>
                                    <th class="py-3 px-4 text-indigo-700">Gateway Profit</th>
                                    <th class="py-3 px-4 font-black text-slate-900">Total Net Profit</th>
                                    <th class="py-3 px-4 text-rose-600">Failed Fees</th>
                                    <th class="py-3 px-4 text-right">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                                @foreach($monthlyHistoricalSummary as $row)
                                    <tr class="hover:bg-slate-50 transition-colors {{ $filterMonth === $row['ym'] ? 'bg-emerald-50/50 font-bold' : '' }}">
                                        <td class="py-3 px-4 whitespace-nowrap">
                                             <div class="flex items-center gap-2">
                                                <span>{{ $row['label'] }}</span>
                                                @if($filterMonth === $row['ym'])
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-500 text-white">Active</span>
                                                @endif
                                            </div>
                                        </td>
                                        <td class="py-3 px-4 whitespace-nowrap">{{ number_format($row['tx_count']) }}</td>
                                        <td class="py-3 px-4 whitespace-nowrap text-emerald-600 font-bold">₦{{ number_format($row['inflow'] ?? 0, 2) }}</td>
                                        <td class="py-3 px-4 whitespace-nowrap text-rose-600 font-bold">₦{{ number_format($row['outflow'] ?? 0, 2) }}</td>
                                        <td class="py-3 px-4 whitespace-nowrap">₦{{ number_format($row['volume'], 2) }}</td>
                                        <td class="py-3 px-4 whitespace-nowrap text-emerald-600 font-bold">₦{{ number_format($row['success_internal'], 2) }}</td>
                                        <td class="py-3 px-4 whitespace-nowrap text-indigo-600 font-bold">₦{{ number_format($row['success_gateway'], 2) }}</td>
                                        <td class="py-3 px-4 whitespace-nowrap font-black text-slate-900">₦{{ number_format($row['total_net_profit'], 2) }}</td>
                                        <td class="py-3 px-4 whitespace-nowrap text-rose-500">₦{{ number_format($row['failed_internal'] + $row['failed_gateway'], 2) }}</td>
                                        <td class="py-3 px-4 whitespace-nowrap text-right">
                                            <button type="button" wire:click="selectMonth('{{ $row['ym'] }}')" class="px-2.5 py-1 rounded-lg text-xs font-bold transition-all {{ $filterMonth === $row['ym'] ? 'bg-emerald-600 text-white shadow-sm' : 'bg-slate-100 hover:bg-slate-200 text-slate-700' }}">
                                                {{ $filterMonth === $row['ym'] ? 'Selected' : 'Filter' }}
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        </div>

        {{-- Profit & Daily Breakdown --}}
        <div class="space-y-4">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider">Internal Transaction Fees</h3>
                    <p class="text-xs text-slate-500">Collected fees from successful transactions vs uncollected failed charges</p>
                </div>
            </div>

            {{-- Successful Fees Section --}}
            <div class="bg-emerald-50/40 border border-emerald-200/60 rounded-2xl sm:rounded-3xl p-4 sm:p-5 space-y-3">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div class="flex items-center gap-2">
                        <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-emerald-500 text-white text-xs font-bold shadow-sm shrink-0">
                            <i class="fa fa-check text-[11px]"></i>
                        </span>
                        <h4 class="text-xs font-black uppercase tracking-wider text-emerald-900">Successful Fees (Realized Profit)</h4>
                    </div>
                    <span class="text-xs font-semibold text-emerald-700 bg-emerald-100/80 px-2.5 py-0.5 rounded-full shrink-0">Collected</span>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 w-full min-w-0">
                    <x-stats-card title="Today's Fees" :value="$todays_fees" if_currency="{{true}}" icon="fa-sun" color="emerald" />
                    <x-stats-card title="This Week's Fees" :value="$this_weeks_fees" if_currency="{{true}}" icon="fa-calendar-week" color="emerald" />
                    <x-stats-card title="This Month's Fees" :value="$this_months_fees" if_currency="{{true}}" icon="fa-calendar" color="emerald" />
                    <x-stats-card title="All-Time Fees" :value="$all_time_fees" if_currency="{{true}}" icon="fa-coins" color="emerald" />
                </div>
            </div>

            {{-- Failed Fees Section --}}
            <div class="bg-rose-50/40 border border-rose-200/60 rounded-2xl sm:rounded-3xl p-4 sm:p-5 space-y-3">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div class="flex items-center gap-2">
                        <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-rose-500 text-white text-xs font-bold shadow-sm shrink-0">
                            <i class="fa fa-times text-[11px]"></i>
                        </span>
                        <h4 class="text-xs font-black uppercase tracking-wider text-rose-900">Failed / Uncollected Fees (Failed Transactions)</h4>
                    </div>
                    <span class="text-xs font-semibold text-rose-700 bg-rose-100/80 px-2.5 py-0.5 rounded-full shrink-0">Not Realized</span>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 w-full min-w-0">
                    <x-stats-card title="Today's Failed Fees" :value="$todays_failed_fees" if_currency="{{true}}" icon="fa-sun" color="rose" />
                    <x-stats-card title="This Week's Failed Fees" :value="$this_weeks_failed_fees" if_currency="{{true}}" icon="fa-calendar-week" color="rose" />
                    <x-stats-card title="This Month's Failed Fees" :value="$this_months_failed_fees" if_currency="{{true}}" icon="fa-calendar" color="rose" />
                    <x-stats-card title="All-Time Failed Fees" :value="$all_time_failed_fees" if_currency="{{true}}" icon="fa-times-circle" color="rose" />
                </div>
            </div>
        </div>

        {{-- Gateway Profit Section --}}
        <div class="space-y-4 pt-2">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider">Payment Gateway Profit (Card / Virtual Account Charges)</h3>
                    <p class="text-xs text-slate-500">Gateway fees processed through PalmPay & Flutterwave</p>
                </div>
            </div>

            {{-- Successful Gateway Fees --}}
            <div class="bg-indigo-50/40 border border-indigo-200/60 rounded-2xl sm:rounded-3xl p-4 sm:p-5 space-y-3">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div class="flex items-center gap-2">
                        <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-indigo-600 text-white text-xs font-bold shadow-sm shrink-0">
                            <i class="fa fa-check text-[11px]"></i>
                        </span>
                        <h4 class="text-xs font-black uppercase tracking-wider text-indigo-900">Successful Gateway Profit</h4>
                    </div>
                    <span class="text-xs font-semibold text-indigo-700 bg-indigo-100/80 px-2.5 py-0.5 rounded-full shrink-0">Collected</span>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 w-full min-w-0">
                    <x-stats-card title="Today's Gateway Profit" :value="$todays_gateway_fees" if_currency="{{true}}" icon="fa-sun" color="indigo" />
                    <x-stats-card title="This Week's Gateway Profit" :value="$this_weeks_gateway_fees" if_currency="{{true}}" icon="fa-calendar-week" color="indigo" />
                    <x-stats-card title="This Month's Gateway Profit" :value="$this_months_gateway_fees" if_currency="{{true}}" icon="fa-calendar" color="indigo" />
                    <x-stats-card title="All-Time Gateway Profit" :value="$all_time_gateway_fees" if_currency="{{true}}" icon="fa-coins" color="indigo" />
                </div>
            </div>

            {{-- Failed Gateway Fees --}}
            <div class="bg-amber-50/40 border border-amber-200/60 rounded-2xl sm:rounded-3xl p-4 sm:p-5 space-y-3">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div class="flex items-center gap-2">
                        <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-amber-500 text-white text-xs font-bold shadow-sm shrink-0">
                            <i class="fa fa-exclamation-triangle text-[11px]"></i>
                        </span>
                        <h4 class="text-xs font-black uppercase tracking-wider text-amber-900">Failed / Uncollected Gateway Fees</h4>
                    </div>
                    <span class="text-xs font-semibold text-amber-700 bg-amber-100/80 px-2.5 py-0.5 rounded-full shrink-0">Not Realized</span>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 w-full min-w-0">
                    <x-stats-card title="Today's Failed Gateway Fees" :value="$todays_failed_gateway_fees" if_currency="{{true}}" icon="fa-sun" color="amber" />
                    <x-stats-card title="This Week's Failed Gateway Fees" :value="$this_weeks_failed_gateway_fees" if_currency="{{true}}" icon="fa-calendar-week" color="amber" />
                    <x-stats-card title="This Month's Failed Gateway Fees" :value="$this_months_failed_gateway_fees" if_currency="{{true}}" icon="fa-calendar" color="amber" />
                    <x-stats-card title="All-Time Failed Gateway Fees" :value="$all_time_failed_gateway_fees" if_currency="{{true}}" icon="fa-exclamation-circle" color="amber" />
                </div>
            </div>
        </div>

        {{-- Charts Panel --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 p-4 sm:p-6 bg-white rounded-2xl sm:rounded-3xl shadow-sm border border-slate-200/80 w-full min-w-0 max-w-full overflow-hidden">
            <x-display-chart :chartLabels="$transactionDates" :chartData="$dailyTransactions" title="Daily Transactions Count" />
            <x-display-chart :chartLabels="$transactionDates" :chartData="$dailyTransactionsVolume" title="Transaction Volume (Value)" />
        </div>
    </section>

    {{-- TRANSFER & BILLS SECTION --}}
    <section class="space-y-4 pt-2 w-full min-w-0">
        <div class="flex items-center gap-3 min-w-0">
            <div class="w-9 h-9 rounded-xl bg-purple-500/10 border border-purple-500/20 text-purple-600 flex items-center justify-center font-bold text-sm shadow-sm shrink-0">
                <i class="fa fa-university"></i>
            </div>
            <div class="min-w-0">
                <h2 class="font-black text-base sm:text-lg text-slate-900 tracking-tight">Transfers & Channels Breakdown</h2>
                <p class="text-xs text-slate-500 truncate">Bank transfers, internal transfers & bulk transfers</p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 sm:gap-6 w-full min-w-0">

            {{-- Bank Transfers --}}
            <div class="bg-white p-4 sm:p-6 rounded-2xl sm:rounded-3xl border border-slate-200/80 shadow-sm space-y-4 w-full min-w-0">
                <div class="flex items-center gap-2.5 text-slate-900 font-bold text-base border-b border-slate-100 pb-3">
                    <div class="w-8 h-8 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center text-sm shrink-0">
                        <i class="fa fa-university"></i>
                    </div>
                    <span class="truncate">Bank Transfers</span>
                </div>
                <div class="space-y-3">
                    <x-stats-card title="Total Transfers" :value="$totalBankTransfers" icon="fa-list-check" color="indigo" />
                    <x-stats-card title="Transfers Volume" :value="$totalBankTransfersVolume" if_currency="{{true}}" icon="fa-vault" color="emerald" />
                    <x-stats-card title="Transfers Users" :value="$totalBankTransfersUsers" icon="fa-users" color="blue" />
                </div>
            </div>

            {{-- {{ config('app.name') }} Transfers --}}
            <div class="bg-white p-4 sm:p-6 rounded-2xl sm:rounded-3xl border border-slate-200/80 shadow-sm space-y-4 w-full min-w-0">
                <div class="flex items-center gap-2.5 text-slate-900 font-bold text-base border-b border-slate-100 pb-3">
                    <div class="w-8 h-8 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center text-sm shrink-0">
                        <i class="fa fa-bolt"></i>
                    </div>
                    <span class="truncate">{{ config('app.name') }} Transfers</span>
                </div>
                <div class="space-y-3">
                    <x-stats-card title="Total Transfers" :value="$totalMonietudeTransfers" icon="fa-bolt" color="amber" />
                    <x-stats-card title="Transfers Volume" :value="$monietudeTransfersVolume" if_currency="{{true}}" icon="fa-vault" color="emerald" />
                    <x-stats-card title="Transfers Users" :value="$monietudeTransfersUsers" icon="fa-users" color="purple" />
                </div>
            </div>

            {{-- Multiple Transfers --}}
            <div class="bg-white p-4 sm:p-6 rounded-2xl sm:rounded-3xl border border-slate-200/80 shadow-sm space-y-4 w-full min-w-0">
                <div class="flex items-center gap-2.5 text-slate-900 font-bold text-base border-b border-slate-100 pb-3">
                    <div class="w-8 h-8 rounded-lg bg-rose-50 text-rose-600 flex items-center justify-center text-sm shrink-0">
                        <i class="fa fa-clone"></i>
                    </div>
                    <span class="truncate">Multiple Transfers</span>
                </div>
                <div class="space-y-3">
                    <x-stats-card title="Total Transfers" :value="$totalMultipleTransfers" icon="fa-clone" color="rose" />
                    <x-stats-card title="Transfer Volume" :value="$totalMultipleTransfersVolume" if_currency="{{true}}" icon="fa-vault" color="emerald" />
                    <x-stats-card title="Transfer Users" :value="$totalMultipleTransfersUsers" icon="fa-users" color="gray" />
                </div>
            </div>

        </div>
    </section>

    @endcan
</div>
