<aside class="h-screen fixed inset-y-0 left-0 z-30 w-72 hidden lg:flex flex-col border-r border-emerald-900/60 shadow-2xl select-none overflow-hidden"
       style="background: linear-gradient(180deg, #022c22 0%, #042f2e 60%, #032221 100%); color: #ffffff;">

    <!-- Ambient Glow -->
    <div class="absolute -top-16 -left-16 w-48 h-48 bg-emerald-500/10 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute -bottom-16 -right-16 w-48 h-48 bg-teal-500/10 rounded-full blur-3xl pointer-events-none"></div>

    <!-- Top Brand Logo + Merchant Badge -->
    <div class="px-5 pt-6 pb-4">
        <a href="{{ route('home') }}" class="flex items-center justify-center p-2.5 rounded-2xl bg-white/95 shadow-lg shadow-black/20 hover:bg-white transition duration-200">
            <img src="{{ asset('logo/pzwhlogo.png') }}" alt="{{ config('app.name') }}" class="h-10 object-contain mx-auto" onerror="this.onerror=null; this.src='{{ asset('logo/mtd.png') }}';">
        </a>

        @auth
            <!-- Merchant ID Pill -->
            <div class="mt-4 p-3 rounded-2xl border border-emerald-500/30 bg-emerald-950/70 backdrop-blur-sm shadow-inner"
                 x-data="{ merchantId: '{{ auth()->user()->merchant_id ?? 'N/A' }}', showCopied: false }">
                <div class="flex items-center justify-between">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-emerald-300/80 flex items-center gap-1.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                        Merchant ID
                    </span>
                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-emerald-500/20 text-emerald-300 border border-emerald-400/20">
                        {{ ucfirst(auth()->user()->kyc_status ?? 'Active') }}
                    </span>
                </div>
                <div class="flex items-center justify-between mt-1.5">
                    <span class="text-sm font-extrabold text-white tracking-wider font-mono truncate">{{ auth()->user()->merchant_id ?? 'N/A' }}</span>

                    <button
                        type="button"
                        @click="navigator.clipboard.writeText(merchantId); showCopied = true; setTimeout(() => showCopied = false, 2000)"
                        class="ml-2 px-2.5 py-1 rounded-lg bg-emerald-500/20 hover:bg-emerald-500/40 text-emerald-200 hover:text-white border border-emerald-400/20 transition duration-150 relative cursor-pointer text-xs font-semibold flex items-center gap-1"
                        title="Copy Merchant ID"
                    >
                        <span class="fa" :class="showCopied ? 'fa-check text-emerald-300' : 'fa-copy'"></span>
                        <span x-text="showCopied ? 'Copied' : 'Copy'">Copy</span>
                    </button>
                </div>
            </div>
        @endauth
    </div>

    <!-- Scrollable Navigation Menu -->
    <nav class="flex-1 px-4 py-2 space-y-6 overflow-y-auto">
        <!-- Section: Core Payments -->
        <div>
            <p class="px-3 mb-2 text-[11px] font-extrabold uppercase tracking-widest text-emerald-300/60">
                Payments & Wallet
            </p>
            <ul class="space-y-1">
                <li>
                    <a href="{{ route('home') }}"
                       class="group font-semibold px-3.5 py-2.5 w-full flex items-center justify-between transition-all duration-200 rounded-xl text-sm {{ request()->routeIs('home') ? 'bg-emerald-600 text-white shadow-lg shadow-emerald-900/50' : 'text-emerald-100/80 hover:bg-white/10 hover:text-white' }}">
                        <span class="flex items-center gap-3">
                            <span class="fa fa-house text-base w-5 text-center {{ request()->routeIs('home') ? 'text-white' : 'text-emerald-300 group-hover:text-white' }}"></span>
                            <span>Dashboard</span>
                        </span>
                        @if(request()->routeIs('home'))
                            <span class="w-1.5 h-1.5 rounded-full bg-white"></span>
                        @endif
                    </a>
                </li>

                <li>
                    <a href="{{ route('gateway.transactions') }}"
                       class="group font-semibold px-3.5 py-2.5 w-full flex items-center justify-between transition-all duration-200 rounded-xl text-sm {{ request()->routeIs('gateway.transactions') ? 'bg-emerald-600 text-white shadow-lg shadow-emerald-900/50' : 'text-emerald-100/80 hover:bg-white/10 hover:text-white' }}">
                        <span class="flex items-center gap-3">
                            <span class="fa fa-receipt text-base w-5 text-center {{ request()->routeIs('gateway.transactions') ? 'text-white' : 'text-emerald-300 group-hover:text-white' }}"></span>
                            <span>Transactions</span>
                        </span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('gateway.virtual-accounts') }}"
                       class="group font-semibold px-3.5 py-2.5 w-full flex items-center justify-between transition-all duration-200 rounded-xl text-sm {{ request()->routeIs('gateway.virtual-accounts') ? 'bg-emerald-600 text-white shadow-lg shadow-emerald-900/50' : 'text-emerald-100/80 hover:bg-white/10 hover:text-white' }}">
                        <span class="flex items-center gap-3">
                            <span class="fa fa-building-columns text-base w-5 text-center {{ request()->routeIs('gateway.virtual-accounts') ? 'text-white' : 'text-emerald-300 group-hover:text-white' }}"></span>
                            <span>Virtual Accounts</span>
                        </span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('transfer.index') }}"
                       class="group font-semibold px-3.5 py-2.5 w-full flex items-center justify-between transition-all duration-200 rounded-xl text-sm {{ request()->routeIs('transfer.*') ? 'bg-emerald-600 text-white shadow-lg shadow-emerald-900/50' : 'text-emerald-100/80 hover:bg-white/10 hover:text-white' }}">
                        <span class="flex items-center gap-3">
                            <span class="fa fa-paper-plane text-base w-5 text-center {{ request()->routeIs('transfer.*') ? 'text-white' : 'text-emerald-300 group-hover:text-white' }}"></span>
                            <span>Settlement Payout</span>
                        </span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('transaction-history') }}"
                       class="group font-semibold px-3.5 py-2.5 w-full flex items-center justify-between transition-all duration-200 rounded-xl text-sm {{ request()->routeIs('transaction-history') ? 'bg-emerald-600 text-white shadow-lg shadow-emerald-900/50' : 'text-emerald-100/80 hover:bg-white/10 hover:text-white' }}">
                        <span class="flex items-center gap-3">
                            <span class="fa fa-clock-rotate-left text-base w-5 text-center {{ request()->routeIs('transaction-history') ? 'text-white' : 'text-emerald-300 group-hover:text-white' }}"></span>
                            <span>Wallet Ledger</span>
                        </span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('coming-soon') }}"
                       class="group font-semibold px-3.5 py-2.5 w-full flex items-center justify-between transition-all duration-200 rounded-xl text-sm {{ request()->routeIs('coming-soon') ? 'bg-emerald-600 text-white shadow-lg shadow-emerald-900/50' : 'text-emerald-100/80 hover:bg-white/10 hover:text-white' }}">
                        <span class="flex items-center gap-3">
                            <span class="fa fa-credit-card text-base w-5 text-center {{ request()->routeIs('coming-soon') ? 'text-white' : 'text-emerald-300 group-hover:text-white' }}"></span>
                            <span>Virtual Cards</span>
                        </span>
                        <span class="text-[10px] font-extrabold uppercase px-2 py-0.5 rounded-full bg-emerald-500/20 text-emerald-300 border border-emerald-400/20">Soon</span>
                    </a>
                </li>
            </ul>
        </div>

        <!-- Section: Developer & Integration -->
        <div>
            <p class="px-3 mb-2 text-[11px] font-extrabold uppercase tracking-widest text-emerald-300/60">
                Developer & Config
            </p>
            <ul class="space-y-1">
                <li>
                    <a href="{{ route('gateway.api-keys') }}"
                       class="group font-semibold px-3.5 py-2.5 w-full flex items-center justify-between transition-all duration-200 rounded-xl text-sm {{ request()->routeIs('gateway.api-keys') ? 'bg-emerald-600 text-white shadow-lg shadow-emerald-900/50' : 'text-emerald-100/80 hover:bg-white/10 hover:text-white' }}">
                        <span class="flex items-center gap-3">
                            <span class="fa fa-key text-base w-5 text-center {{ request()->routeIs('gateway.api-keys') ? 'text-white' : 'text-emerald-300 group-hover:text-white' }}"></span>
                            <span>API Keys</span>
                        </span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('gateway.webhooks') }}"
                       class="group font-semibold px-3.5 py-2.5 w-full flex items-center justify-between transition-all duration-200 rounded-xl text-sm {{ request()->routeIs('gateway.webhooks') ? 'bg-emerald-600 text-white shadow-lg shadow-emerald-900/50' : 'text-emerald-100/80 hover:bg-white/10 hover:text-white' }}">
                        <span class="flex items-center gap-3">
                            <span class="fa fa-plug text-base w-5 text-center {{ request()->routeIs('gateway.webhooks') ? 'text-white' : 'text-emerald-300 group-hover:text-white' }}"></span>
                            <span>Webhook Events</span>
                        </span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('gateway.preferences') }}"
                       class="group font-semibold px-3.5 py-2.5 w-full flex items-center justify-between transition-all duration-200 rounded-xl text-sm {{ request()->routeIs('gateway.preferences') ? 'bg-emerald-600 text-white shadow-lg shadow-emerald-900/50' : 'text-emerald-100/80 hover:bg-white/10 hover:text-white' }}">
                        <span class="flex items-center gap-3">
                            <span class="fa fa-sliders text-base w-5 text-center {{ request()->routeIs('gateway.preferences') ? 'text-white' : 'text-emerald-300 group-hover:text-white' }}"></span>
                            <span>Preferences</span>
                        </span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('gateway.docs') }}"
                       class="group font-semibold px-3.5 py-2.5 w-full flex items-center justify-between transition-all duration-200 rounded-xl text-sm {{ request()->routeIs('gateway.docs') ? 'bg-emerald-600 text-white shadow-lg shadow-emerald-900/50' : 'text-emerald-100/80 hover:bg-white/10 hover:text-white' }}">
                        <span class="flex items-center gap-3">
                            <span class="fa fa-book-open text-base w-5 text-center {{ request()->routeIs('gateway.docs') ? 'text-white' : 'text-emerald-300 group-hover:text-white' }}"></span>
                            <span>API Documentation</span>
                        </span>
                    </a>
                </li>
            </ul>
        </div>

        <!-- Section: Support & Account -->
        <div>
            <p class="px-3 mb-2 text-[11px] font-extrabold uppercase tracking-widest text-emerald-300/60">
                Support & Profile
            </p>
            <ul class="space-y-1">
                <li>
                    <a href="{{ route('onboarding') }}"
                       class="group font-semibold px-3.5 py-2.5 w-full flex items-center justify-between transition-all duration-200 rounded-xl text-sm {{ request()->routeIs('onboarding') ? 'bg-emerald-600 text-white shadow-lg shadow-emerald-900/50' : 'text-emerald-100/80 hover:bg-white/10 hover:text-white' }}">
                        <span class="flex items-center gap-3">
                            <span class="fa fa-id-card text-base w-5 text-center {{ request()->routeIs('onboarding') ? 'text-white' : 'text-emerald-300 group-hover:text-white' }}"></span>
                            <span>KYB & Settlement</span>
                        </span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('live-chat-welcome') }}"
                       class="group font-semibold px-3.5 py-2.5 w-full flex items-center justify-between transition-all duration-200 rounded-xl text-sm {{ request()->routeIs('live-chat-welcome') ? 'bg-emerald-600 text-white shadow-lg shadow-emerald-900/50' : 'text-emerald-100/80 hover:bg-white/10 hover:text-white' }}">
                        <span class="flex items-center gap-3">
                            <span class="fa fa-headset text-base w-5 text-center {{ request()->routeIs('live-chat-welcome') ? 'text-white' : 'text-emerald-300 group-hover:text-white' }}"></span>
                            <span>Live Chat Support</span>
                        </span>
                    </a>
                </li>
            </ul>
        </div>
    </nav>

    <!-- Bottom Logout Footer -->
    <div class="p-4 border-t border-emerald-800/60 bg-emerald-950/60">
        <form method="POST" action="{{ route('logout') }}" class="w-full">
            @csrf
            <button
                type="submit"
                onclick="event.preventDefault(); this.closest('form').submit();"
                class="font-bold px-3.5 py-2.5 w-full flex items-center justify-center gap-2.5 rounded-xl bg-rose-500/15 hover:bg-rose-500/25 text-rose-300 hover:text-rose-200 border border-rose-500/20 transition-all duration-200 cursor-pointer text-sm"
            >
                <span class="fa fa-right-from-bracket"></span>
                <span>Log Out</span>
            </button>
        </form>
    </div>

</aside>
