<div class="p-4 lg:p-8 max-w-6xl mx-auto space-y-6">
    @php
        $kyb = auth()->user()->merchantKyb;
        $hasSettlement = (bool) (optional($kyb)->settlement_account_number && optional($kyb)->settlement_bank_id && optional($kyb)->settlement_account_name);
    @endphp

    <!-- Hero Balance & Payout Card -->
    <div class="relative overflow-hidden rounded-3xl p-6 sm:p-8 text-white shadow-xl border border-emerald-500/30"
         style="background: linear-gradient(135deg, #022c22 0%, #064e3b 50%, #059669 100%);">
        <div class="absolute -right-12 -top-12 w-56 h-56 bg-emerald-400/15 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -left-12 -bottom-12 w-48 h-48 bg-teal-300/10 rounded-full blur-2xl pointer-events-none"></div>

        <div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
            <div>
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/15 text-xs font-extrabold uppercase tracking-wider text-emerald-100">
                    <span>🇳🇬 NGN Settlement Wallet</span>
                </div>
                <div class="mt-4">
                    <span class="text-xs font-bold uppercase tracking-wider text-emerald-200/90 block">Withdrawable Balance (Bank Payout)</span>
                    <h1 class="text-3xl sm:text-5xl font-black tracking-tight mt-1 flex items-baseline gap-1.5">
                        <x-naira-symbol class="inline-block h-7 w-7 sm:h-10 sm:w-10 -mt-1 text-emerald-300" />
                        <span>{{ session('showBalance', true) ? formatNumber(auth()->user()->effective_withdrawable_balance) : '••••••••' }}</span>
                    </h1>
                </div>
                <div class="mt-4 pt-4 border-t border-white/15 flex flex-wrap items-center gap-4 text-xs sm:text-sm text-emerald-100">
                    <div>
                        <span class="text-emerald-200/80">Total Main Wallet Balance:</span>
                        <span class="font-extrabold text-white ml-1">
                            <x-naira-symbol class="inline-block h-3.5 w-3.5 -mt-0.5" />{{ session('showBalance', true) ? formatNumber(auth()->user()->wallet_balance) : '••••••' }}
                        </span>
                    </div>
                    <span class="text-white/30 hidden sm:inline">•</span>
                    <div class="text-xs text-emerald-200">
                        <i class="fa fa-clock mr-1"></i> Fresh deposits unlock for bank withdrawal after 24 hours
                    </div>
                </div>
            </div>

            <div class="flex flex-col sm:flex-row lg:flex-col gap-3 shrink-0">
                <a href="{{ route('transfer.bank', request()->query()) }}" class="inline-flex items-center justify-center gap-2.5 px-6 py-4 rounded-2xl bg-white text-emerald-950 hover:bg-emerald-50 font-extrabold text-sm shadow-lg transition">
                    <span class="fa fa-paper-plane text-emerald-600"></span>
                    <span>Withdraw to Settlement Account</span>
                </a>
                <a href="{{ route('transaction-history', ['source' => 'bank_transfer']) }}" class="inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-2xl bg-white/15 hover:bg-white/25 text-white border border-white/20 font-bold text-xs sm:text-sm backdrop-blur-sm transition">
                    <span class="fa fa-clock-rotate-left"></span>
                    <span>View Payout History</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Settlement Account & Security Details Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Configured Settlement Destination -->
        <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6 sm:p-7 flex flex-col justify-between">
            <div>
                <div class="flex items-start justify-between gap-4">
                    <div class="flex items-center gap-3.5">
                        <div class="h-12 w-12 rounded-2xl bg-emerald-50 text-emerald-700 border border-emerald-200/60 flex items-center justify-center shrink-0">
                            <span class="fa fa-building-columns text-xl"></span>
                        </div>
                        <div>
                            <h3 class="text-base sm:text-lg font-extrabold text-slate-900">Settlement Bank Destination</h3>
                            <p class="text-xs text-slate-500">Your verified payout account on file</p>
                        </div>
                    </div>
                    <span class="inline-flex items-center gap-1.5 text-xs font-extrabold px-3 py-1 rounded-full border {{ $hasSettlement ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-amber-50 text-amber-700 border-amber-200' }}">
                        <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
                        {{ $hasSettlement ? 'VERIFIED' : 'SETUP NEEDED' }}
                    </span>
                </div>

                <div class="mt-6 bg-slate-50/90 border border-slate-200/70 rounded-2xl p-4 space-y-3 text-sm">
                    <div class="flex justify-between items-center">
                        <span class="text-slate-500 font-medium">Bank Name</span>
                        <span class="text-slate-900 font-bold">{{ $hasSettlement ? (optional($kyb)->settlement_bank_name ?? 'Settlement Bank') : 'Not configured' }}</span>
                    </div>
                    <div class="border-t border-slate-200/60 pt-3 flex justify-between items-center">
                        <span class="text-slate-500 font-medium">Account Name</span>
                        <span class="text-slate-900 font-bold text-right truncate max-w-[13rem] sm:max-w-xs">{{ $hasSettlement ? optional($kyb)->settlement_account_name : '—' }}</span>
                    </div>
                    <div class="border-t border-slate-200/60 pt-3 flex justify-between items-center">
                        <span class="text-slate-500 font-medium">Account Number</span>
                        <span class="text-slate-900 font-extrabold font-mono text-base tracking-wider">{{ $hasSettlement ? optional($kyb)->settlement_account_number : '—' }}</span>
                    </div>
                </div>
            </div>

            <div class="mt-6 flex flex-col sm:flex-row gap-3">
                <a href="{{ route('transfer.bank', request()->query()) }}" class="flex-1 inline-flex items-center justify-center gap-2 px-5 py-3.5 rounded-2xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-extrabold shadow-sm transition">
                    <span class="fa fa-paper-plane"></span>
                    <span>Initiate Withdrawal</span>
                </a>
                <a href="{{ route('onboarding') }}" class="inline-flex items-center justify-center gap-2 px-5 py-3.5 rounded-2xl bg-slate-100 hover:bg-slate-200/80 text-slate-700 text-sm font-bold transition">
                    <span>Update Account</span>
                </a>
            </div>
        </div>

        <!-- Payout Guidelines & Highlights -->
        <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6 sm:p-7 space-y-4">
            <div class="flex items-center gap-3">
                <div class="h-11 w-11 rounded-2xl bg-blue-50 text-blue-600 border border-blue-200/60 flex items-center justify-center">
                    <span class="fa fa-shield-halved text-lg"></span>
                </div>
                <div>
                    <h3 class="text-base sm:text-lg font-extrabold text-slate-900">How Settlement Payouts Work</h3>
                    <p class="text-xs text-slate-500">Fast, protected merchant disbursements</p>
                </div>
            </div>

            <div class="space-y-3 pt-2">
                <div class="flex items-start gap-3.5 rounded-2xl bg-slate-50/80 border border-slate-200/60 p-4">
                    <div class="h-8 w-8 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0 mt-0.5 text-xs">
                        <span class="fa fa-lock"></span>
                    </div>
                    <div>
                        <p class="text-sm font-extrabold text-slate-900">Fixed Settlement Destination</p>
                        <p class="text-xs text-slate-500 mt-0.5">To protect your funds, payouts are sent exclusively to your verified merchant settlement account and require your 4-digit PIN.</p>
                    </div>
                </div>

                <div class="flex items-start gap-3.5 rounded-2xl bg-slate-50/80 border border-slate-200/60 p-4">
                    <div class="h-8 w-8 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center shrink-0 mt-0.5 text-xs">
                        <span class="fa fa-clock"></span>
                    </div>
                    <div>
                        <p class="text-sm font-extrabold text-slate-900">24-Hour Deposit Maturity</p>
                        <p class="text-xs text-slate-500 mt-0.5">Newly received customer collections mature into your Withdrawable Balance 24 hours after credit.</p>
                    </div>
                </div>

                <div class="flex items-start gap-3.5 rounded-2xl bg-slate-50/80 border border-slate-200/60 p-4">
                    <div class="h-8 w-8 rounded-xl bg-blue-100 text-blue-700 flex items-center justify-center shrink-0 mt-0.5 text-xs">
                        <span class="fa fa-file-invoice"></span>
                    </div>
                    <div>
                        <p class="text-sm font-extrabold text-slate-900">Instant Printable Receipts</p>
                        <p class="text-xs text-slate-500 mt-0.5">Every payout generates a real-time reference and downloadable receipt in your transaction history.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <x-slot:headerTitle>
        Settlement Payouts
    </x-slot:headerTitle>
</div>
