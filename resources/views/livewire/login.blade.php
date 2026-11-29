<div class="min-h-screen w-full bg-slate-50 flex flex-col lg:flex-row selection:bg-emerald-500 selection:text-white">
    {{-- Left Brand & Interactive Fintech Showcase (Desktop) --}}
    <div class="hidden lg:flex lg:w-[54%] xl:w-[58%] relative overflow-hidden p-10 xl:p-16 flex-col justify-between text-white"
         style="background: radial-gradient(circle at 15% 20%, rgba(16, 185, 129, 0.22) 0%, transparent 45%), radial-gradient(circle at 85% 80%, rgba(20, 184, 166, 0.18) 0%, transparent 50%), linear-gradient(135deg, #022c22 0%, #064e3b 48%, #0f172a 100%);">
        {{-- Subtle background mesh grid --}}
        <div class="absolute inset-0 opacity-[0.07] pointer-events-none"
             style="background-image: radial-gradient(#ffffff 1px, transparent 1px); background-size: 24px 24px;"></div>

        {{-- Top Brand Header --}}
        <div class="relative z-10 flex items-center justify-between">
            <a href="{{ route('welcome') }}" class="inline-flex items-center gap-3.5 group">
                <div class="h-12 w-12 rounded-2xl bg-white/10 border border-white/20 backdrop-blur-md flex items-center justify-center p-2 shadow-xl group-hover:scale-105 transition-transform">
                    <img src="{{ asset('logo/mtd.png') }}" alt="{{ config('app.name') }}" class="h-full w-full object-contain" />
                </div>
                <div>
                    <span class="text-xl font-black tracking-tight text-white block leading-none">{{ config('app.name') }}</span>
                    <span class="text-[11px] font-extrabold uppercase tracking-widest text-emerald-300 mt-1 block">Payment Gateway</span>
                </div>
            </a>

            <a href="{{ route('welcome') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-white/10 hover:bg-white/15 border border-white/15 text-xs font-bold text-emerald-100 transition backdrop-blur-sm">
                <i class="fa fa-arrow-left text-[10px]"></i>
                <span>Back to Website</span>
            </a>
        </div>

        {{-- Center Headline, Live Telemetry Preview Card & Features --}}
        <div class="relative z-10 max-w-xl space-y-7 my-auto py-6">
            <div class="space-y-3.5">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-emerald-500/15 border border-emerald-400/30 text-emerald-300 text-xs font-extrabold uppercase tracking-wider">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-ping"></span>
                    <span>Enterprise Merchant Infrastructure</span>
                </div>
                <h1 class="text-3xl xl:text-5xl font-black tracking-tight text-white leading-[1.12]">
                    Faster collections.<br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-emerald-300 via-teal-200 to-white">Instant bank payouts.</span>
                </h1>
                <p class="text-sm xl:text-base text-emerald-100/80 leading-relaxed">
                    Manage virtual accounts, checkout collections, real-time webhook notifications, and automated bank settlements from one secure merchant workspace.
                </p>
            </div>

            {{-- Floating Glass Telemetry Preview Card --}}
            <div class="p-5 rounded-3xl bg-white/[0.07] border border-white/15 backdrop-blur-md shadow-2xl space-y-4">
                <div class="flex items-center justify-between border-b border-white/10 pb-3.5">
                    <div class="flex items-center gap-3">
                        <div class="h-10 w-10 rounded-xl bg-emerald-500/20 border border-emerald-400/30 text-emerald-300 flex items-center justify-center text-base">
                            <i class="fa fa-chart-line"></i>
                        </div>
                        <div>
                            <div class="text-xs font-bold text-emerald-200 uppercase tracking-wider">Live Settlement Engine</div>
                            <div class="text-sm font-black text-white">Real-Time Virtual Account &amp; Card Rails</div>
                        </div>
                    </div>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-500/20 border border-emerald-400/30 text-[11px] font-extrabold text-emerald-300">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span> 99.98% Uptime
                    </span>
                </div>

                <div class="grid grid-cols-3 gap-3 text-center">
                    <div class="p-3 rounded-2xl bg-black/20 border border-white/10">
                        <div class="text-[11px] font-bold text-emerald-200/75 uppercase">Collections</div>
                        <div class="text-base font-black text-white mt-0.5">Instant</div>
                        <div class="text-[10px] text-emerald-300 font-semibold">Auto-Webhook</div>
                    </div>
                    <div class="p-3 rounded-2xl bg-black/20 border border-white/10">
                        <div class="text-[11px] font-bold text-emerald-200/75 uppercase">Payouts</div>
                        <div class="text-base font-black text-white mt-0.5">Direct Bank</div>
                        <div class="text-[10px] text-emerald-300 font-semibold">24/7 Settlement</div>
                    </div>
                    <div class="p-3 rounded-2xl bg-black/20 border border-white/10">
                        <div class="text-[11px] font-bold text-emerald-200/75 uppercase">Protection</div>
                        <div class="text-base font-black text-white mt-0.5">2FA + PIN</div>
                        <div class="text-[10px] text-emerald-300 font-semibold">Row-Locked Ledger</div>
                    </div>
                </div>
            </div>

            {{-- Feature Pills --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div class="flex items-start gap-3.5 p-3.5 rounded-2xl bg-white/5 border border-white/10">
                    <div class="h-9 w-9 rounded-xl bg-emerald-500/20 text-emerald-300 flex items-center justify-center shrink-0 text-sm">
                        <i class="fa fa-building-columns"></i>
                    </div>
                    <div>
                        <h3 class="text-xs font-extrabold text-white">Dedicated Virtual Accounts</h3>
                        <p class="text-[11px] text-emerald-100/70 mt-0.5">Unique NGN accounts for every customer via API or dashboard.</p>
                    </div>
                </div>

                <div class="flex items-start gap-3.5 p-3.5 rounded-2xl bg-white/5 border border-white/10">
                    <div class="h-9 w-9 rounded-xl bg-emerald-500/20 text-emerald-300 flex items-center justify-center shrink-0 text-sm">
                        <i class="fa fa-code"></i>
                    </div>
                    <div>
                        <h3 class="text-xs font-extrabold text-white">Developer-First Webhooks</h3>
                        <p class="text-[11px] text-emerald-100/70 mt-0.5">Signed HMAC payloads with automatic retry &amp; event logs.</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Bottom Trust Footer --}}
        <div class="relative z-10 flex flex-wrap items-center justify-between gap-4 pt-5 border-t border-white/10 text-xs text-emerald-100/70">
            <div class="flex items-center gap-5">
                <span class="inline-flex items-center gap-1.5 font-semibold">
                    <i class="fa fa-lock text-emerald-400"></i> 256-Bit TLS Encryption
                </span>
                <span class="inline-flex items-center gap-1.5 font-semibold">
                    <i class="fa fa-shield-halved text-emerald-400"></i> KYB Verified Merchants
                </span>
            </div>
            <span>&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</span>
        </div>
    </div>

    {{-- Right Login Form Panel --}}
    <div class="flex-1 flex flex-col justify-between p-4 sm:p-8 lg:p-12 xl:p-16 relative">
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
                <span>Website</span>
            </a>
        </div>

        {{-- Centered Form Card --}}
        <div class="w-full max-w-md mx-auto my-auto py-2">
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <div class="bg-white rounded-3xl border border-slate-200/90 shadow-xl shadow-slate-200/60 overflow-hidden">
                {{-- Top Emerald Accent Bar --}}
                <div class="h-1.5 w-full" style="background: linear-gradient(90deg, #059669 0%, #10b981 50%, #0d9488 100%);"></div>

                <div class="p-6 sm:p-8 lg:p-10">
                    <x-login-form />
                </div>
            </div>
        </div>

        {{-- Bottom Help Footer --}}
        <div class="flex flex-wrap items-center justify-center gap-4 text-xs text-slate-400 pt-4">
            <span>Need help signing in? <a href="{{ route('contact-us') }}" class="font-bold text-emerald-600 hover:text-emerald-700 hover:underline">Contact Support</a></span>
            <span class="text-slate-300">•</span>
            <a href="{{ route('privacy-policy') }}" class="hover:text-slate-600">Privacy</a>
            <span class="text-slate-300">•</span>
            <a href="{{ route('terms-and-conditions') }}" class="hover:text-slate-600">Terms</a>
        </div>
    </div>
</div>
