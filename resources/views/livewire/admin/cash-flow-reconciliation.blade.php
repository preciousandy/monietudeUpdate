<div class="p-2 sm:p-4 lg:p-6 bg-slate-50/70 min-h-screen space-y-6 sm:space-y-8 w-full max-w-full overflow-hidden">

    {{-- Header Banner --}}
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 bg-gradient-to-r from-slate-900 via-slate-800 to-slate-900 text-white p-4 sm:p-6 rounded-2xl sm:rounded-3xl shadow-xl relative overflow-hidden" style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #0f172a 100%); color: #ffffff;">
        <div class="absolute right-0 top-0 translate-x-12 -translate-y-12 w-80 h-80 bg-emerald-500/10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="space-y-1 relative z-10 min-w-0">
            <div class="flex items-center gap-2 text-emerald-400 text-xs font-bold uppercase tracking-wider">
                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                <span>Financial Reconciliation & PalmPay Settlement Engine</span>
            </div>
            <h1 class="text-xl sm:text-2xl md:text-3xl font-black tracking-tight text-white" style="color: #ffffff;">
                Cash Flow, PalmPay Settlements & Profit
            </h1>
            <p class="text-slate-300 text-xs sm:text-sm" style="color: #cbd5e1;">
                Track real-time Money In & Out, PalmPay pending 24hr settlements, merchant wallet liabilities, and profit margins.
            </p>
        </div>

        {{-- Period Selector & Filters --}}
        <div class="flex flex-wrap items-center gap-2 relative z-10 shrink-0">
            <div class="inline-flex rounded-xl p-1 bg-slate-800/90 border border-slate-700/80 shadow-inner">
                <button type="button" wire:click="setPeriod('today')" class="px-2.5 py-1.5 rounded-lg text-xs font-bold transition-all {{ $period === 'today' ? 'bg-emerald-500 text-slate-950 shadow-sm' : 'text-slate-300 hover:text-white' }}">
                    Today
                </button>
                <button type="button" wire:click="setPeriod('this_week')" class="px-2.5 py-1.5 rounded-lg text-xs font-bold transition-all {{ $period === 'this_week' ? 'bg-emerald-500 text-slate-950 shadow-sm' : 'text-slate-300 hover:text-white' }}">
                    Week
                </button>
                <button type="button" wire:click="setPeriod('this_month')" class="px-2.5 py-1.5 rounded-lg text-xs font-bold transition-all {{ $period === 'this_month' ? 'bg-emerald-500 text-slate-950 shadow-sm' : 'text-slate-300 hover:text-white' }}">
                    This Month
                </button>
                <button type="button" wire:click="setPeriod('last_month')" class="px-2.5 py-1.5 rounded-lg text-xs font-bold transition-all {{ $period === 'last_month' ? 'bg-emerald-500 text-slate-950 shadow-sm' : 'text-slate-300 hover:text-white' }}">
                    Last Month
                </button>
                <button type="button" wire:click="setPeriod('all_time')" class="px-2.5 py-1.5 rounded-lg text-xs font-bold transition-all {{ $period === 'all_time' ? 'bg-emerald-500 text-slate-950 shadow-sm' : 'text-slate-300 hover:text-white' }}">
                    All Time
                </button>
            </div>

            {{-- Custom Month Selector --}}
            <select wire:model.live="selectedMonth" class="text-xs bg-slate-800/90 text-slate-200 border border-slate-700/80 rounded-xl px-3 py-2 font-medium focus:outline-none focus:ring-2 focus:ring-emerald-500">
                @foreach($availableMonths as $ym => $label)
                    <option value="{{ $ym }}">{{ $label }}</option>
                @endforeach
            </select>
        </div>
    </div>

    {{-- PRIMARY FINANCIAL MATRIX (CASH FLOW & SETTLEMENTS) --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 w-full">

        {{-- 1. TOTAL MONEY IN (CREDITS) --}}
        <div class="bg-white rounded-2xl p-5 border border-emerald-200/80 shadow-xs relative overflow-hidden transition hover:shadow-md">
            <div class="absolute -right-3 -top-3 w-20 h-20 bg-emerald-500/10 rounded-full blur-xl pointer-events-none"></div>
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-emerald-700">Total Money In (Inflow)</span>
                <span class="w-8 h-8 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center text-sm font-bold shadow-2xs">
                    <i class="fa fa-arrow-down-left"></i>
                </span>
            </div>
            <div class="mt-3">
                <div class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">
                    ₦{{ number_format($moneyInVolume, 2) }}
                </div>
                <div class="mt-2 flex items-center justify-between text-xs text-slate-500">
                    <span class="inline-flex items-center gap-1 font-semibold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-md">
                        <i class="fa fa-check-circle text-[10px]"></i> {{ number_format($moneyInCount) }} Collections
                    </span>
                    <span class="text-[11px] text-slate-400">{{ $periodLabel }}</span>
                </div>
            </div>
        </div>

        {{-- 2. TOTAL MONEY OUT (DEBITS) --}}
        <div class="bg-white rounded-2xl p-5 border border-rose-200/80 shadow-xs relative overflow-hidden transition hover:shadow-md">
            <div class="absolute -right-3 -top-3 w-20 h-20 bg-rose-500/10 rounded-full blur-xl pointer-events-none"></div>
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-rose-700">Total Money Out (Outflow)</span>
                <span class="w-8 h-8 rounded-xl bg-rose-100 text-rose-700 flex items-center justify-center text-sm font-bold shadow-2xs">
                    <i class="fa fa-arrow-up-right"></i>
                </span>
            </div>
            <div class="mt-3">
                <div class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">
                    ₦{{ number_format($moneyOutVolume, 2) }}
                </div>
                <div class="mt-2 flex items-center justify-between text-xs text-slate-500">
                    <span class="inline-flex items-center gap-1 font-semibold text-rose-600 bg-rose-50 px-2 py-0.5 rounded-md">
                        <i class="fa fa-paper-plane text-[10px]"></i> {{ number_format($moneyOutCount) }} Payouts / Transfers
                    </span>
                    <span class="text-[11px] text-slate-400">{{ $periodLabel }}</span>
                </div>
            </div>
        </div>

        {{-- 3. NET CASH FLOW --}}
        <div class="bg-white rounded-2xl p-5 border border-blue-200/80 shadow-xs relative overflow-hidden transition hover:shadow-md">
            <div class="absolute -right-3 -top-3 w-20 h-20 bg-blue-500/10 rounded-full blur-xl pointer-events-none"></div>
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-blue-700">Net Cash Flow (In - Out)</span>
                <span class="w-8 h-8 rounded-xl bg-blue-100 text-blue-700 flex items-center justify-center text-sm font-bold shadow-2xs">
                    <i class="fa fa-scale-balanced"></i>
                </span>
            </div>
            <div class="mt-3">
                <div class="text-2xl sm:text-3xl font-black {{ $netCashFlow >= 0 ? 'text-blue-900' : 'text-rose-600' }} tracking-tight">
                    {{ $netCashFlow < 0 ? '-' : '' }}₦{{ number_format(abs($netCashFlow), 2) }}
                </div>
                <div class="mt-2 flex items-center justify-between text-xs text-slate-500">
                    <span class="inline-flex items-center gap-1 font-semibold {{ $netCashFlow >= 0 ? 'text-blue-600 bg-blue-50' : 'text-rose-600 bg-rose-50' }} px-2 py-0.5 rounded-md">
                        {{ $netCashFlow >= 0 ? 'Surplus Retained' : 'Net Disbursed' }}
                    </span>
                    <span class="text-[11px] text-slate-400">{{ $periodLabel }}</span>
                </div>
            </div>
        </div>

        {{-- 4. PALMPAY PENDING SETTLEMENTS (WITH COUNT) --}}
        <div class="bg-gradient-to-br from-amber-500 to-amber-600 text-white rounded-2xl p-5 shadow-lg relative overflow-hidden transition hover:shadow-xl">
            <div class="absolute right-0 top-0 translate-x-4 -translate-y-4 w-28 h-28 bg-white/10 rounded-full blur-xl pointer-events-none"></div>
            <div class="flex items-center justify-between relative z-10">
                <span class="text-xs font-black uppercase tracking-wider text-amber-100">PalmPay Pending Settlement</span>
                <span class="w-8 h-8 rounded-xl bg-white/20 backdrop-blur-md text-white flex items-center justify-center text-sm font-bold shadow-inner">
                    <i class="fa fa-clock"></i>
                </span>
            </div>
            <div class="mt-3 relative z-10">
                <div class="text-2xl sm:text-3xl font-black text-white tracking-tight">
                    ₦{{ number_format($pendingSettlementsAmount, 2) }}
                </div>
                <div class="mt-2 flex items-center justify-between text-xs text-amber-100">
                    <span class="inline-flex items-center gap-1.5 font-bold bg-white text-amber-800 px-2.5 py-0.5 rounded-full shadow-xs">
                        <span class="w-2 h-2 rounded-full bg-amber-500 animate-ping"></span>
                        {{ number_format($pendingSettlementsCount) }} Pending Maturing
                    </span>
                    <span class="text-[11px] text-amber-200">24hr Auto-Lock</span>
                </div>
            </div>
        </div>
    </div>

    {{-- SECONDARY MATRIX: WALLET BALANCE RECONCILIATION & PROFIT / LOSS --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 w-full">

        {{-- CARD 1: WALLET BALANCE RECONCILIATION & PALMPAY CHECK --}}
        <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-xs space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <div class="flex items-center gap-2">
                    <div class="w-7 h-7 rounded-lg bg-indigo-100 text-indigo-700 flex items-center justify-center text-xs font-bold">
                        <i class="fa fa-wallet"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-sm text-slate-900">Wallet Liability & PalmPay</h3>
                        <p class="text-[11px] text-slate-500">Merchant liabilities vs live provider cash</p>
                    </div>
                </div>
                <button type="button" wire:click="toggleEditPalmpayBalance" class="text-xs font-bold text-indigo-600 hover:text-indigo-800 transition flex items-center gap-1">
                    <i class="fa fa-pen text-[10px]"></i>
                    <span>{{ $isEditingPalmpayBalance ? 'Cancel' : 'Set PalmPay' }}</span>
                </button>
            </div>

            {{-- PalmPay Live Balance Reference (Settled + Non-Settled = Total) --}}
            <div class="bg-slate-900 text-white rounded-xl p-4 relative overflow-hidden space-y-3" style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-300">Total Amount on PalmPay</span>
                    <div class="flex items-center gap-1.5">
                        <span class="text-[10px] font-bold px-2 py-0.5 rounded-full border {{ $palmpayBalanceSource === 'palmpay_api' ? 'bg-emerald-500/20 text-emerald-300 border-emerald-500/30' : 'bg-amber-500/20 text-amber-300 border-amber-500/30' }}">
                            {{ $palmpayBalanceSource === 'palmpay_api' ? 'Live API' : 'Saved / Fallback' }}
                        </span>
                        <button type="button" wire:click="refreshPalmpayBalance" class="text-[10px] bg-white/10 hover:bg-white/20 text-white font-bold px-2 py-0.5 rounded-full transition cursor-pointer" title="Sync live balance from PalmPay">
                            <i class="fa fa-rotate-right" wire:loading.class="fa-spin" wire:target="refreshPalmpayBalance"></i> Sync
                        </button>
                    </div>
                </div>

                @if($isEditingPalmpayBalance)
                    <div class="space-y-2.5 pt-1">
                        <div>
                            <label class="block text-[10px] font-bold uppercase text-slate-400 mb-0.5">PalmPay Merchant ID (for Live API Sync)</label>
                            <input type="text" wire:model="inputPalmpayMerchantId" class="w-full bg-slate-800 text-white text-xs font-mono px-3 py-1.5 rounded-lg border border-slate-700 focus:outline-none focus:ring-2 focus:ring-emerald-500" placeholder="Optional: Your PalmPay Merchant ID">
                        </div>
                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <label class="block text-[10px] font-bold uppercase text-emerald-300 mb-0.5">Settled Balance (₦)</label>
                                <input type="text" wire:model="inputPalmpayBalance" class="w-full bg-slate-800 text-white text-xs font-bold px-2.5 py-1.5 rounded-lg border border-slate-700 focus:outline-none focus:ring-2 focus:ring-emerald-500" placeholder="0.00">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold uppercase text-amber-300 mb-0.5">Non-Settled (₦)</label>
                                <input type="text" wire:model="inputPalmpayUnsettled" class="w-full bg-slate-800 text-white text-xs font-bold px-2.5 py-1.5 rounded-lg border border-slate-700 focus:outline-none focus:ring-2 focus:ring-amber-500" placeholder="0.00">
                            </div>
                        </div>
                        <button type="button" wire:click="savePalmpayBalance" class="w-full px-3 py-1.5 bg-emerald-500 hover:bg-emerald-600 text-slate-950 font-black text-xs rounded-lg transition cursor-pointer">
                            Save &amp; Sync PalmPay
                        </button>
                    </div>
                @else
                    <div>
                        <div class="text-2xl sm:text-3xl font-black text-white tracking-tight">
                            ₦{{ number_format($palmpayTotalBalance, 2) }}
                        </div>
                        <div class="mt-2.5 grid grid-cols-2 gap-2">
                            <div class="rounded-lg bg-emerald-500/15 border border-emerald-500/30 p-2">
                                <div class="text-[10px] font-bold uppercase text-emerald-300">Settled (Available)</div>
                                <div class="text-sm font-black text-emerald-400 mt-0.5">₦{{ number_format($palmpayLiveBalance, 2) }}</div>
                            </div>
                            <div class="rounded-lg bg-amber-500/15 border border-amber-500/30 p-2">
                                <div class="text-[10px] font-bold uppercase text-amber-300">Non-Settled</div>
                                <div class="text-sm font-black text-amber-400 mt-0.5">₦{{ number_format($palmpayUnsettledBalance, 2) }}</div>
                            </div>
                        </div>
                        @if($palmpayFrozenBalance > 0)
                            <div class="mt-1.5 text-[10px] text-rose-300 font-bold">
                                Frozen on PalmPay: ₦{{ number_format($palmpayFrozenBalance, 2) }}
                            </div>
                        @endif
                        @if($palmpaySyncedAt)
                            <div class="mt-1.5 text-[10px] text-slate-400">Last synced: {{ $palmpaySyncedAt }}</div>
                        @elseif($palmpayBalanceError)
                            <div class="mt-1.5 text-[10px] text-amber-300/90 leading-snug" title="{{ $palmpayBalanceError }}">
                                <i class="fa fa-circle-info mr-1"></i> API note: {{ \Illuminate\Support\Str::limit($palmpayBalanceError, 85) }}
                            </div>
                        @endif
                    </div>
                @endif

                <div class="pt-2 border-t border-slate-800 flex items-center justify-between text-[11px] text-slate-400">
                    <span>Total PalmPay vs Liabilities:</span>
                    <strong class="{{ $palmpaySurplus >= 0 ? 'text-emerald-400' : 'text-amber-400' }}">
                        {{ $palmpaySurplus >= 0 ? '+₦' . number_format($palmpaySurplus, 2) . ' Surplus' : '-₦' . number_format(abs($palmpaySurplus), 2) . ' Shortfall' }}
                    </strong>
                </div>
            </div>

            {{-- Breakdown of Total Liabilities --}}
            <div class="space-y-2.5 text-xs">
                <div class="flex items-center justify-between p-2 rounded-xl bg-slate-50 border border-slate-100">
                    <span class="text-slate-600 font-medium">Total Merchant Wallet Balance:</span>
                    <strong class="text-slate-900 font-black text-sm">₦{{ number_format($totalWalletBalance, 2) }}</strong>
                </div>
                <div class="flex items-center justify-between p-2 rounded-xl bg-emerald-50/60 border border-emerald-100">
                    <span class="text-emerald-800 font-medium flex items-center gap-1.5">
                        <i class="fa fa-unlock text-[10px] text-emerald-600"></i>
                        <span>Immediately Withdrawable:</span>
                    </span>
                    <strong class="text-emerald-700 font-bold">₦{{ number_format($totalWithdrawableBalance, 2) }}</strong>
                </div>
                <div class="flex items-center justify-between p-2 rounded-xl bg-amber-50/60 border border-amber-100">
                    <span class="text-amber-800 font-medium flex items-center gap-1.5">
                        <i class="fa fa-lock text-[10px] text-amber-600"></i>
                        <span>Pending Auto-Settlement (Locked):</span>
                    </span>
                    <strong class="text-amber-700 font-bold">₦{{ number_format($pendingSettlementsAmount, 2) }}</strong>
                </div>
            </div>
        </div>

        {{-- CARD 2: GAIN & PROFIT ENGINE --}}
        <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-xs space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <div class="flex items-center gap-2">
                    <div class="w-7 h-7 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center text-xs font-bold">
                        <i class="fa fa-chart-line-up"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-sm text-slate-900">Platform Gains & Profits</h3>
                        <p class="text-[11px] text-slate-500">Your retained fees and gross earnings</p>
                    </div>
                </div>
                <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800">
                    Profitable
                </span>
            </div>

            <div class="bg-gradient-to-br from-emerald-500 to-teal-600 text-white rounded-xl p-4 shadow-sm">
                <span class="text-[11px] font-bold uppercase tracking-wider text-emerald-100">Total Net Platform Profit</span>
                <div class="mt-1 text-2xl font-black text-white tracking-tight">
                    ₦{{ number_format($totalGain, 2) }}
                </div>
                <div class="mt-2 pt-2 border-t border-white/20 flex items-center justify-between text-[11px] text-emerald-100">
                    <span>Est. Provider Processing Cost:</span>
                    <strong class="text-white font-bold">~₦{{ number_format($totalEstimatedLossOrCost, 2) }}</strong>
                </div>
            </div>

            <div class="space-y-2.5 text-xs">
                <div class="flex items-center justify-between p-2 rounded-xl bg-slate-50 border border-slate-100">
                    <span class="text-slate-600 font-medium">Gateway Fees Retained:</span>
                    <strong class="text-indigo-600 font-bold">₦{{ number_format($gatewayFees, 2) }}</strong>
                </div>
                <div class="flex items-center justify-between p-2 rounded-xl bg-slate-50 border border-slate-100">
                    <span class="text-slate-600 font-medium">Internal Transfer/Withdrawal Fees:</span>
                    <strong class="text-emerald-600 font-bold">₦{{ number_format($internalFees, 2) }}</strong>
                </div>
                <div class="flex items-center justify-between p-2 rounded-xl bg-teal-50 border border-teal-100">
                    <span class="text-teal-800 font-medium">Realized Clean Profit (After Cost):</span>
                    <strong class="text-teal-700 font-black">₦{{ number_format($netRealizedProfit, 2) }}</strong>
                </div>
            </div>
        </div>

        {{-- CARD 3: LOSS, FAILED PAYMENTS & REVENUE AT RISK --}}
        <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-xs space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <div class="flex items-center gap-2">
                    <div class="w-7 h-7 rounded-lg bg-rose-100 text-rose-700 flex items-center justify-center text-xs font-bold">
                        <i class="fa fa-triangle-exclamation"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-sm text-slate-900">Loss & Failed Payments</h3>
                        <p class="text-[11px] text-slate-500">Unrealized revenue & failed customer attempts</p>
                    </div>
                </div>
                <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-full {{ $totalFailedCount > 0 ? 'bg-rose-100 text-rose-700' : 'bg-slate-100 text-slate-600' }}">
                    {{ number_format($totalFailedCount) }} Failed
                </span>
            </div>

            <div class="bg-gradient-to-br from-rose-500 to-rose-600 text-white rounded-xl p-4 shadow-sm">
                <span class="text-[11px] font-bold uppercase tracking-wider text-rose-100">Failed / Unrealized Fees</span>
                <div class="mt-1 text-2xl font-black text-white tracking-tight">
                    ₦{{ number_format($totalFailedFees, 2) }}
                </div>
                <div class="mt-2 pt-2 border-t border-white/20 flex items-center justify-between text-[11px] text-rose-100">
                    <span>Unrealized Volume:</span>
                    <strong class="text-white font-bold">₦{{ number_format($totalFailedVolume, 2) }}</strong>
                </div>
            </div>

            <div class="space-y-2.5 text-xs">
                <div class="flex items-center justify-between p-2 rounded-xl bg-slate-50 border border-slate-100">
                    <span class="text-slate-600 font-medium">Failed Gateway Collections:</span>
                    <strong class="text-rose-600 font-bold">{{ number_format($failedGatewayCount) }} txs (₦{{ number_format($failedGatewayVolume, 2) }})</strong>
                </div>
                <div class="flex items-center justify-between p-2 rounded-xl bg-slate-50 border border-slate-100">
                    <span class="text-slate-600 font-medium">Failed Internal Transfers:</span>
                    <strong class="text-rose-600 font-bold">{{ number_format($failedInternalCount) }} txs (₦{{ number_format($failedInternalVolume, 2) }})</strong>
                </div>
                <div class="flex items-center justify-between p-2 rounded-xl bg-rose-50 border border-rose-100">
                    <span class="text-rose-800 font-medium">Est. Provider Cost Deducted:</span>
                    <strong class="text-rose-700 font-bold">₦{{ number_format($totalEstimatedLossOrCost, 2) }}</strong>
                </div>
            </div>
        </div>
    </div>

    {{-- MERCHANT WALLET LEAKAGE, OVER-WITHDRAWN & EXCESS BALANCE FORENSIC SUMMARY --}}
    <div class="bg-gradient-to-r from-slate-900 via-slate-800 to-slate-900 rounded-2xl sm:rounded-3xl p-4 sm:p-6 text-white shadow-xl border border-slate-800 space-y-4" style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #0f172a 100%); color: #ffffff;">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3 border-b border-slate-700/80 pb-4">
            <div class="space-y-1">
                <div class="flex items-center gap-2 text-rose-400 text-xs font-bold uppercase tracking-wider">
                    <span class="w-2 h-2 rounded-full bg-rose-500 animate-ping"></span>
                    <span>Forensic Wallet Integrity & Leakage Monitor</span>
                </div>
                <h3 class="text-base sm:text-xl font-black text-white">
                    Over-Withdrawn & Excess Wallet Balance Audit ({{ number_format($leakageAuditSummary['total_audited'] ?? 0) }} Merchants Audited)
                </h3>
                <p class="text-xs text-slate-300">
                    Compares each merchant's all-time Net Paid Gateway Inflow against Total Deducted Withdrawals and Actual Wallet Balance to expose double refunds, unrefunded failed transfers, and unexplained balance adjustments.
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-2 shrink-0">
                {{-- Auto-Debit Toggle Button --}}
                <button
                    type="button"
                    wire:click="toggleAutoDebit"
                    class="px-3.5 py-2 rounded-xl font-black text-xs transition shadow-md flex items-center gap-2 cursor-pointer border"
                    style="{{ $autoDebitEnabled ? 'background-color: #10b981; border-color: #059669; color: #022c22;' : 'background-color: #1e293b; border-color: #475569; color: #f8fafc;' }}"
                >
                    <i class="fa {{ $autoDebitEnabled ? 'fa-toggle-on text-base' : 'fa-toggle-off text-base text-slate-400' }}"></i>
                    <span>Auto-Debit Failed Balances: {{ $autoDebitEnabled ? 'ON' : 'OFF' }}</span>
                </button>

                @if(($leakageAuditSummary['total_positive_leakage'] ?? 0) > 0.50)
                    <button
                        type="button"
                        wire:click="runAutoDebitNow"
                        wire:confirm="Auto-debit all users with failed/excess balances now? Users whose wallet balance is less than the amount owed will be placed on a negative wallet balance."
                        class="px-3.5 py-2 rounded-xl font-black text-xs transition shadow-md flex items-center gap-1.5 cursor-pointer"
                        style="background-color: #e11d48; color: #ffffff;"
                    >
                        <i class="fa fa-bolt"></i>
                        <span>Auto-Debit All Now (-₦{{ number_format($leakageAuditSummary['total_positive_leakage'] ?? 0, 2) }})</span>
                    </button>
                @endif

                <button type="button" wire:click="setAuditFilter('flagged')" class="px-3.5 py-2 rounded-xl bg-rose-500 hover:bg-rose-400 text-white font-black text-xs transition shadow-md flex items-center gap-1.5">
                    <i class="fa fa-triangle-exclamation"></i>
                    <span>Flagged ({{ $leakageAuditSummary['flagged_merchants_count'] ?? 0 }})</span>
                </button>
                <button type="button" wire:click="setAuditFilter('all')" class="px-3.5 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-200 border border-slate-600 font-bold text-xs transition">
                    <span>Show All</span>
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5">
            {{-- Over-Withdrawn Merchants --}}
            <button type="button" wire:click="setAuditFilter('over_withdrawn')" class="text-left bg-slate-800/90 hover:bg-slate-800 rounded-2xl p-4 border {{ ($leakageAuditSummary['over_withdrawn_count'] ?? 0) > 0 ? 'border-rose-500/60' : 'border-slate-700' }} transition group">
                <div class="flex items-center justify-between text-xs mb-1.5">
                    <span class="font-bold uppercase tracking-wider text-rose-400">Over-Withdrawn Users</span>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-rose-500/20 text-rose-300 border border-rose-500/30">
                        {{ $leakageAuditSummary['over_withdrawn_count'] ?? 0 }} {{ ($leakageAuditSummary['over_withdrawn_count'] ?? 0) === 1 ? 'User' : 'Users' }}
                    </span>
                </div>
                <div class="text-xl sm:text-2xl font-black text-rose-400">
                    -₦{{ number_format($leakageAuditSummary['over_withdrawn_total'] ?? 0, 2) }}
                </div>
                <div class="mt-2 text-[11px] text-slate-400 flex items-center justify-between">
                    <span>Withdrew more than net inflow</span>
                    <i class="fa fa-arrow-right text-[10px] text-rose-400 group-hover:translate-x-1 transition-transform"></i>
                </div>
            </button>

            {{-- Excess / Unexplained Wallet Balance --}}
            <button type="button" wire:click="setAuditFilter('excess_balance')" class="text-left bg-slate-800/90 hover:bg-slate-800 rounded-2xl p-4 border {{ ($leakageAuditSummary['excess_balance_count'] ?? 0) > 0 ? 'border-amber-500/60' : 'border-slate-700' }} transition group">
                <div class="flex items-center justify-between text-xs mb-1.5">
                    <span class="font-bold uppercase tracking-wider text-amber-400">Excess Wallet Balance</span>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-amber-500/20 text-amber-300 border border-amber-500/30">
                        {{ $leakageAuditSummary['excess_balance_count'] ?? 0 }} {{ ($leakageAuditSummary['excess_balance_count'] ?? 0) === 1 ? 'User' : 'Users' }}
                    </span>
                </div>
                <div class="text-xl sm:text-2xl font-black text-amber-400">
                    +₦{{ number_format($leakageAuditSummary['excess_balance_total'] ?? 0, 2) }}
                </div>
                <div class="mt-2 text-[11px] text-slate-400 flex items-center justify-between">
                    <span>Actual balance exceeds expected</span>
                    <i class="fa fa-arrow-right text-[10px] text-amber-400 group-hover:translate-x-1 transition-transform"></i>
                </div>
            </button>

            {{-- Double Refunds Detected --}}
            <button type="button" wire:click="setAuditFilter('refund_issue')" class="text-left bg-slate-800/90 hover:bg-slate-800 rounded-2xl p-4 border {{ ($leakageAuditSummary['double_refund_count'] ?? 0) > 0 ? 'border-purple-500/60' : 'border-slate-700' }} transition group">
                <div class="flex items-center justify-between text-xs mb-1.5">
                    <span class="font-bold uppercase tracking-wider text-purple-300">Double Refund Leakage</span>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-purple-500/20 text-purple-200 border border-purple-500/30">
                        {{ $leakageAuditSummary['double_refund_count'] ?? 0 }} Affected
                    </span>
                </div>
                <div class="text-xl sm:text-2xl font-black text-purple-300">
                    +₦{{ number_format($leakageAuditSummary['double_refund_total'] ?? 0, 2) }}
                </div>
                <div class="mt-2 text-[11px] text-slate-400 flex items-center justify-between">
                    <span>Unrefunded Failed: ₦{{ number_format($leakageAuditSummary['unrefunded_failed_total'] ?? 0, 2) }}</span>
                    <i class="fa fa-arrow-right text-[10px] text-purple-300 group-hover:translate-x-1 transition-transform"></i>
                </div>
            </button>

            {{-- Total Combined Positive Leakage (Actual - Expected) --}}
            <button type="button" wire:click="setAuditFilter('flagged')" class="text-left bg-slate-800/90 hover:bg-slate-800 rounded-2xl p-4 border border-emerald-500/40 transition group">
                <div class="flex items-center justify-between text-xs mb-1.5">
                    <span class="font-bold uppercase tracking-wider text-emerald-400">Total Positive Leakage</span>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">
                        Variance &gt; 0
                    </span>
                </div>
                <div class="text-xl sm:text-2xl font-black text-white">
                    +₦{{ number_format($leakageAuditSummary['total_positive_leakage'] ?? 0, 2) }}
                </div>
                <div class="mt-2 text-[11px] text-slate-400 flex items-center justify-between">
                    <span>Over-withdrawn + Excess in wallets</span>
                    <i class="fa fa-arrow-right text-[10px] text-emerald-400 group-hover:translate-x-1 transition-transform"></i>
                </div>
            </button>
        </div>
    </div>

    {{-- INTERACTIVE DETAIL TABS --}}
    <div class="bg-white rounded-2xl sm:rounded-3xl border border-slate-200 shadow-sm overflow-hidden w-full">
        
        {{-- Tab Headers --}}
        <div class="border-b border-slate-200 bg-slate-50/80 px-4 sm:px-6 py-3 flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-1 sm:gap-2">
                <button type="button" wire:click="setActiveTab('leakage_audit')" class="px-3.5 py-2 rounded-xl text-xs font-bold transition-all flex items-center gap-2 {{ $activeTab === 'leakage_audit' ? 'bg-rose-600 text-white shadow-xs' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-200/60' }}">
                    <i class="fa fa-shield-halved text-xs"></i>
                    <span>Over-Withdrawn & Excess Audit</span>
                    <span class="px-1.5 py-0.2 rounded-full text-[10px] {{ $activeTab === 'leakage_audit' ? 'bg-white text-rose-700' : 'bg-rose-100 text-rose-800' }} font-bold">
                        {{ $leakageAuditSummary['flagged_merchants_count'] ?? 0 }} Flagged
                    </span>
                </button>

                <button type="button" wire:click="setActiveTab('pending_settlements')" class="px-3.5 py-2 rounded-xl text-xs font-bold transition-all flex items-center gap-2 {{ $activeTab === 'pending_settlements' ? 'bg-amber-500 text-white shadow-xs' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-200/60' }}">
                    <i class="fa fa-clock text-xs"></i>
                    <span>PalmPay Pending</span>
                    <span class="px-1.5 py-0.2 rounded-full text-[10px] {{ $activeTab === 'pending_settlements' ? 'bg-white text-amber-700' : 'bg-amber-100 text-amber-800' }} font-bold">
                        {{ $pendingSettlementsCount }}
                    </span>
                </button>

                <button type="button" wire:click="setActiveTab('inflow')" class="px-3.5 py-2 rounded-xl text-xs font-bold transition-all flex items-center gap-2 {{ $activeTab === 'inflow' ? 'bg-emerald-600 text-white shadow-xs' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-200/60' }}">
                    <i class="fa fa-arrow-down-left text-xs"></i>
                    <span>Money In (Credits)</span>
                    <span class="px-1.5 py-0.2 rounded-full text-[10px] {{ $activeTab === 'inflow' ? 'bg-white text-emerald-800' : 'bg-emerald-100 text-emerald-800' }} font-bold">
                        {{ $moneyInCount }}
                    </span>
                </button>

                <button type="button" wire:click="setActiveTab('outflow')" class="px-3.5 py-2 rounded-xl text-xs font-bold transition-all flex items-center gap-2 {{ $activeTab === 'outflow' ? 'bg-rose-600 text-white shadow-xs' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-200/60' }}">
                    <i class="fa fa-arrow-up-right text-xs"></i>
                    <span>Money Out (Debits)</span>
                    <span class="px-1.5 py-0.2 rounded-full text-[10px] {{ $activeTab === 'outflow' ? 'bg-white text-rose-800' : 'bg-rose-100 text-rose-800' }} font-bold">
                        {{ $moneyOutCount }}
                    </span>
                </button>

                <button type="button" wire:click="setActiveTab('merchant_wallets')" class="px-3.5 py-2 rounded-xl text-xs font-bold transition-all flex items-center gap-2 {{ $activeTab === 'merchant_wallets' ? 'bg-indigo-600 text-white shadow-xs' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-200/60' }}">
                    <i class="fa fa-wallet text-xs"></i>
                    <span>Merchant Wallets</span>
                </button>

                <button type="button" wire:click="setActiveTab('failed_payments')" class="px-3.5 py-2 rounded-xl text-xs font-bold transition-all flex items-center gap-2 {{ $activeTab === 'failed_payments' ? 'bg-slate-900 text-white shadow-xs' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-200/60' }}">
                    <i class="fa fa-triangle-exclamation text-xs text-rose-400"></i>
                    <span>Failed Payments</span>
                    <span class="px-1.5 py-0.2 rounded-full text-[10px] {{ $activeTab === 'failed_payments' ? 'bg-white text-slate-900' : 'bg-rose-100 text-rose-800' }} font-bold">
                        {{ $totalFailedCount }}
                    </span>
                </button>
            </div>
        </div>

        {{-- TAB 0: OVER-WITHDRAWN & EXCESS WALLET BALANCE FORENSIC AUDIT --}}
        @if($activeTab === 'leakage_audit')
            <div class="p-4 sm:p-6 space-y-4">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
                    <div>
                        <h4 class="font-black text-sm sm:text-base text-slate-900 flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-rose-600"></span>
                            <span>Merchant Inflow vs. Outflow vs. Wallet Balance Reconciliation</span>
                        </h4>
                        <p class="text-xs text-slate-500 mt-0.5">
                            Expected Balance = <strong class="text-slate-700">All-Time Net Paid Inflow</strong> minus <strong class="text-slate-700">All-Time Deducted Withdrawals (Success + Pending)</strong>. Any merchant with <strong class="text-rose-600">Expected &lt; ₦0</strong> is Over-Withdrawn; any merchant with <strong class="text-amber-600">Actual &gt; Expected</strong> has Excess/Leaked funds.
                        </p>
                    </div>

                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5">
                        {{-- Quick Filter Pills --}}
                        <div class="inline-flex flex-wrap rounded-xl bg-slate-100 p-1 border border-slate-200 gap-1">
                            <button type="button" wire:click="setAuditFilter('all')" class="px-2.5 py-1.5 rounded-lg text-[11px] font-bold transition {{ $auditFilter === 'all' ? 'bg-white text-slate-900 shadow-2xs' : 'text-slate-600 hover:text-slate-900' }}">
                                All ({{ $leakageAuditSummary['total_audited'] ?? 0 }})
                            </button>
                            <button type="button" wire:click="setAuditFilter('flagged')" class="px-2.5 py-1.5 rounded-lg text-[11px] font-bold transition {{ $auditFilter === 'flagged' ? 'bg-rose-600 text-white shadow-2xs' : 'text-rose-700 hover:bg-rose-50' }}">
                                Flagged ({{ $leakageAuditSummary['flagged_merchants_count'] ?? 0 }})
                            </button>
                            <button type="button" wire:click="setAuditFilter('over_withdrawn')" class="px-2.5 py-1.5 rounded-lg text-[11px] font-bold transition {{ $auditFilter === 'over_withdrawn' ? 'bg-rose-600 text-white shadow-2xs' : 'text-slate-600 hover:text-slate-900' }}">
                                Over-Withdrawn ({{ $leakageAuditSummary['over_withdrawn_count'] ?? 0 }})
                            </button>
                            <button type="button" wire:click="setAuditFilter('excess_balance')" class="px-2.5 py-1.5 rounded-lg text-[11px] font-bold transition {{ $auditFilter === 'excess_balance' ? 'bg-amber-500 text-white shadow-2xs' : 'text-slate-600 hover:text-slate-900' }}">
                                Excess Balance ({{ $leakageAuditSummary['excess_balance_count'] ?? 0 }})
                            </button>
                            <button type="button" wire:click="setAuditFilter('refund_issue')" class="px-2.5 py-1.5 rounded-lg text-[11px] font-bold transition {{ $auditFilter === 'refund_issue' ? 'bg-purple-600 text-white shadow-2xs' : 'text-slate-600 hover:text-slate-900' }}">
                                Refund Issues
                            </button>
                            <button type="button" wire:click="setAuditFilter('balanced')" class="px-2.5 py-1.5 rounded-lg text-[11px] font-bold transition {{ $auditFilter === 'balanced' ? 'bg-emerald-600 text-white shadow-2xs' : 'text-slate-600 hover:text-slate-900' }}">
                                Balanced
                            </button>
                        </div>

                        <div class="w-full sm:w-64">
                            <input type="text" wire:model.live.debounce.300ms="searchAudit" placeholder="Search merchant, email, business..." class="w-full text-xs rounded-xl border border-slate-200 px-3 py-2 bg-slate-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-rose-500">
                        </div>
                    </div>
                </div>

                <div class="overflow-x-auto rounded-2xl border border-slate-200 shadow-2xs">
                    <table class="min-w-[1080px] w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="bg-slate-50 text-slate-600 font-bold uppercase tracking-wider text-[11px] border-b border-slate-200">
                                <th class="py-3.5 px-4">Merchant</th>
                                <th class="py-3.5 px-4 text-emerald-700">Net Paid Inflow</th>
                                <th class="py-3.5 px-4 text-rose-700">Withdrawals (Out)</th>
                                <th class="py-3.5 px-4">Failed TFs vs Refunds</th>
                                <th class="py-3.5 px-4">Expected Balance</th>
                                <th class="py-3.5 px-4">Actual Wallet Balance</th>
                                <th class="py-3.5 px-4">Over-Withdrawn / Excess Variance</th>
                                <th class="py-3.5 px-4">Audit Status & Cause</th>
                                <th class="py-3.5 px-4 text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                            @forelse($leakageAuditRows as $row)
                                <tr class="transition {{ $row['is_over_withdrawn'] ? 'bg-rose-50/40 hover:bg-rose-50/70' : ($row['is_excess_balance'] ? 'bg-amber-50/40 hover:bg-amber-50/70' : 'hover:bg-slate-50') }}">
                                    {{-- Merchant --}}
                                    <td class="py-3.5 px-4">
                                        <div class="flex items-center gap-2">
                                            <span class="font-mono text-[11px] text-slate-400">#{{ $row['user_id'] }}</span>
                                            <span class="font-black text-slate-900">{{ $row['name'] }}</span>
                                        </div>
                                        @if(!empty($row['business_name']))
                                            <div class="text-[11px] font-bold text-emerald-700">{{ $row['business_name'] }}</div>
                                        @endif
                                        <div class="text-[11px] font-mono text-slate-500">{{ $row['email'] }}</div>
                                    </td>

                                    {{-- Net Paid Inflow --}}
                                    <td class="py-3.5 px-4 whitespace-nowrap">
                                        <div class="font-black text-emerald-700 text-sm">
                                            ₦{{ number_format($row['total_net_inflow'], 2) }}
                                        </div>
                                        <div class="text-[10px] text-slate-500">
                                            {{ number_format($row['paid_gateway_count']) }} paid txns (Gross: ₦{{ number_format($row['gross_inflow'], 2) }})
                                        </div>
                                        <div class="text-[10px] text-slate-400">
                                            Gateway Fee: -₦{{ number_format($row['gateway_fees'], 2) }}
                                            @if($row['direct_funded'] > 0)
                                                • Direct: +₦{{ number_format($row['direct_funded'], 2) }}
                                            @endif
                                        </div>
                                        @if($row['downgraded_paid_count'] > 0)
                                            <span class="mt-1 inline-flex items-center gap-1 px-1.5 py-0.5 rounded bg-amber-100 text-amber-800 text-[10px] font-bold">
                                                <i class="fa fa-triangle-exclamation"></i> {{ $row['downgraded_paid_count'] }} paid txn in 'paying' status (₦{{ number_format($row['downgraded_paid_net'], 2) }})
                                            </span>
                                        @endif
                                    </td>

                                    {{-- Withdrawals (Out) --}}
                                    <td class="py-3.5 px-4 whitespace-nowrap">
                                        <div class="font-black text-rose-600 text-sm">
                                            ₦{{ number_format($row['total_deducted_outflow'], 2) }}
                                        </div>
                                        <div class="text-[10px] text-slate-500">
                                            {{ number_format($row['success_transfer_count']) }} success (₦{{ number_format($row['success_transfer_principal'], 2) }} + ₦{{ number_format($row['success_transfer_fee'], 2) }} fee)
                                        </div>
                                        @if($row['pending_transfer_count'] > 0)
                                            <div class="mt-0.5 inline-flex items-center gap-1 px-1.5 py-0.5 rounded bg-amber-100 text-amber-800 text-[10px] font-bold">
                                                <i class="fa fa-clock"></i> {{ $row['pending_transfer_count'] }} pending: ₦{{ number_format($row['pending_transfer_total'], 2) }}
                                            </div>
                                        @endif
                                    </td>

                                    {{-- Failed Transfers vs Refunds --}}
                                    <td class="py-3.5 px-4 whitespace-nowrap">
                                        @if($row['failed_transfer_count'] > 0 || $row['refund_count'] > 0)
                                            <div class="text-[11px] text-slate-700">
                                                Failed ({{ $row['failed_transfer_count'] }}): <strong>₦{{ number_format($row['failed_transfer_total'], 2) }}</strong>
                                            </div>
                                            <div class="text-[11px] text-slate-700">
                                                Refunded ({{ $row['refund_count'] }}): <strong>₦{{ number_format($row['refund_total'], 2) }}</strong>
                                            </div>
                                            @if($row['has_double_refund'])
                                                <div class="mt-1 inline-flex items-center gap-1 px-1.5 py-0.5 rounded bg-rose-100 text-rose-800 text-[10px] font-black">
                                                    <i class="fa fa-clone"></i> Double Refund: +₦{{ number_format($row['double_refund_extra'], 2) }}
                                                </div>
                                            @endif
                                            @if($row['has_unrefunded_failed'])
                                                <div class="mt-1 inline-flex items-center gap-1 px-1.5 py-0.5 rounded bg-amber-100 text-amber-800 text-[10px] font-bold">
                                                    <i class="fa fa-circle-exclamation"></i> Unrefunded Failed: -₦{{ number_format($row['unrefunded_failed_amount'], 2) }}
                                                </div>
                                            @endif
                                        @else
                                            <span class="text-slate-400 text-[11px]">0 failed / 0 refunds</span>
                                        @endif
                                    </td>

                                    {{-- Expected Pure Balance --}}
                                    <td class="py-3.5 px-4 whitespace-nowrap">
                                        <div class="font-black text-sm {{ $row['expected_balance'] < -0.50 ? 'text-rose-600' : 'text-slate-900' }}">
                                            {{ $row['expected_balance'] < 0 ? '-₦' . number_format(abs($row['expected_balance']), 2) : '₦' . number_format($row['expected_balance'], 2) }}
                                        </div>
                                        @if($row['is_over_withdrawn'])
                                            <span class="inline-flex items-center gap-1 text-[10px] font-black text-rose-600 uppercase">
                                                Over-Withdrawn by ₦{{ number_format($row['over_withdrawn_amount'], 2) }}
                                            </span>
                                        @else
                                            <span class="text-[10px] text-slate-400">Inflow − Outflow</span>
                                        @endif
                                    </td>

                                    {{-- Actual Wallet Balance --}}
                                    <td class="py-3.5 px-4 whitespace-nowrap">
                                        <div class="font-black text-sm {{ $row['actual_balance'] < -0.50 ? 'text-rose-600' : 'text-slate-900' }}">
                                            {{ $row['actual_balance'] < 0 ? '-₦' . number_format(abs($row['actual_balance']), 2) : '₦' . number_format($row['actual_balance'], 2) }}
                                        </div>
                                        @if($row['actual_balance'] < -0.50)
                                            <div class="text-[10px] text-rose-600 font-extrabold uppercase">
                                                Negative Balance (Auto-Recovering)
                                            </div>
                                        @else
                                            <div class="text-[10px] text-emerald-600 font-semibold">
                                                Withdrawable: ₦{{ number_format($row['withdrawable_balance'], 2) }}
                                            </div>
                                        @endif
                                    </td>

                                    {{-- Variance / Leakage --}}
                                    <td class="py-3.5 px-4 whitespace-nowrap">
                                        @if(abs($row['variance']) <= 0.50)
                                            <span class="inline-flex items-center gap-1 font-bold text-emerald-600 text-xs">
                                                <i class="fa fa-check-circle"></i>
                                                {{ !empty($row['is_auto_debited_negative']) ? '₦0.00 (Debited to Negative)' : '₦0.00' }}
                                            </span>
                                        @elseif($row['variance'] > 0.50)
                                            <div class="font-black text-rose-600 text-sm">
                                                +₦{{ number_format($row['variance'], 2) }}
                                            </div>
                                            <div class="text-[10px] text-rose-700 font-semibold">
                                                @if($row['is_over_withdrawn'])
                                                    ₦{{ number_format($row['over_withdrawn_amount'], 2) }} over-out + ₦{{ number_format($row['actual_balance'], 2) }} in wallet
                                                @else
                                                    +₦{{ number_format($row['variance'], 2) }} excess above expected
                                                @endif
                                            </div>
                                        @else
                                            <div class="font-black text-amber-600 text-sm">
                                                -₦{{ number_format(abs($row['variance']), 2) }}
                                            </div>
                                            <div class="text-[10px] text-amber-700">Wallet lower than expected</div>
                                        @endif
                                    </td>

                                    {{-- Status & Root Cause --}}
                                    <td class="py-3.5 px-4">
                                        @if(!empty($row['is_auto_debited_negative']))
                                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-black uppercase shadow-2xs" style="background-color: #7f1d1d; color: #ffffff;">
                                                <i class="fa fa-minus-circle"></i> Negative Balance Applied
                                            </span>
                                        @elseif($row['is_over_withdrawn'])
                                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-black uppercase bg-rose-600 text-white shadow-2xs" style="background-color: #e11d48; color: #ffffff;">
                                                <i class="fa fa-triangle-exclamation"></i> Over-Withdrawn
                                            </span>
                                        @elseif($row['is_excess_balance'])
                                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-black uppercase bg-amber-500 text-white shadow-2xs" style="background-color: #f59e0b; color: #ffffff;">
                                                <i class="fa fa-coins"></i> Excess Balance
                                            </span>
                                        @elseif($row['is_flagged'])
                                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-black uppercase bg-purple-100 text-purple-800 border border-purple-200">
                                                <i class="fa fa-circle-info"></i> {{ $row['status_label'] }}
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold uppercase bg-emerald-100 text-emerald-800">
                                                <i class="fa fa-check"></i> 100% Balanced
                                            </span>
                                        @endif

                                        @if(!empty($row['double_refund_refs']))
                                            <div class="mt-1 text-[10px] font-mono text-rose-700">
                                                Dup: {{ implode(', ', $row['double_refund_refs']) }}
                                            </div>
                                        @elseif($row['is_excess_balance'] && !$row['has_double_refund'])
                                            <div class="mt-1 text-[10px] text-amber-800">
                                                Unrecorded credit / manual admin adjustment
                                            </div>
                                        @endif
                                    </td>

                                    {{-- Action --}}
                                    <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                        <div class="inline-flex items-center justify-end gap-1.5">
                                            @if($row['variance'] > 0.50)
                                                <button
                                                    type="button"
                                                    wire:click="autoDebitSingleUser({{ $row['user_id'] }})"
                                                    wire:confirm="Auto-debit ₦{{ number_format($row['variance'], 2) }} from {{ $row['name'] }}? Their wallet balance will be adjusted from ₦{{ number_format($row['actual_balance'], 2) }} to {{ $row['expected_balance'] < 0 ? '-₦' . number_format(abs($row['expected_balance']), 2) : '₦' . number_format($row['expected_balance'], 2) }}."
                                                    class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-xl font-extrabold text-[11px] text-white transition shadow-2xs cursor-pointer"
                                                    style="background-color: #e11d48; color: #ffffff;"
                                                    title="Remove excess/failed balance (adds negative balance if wallet is not up to amount)"
                                                >
                                                    <i class="fa fa-minus-circle"></i>
                                                    <span>Auto-Debit (-₦{{ number_format($row['variance'], 2) }})</span>
                                                </button>
                                            @endif

                                            <a href="{{ route('admin.users.show', $row['hash_id']) }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs transition shadow-2xs">
                                                <span>Inspect</span>
                                                <i class="fa fa-arrow-right text-[10px]"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center py-10 text-slate-400 text-xs">
                                        <i class="fa fa-shield-check text-2xl text-emerald-500 block mb-2"></i>
                                        No merchants matched the selected reconciliation filter.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        {{-- TAB 1: PALMPAY PENDING SETTLEMENTS --}}
        @if($activeTab === 'pending_settlements')
            <div class="p-4 sm:p-6 space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <h4 class="font-black text-sm text-slate-900 flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                            <span>PalmPay 24-Hour Settlement Maturation Queue</span>
                        </h4>
                        <p class="text-xs text-slate-500">
                            Deposits collected through PalmPay remain locked for 24 hours before auto-settling into the merchant's withdrawable balance.
                        </p>
                    </div>
                    <div class="w-full sm:w-64">
                        <input type="text" wire:model.live.debounce.300ms="searchPending" placeholder="Search merchant, email, ref..." class="w-full text-xs rounded-xl border border-slate-200 px-3 py-2 bg-slate-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-amber-500">
                    </div>
                </div>

                <div class="overflow-x-auto rounded-xl border border-slate-200 shadow-2xs">
                    <table class="min-w-[760px] w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="bg-slate-50 text-slate-600 font-bold uppercase tracking-wider text-[11px] border-b border-slate-200">
                                <th class="py-3 px-4">ID</th>
                                <th class="py-3 px-4">Merchant</th>
                                <th class="py-3 px-4">Reference</th>
                                <th class="py-3 px-4">Amount</th>
                                <th class="py-3 px-4">Received At</th>
                                <th class="py-3 px-4">Matures At (Auto-Release)</th>
                                <th class="py-3 px-4">Status</th>
                                <th class="py-3 px-4 text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                            @forelse($pendingSettlementsList as $item)
                                <tr class="hover:bg-amber-50/40 transition">
                                    <td class="py-3 px-4 font-mono text-slate-500">#{{ $item->id }}</td>
                                    <td class="py-3 px-4">
                                        <div class="font-bold text-slate-900">
                                            {{ $item->user->first_name ?? 'User' }} {{ $item->user->last_name ?? '' }}
                                        </div>
                                        <div class="text-[11px] text-slate-400 font-mono">{{ $item->user->email ?? 'N/A' }}</div>
                                    </td>
                                    <td class="py-3 px-4 font-mono text-slate-600 text-[11px]">{{ $item->reference }}</td>
                                    <td class="py-3 px-4 font-black text-amber-700 text-sm">₦{{ number_format($item->amount, 2) }}</td>
                                    <td class="py-3 px-4 whitespace-nowrap text-slate-500 text-[11px]">
                                        {{ $item->created_at ? $item->created_at->format('M d, Y • H:i') : 'N/A' }}
                                    </td>
                                    <td class="py-3 px-4 whitespace-nowrap">
                                        @if($item->matures_at)
                                            @if($item->matures_at->isPast())
                                                <span class="inline-flex items-center gap-1 text-emerald-600 font-bold bg-emerald-50 px-2 py-0.5 rounded-md text-[11px]">
                                                    <i class="fa fa-check"></i> Ready to Release
                                                </span>
                                            @else
                                                <span class="inline-flex items-center gap-1 text-amber-700 font-semibold bg-amber-50 px-2 py-0.5 rounded-md text-[11px]">
                                                    <i class="fa fa-clock"></i> Unlocks in {{ $item->matures_at->diffForHumans(['parts' => 2, 'syntax' => \Carbon\CarbonInterface::DIFF_ABSOLUTE]) }}
                                                </span>
                                            @endif
                                        @else
                                            <span class="text-slate-400">24h from deposit</span>
                                        @endif
                                    </td>
                                    <td class="py-3 px-4">
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-amber-100 text-amber-800 border border-amber-200">
                                            Pending
                                        </span>
                                    </td>
                                    <td class="py-3 px-4 text-right">
                                        <button type="button" wire:click="forceSettle({{ $item->id }})" wire:confirm="Are you sure you want to manually release this ₦{{ number_format($item->amount, 2) }} settlement now?" class="px-2.5 py-1 bg-emerald-600 hover:bg-emerald-700 text-white text-[11px] font-bold rounded-lg transition shadow-2xs">
                                            Release Now
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center py-10 text-slate-400 text-xs">
                                        <i class="fa fa-check-circle text-2xl text-emerald-500 block mb-2"></i>
                                        No pending settlements found. All PalmPay deposits have matured and released!
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($pendingSettlementsList instanceof \Illuminate\Pagination\LengthAwarePaginator)
                    <div class="pt-2">
                        {{ $pendingSettlementsList->links() }}
                    </div>
                @endif
            </div>
        @endif

        {{-- TAB 2: INFLOW (CREDITS) --}}
        @if($activeTab === 'inflow')
            <div class="p-4 sm:p-6 space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <h4 class="font-black text-sm text-slate-900 flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                            <span>Money In (Credits / Customer Collections)</span>
                        </h4>
                        <p class="text-xs text-slate-500">All incoming payments, wallet funding, and collections received by PalmPay.</p>
                    </div>
                    <div class="w-full sm:w-64">
                        <input type="text" wire:model.live.debounce.300ms="searchInflow" placeholder="Search reference, message..." class="w-full text-xs rounded-xl border border-slate-200 px-3 py-2 bg-slate-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    </div>
                </div>

                <div class="overflow-x-auto rounded-xl border border-slate-200 shadow-2xs">
                    <table class="min-w-[760px] w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="bg-slate-50 text-slate-600 font-bold uppercase tracking-wider text-[11px] border-b border-slate-200">
                                <th class="py-3 px-4">Date</th>
                                <th class="py-3 px-4">User / Merchant</th>
                                <th class="py-3 px-4">Reference</th>
                                <th class="py-3 px-4">Source</th>
                                <th class="py-3 px-4">Amount</th>
                                <th class="py-3 px-4">Fee Retained</th>
                                <th class="py-3 px-4">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                            @forelse($inflowList as $tx)
                                <tr class="hover:bg-emerald-50/30 transition">
                                    <td class="py-3 px-4 whitespace-nowrap text-slate-500 text-[11px]">
                                        {{ $tx->created_at ? $tx->created_at->format('M d, Y • H:i') : 'N/A' }}
                                    </td>
                                    <td class="py-3 px-4">
                                        <div class="font-bold text-slate-900">{{ $tx->user->first_name ?? 'User' }} {{ $tx->user->last_name ?? '' }}</div>
                                        <div class="text-[11px] text-slate-400 font-mono">{{ $tx->user->email ?? 'N/A' }}</div>
                                    </td>
                                    <td class="py-3 px-4 font-mono text-slate-600 text-[11px]">{{ $tx->reference }}</td>
                                    <td class="py-3 px-4">
                                        <span class="px-2 py-0.5 rounded-md text-[10px] font-bold uppercase bg-slate-100 text-slate-700">
                                            {{ str_replace('_', ' ', $tx->source ?? 'transfer') }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-4 font-black text-emerald-700 text-sm">₦{{ number_format($tx->amount, 2) }}</td>
                                    <td class="py-3 px-4 font-bold text-indigo-600">₦{{ number_format($tx->fee, 2) }}</td>
                                    <td class="py-3 px-4">
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase bg-emerald-100 text-emerald-800">
                                            {{ $tx->status }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-10 text-slate-400 text-xs">
                                        No inflow transactions found for the selected period.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($inflowList instanceof \Illuminate\Pagination\LengthAwarePaginator)
                    <div class="pt-2">
                        {{ $inflowList->links() }}
                    </div>
                @endif
            </div>
        @endif

        {{-- TAB 3: OUTFLOW (DEBITS) --}}
        @if($activeTab === 'outflow')
            <div class="p-4 sm:p-6 space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <h4 class="font-black text-sm text-slate-900 flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-rose-500"></span>
                            <span>Money Out (Debits / Merchant Bank Withdrawals)</span>
                        </h4>
                        <p class="text-xs text-slate-500">Funds disbursed out of your PalmPay master wallet to merchant bank accounts.</p>
                    </div>
                    <div class="w-full sm:w-64">
                        <input type="text" wire:model.live.debounce.300ms="searchOutflow" placeholder="Search reference, beneficiary..." class="w-full text-xs rounded-xl border border-slate-200 px-3 py-2 bg-slate-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-rose-500">
                    </div>
                </div>

                <div class="overflow-x-auto rounded-xl border border-slate-200 shadow-2xs">
                    <table class="min-w-[760px] w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="bg-slate-50 text-slate-600 font-bold uppercase tracking-wider text-[11px] border-b border-slate-200">
                                <th class="py-3 px-4">Date</th>
                                <th class="py-3 px-4">User</th>
                                <th class="py-3 px-4">Reference</th>
                                <th class="py-3 px-4">Description / Beneficiary</th>
                                <th class="py-3 px-4">Amount Out</th>
                                <th class="py-3 px-4">Fee Charged</th>
                                <th class="py-3 px-4">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                            @forelse($outflowList as $tx)
                                <tr class="hover:bg-rose-50/30 transition">
                                    <td class="py-3 px-4 whitespace-nowrap text-slate-500 text-[11px]">
                                        {{ $tx->created_at ? $tx->created_at->format('M d, Y • H:i') : 'N/A' }}
                                    </td>
                                    <td class="py-3 px-4">
                                        <div class="font-bold text-slate-900">{{ $tx->user->first_name ?? 'User' }} {{ $tx->user->last_name ?? '' }}</div>
                                        <div class="text-[11px] text-slate-400 font-mono">{{ $tx->user->email ?? 'N/A' }}</div>
                                    </td>
                                    <td class="py-3 px-4 font-mono text-slate-600 text-[11px]">{{ $tx->reference }}</td>
                                    <td class="py-3 px-4 text-slate-700 text-xs max-w-xs truncate">{{ $tx->message }}</td>
                                    <td class="py-3 px-4 font-black text-rose-700 text-sm">₦{{ number_format($tx->amount, 2) }}</td>
                                    <td class="py-3 px-4 font-bold text-emerald-600">₦{{ number_format($tx->fee, 2) }}</td>
                                    <td class="py-3 px-4">
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase bg-rose-100 text-rose-800">
                                            {{ $tx->status }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-10 text-slate-400 text-xs">
                                        No outflow transactions found for the selected period.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($outflowList instanceof \Illuminate\Pagination\LengthAwarePaginator)
                    <div class="pt-2">
                        {{ $outflowList->links() }}
                    </div>
                @endif
            </div>
        @endif

        {{-- TAB 4: MERCHANT WALLET BALANCES --}}
        @if($activeTab === 'merchant_wallets')
            <div class="p-4 sm:p-6 space-y-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h4 class="font-black text-sm text-slate-900 flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-indigo-500"></span>
                            <span>Active Merchant Wallet Balances & Platform Liabilities</span>
                        </h4>
                        <p class="text-xs text-slate-500">Individual wallet totals showing withdrawable vs maturing locked balances.</p>
                    </div>
                </div>

                <div class="overflow-x-auto rounded-xl border border-slate-200 shadow-2xs">
                    <table class="min-w-[760px] w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="bg-slate-50 text-slate-600 font-bold uppercase tracking-wider text-[11px] border-b border-slate-200">
                                <th class="py-3 px-4">User ID</th>
                                <th class="py-3 px-4">Merchant Name</th>
                                <th class="py-3 px-4">Email</th>
                                <th class="py-3 px-4">Total Wallet Balance</th>
                                <th class="py-3 px-4 text-emerald-700">Withdrawable Balance</th>
                                <th class="py-3 px-4 text-amber-700">Locked / Maturing</th>
                                <th class="py-3 px-4">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                            @forelse($merchantWalletsList as $u)
                                @php
                                    $locked = max(0, (float)$u->wallet_balance - (float)$u->withdrawable_balance);
                                @endphp
                                <tr class="hover:bg-slate-50 transition">
                                    <td class="py-3 px-4 font-mono text-slate-500">#{{ $u->id }}</td>
                                    <td class="py-3 px-4 font-bold text-slate-900">{{ $u->first_name }} {{ $u->last_name }}</td>
                                    <td class="py-3 px-4 font-mono text-slate-500 text-[11px]">{{ $u->email }}</td>
                                    <td class="py-3 px-4 font-black text-slate-900 text-sm">₦{{ number_format($u->wallet_balance, 2) }}</td>
                                    <td class="py-3 px-4 font-bold text-emerald-600">₦{{ number_format($u->withdrawable_balance, 2) }}</td>
                                    <td class="py-3 px-4 font-bold text-amber-600">
                                        @if($locked > 0)
                                            <span class="inline-flex items-center gap-1 bg-amber-50 text-amber-700 px-2 py-0.5 rounded-md text-[11px]">
                                                <i class="fa fa-lock text-[9px]"></i> ₦{{ number_format($locked, 2) }}
                                            </span>
                                        @else
                                            <span class="text-slate-400">₦0.00</span>
                                        @endif
                                    </td>
                                    <td class="py-3 px-4">
                                        <a href="{{ route('admin.users.show', $u->hash_id ?? $u->id) }}" class="text-indigo-600 hover:text-indigo-800 font-bold text-xs flex items-center gap-1">
                                            <span>Inspect</span>
                                            <i class="fa fa-arrow-right text-[10px]"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-10 text-slate-400 text-xs">
                                        No merchants with active balances found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($merchantWalletsList instanceof \Illuminate\Pagination\LengthAwarePaginator)
                    <div class="pt-2">
                        {{ $merchantWalletsList->links() }}
                    </div>
                @endif
            </div>
        @endif

        {{-- TAB 5: FAILED PAYMENTS --}}
        @if($activeTab === 'failed_payments')
            <div class="p-4 sm:p-6 space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <h4 class="font-black text-sm text-slate-900 flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-rose-500"></span>
                            <span>Failed & Cancelled Transactions</span>
                        </h4>
                        <p class="text-xs text-slate-500">Transactions that failed or were cancelled, leading to unrealized fees.</p>
                    </div>
                    <div class="w-full sm:w-64">
                        <input type="text" wire:model.live.debounce.300ms="searchFailed" placeholder="Search reference, order no..." class="w-full text-xs rounded-xl border border-slate-200 px-3 py-2 bg-slate-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-rose-500">
                    </div>
                </div>

                <div class="overflow-x-auto rounded-xl border border-slate-200 shadow-2xs">
                    <table class="min-w-[760px] w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="bg-slate-50 text-slate-600 font-bold uppercase tracking-wider text-[11px] border-b border-slate-200">
                                <th class="py-3 px-4">Date</th>
                                <th class="py-3 px-4">Merchant</th>
                                <th class="py-3 px-4">Reference</th>
                                <th class="py-3 px-4">PalmPay Order</th>
                                <th class="py-3 px-4">Amount</th>
                                <th class="py-3 px-4 text-rose-600">Unrealized Fee</th>
                                <th class="py-3 px-4">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                            @forelse($failedList as $f)
                                <tr class="hover:bg-rose-50/20 transition">
                                    <td class="py-3 px-4 whitespace-nowrap text-slate-500 text-[11px]">
                                        {{ $f->created_at ? $f->created_at->format('M d, Y • H:i') : 'N/A' }}
                                    </td>
                                    <td class="py-3 px-4 font-bold text-slate-900">
                                        {{ $f->merchant->first_name ?? 'User' }} {{ $f->merchant->last_name ?? '' }}
                                    </td>
                                    <td class="py-3 px-4 font-mono text-slate-600 text-[11px]">{{ $f->reference }}</td>
                                    <td class="py-3 px-4 font-mono text-slate-500 text-[11px]">{{ $f->palmpay_order_no ?: ($f->provider_reference ?: 'N/A') }}</td>
                                    <td class="py-3 px-4 font-black text-slate-900 text-sm">₦{{ number_format($f->amount / 100, 2) }}</td>
                                    <td class="py-3 px-4 font-bold text-rose-600">₦{{ number_format($f->fee / 100, 2) }}</td>
                                    <td class="py-3 px-4">
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase bg-rose-100 text-rose-800">
                                            {{ $f->status }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-10 text-slate-400 text-xs">
                                        <i class="fa fa-circle-check text-2xl text-emerald-500 block mb-2"></i>
                                        No failed payments found for the selected period.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($failedList instanceof \Illuminate\Pagination\LengthAwarePaginator)
                    <div class="pt-2">
                        {{ $failedList->links() }}
                    </div>
                @endif
            </div>
        @endif

    </div>

</div>
