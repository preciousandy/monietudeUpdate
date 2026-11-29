<div class="min-h-screen w-full bg-slate-50 flex flex-col lg:flex-row">
    {{-- Left Brand & Value Proposition Panel (Desktop) --}}
    <div class="hidden lg:flex lg:w-1/2 xl:w-7/12 relative overflow-hidden p-12 xl:p-16 flex-col justify-between text-white"
         style="background: linear-gradient(135deg, #022c22 0%, #064e3b 50%, #0f172a 100%);">
        {{-- Ambient decorative glow orbs --}}
        <div class="absolute -top-24 -left-24 w-96 h-96 rounded-full bg-emerald-400/15 blur-3xl pointer-events-none"></div>
        <div class="absolute bottom-0 right-0 w-[28rem] h-[28rem] rounded-full bg-teal-400/10 blur-3xl pointer-events-none"></div>

        {{-- Top Logo & Back to Home --}}
        <div class="relative z-10 flex items-center justify-between">
            <a href="{{ route('welcome') }}" class="inline-flex items-center gap-3 group">
                <div class="h-11 w-11 rounded-2xl bg-white/10 border border-white/20 backdrop-blur-md flex items-center justify-center p-2 shadow-lg">
                    <img src="{{ asset('logo/mtd.png') }}" alt="{{ config('app.name') }}" class="h-full w-full object-contain" />
                </div>
                <div>
                    <span class="text-xl font-black tracking-tight text-white block leading-none">{{ config('app.name') }}</span>
                    <span class="text-[11px] font-bold uppercase tracking-widest text-emerald-300">Merchant Gateway</span>
                </div>
            </a>

            <a href="{{ route('welcome') }}" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white/10 hover:bg-white/15 border border-white/15 text-xs font-bold text-emerald-100 transition">
                <i class="fa fa-arrow-left text-[10px]"></i>
                <span>Back to Website</span>
            </a>
        </div>

        {{-- Center Headline & Feature Cards --}}
        <div class="relative z-10 max-w-xl space-y-8 my-auto py-8">
            <div class="space-y-4">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-emerald-500/15 border border-emerald-400/30 text-emerald-300 text-xs font-extrabold uppercase tracking-wider">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    <span>Next-Gen Payment Infrastructure</span>
                </div>
                <h1 class="text-3xl xl:text-5xl font-black tracking-tight text-white leading-tight">
                    Collect payments & settle payouts at scale.
                </h1>
                <p class="text-sm xl:text-base text-emerald-100/80 leading-relaxed">
                    Access your real-time merchant ledger, dedicated virtual accounts, instant bank transfers, and developer API webhooks in one unified control center.
                </p>
            </div>

            <div class="space-y-3.5">
                <div class="flex items-start gap-4 p-4 rounded-2xl bg-white/5 border border-white/10 backdrop-blur-sm">
                    <div class="h-10 w-10 rounded-xl bg-emerald-500/20 border border-emerald-400/30 text-emerald-300 flex items-center justify-center shrink-0 text-base">
                        <i class="fa fa-building-columns"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-extrabold text-white">Dedicated Virtual Accounts & Checkout</h3>
                        <p class="text-xs text-emerald-100/75 mt-0.5">Accept instant bank transfers and card payments with automated webhook callbacks.</p>
                    </div>
                </div>

                <div class="flex items-start gap-4 p-4 rounded-2xl bg-white/5 border border-white/10 backdrop-blur-sm">
                    <div class="h-10 w-10 rounded-xl bg-emerald-500/20 border border-emerald-400/30 text-emerald-300 flex items-center justify-center shrink-0 text-base">
                        <i class="fa fa-bolt"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-extrabold text-white">Fast Settlement Payouts</h3>
                        <p class="text-xs text-emerald-100/75 mt-0.5">Withdraw your settled merchant balance directly to your verified bank account in seconds.</p>
                    </div>
                </div>

                <div class="flex items-start gap-4 p-4 rounded-2xl bg-white/5 border border-white/10 backdrop-blur-sm">
                    <div class="h-10 w-10 rounded-xl bg-emerald-500/20 border border-emerald-400/30 text-emerald-300 flex items-center justify-center shrink-0 text-base">
                        <i class="fa fa-shield-halved"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-extrabold text-white">Bank-Grade Security & Protection</h3>
                        <p class="text-xs text-emerald-100/75 mt-0.5">Protected by OTP login verification, 4-digit transaction PINs, and real-time monitoring.</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Bottom Trust Footer --}}
        <div class="relative z-10 flex flex-wrap items-center justify-between gap-4 pt-6 border-t border-white/10 text-xs text-emerald-100/70">
            <div class="flex items-center gap-4">
                <span class="inline-flex items-center gap-1.5 font-semibold">
                    <i class="fa fa-lock text-emerald-400"></i> 256-Bit SSL Encrypted
                </span>
                <span class="inline-flex items-center gap-1.5 font-semibold">
                    <i class="fa fa-circle-check text-emerald-400"></i> 99.9% Uptime
                </span>
            </div>
            <span>&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</span>
        </div>
    </div>

    {{-- Right Login Form Panel --}}
    <div class="flex-1 flex flex-col justify-between p-4 sm:p-8 lg:p-12 xl:p-16">
        {{-- Mobile Top Bar --}}
        <div class="flex lg:hidden items-center justify-between pb-4">
            <a href="{{ route('welcome') }}" class="inline-flex items-center gap-2.5">
                <div class="h-10 w-10 rounded-xl bg-emerald-950 flex items-center justify-center p-1.5 shadow-sm">
                    <img src="{{ asset('logo/mtd.png') }}" alt="{{ config('app.name') }}" class="h-full w-full object-contain" />
                </div>
                <div>
                    <span class="text-lg font-black text-slate-900 block leading-none">{{ config('app.name') }}</span>
                    <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-600">Merchant Portal</span>
                </div>
            </a>

            <a href="{{ route('welcome') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white border border-slate-200 text-xs font-bold text-slate-600 shadow-2xs">
                <i class="fa fa-arrow-left text-[10px]"></i>
                <span>Home</span>
            </a>
        </div>

        {{-- Centered Form Card --}}
        <div class="w-full max-w-md mx-auto my-auto py-4">
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <div class="bg-white rounded-3xl border border-slate-200/90 shadow-xl shadow-slate-200/50 p-6 sm:p-8 lg:p-10">
                <x-login-form />
            </div>
        </div>

        {{-- Mobile / Right Footer --}}
        <div class="text-center text-xs text-slate-400 pt-4">
            Need help signing in? <a href="{{ route('contact-us') }}" class="font-bold text-emerald-600 hover:text-emerald-700 hover:underline">Contact Support</a>
        </div>
    </div>
</div>

