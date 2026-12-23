<div class="p-2 sm:p-4 lg:p-6 bg-slate-50/70 min-h-screen space-y-6 w-full max-w-full overflow-hidden">

    {{-- TOP HEADER & VERDICT BANNER --}}
    @php
        $net = (float) ($summary['total_net_profit'] ?? 0);
        $isGaining = $net > 0.005;
        $isLosing = $net < -0.005;
    @endphp

    <div class="rounded-2xl sm:rounded-3xl p-5 sm:p-7 text-white shadow-xl relative overflow-hidden"
         style="background: {{ $isLosing ? 'linear-gradient(135deg, #4c0519 0%, #881337 50%, #0f172a 100%)' : 'linear-gradient(135deg, #022c22 0%, #064e3b 50%, #0f172a 100%)' }}; color: #ffffff;">
        <div class="absolute right-0 top-0 translate-x-12 -translate-y-12 w-72 h-72 {{ $isLosing ? 'bg-rose-500/20' : 'bg-emerald-400/15' }} rounded-full blur-3xl pointer-events-none"></div>

        <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-5 relative z-10">
            <div class="space-y-2">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-black uppercase tracking-wider {{ $isLosing ? 'bg-rose-500/25 text-rose-200 border border-rose-400/40' : ($isGaining ? 'bg-emerald-500/25 text-emerald-200 border border-emerald-400/40' : 'bg-slate-700 text-slate-200') }}">
                        <span class="w-2 h-2 rounded-full {{ $isLosing ? 'bg-rose-400 animate-ping' : ($isGaining ? 'bg-emerald-400 animate-pulse' : 'bg-slate-400') }}"></span>
                        @if($isGaining)
                            WE ARE GAINING ({{ $periodLabel }})
                        @elseif($isLosing)
                            WE ARE LOSING ({{ $periodLabel }})
                        @else
                            BREAK-EVEN ({{ $periodLabel }})
                        @endif
                    </span>
                    <span class="text-xs font-mono text-slate-300 bg-white/10 px-2.5 py-1 rounded-full">
                        {{ number_format($summary['total_count'] ?? 0) }} Transactions Audited
                    </span>
                </div>

                <h1 class="text-2xl sm:text-3xl font-black tracking-tight text-white">
                    Income Log — Our Charge vs. PalmPay Charge
                </h1>
                <p class="text-xs sm:text-sm text-slate-300 max-w-2xl">
                    Per-transaction profit &amp; loss ledger comparing what <strong>we charge merchants</strong> against what <strong>PalmPay charges us</strong> for every Money In (collection) and Money Out (payout).
                </p>
            </div>

            {{-- Big Net Profit/Loss Readout --}}
            <div class="bg-black/25 border border-white/15 backdrop-blur-sm rounded-2xl p-4 sm:p-5 min-w-[260px] shrink-0">
                <div class="text-[11px] font-bold uppercase tracking-wider {{ $isLosing ? 'text-rose-300' : 'text-emerald-300' }}">
                    Net Income ({{ $periodLabel }})
                </div>
                <div class="text-3xl sm:text-4xl font-black mt-1 tracking-tight {{ $isLosing ? 'text-rose-300' : 'text-emerald-300' }}">
                    {{ $net >= 0 ? '+₦' . number_format($net, 2) : '-₦' . number_format(abs($net), 2) }}
                </div>
                <div class="mt-2 flex items-center justify-between text-xs text-slate-300 border-t border-white/10 pt-2">
                    <span>Net Margin: <strong class="text-white">{{ number_format($summary['margin_percent'] ?? 0, 1) }}%</strong></span>
                    <button
                        type="button"
                        wire:click="$toggle('showTariffConfig')"
                        class="text-xs font-extrabold text-amber-300 hover:text-amber-200 underline cursor-pointer"
                    >
                        <i class="fa fa-sliders mr-1"></i> PalmPay Rates
                    </button>
                </div>
            </div>
        </div>

        {{-- Period Filter Bar --}}
        <div class="mt-5 pt-4 border-t border-white/15 flex flex-wrap items-center justify-between gap-3 relative z-10">
            <div class="inline-flex flex-wrap rounded-xl bg-black/30 p-1 border border-white/10 gap-1">
                @foreach([
                    'today' => 'Today',
                    'this_week' => 'This Week',
                    'this_month' => 'This Month',
                    'last_month' => 'Last Month',
                    'all_time' => 'All Time',
                ] as $key => $label)
                    <button
                        type="button"
                        wire:click="setPeriod('{{ $key }}')"
                        class="px-3 py-1.5 rounded-lg text-xs font-bold transition cursor-pointer {{ $period === $key ? 'bg-emerald-500 text-slate-950 shadow-sm' : 'text-slate-200 hover:bg-white/10' }}"
                    >
                        {{ $label }}
                    </button>
                @endforeach
            </div>

            <div class="flex items-center gap-2">
                <select wire:model.live="selectedMonth" class="rounded-xl bg-slate-900/90 border border-slate-600 text-white text-xs font-bold px-3 py-2 focus:ring-2 focus:ring-emerald-400">
                    @foreach($availableMonths as $ym => $label)
                        <option value="{{ $ym }}">{{ $label }}</option>
                    @endforeach
                </select>

                <button
                    type="button"
                    wire:click="$toggle('showTariffConfig')"
                    class="px-3.5 py-2 rounded-xl text-xs font-extrabold bg-white/10 hover:bg-white/20 border border-white/20 text-white transition cursor-pointer flex items-center gap-1.5"
                >
                    <i class="fa fa-gear"></i>
                    <span>Configure PalmPay Rates</span>
                </button>
            </div>
        </div>
    </div>

    {{-- COLLAPSIBLE PALMPAY TARIFF CONFIGURATOR --}}
    @if($showTariffConfig)
        <div class="bg-white rounded-2xl border-2 border-indigo-200 shadow-md p-5 sm:p-6 space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <div>
                    <h3 class="text-sm sm:text-base font-black text-slate-900 flex items-center gap-2">
                        <i class="fa fa-sliders text-indigo-600"></i>
                        <span>PalmPay Provider Charge Tariff Settings</span>
                    </h3>
                    <p class="text-xs text-slate-500 mt-0.5">
                        If PalmPay returns an exact fee in a webhook payload, we use that exact value automatically. Otherwise, we calculate PalmPay's charge using your tariff rates below.
                    </p>
                </div>
                <button type="button" wire:click="$set('showTariffConfig', false)" class="text-slate-400 hover:text-slate-700 p-1.5 cursor-pointer">
                    <i class="fa fa-times"></i>
                </button>
            </div>

            <form wire:submit.prevent="saveTariffSettings" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                {{-- PalmPay Virtual Account / Transfer Collection --}}
                <div class="p-4 rounded-xl bg-emerald-50/50 border border-emerald-200/70 space-y-3">
                    <div class="text-xs font-black uppercase tracking-wider text-emerald-800">
                        <i class="fa fa-arrow-down-left mr-1"></i> PalmPay IN (Virtual Acct / Transfer)
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600">Percentage Fee (%)</label>
                        <input type="number" step="0.01" wire:model.defer="palmpayVaPercentage" class="mt-1 w-full rounded-lg border-slate-300 text-xs font-bold" />
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label class="block text-[11px] font-bold text-slate-600">Flat Fee (₦)</label>
                            <input type="number" step="0.01" wire:model.defer="palmpayVaFixed" class="mt-1 w-full rounded-lg border-slate-300 text-xs font-bold" />
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-slate-600">Max Cap (₦, 0=none)</label>
                            <input type="number" step="0.01" wire:model.defer="palmpayVaCap" class="mt-1 w-full rounded-lg border-slate-300 text-xs font-bold" />
                        </div>
                    </div>
                </div>

                {{-- PalmPay Card Collection --}}
                <div class="p-4 rounded-xl bg-indigo-50/50 border border-indigo-200/70 space-y-3">
                    <div class="text-xs font-black uppercase tracking-wider text-indigo-800">
                        <i class="fa fa-credit-card mr-1"></i> PalmPay IN (Card Payments)
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600">Percentage Fee (%)</label>
                        <input type="number" step="0.01" wire:model.defer="palmpayCardPercentage" class="mt-1 w-full rounded-lg border-slate-300 text-xs font-bold" />
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label class="block text-[11px] font-bold text-slate-600">Flat Fee (₦)</label>
                            <input type="number" step="0.01" wire:model.defer="palmpayCardFixed" class="mt-1 w-full rounded-lg border-slate-300 text-xs font-bold" />
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-slate-600">Max Cap (₦, 0=none)</label>
                            <input type="number" step="0.01" wire:model.defer="palmpayCardCap" class="mt-1 w-full rounded-lg border-slate-300 text-xs font-bold" />
                        </div>
                    </div>
                </div>

                {{-- PalmPay Bank Payout --}}
                <div class="p-4 rounded-xl bg-rose-50/50 border border-rose-200/70 space-y-3">
                    <div class="text-xs font-black uppercase tracking-wider text-rose-800">
                        <i class="fa fa-arrow-up-right mr-1"></i> PalmPay OUT (Bank Payouts)
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600">Flat Fee per Payout (₦)</label>
                        <input type="number" step="0.01" wire:model.defer="palmpayPayoutFixed" class="mt-1 w-full rounded-lg border-slate-300 text-xs font-bold" />
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600">Percentage Fee (%)</label>
                        <input type="number" step="0.01" wire:model.defer="palmpayPayoutPercentage" class="mt-1 w-full rounded-lg border-slate-300 text-xs font-bold" />
                    </div>
                    <div class="pt-1">
                        <button type="submit" class="w-full py-2.5 px-4 rounded-xl font-extrabold text-xs uppercase text-white shadow-sm cursor-pointer" style="background-color: #4f46e5; color: #ffffff;">
                            <i class="fa fa-floppy-disk mr-1"></i> Save PalmPay Rates &amp; Recalculate
                        </button>
                    </div>
                </div>
            </form>
        </div>
    @endif

    {{-- PALMPAY LIVE ACCOUNT BALANCE (TOTAL, SETTLED & NON-SETTLED) --}}
    @if(!empty($palmpayBalance))
        <div class="bg-slate-900 text-white rounded-2xl p-4 sm:p-5 border border-slate-800 shadow-md" style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); color: #ffffff;">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-3 border-b border-slate-700/80">
                <div class="flex items-center gap-2 flex-wrap">
                    <span class="text-xs font-black uppercase tracking-wider text-emerald-300">
                        <i class="fa fa-building-columns mr-1"></i> Total Amount on PalmPay (Settled &amp; Non-Settled)
                    </span>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold border {{ ($palmpayBalance['source'] ?? '') === 'palmpay_api' ? 'bg-emerald-500/20 text-emerald-300 border-emerald-500/30' : 'bg-amber-500/20 text-amber-300 border-amber-500/30' }}">
                        {{ ($palmpayBalance['source'] ?? '') === 'palmpay_api' ? 'Live PalmPay API' : 'Saved / Fallback' }}
                    </span>
                </div>
                <div class="flex items-center gap-2">
                    @if(!empty($palmpayBalance['synced_at']))
                        <span class="text-[11px] text-slate-400">Synced: {{ $palmpayBalance['synced_at'] }}</span>
                    @endif
                    <button type="button" wire:click="refreshPalmpayBalance" class="px-3 py-1 rounded-lg bg-white/10 hover:bg-white/20 text-white font-bold text-[11px] transition cursor-pointer">
                        <i class="fa fa-rotate-right mr-1" wire:loading.class="fa-spin" wire:target="refreshPalmpayBalance"></i> Sync Live
                    </button>
                    <a href="{{ route('admin.cash-flow') }}" class="px-3 py-1 rounded-lg bg-emerald-500/20 hover:bg-emerald-500/30 text-emerald-300 font-bold text-[11px] transition">
                        Manage →
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 mt-3">
                <div class="rounded-xl bg-black/25 border border-slate-700 p-3.5">
                    <div class="text-[11px] font-bold uppercase text-slate-400">Total PalmPay Balance</div>
                    <div class="text-2xl font-black text-white mt-0.5">₦{{ number_format($palmpayBalance['total_balance'] ?? 0, 2) }}</div>
                    <div class="text-[10px] text-slate-400 mt-1">Settled + Non-Settled combined</div>
                </div>
                <div class="rounded-xl bg-emerald-500/10 border border-emerald-500/30 p-3.5">
                    <div class="text-[11px] font-bold uppercase text-emerald-300">Settled Balance (Available)</div>
                    <div class="text-2xl font-black text-emerald-400 mt-0.5">₦{{ number_format($palmpayBalance['settled_balance'] ?? 0, 2) }}</div>
                    <div class="text-[10px] text-emerald-200/80 mt-1">Available for bank payouts</div>
                </div>
                <div class="rounded-xl bg-amber-500/10 border border-amber-500/30 p-3.5">
                    <div class="text-[11px] font-bold uppercase text-amber-300">Non-Settled Balance</div>
                    <div class="text-2xl font-black text-amber-400 mt-0.5">₦{{ number_format($palmpayBalance['unsettled_balance'] ?? 0, 2) }}</div>
                    <div class="text-[10px] text-amber-200/80 mt-1">Awaiting PalmPay settlement</div>
                </div>
            </div>
        </div>
    @endif

    {{-- 4 KPI SUMMARY CARDS --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        {{-- Card 1: Total Charge We Took --}}
        <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm">
            <div class="flex items-center justify-between text-xs font-bold uppercase tracking-wider text-emerald-700">
                <span>Charge We Took (Gross)</span>
                <span class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center"><i class="fa fa-coins"></i></span>
            </div>
            <div class="text-2xl font-black text-slate-900 mt-2">
                ₦{{ number_format($summary['total_our_charge'] ?? 0, 2) }}
            </div>
            <div class="mt-3 pt-2.5 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-500">
                <span>IN: <strong class="text-emerald-700">₦{{ number_format($summary['in_our_charge'] ?? 0, 2) }}</strong></span>
                <span>OUT: <strong class="text-indigo-700">₦{{ number_format($summary['out_our_charge'] ?? 0, 2) }}</strong></span>
            </div>
        </div>

        {{-- Card 2: Total PalmPay Charge --}}
        <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm">
            <div class="flex items-center justify-between text-xs font-bold uppercase tracking-wider text-amber-700">
                <span>PalmPay Charge (Cost)</span>
                <span class="w-8 h-8 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center"><i class="fa fa-building-columns"></i></span>
            </div>
            <div class="text-2xl font-black text-amber-700 mt-2">
                -₦{{ number_format($summary['total_palmpay_charge'] ?? 0, 2) }}
            </div>
            <div class="mt-3 pt-2.5 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-500">
                <span>IN Cost: <strong class="text-slate-800">₦{{ number_format($summary['in_palmpay_charge'] ?? 0, 2) }}</strong></span>
                <span>OUT Cost: <strong class="text-slate-800">₦{{ number_format($summary['out_palmpay_charge'] ?? 0, 2) }}</strong></span>
            </div>
        </div>

        {{-- Card 3: Net Profit / Loss --}}
        <div class="bg-white rounded-2xl p-5 border {{ $isLosing ? 'border-rose-300 bg-rose-50/20' : 'border-emerald-300 bg-emerald-50/20' }} shadow-sm">
            <div class="flex items-center justify-between text-xs font-bold uppercase tracking-wider {{ $isLosing ? 'text-rose-700' : 'text-emerald-700' }}">
                <span>Net Profit / Loss</span>
                <span class="w-8 h-8 rounded-xl {{ $isLosing ? 'bg-rose-100 text-rose-600' : 'bg-emerald-100 text-emerald-600' }} flex items-center justify-center">
                    <i class="fa {{ $isLosing ? 'fa-arrow-trend-down' : 'fa-arrow-trend-up' }}"></i>
                </span>
            </div>
            <div class="text-2xl font-black mt-2 {{ $isLosing ? 'text-rose-600' : 'text-emerald-700' }}">
                {{ $net >= 0 ? '+₦' . number_format($net, 2) : '-₦' . number_format(abs($net), 2) }}
            </div>
            <div class="mt-3 pt-2.5 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-600">
                <span>IN Net: <strong class="{{ ($summary['in_net_profit'] ?? 0) < 0 ? 'text-rose-600' : 'text-emerald-700' }}">{{ ($summary['in_net_profit'] ?? 0) >= 0 ? '+₦' . number_format($summary['in_net_profit'] ?? 0, 2) : '-₦' . number_format(abs($summary['in_net_profit'] ?? 0), 2) }}</strong></span>
                <span>OUT Net: <strong class="{{ ($summary['out_net_profit'] ?? 0) < 0 ? 'text-rose-600' : 'text-emerald-700' }}">{{ ($summary['out_net_profit'] ?? 0) >= 0 ? '+₦' . number_format($summary['out_net_profit'] ?? 0, 2) : '-₦' . number_format(abs($summary['out_net_profit'] ?? 0), 2) }}</strong></span>
            </div>
        </div>

        {{-- Card 4: Gaining vs Losing Transactions --}}
        <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm">
            <div class="flex items-center justify-between text-xs font-bold uppercase tracking-wider text-slate-600">
                <span>Profit vs. Loss Txns</span>
                <span class="w-8 h-8 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center"><i class="fa fa-scale-balanced"></i></span>
            </div>
            <div class="mt-2 flex items-baseline gap-3">
                <span class="text-xl font-black text-emerald-600">{{ number_format($summary['gaining_count'] ?? 0) }} <span class="text-xs font-bold">Gaining</span></span>
                <span class="text-slate-300">/</span>
                <span class="text-xl font-black text-rose-600">{{ number_format($summary['losing_count'] ?? 0) }} <span class="text-xs font-bold">Losing</span></span>
            </div>
            <div class="mt-3 pt-2.5 border-t border-slate-100 flex items-center justify-between text-[11px]">
                <span class="text-rose-600 font-bold">Loss on Losing Txns: -₦{{ number_format($summary['total_loss_on_losing_txns'] ?? 0, 2) }}</span>
                <button type="button" wire:click="$set('outcome', 'losing')" class="text-rose-700 font-extrabold hover:underline cursor-pointer">
                    Inspect →
                </button>
            </div>
        </div>
    </div>

    {{-- IN vs OUT BREAKDOWN STRIP --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200 p-4 flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 border border-emerald-200 flex items-center justify-center">
                    <i class="fa fa-arrow-down-left"></i>
                </div>
                <div>
                    <div class="text-xs font-black uppercase text-slate-900">Money IN (Collections) — {{ number_format($summary['in_count'] ?? 0) }} txns</div>
                    <div class="text-[11px] text-slate-500">Volume: <strong class="text-slate-800">₦{{ number_format($summary['in_volume'] ?? 0, 2) }}</strong></div>
                </div>
            </div>
            <div class="flex items-center gap-4 text-xs">
                <div><span class="text-slate-400 block text-[10px] uppercase font-bold">Our Fee</span><strong class="text-emerald-700">₦{{ number_format($summary['in_our_charge'] ?? 0, 2) }}</strong></div>
                <div><span class="text-slate-400 block text-[10px] uppercase font-bold">PalmPay</span><strong class="text-amber-700">₦{{ number_format($summary['in_palmpay_charge'] ?? 0, 2) }}</strong></div>
                <div>
                    <span class="text-slate-400 block text-[10px] uppercase font-bold">Net</span>
                    <strong class="{{ ($summary['in_net_profit'] ?? 0) < 0 ? 'text-rose-600' : 'text-emerald-700' }}">
                        {{ ($summary['in_net_profit'] ?? 0) >= 0 ? '+₦' . number_format($summary['in_net_profit'] ?? 0, 2) : '-₦' . number_format(abs($summary['in_net_profit'] ?? 0), 2) }}
                    </strong>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-4 flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-rose-50 text-rose-600 border border-rose-200 flex items-center justify-center">
                    <i class="fa fa-arrow-up-right"></i>
                </div>
                <div>
                    <div class="text-xs font-black uppercase text-slate-900">Money OUT (Payouts) — {{ number_format($summary['out_count'] ?? 0) }} txns</div>
                    <div class="text-[11px] text-slate-500">Volume: <strong class="text-slate-800">₦{{ number_format($summary['out_volume'] ?? 0, 2) }}</strong></div>
                </div>
            </div>
            <div class="flex items-center gap-4 text-xs">
                <div><span class="text-slate-400 block text-[10px] uppercase font-bold">Our Fee</span><strong class="text-emerald-700">₦{{ number_format($summary['out_our_charge'] ?? 0, 2) }}</strong></div>
                <div><span class="text-slate-400 block text-[10px] uppercase font-bold">PalmPay</span><strong class="text-amber-700">₦{{ number_format($summary['out_palmpay_charge'] ?? 0, 2) }}</strong></div>
                <div>
                    <span class="text-slate-400 block text-[10px] uppercase font-bold">Net</span>
                    <strong class="{{ ($summary['out_net_profit'] ?? 0) < 0 ? 'text-rose-600' : 'text-emerald-700' }}">
                        {{ ($summary['out_net_profit'] ?? 0) >= 0 ? '+₦' . number_format($summary['out_net_profit'] ?? 0, 2) : '-₦' . number_format(abs($summary['out_net_profit'] ?? 0), 2) }}
                    </strong>
                </div>
            </div>
        </div>
    </div>

    {{-- PER-TRANSACTION INCOME LOG TABLE --}}
    <div class="bg-white rounded-2xl sm:rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
        {{-- Filter Toolbar --}}
        <div class="p-4 sm:p-5 border-b border-slate-100 flex flex-col lg:flex-row lg:items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-2">
                {{-- Direction Filter --}}
                <div class="inline-flex rounded-xl bg-slate-100 p-1 border border-slate-200 text-xs font-bold">
                    <button type="button" wire:click="$set('direction', 'all')" class="px-3 py-1.5 rounded-lg transition cursor-pointer {{ $direction === 'all' ? 'bg-white text-slate-900 shadow-2xs' : 'text-slate-600' }}">All ({{ $summary['total_count'] ?? 0 }})</button>
                    <button type="button" wire:click="$set('direction', 'in')" class="px-3 py-1.5 rounded-lg transition cursor-pointer {{ $direction === 'in' ? 'bg-emerald-600 text-white shadow-2xs' : 'text-slate-600' }}">IN ({{ $summary['in_count'] ?? 0 }})</button>
                    <button type="button" wire:click="$set('direction', 'out')" class="px-3 py-1.5 rounded-lg transition cursor-pointer {{ $direction === 'out' ? 'bg-rose-600 text-white shadow-2xs' : 'text-slate-600' }}">OUT ({{ $summary['out_count'] ?? 0 }})</button>
                </div>

                {{-- Outcome Filter --}}
                <div class="inline-flex rounded-xl bg-slate-100 p-1 border border-slate-200 text-xs font-bold">
                    <button type="button" wire:click="$set('outcome', 'all')" class="px-2.5 py-1.5 rounded-lg transition cursor-pointer {{ $outcome === 'all' ? 'bg-white text-slate-900 shadow-2xs' : 'text-slate-600' }}">All Outcomes</button>
                    <button type="button" wire:click="$set('outcome', 'gaining')" class="px-2.5 py-1.5 rounded-lg transition cursor-pointer {{ $outcome === 'gaining' ? 'bg-emerald-600 text-white shadow-2xs' : 'text-emerald-700' }}">Gaining ({{ $summary['gaining_count'] ?? 0 }})</button>
                    <button type="button" wire:click="$set('outcome', 'losing')" class="px-2.5 py-1.5 rounded-lg transition cursor-pointer {{ $outcome === 'losing' ? 'bg-rose-600 text-white shadow-2xs' : 'text-rose-700' }}">Losing ({{ $summary['losing_count'] ?? 0 }})</button>
                    <button type="button" wire:click="$set('outcome', 'breakeven')" class="px-2.5 py-1.5 rounded-lg transition cursor-pointer {{ $outcome === 'breakeven' ? 'bg-slate-700 text-white shadow-2xs' : 'text-slate-600' }}">Break-Even</button>
                </div>
            </div>

            <div class="w-full lg:w-72">
                <input
                    type="text"
                    wire:model.live.debounce.300ms="search"
                    placeholder="Search merchant, email, ref, bank..."
                    class="w-full text-xs rounded-xl border border-slate-200 px-3.5 py-2.5 bg-slate-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500"
                />
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-[1040px] w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50 text-slate-600 font-bold uppercase tracking-wider text-[11px] border-b border-slate-200">
                        <th class="py-3.5 px-4">Date</th>
                        <th class="py-3.5 px-4">Direction &amp; Channel</th>
                        <th class="py-3.5 px-4">Merchant &amp; Reference</th>
                        <th class="py-3.5 px-4 text-right">Txn Amount</th>
                        <th class="py-3.5 px-4 text-right text-emerald-700">Our Charge</th>
                        <th class="py-3.5 px-4 text-right text-amber-700">PalmPay Charge</th>
                        <th class="py-3.5 px-4 text-right">Net Gain / Loss</th>
                        <th class="py-3.5 px-4 text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                    @forelse($entries as $row)
                        <tr class="transition {{ $row['status'] === 'losing' ? 'bg-rose-50/40 hover:bg-rose-50/70' : 'hover:bg-slate-50' }}">
                            <td class="py-3 px-4 whitespace-nowrap text-[11px] text-slate-500">
                                {{ $row['date'] ? $row['date']->format('M d, Y') : 'N/A' }}
                                <div class="text-[10px] text-slate-400 font-mono">{{ $row['date'] ? $row['date']->format('H:i:s') : '' }}</div>
                            </td>

                            <td class="py-3 px-4 whitespace-nowrap">
                                @if($row['direction'] === 'in')
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[10px] font-black uppercase bg-emerald-100 text-emerald-800 border border-emerald-200">
                                        <i class="fa fa-arrow-down-left text-[9px]"></i> IN
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[10px] font-black uppercase bg-rose-100 text-rose-800 border border-rose-200">
                                        <i class="fa fa-arrow-up-right text-[9px]"></i> OUT
                                    </span>
                                @endif
                                <div class="text-xs font-bold text-slate-800 mt-1">{{ $row['channel'] }}</div>
                                <div class="text-[10px] text-slate-400 font-mono">{{ $row['provider'] }}</div>
                            </td>

                            <td class="py-3 px-4">
                                <a href="{{ route('admin.users.show', $row['merchant_hash_id']) }}" class="font-bold text-slate-900 hover:text-emerald-700 hover:underline">
                                    {{ $row['merchant_name'] }}
                                </a>
                                <div class="text-[11px] text-slate-500 font-mono">{{ $row['merchant_email'] }}</div>
                                <div class="text-[10px] text-slate-400 font-mono mt-0.5 truncate max-w-[260px]" title="{{ $row['reference'] }}">
                                    Ref: {{ $row['reference'] }}
                                </div>
                            </td>

                            <td class="py-3 px-4 text-right whitespace-nowrap font-black text-slate-900 text-sm">
                                ₦{{ number_format($row['amount'], 2) }}
                            </td>

                            <td class="py-3 px-4 text-right whitespace-nowrap">
                                <div class="font-black text-emerald-700 text-sm">
                                    ₦{{ number_format($row['our_charge'], 2) }}
                                </div>
                                <div class="text-[10px] text-slate-400">
                                    {{ $row['amount'] > 0 ? number_format(($row['our_charge'] / $row['amount']) * 100, 2) . '%' : '0%' }}
                                </div>
                            </td>

                            <td class="py-3 px-4 text-right whitespace-nowrap">
                                <div class="font-black text-amber-700 text-sm">
                                    -₦{{ number_format($row['palmpay_charge'], 2) }}
                                </div>
                                <span class="inline-block px-1.5 py-0.5 rounded text-[9px] font-bold uppercase {{ $row['fee_source'] === 'Exact' ? 'bg-indigo-100 text-indigo-700' : 'bg-slate-100 text-slate-500' }}">
                                    {{ $row['fee_source'] }}
                                </span>
                            </td>

                            <td class="py-3 px-4 text-right whitespace-nowrap">
                                @if($row['status'] === 'gaining')
                                    <div class="font-black text-emerald-600 text-sm">
                                        +₦{{ number_format($row['net_profit'], 2) }}
                                    </div>
                                @elseif($row['status'] === 'losing')
                                    <div class="font-black text-rose-600 text-sm">
                                        -₦{{ number_format(abs($row['net_profit']), 2) }}
                                    </div>
                                @else
                                    <div class="font-bold text-slate-500 text-sm">₦0.00</div>
                                @endif
                            </td>

                            <td class="py-3 px-4 text-center whitespace-nowrap">
                                @if($row['status'] === 'gaining')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-black uppercase bg-emerald-100 text-emerald-800 border border-emerald-200">
                                        <i class="fa fa-arrow-trend-up text-[9px]"></i> Gaining
                                    </span>
                                @elseif($row['status'] === 'losing')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-black uppercase text-white shadow-2xs" style="background-color: #e11d48; color: #ffffff;">
                                        <i class="fa fa-arrow-trend-down text-[9px]"></i> Losing
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold uppercase bg-slate-100 text-slate-600 border border-slate-200">
                                        Break-Even
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-12 text-center text-slate-400 text-xs">
                                <i class="fa fa-receipt text-2xl text-slate-300 block mb-2"></i>
                                No transactions found for the selected period and filters.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination Bar --}}
        @if($totalPages > 1)
            <div class="px-4 sm:px-6 py-4 bg-slate-50 border-t border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
                <div class="text-slate-500 font-medium">
                    Showing page <strong class="text-slate-900">{{ $currentPage }}</strong> of <strong class="text-slate-900">{{ $totalPages }}</strong> ({{ number_format($totalFiltered) }} matching transactions)
                </div>
                <div class="flex items-center gap-2">
                    <button
                        type="button"
                        wire:click="gotoPage({{ $currentPage - 1 }})"
                        @disabled($currentPage <= 1)
                        class="px-3 py-1.5 rounded-lg border border-slate-300 bg-white font-bold text-slate-700 disabled:opacity-40 cursor-pointer"
                    >
                        ← Previous
                    </button>
                    <button
                        type="button"
                        wire:click="gotoPage({{ $currentPage + 1 }})"
                        @disabled($currentPage >= $totalPages)
                        class="px-3 py-1.5 rounded-lg border border-slate-300 bg-white font-bold text-slate-700 disabled:opacity-40 cursor-pointer"
                    >
                        Next →
                    </button>
                </div>
            </div>
        @endif
    </div>
</div>

