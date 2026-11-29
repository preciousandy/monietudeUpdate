<div class="min-h-screen flex flex-col bg-slate-50">

    <div class="text-white py-8 px-4 space-y-4 relative overflow-hidden shadow-lg border-b border-emerald-500/20" 
         style="background: linear-gradient(135deg, #022c22 0%, #042f2e 50%, #065f46 100%);">
        <!-- Background accents -->
        <div class="absolute -right-10 -bottom-10 w-40 h-40 bg-emerald-500/10 rounded-full blur-2xl pointer-events-none"></div>
        <div class="absolute -left-10 -top-10 w-32 h-32 bg-emerald-400/10 rounded-full blur-xl pointer-events-none"></div>

        <div class="relative z-10">
            <h2 class="text-xs font-extrabold uppercase tracking-widest text-emerald-200 text-center">
                Main Wallet Balance
            </h2>

            <h1 class="text-center text-3xl lg:text-4xl font-black tracking-tight text-white mt-1 drop-shadow-sm font-sans">
                <x-naira-symbol class="inline-block h-7 w-7 -mt-1 text-emerald-300" /> {{ session('showBalance', true) ? formatNumber(auth()->user()->wallet_balance) : '****' }}
            </h1>

            <div class="mt-3 pt-3 border-t border-emerald-400/20 text-center">
                <span class="text-xs text-emerald-200 font-medium">Withdrawable Balance: </span>
                <span class="text-sm font-bold text-white">
                    <x-naira-symbol class="inline-block h-3.5 w-3.5 -mt-0.5" /> {{ session('showBalance', true) ? formatNumber(auth()->user()->effective_withdrawable_balance) : '****' }}
                </span>
                <p class="text-[11px] text-emerald-200/80 mt-1">Fresh deposits unlock for bank withdrawal in 24 hours</p>
            </div>
        </div>
    </div>

    <div class="bg-white flex-1 rounded-t-[2rem] px-4 py-6 shadow-sm border-t border-slate-100">
        {{$slot}}
    </div>

</div>
