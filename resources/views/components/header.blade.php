@props(['headerTitle' => ''])
@if(session()->has('impersonator_admin_id'))
<div class="bg-amber-500 text-slate-900 px-4 py-2.5 font-bold text-xs sm:text-sm flex items-center justify-between shadow-md z-[999999] relative">
    <div class="flex items-center gap-2">
        <i class="fa fa-user-shield text-base"></i>
        <span>Admin Mode: Currently logged into <strong>{{ auth()->user()->name }}</strong> ({{ auth()->user()->email }})</span>
    </div>
    <a href="{{ route('admin.users.stop-impersonation') }}" class="bg-slate-900 hover:bg-slate-800 text-white px-3 py-1.5 rounded-lg text-xs font-bold transition-all shadow">
        <i class="fa fa-sign-out-alt mr-1"></i> Exit & Return to Admin Panel
    </a>
</div>
@endif

<div x-data="{ showMobileMenu: false }">
    <nav class="sticky top-0 z-20 bg-white print:hidden border-b border-slate-200/80 shadow-xs">
        <header class="flex justify-between items-center py-3 px-4 lg:py-3.5 lg:px-8 max-w-7xl mx-auto">
            <!-- Left: Brand (Mobile) & Page Context Title -->
            <div class="flex items-center gap-3 min-w-0">
                <a href="{{ route('home') }}" class="lg:hidden shrink-0">
                    <img src="{{ asset('logo/mtd.png') }}" alt="Logo" class="h-8 w-auto object-contain" onerror="this.onerror=null; this.src='{{ asset('logo/pzwhlogo.png') }}';">
                </a>

                <div class="min-w-0">
                    <div class="flex items-center gap-2 md:hidden">
                        <h2 class="font-extrabold text-slate-900 text-sm truncate">
                            Hi, {{ auth()->user()?->first_name ?? auth()->user()?->name }}
                        </h2>
                        @auth
                            <span @class([
                                'inline-flex items-center gap-1 px-2 py-0.5 text-[10px] font-extrabold rounded-full border',
                                'bg-emerald-50 text-emerald-700 border-emerald-200' => strtolower(auth()->user()->kyc_status ?? '') === 'verified',
                                'bg-amber-50 text-amber-700 border-amber-200' => strtolower(auth()->user()->kyc_status ?? '') !== 'verified',
                            ])>
                                <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
                                {{ ucfirst(auth()->user()->kyc_status ?? 'Merchant') }}
                            </span>
                        @endauth
                    </div>

                    <div class="hidden md:flex items-center gap-3">
                        <h1 class="text-lg lg:text-xl font-extrabold text-slate-900 tracking-tight">
                            {{ $headerTitle ?: 'Dashboard' }}
                        </h1>
                        @auth
                            <span @class([
                                'inline-flex items-center gap-1.5 px-2.5 py-0.5 text-xs font-bold rounded-full border',
                                'bg-emerald-50 text-emerald-700 border-emerald-200' => strtolower(auth()->user()->kyc_status ?? '') === 'verified',
                                'bg-amber-50 text-amber-700 border-amber-200' => strtolower(auth()->user()->kyc_status ?? '') !== 'verified',
                            ])>
                                <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
                                {{ ucfirst(auth()->user()->kyc_status ?? 'Unverified') }}
                            </span>
                        @endauth
                    </div>
                </div>
            </div>

            <!-- Right: Quick Actions, Notifications, Profile & Mobile Trigger -->
            <div class="flex items-center gap-3 sm:gap-4">
                @auth
                    <!-- Quick Action CTA on Desktop -->
                    <div class="hidden xl:flex items-center gap-2">
                        <a href="{{ route('gateway.virtual-accounts') }}" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl text-xs font-bold text-slate-700 bg-slate-100 hover:bg-slate-200/80 transition">
                            <span class="fa fa-building-columns text-emerald-600"></span>
                            <span>Virtual Account</span>
                        </a>
                        <a href="{{ route('transfer.index') }}" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 shadow-sm shadow-emerald-600/20 transition">
                            <span class="fa fa-paper-plane"></span>
                            <span>Withdraw</span>
                        </a>
                    </div>
                @endauth

                {{-- user notifications --}}
                @livewire('user-notifications')

                {{-- mobile menu button --}}
                <button
                    type="button"
                    class="w-10 h-10 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 flex items-center justify-center lg:hidden transition cursor-pointer"
                    @click="showMobileMenu = true"
                    aria-label="Open menu"
                >
                    <span class="fa fa-bars text-lg"></span>
                </button>

                @auth
                <div class="relative hidden lg:block" x-data="{ showDropdown: false }" @click.outside="showDropdown = false">
                    <button
                        type="button"
                        class="flex items-center gap-3 p-1.5 pr-3 rounded-2xl border border-slate-200/80 bg-white hover:bg-slate-50 transition cursor-pointer shadow-sm"
                        @click="showDropdown = !showDropdown"
                    >
                        <img
                            src="{{ auth()->user()->profile_photo }}"
                            alt="{{ auth()->user()->name }}"
                            onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name ?: 'User') }}&background=059669&color=ffffff&rounded=true&bold=true';"
                            class="h-9 w-9 rounded-xl object-cover ring-2 ring-emerald-500/20"
                        >
                        <div class="text-left">
                            <p class="text-xs font-extrabold text-slate-900 leading-tight max-w-[9rem] truncate">{{ auth()->user()->name }}</p>
                            <p class="text-[11px] text-slate-500 font-medium leading-tight">{{ auth()->user()->merchant_id ?? 'Merchant' }}</p>
                        </div>
                        <span class="fa fa-chevron-down text-xs text-slate-400 transition-transform duration-200" :class="showDropdown && 'rotate-180'"></span>
                    </button>

                    <div
                        class="absolute w-80 bg-white z-50 top-14 right-0 rounded-2xl shadow-2xl border border-slate-200/80 overflow-hidden"
                        x-show="showDropdown"
                        x-cloak
                        x-transition:enter="transition ease-out duration-150"
                        x-transition:enter-start="opacity-0 scale-95 -translate-y-1"
                        x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                        x-transition:leave="transition ease-in duration-100"
                        x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                        x-transition:leave-end="opacity-0 scale-95 -translate-y-1"
                    >
                        <!-- Profile Dropdown Header -->
                        <div class="p-4 bg-gradient-to-br from-[#022c22] via-[#042f2e] to-[#065f46] text-white">
                            <div class="flex items-center gap-3">
                                <img
                                    src="{{ auth()->user()->profile_photo }}"
                                    alt="{{ auth()->user()->name }}"
                                    onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name ?: 'User') }}&background=059669&color=ffffff&rounded=true&bold=true';"
                                    class="h-11 w-11 rounded-xl object-cover ring-2 ring-emerald-400/40"
                                >
                                <div class="min-w-0 flex-1">
                                    <p class="font-extrabold text-sm truncate">{{ auth()->user()->name }}</p>
                                    <p class="text-xs text-emerald-200/90 truncate">{{ auth()->user()->email }}</p>
                                </div>
                            </div>

                            <div class="mt-3 pt-3 border-t border-white/10 flex items-center justify-between">
                                <div>
                                    <span class="text-[10px] uppercase tracking-wider text-emerald-200/80 font-bold block">Wallet Balance</span>
                                    <p class="text-base font-black text-white mt-0.5">
                                        <x-naira-symbol class="inline-block h-3.5 w-3.5 -mt-0.5 text-emerald-300" />
                                        {{ formatNumber(auth()->user()->wallet_balance) }}
                                    </p>
                                </div>
                                <a href="{{ route('transfer.index') }}" class="px-3 py-1.5 rounded-lg bg-emerald-500 hover:bg-emerald-400 text-white text-xs font-bold transition">
                                    Withdraw
                                </a>
                            </div>
                        </div>

                        <!-- Dropdown Links -->
                        <div class="p-2 divide-y divide-slate-100 text-sm">
                            <div class="py-1 space-y-0.5">
                                <a href="{{ route('profile') }}" class="font-semibold text-slate-700 flex items-center gap-3 hover:bg-slate-50 hover:text-emerald-700 px-3 py-2 rounded-xl transition">
                                    <span class="fa fa-user-circle text-slate-400 w-4 text-center"></span>
                                    <span>Profile Details</span>
                                </a>
                                <a href="{{ route('onboarding') }}" class="font-semibold text-slate-700 flex items-center gap-3 hover:bg-slate-50 hover:text-emerald-700 px-3 py-2 rounded-xl transition">
                                    <span class="fa fa-building-shield text-slate-400 w-4 text-center"></span>
                                    <span>KYB & Settlement Setup</span>
                                </a>
                                <a href="{{ route('contact-support') }}" class="font-semibold text-slate-700 flex items-center gap-3 hover:bg-slate-50 hover:text-emerald-700 px-3 py-2 rounded-xl transition">
                                    <span class="fa fa-user-pen text-slate-400 w-4 text-center"></span>
                                    <span>Request Profile Edit</span>
                                </a>
                            </div>

                            <div class="py-1 space-y-0.5">
                                <a href="{{ route('profile.change-password') }}" class="font-semibold text-slate-700 flex items-center gap-3 hover:bg-slate-50 hover:text-emerald-700 px-3 py-2 rounded-xl transition">
                                    <span class="fa fa-key text-slate-400 w-4 text-center"></span>
                                    <span>Change Password</span>
                                </a>
                                <a href="{{ route('profile.change-transfer-pin') }}" class="font-semibold text-slate-700 flex items-center gap-3 hover:bg-slate-50 hover:text-emerald-700 px-3 py-2 rounded-xl transition">
                                    <span class="fa fa-lock text-slate-400 w-4 text-center"></span>
                                    <span>Change Transaction PIN</span>
                                </a>
                            </div>

                            <div class="pt-1">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button
                                        type="submit"
                                        onclick="event.preventDefault(); this.closest('form').submit();"
                                        class="w-full font-bold text-rose-600 flex items-center gap-3 hover:bg-rose-50 px-3 py-2 rounded-xl transition cursor-pointer"
                                    >
                                        <span class="fa fa-right-from-bracket w-4 text-center"></span>
                                        <span>Log Out</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                @endauth
            </div>
        </header>
    </nav>

    {{-- mobile menu drawer (placed outside <nav> so fixed positioning covers the full viewport) --}}
    <div
        class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-[99999] overflow-y-auto"
        x-show="showMobileMenu"
        x-cloak
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
    >
        <div class="min-h-screen bg-slate-50 max-w-lg mx-auto relative shadow-2xl">
            <!-- Mobile Menu Sticky Header -->
            <div class="sticky top-0 z-30 bg-white px-4 py-3.5 border-b border-slate-200/80 flex items-center justify-between shadow-sm">
                <a href="{{ route('home') }}" class="flex items-center gap-2" @click="showMobileMenu = false">
                    <img src="{{ asset('logo/mtd.png') }}" alt="Logo" class="h-8" onerror="this.onerror=null; this.src='{{ asset('logo/pzwhlogo.png') }}';">
                </a>
                <button
                    type="button"
                    class="w-9 h-9 rounded-xl bg-slate-100 text-slate-700 hover:bg-slate-200 hover:text-slate-900 transition flex items-center justify-center font-bold text-lg cursor-pointer"
                    @click="showMobileMenu = false"
                    title="Close Menu"
                >
                    <span class="fa fa-xmark"></span>
                </button>
            </div>

            <livewire:menu />
        </div>
    </div>
</div>
