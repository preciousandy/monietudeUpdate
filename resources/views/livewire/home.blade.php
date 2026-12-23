<div class="p-4 lg:p-8 max-w-7xl mx-auto space-y-6 lg:space-y-8" x-data="{ showBalance: @entangle('showBalance') }">
    @php
        $kybSubmitted = (bool) optional($kyb)->submitted_at;
        $hasSettlement = (bool) (optional($kyb)->settlement_account_number && optional($kyb)->settlement_bank_id && optional($kyb)->settlement_account_name);
        $userKycStatus = strtolower((string) (auth()->user()->kyc_status ?? 'unverified'));
        $adminReviewComment = optional($kyb)->admin_comment;
        $greeting = now()->hour < 12 ? 'Morning' : (now()->hour < 18 ? 'Afternoon' : 'Evening');
    @endphp

    <!-- Top Welcome Bar (Desktop Only) -->
    <div class="hidden lg:flex sm:flex-row sm:items-center sm:justify-between gap-4 bg-white rounded-2xl p-4 sm:px-6 border border-slate-200/80 shadow-sm">
        <div class="flex items-center gap-3.5">
            <div class="h-11 w-11 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-lg font-black shrink-0 border border-emerald-200/60">
                <span class="fa fa-chart-pie"></span>
            </div>
            <div>
                <h2 class="text-base sm:text-lg font-extrabold text-slate-900">
                    Good {{ $greeting }}, {{ auth()->user()->first_name ?? auth()->user()->name }} 👋
                </h2>
                <p class="text-xs sm:text-sm text-slate-500">
                    Here's your real-time merchant overview for <span class="font-semibold text-slate-700">{{ auth()->user()->company_name ?: config('app.name') }}</span>.
                </p>
            </div>
        </div>

        <div class="flex items-center gap-2.5 flex-wrap">
            <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-xl bg-slate-100 text-slate-700 text-xs font-bold"
                 x-data="{ copiedId: false }">
                <span class="text-slate-400">ID:</span>
                <span class="font-mono text-slate-900">{{ auth()->user()->merchant_id ?? 'N/A' }}</span>
                @if(auth()->user()->merchant_id)
                    <button
                        type="button"
                        @click="navigator.clipboard.writeText('{{ auth()->user()->merchant_id }}'); copiedId = true; setTimeout(() => copiedId = false, 2000)"
                        class="text-emerald-600 hover:text-emerald-700 cursor-pointer ml-1"
                        title="Copy Merchant ID"
                    >
                        <span class="fa" :class="copiedId ? 'fa-check' : 'fa-copy'"></span>
                    </button>
                @endif
            </div>

            <a href="{{ route('gateway.docs') }}" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-emerald-700 text-xs font-bold transition">
                <span class="fa fa-book-open"></span>
                <span>API Docs</span>
            </a>
        </div>
    </div>

    <!-- Virtual Account Update Announcement Banner -->
    <x-va-announcement-banner />

    <!-- Onboarding / KYB Action Banner -->
    @if ($userKycStatus !== 'verified' && (!empty($adminReviewComment) || in_array($userKycStatus, ['incomplete', 'rejected'], true)))
        <div class="relative overflow-hidden bg-gradient-to-r from-amber-50 via-orange-50 to-rose-50 border-2 border-amber-400 rounded-3xl p-5 sm:p-6 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between shadow-sm">
            <div class="flex items-start gap-4">
                <div class="h-12 w-12 rounded-2xl bg-amber-500/20 text-amber-700 flex items-center justify-center shrink-0 text-xl border border-amber-400/40">
                    <span class="fa fa-clipboard-question"></span>
                </div>
                <div class="space-y-1.5">
                    <div class="flex items-center gap-2 flex-wrap">
                        <span class="text-base sm:text-lg font-extrabold text-amber-950">
                            {{ $userKycStatus === 'rejected' ? 'KYB Verification Rejected — Update Required' : 'KYB Review Not Complete — Action Required' }}
                        </span>
                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-extrabold uppercase bg-rose-600 text-white">
                            Compliance Feedback
                        </span>
                    </div>
                    @if(!empty($adminReviewComment))
                        <div class="p-3 rounded-2xl bg-white/90 border border-amber-300 text-xs sm:text-sm text-slate-800 font-semibold whitespace-pre-line">
                            <span class="block text-[10px] font-black uppercase tracking-wider text-amber-800 mb-0.5">Issues Noted by Admin:</span>
                            {{ $adminReviewComment }}
                        </div>
                    @else
                        <p class="text-xs sm:text-sm text-amber-900">
                            Our compliance team reviewed your onboarding details and needs you to update or complete some information.
                        </p>
                    @endif
                </div>
            </div>
            <a href="{{ route('onboarding') }}" class="inline-flex items-center justify-center px-6 py-3 rounded-2xl bg-gradient-to-r from-amber-600 to-orange-600 text-white text-sm font-extrabold shadow-md hover:shadow-lg hover:from-amber-700 hover:to-orange-700 transition-all duration-200 shrink-0">
                <span>Fix Issues & Resubmit</span>
                <span class="fa fa-arrow-right ml-2.5 text-xs"></span>
            </a>
        </div>
    @elseif (!$kybSubmitted || !$hasSettlement)
        <div class="relative overflow-hidden bg-gradient-to-r from-amber-50 via-orange-50/90 to-amber-50 border border-amber-300/80 rounded-3xl p-5 sm:p-6 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between shadow-sm">
            <div class="flex items-start gap-4">
                <div class="h-12 w-12 rounded-2xl bg-amber-500/15 text-amber-600 flex items-center justify-center shrink-0 text-xl border border-amber-400/30">
                    <span class="fa fa-shield-halved"></span>
                </div>
                <div>
                    <div class="flex items-center gap-2 flex-wrap">
                        <span class="text-base sm:text-lg font-extrabold text-amber-950">
                            Complete your merchant onboarding
                        </span>
                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-extrabold uppercase bg-amber-200/80 text-amber-900">
                            Action Required
                        </span>
                    </div>
                    <p class="mt-1 text-xs sm:text-sm text-amber-800/90">
                        @if (!$kybSubmitted)
                            Submit your KYB verification details and settlement bank account to unlock instant payouts and full gateway limits.
                        @else
                            Add and verify your settlement bank account to enable instant bank withdrawals.
                        @endif
                    </p>
                </div>
            </div>
            <a href="{{ route('onboarding') }}" class="inline-flex items-center justify-center px-6 py-3 rounded-2xl bg-gradient-to-r from-amber-600 to-orange-600 text-white text-sm font-extrabold shadow-md hover:shadow-lg hover:from-amber-700 hover:to-orange-700 transition-all duration-200 shrink-0">
                <span>Continue Setup</span>
                <span class="fa fa-arrow-right ml-2.5 text-xs"></span>
            </a>
        </div>
    @endif

    <!-- Hero Grid: Wallet Balance Card + Promotional Slider -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Main Wallet Balance Card -->
        <div class="lg:col-span-7 relative overflow-hidden rounded-3xl p-6 sm:p-8 shadow-xl text-white border border-emerald-500/30 flex flex-col justify-between"
             style="background: linear-gradient(135deg, #022c22 0%, #064e3b 50%, #059669 100%);">
            <!-- Decorative ambient orbs -->
            <div class="absolute -right-12 -top-12 w-56 h-56 bg-emerald-400/15 rounded-full blur-3xl pointer-events-none"></div>
            <div class="absolute -left-12 -bottom-12 w-48 h-48 bg-teal-300/10 rounded-full blur-2xl pointer-events-none"></div>

            <div class="relative z-10">
                <div class="flex items-center justify-between gap-4">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/15 backdrop-blur-sm">
                        <span class="w-2 h-2 rounded-full bg-emerald-300 animate-pulse"></span>
                        <span class="text-xs font-extrabold uppercase tracking-wider text-emerald-100">Main Wallet Balance</span>
                    </div>

                    <button
                        type="button"
                        class="h-10 w-10 rounded-xl bg-white/15 hover:bg-white/25 backdrop-blur-sm transition-all duration-200 border border-white/20 flex items-center justify-center cursor-pointer"
                        wire:click="toggleShowBalance"
                        title="Toggle Balance Visibility"
                    >
                        <span class="fa fa-eye-slash text-base" x-show="showBalance" x-cloak></span>
                        <span class="fa fa-eye text-base" x-show="!showBalance" x-cloak></span>
                    </button>
                </div>

                <!-- Balance Display -->
                <div class="mt-5">
                    <div class="text-3xl sm:text-5xl font-black tracking-tight flex items-baseline gap-1.5" x-show="showBalance" x-cloak>
                        <x-naira-symbol class="inline-block h-7 w-7 sm:h-10 sm:w-10 -mt-1 text-emerald-300" />
                        <span>{{ formatNumber(auth()->user()->wallet_balance) }}</span>
                    </div>
                    <div class="text-3xl sm:text-5xl font-black tracking-tight flex items-baseline gap-1.5" x-show="!showBalance" x-cloak>
                        <x-naira-symbol class="inline-block h-7 w-7 sm:h-10 sm:w-10 -mt-1 text-emerald-300" />
                        <span class="tracking-widest">••••••••</span>
                    </div>
                </div>

                <!-- Withdrawable Sub-card -->
                <div class="mt-6 p-4 rounded-2xl bg-black/20 border border-white/10 backdrop-blur-sm flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-wider text-emerald-200/90 block">
                            Withdrawable Balance (Settlement)
                        </span>
                        <div class="mt-1 flex items-center gap-2">
                            <span class="font-extrabold text-white text-xl sm:text-2xl" x-show="showBalance" x-cloak>
                                <x-naira-symbol class="inline-block h-4 w-4 -mt-1 text-emerald-300" />{{ formatNumber(auth()->user()->effective_withdrawable_balance) }}
                            </span>
                            <span class="font-extrabold text-white text-xl sm:text-2xl" x-show="!showBalance" x-cloak>••••••</span>
                        </div>
                    </div>

                    <div class="text-xs text-emerald-100/90 bg-white/10 px-3 py-2 rounded-xl border border-white/10 max-w-xs">
                        <i class="fa fa-clock mr-1 text-emerald-300"></i>
                        Fresh deposits unlock for bank payout after 24 hours
                    </div>
                </div>
            </div>

            <!-- Action Buttons inside Wallet Card -->
            <div class="relative z-10 mt-6 pt-5 border-t border-white/15 flex flex-wrap items-center gap-3">
                <a href="{{ route('transfer.index') }}" class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-white text-emerald-950 font-extrabold text-xs sm:text-sm shadow-lg hover:bg-emerald-50 transition">
                    <span class="fa fa-paper-plane text-emerald-600"></span>
                    <span>Withdraw to Bank</span>
                </a>
                <a href="{{ route('gateway.virtual-accounts') }}" class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-white/15 hover:bg-white/25 text-white border border-white/20 font-bold text-xs sm:text-sm backdrop-blur-sm transition">
                    <span class="fa fa-building-columns"></span>
                    <span>Virtual Account</span>
                </a>
                <a href="{{ route('transaction-history') }}" class="inline-flex items-center justify-center gap-2 px-4 py-3 rounded-xl bg-transparent hover:bg-white/10 text-emerald-100 font-semibold text-xs sm:text-sm transition ml-auto">
                    <span>Ledger</span>
                    <span class="fa fa-arrow-right text-xs"></span>
                </a>
            </div>
        </div>

        <!-- Slider Section - Kept & Styled to fit seamlessly -->
        <div class="lg:col-span-5">
            <div class="swiper mySwiper rounded-3xl overflow-hidden shadow-xl border border-slate-200/60 h-full min-h-[16rem] lg:min-h-full">
                <div class="swiper-wrapper h-full">
                    @if(isset($slides) && is_object($slides) && method_exists($slides, 'count') && $slides->count() > 0)
                        @foreach($slides as $slide)
                            <div class="swiper-slide h-full">
                                @if($slide->image_path)
                                    <div class="relative h-64 lg:h-full min-h-[18rem]">
                                        <img src="{{ asset('storage/' . $slide->image_path) }}" class="w-full h-full object-cover" alt="{{ $slide->title }}">
                                        <div class="absolute inset-0 bg-gradient-to-t from-[#022c22]/90 via-[#042f2e]/40 to-transparent flex items-end">
                                            <div class="p-6 sm:p-8 text-white">
                                                @if($slide->title)
                                                    <h2 class="text-2xl lg:text-3xl font-black mb-2 leading-tight">{{ $slide->title }}</h2>
                                                @endif
                                                @if($slide->description)
                                                    <p class="text-sm lg:text-base text-emerald-100/95 line-clamp-2">{{ $slide->description }}</p>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                @elseif($slide->title || $slide->description)
                                    <div class="relative bg-gradient-to-br from-[#022c22] via-[#0f766e] to-[#059669] p-6 sm:p-8 text-white overflow-hidden h-64 lg:h-full min-h-[18rem] flex items-center">
                                        <div class="absolute inset-0 overflow-hidden">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320" class="w-full h-full opacity-15 absolute bottom-0">
                                                <path fill="currentColor" fill-opacity="1" d="M0,224L48,218.7C96,213,192,203,288,202.7C384,203,480,213,576,224C672,235,768,245,864,234.7C960,224,1056,192,1152,181.3C1248,171,1344,181,1392,186.7L1440,192L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path>
                                            </svg>
                                        </div>
                                        <div class="relative z-20">
                                            <span class="inline-block px-3 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-wider bg-white/15 text-emerald-200 mb-3">
                                                {{ config('app.name') }} Spotlight
                                            </span>
                                            @if($slide->title)
                                                <h2 class="text-2xl lg:text-3xl font-black mb-3 leading-tight">{{ $slide->title }}</h2>
                                            @endif
                                            @if($slide->description)
                                                <p class="text-sm lg:text-base text-emerald-100/90">{{ $slide->description }}</p>
                                            @endif
                                        </div>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    @else
                        <!-- Fallback Slide -->
                        <div class="swiper-slide h-full">
                            <div class="relative bg-gradient-to-br from-[#022c22] via-[#0f766e] to-[#059669] p-6 sm:p-8 text-white overflow-hidden h-64 lg:h-full min-h-[18rem] flex flex-col justify-between">
                                <div class="absolute inset-0 overflow-hidden pointer-events-none">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320" class="w-full h-full opacity-15 absolute bottom-0">
                                        <path fill="currentColor" fill-opacity="1" d="M0,224L48,218.7C96,213,192,203,288,202.7C384,203,480,213,576,224C672,235,768,245,864,234.7C960,224,1056,192,1152,181.3C1248,171,1344,181,1392,186.7L1440,192L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path>
                                    </svg>
                                </div>
                                <div class="relative z-20">
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-extrabold uppercase tracking-wider bg-white/15 text-emerald-200 border border-white/15">
                                        <span class="fa fa-bolt text-amber-300"></span> Seamless Collections
                                    </span>
                                    <h2 class="text-2xl sm:text-3xl font-black mt-4 leading-tight">
                                        Fast, Reliable Collections & Instant Settlements
                                    </h2>
                                    <p class="text-sm sm:text-base text-emerald-100/90 mt-2">
                                        Accept payments via Virtual Accounts, Cards, and Transfers with real-time webhooks.
                                    </p>
                                </div>
                                <div class="relative z-20 mt-4 pt-4 border-t border-white/15 flex items-center justify-between text-xs font-bold text-emerald-100">
                                    <span>99.9% Gateway Uptime</span>
                                    <a href="{{ route('gateway.api-keys') }}" class="underline hover:text-white">Get API Keys →</a>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
                <div class="swiper-pagination"></div>
                <div class="swiper-button-next"></div>
                <div class="swiper-button-prev"></div>
            </div>
        </div>
    </div>

    <!-- Quick Actions Grid -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <a href="{{ route('transfer.index') }}" class="group bg-white rounded-2xl p-5 shadow-sm hover:shadow-xl border border-slate-200/80 hover:border-emerald-300 transition-all duration-200 flex items-center gap-4">
            <div class="h-13 w-13 rounded-2xl bg-emerald-50 text-emerald-600 group-hover:bg-emerald-600 group-hover:text-white flex items-center justify-center shrink-0 transition-colors duration-200 text-xl">
                <span class="fa fa-paper-plane"></span>
            </div>
            <div class="min-w-0">
                <div class="text-sm sm:text-base font-extrabold text-slate-900 group-hover:text-emerald-700 transition">Withdraw</div>
                <div class="text-xs text-slate-500 truncate mt-0.5">To settlement bank</div>
            </div>
        </a>

        <a href="{{ route('gateway.transactions') }}" class="group bg-white rounded-2xl p-5 shadow-sm hover:shadow-xl border border-slate-200/80 hover:border-purple-300 transition-all duration-200 flex items-center gap-4">
            <div class="h-13 w-13 rounded-2xl bg-purple-50 text-purple-600 group-hover:bg-purple-600 group-hover:text-white flex items-center justify-center shrink-0 transition-colors duration-200 text-xl">
                <span class="fa fa-receipt"></span>
            </div>
            <div class="min-w-0">
                <div class="text-sm sm:text-base font-extrabold text-slate-900 group-hover:text-purple-700 transition">Transactions</div>
                <div class="text-xs text-slate-500 truncate mt-0.5">Gateway payment logs</div>
            </div>
        </a>

        <a href="{{ route('gateway.virtual-accounts') }}" class="group bg-white rounded-2xl p-5 shadow-sm hover:shadow-xl border border-slate-200/80 hover:border-blue-300 transition-all duration-200 flex items-center gap-4">
            <div class="h-13 w-13 rounded-2xl bg-blue-50 text-blue-600 group-hover:bg-blue-600 group-hover:text-white flex items-center justify-center shrink-0 transition-colors duration-200 text-xl">
                <span class="fa fa-building-columns"></span>
            </div>
            <div class="min-w-0">
                <div class="text-sm sm:text-base font-extrabold text-slate-900 group-hover:text-blue-700 transition">Virtual Account</div>
                <div class="text-xs text-slate-500 truncate mt-0.5">Receive bank transfers</div>
            </div>
        </a>

        <a href="{{ route('gateway.api-keys') }}" class="group bg-white rounded-2xl p-5 shadow-sm hover:shadow-xl border border-slate-200/80 hover:border-amber-300 transition-all duration-200 flex items-center gap-4">
            <div class="h-13 w-13 rounded-2xl bg-amber-50 text-amber-600 group-hover:bg-amber-600 group-hover:text-white flex items-center justify-center shrink-0 transition-colors duration-200 text-xl">
                <span class="fa fa-key"></span>
            </div>
            <div class="min-w-0">
                <div class="text-sm sm:text-base font-extrabold text-slate-900 group-hover:text-amber-700 transition">API Keys</div>
                <div class="text-xs text-slate-500 truncate mt-0.5">{{ $apiKeysCount }} active key(s)</div>
            </div>
        </a>
    </div>

    <!-- Accounts Section -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Settlement Account Card -->
        <div class="bg-white rounded-3xl p-6 sm:p-7 shadow-sm border border-slate-200/80 flex flex-col justify-between"
             x-data="{ copiedSettlement: false }">
            <div>
                <div class="flex items-start justify-between gap-4">
                    <div class="flex items-center gap-3.5">
                        <div class="h-12 w-12 rounded-2xl bg-emerald-50 text-emerald-700 border border-emerald-200/60 flex items-center justify-center shrink-0">
                            <span class="fa fa-university text-xl"></span>
                        </div>
                        <div>
                            <div class="text-xs text-slate-400 font-extrabold uppercase tracking-wider">Payout Destination</div>
                            <div class="mt-0.5 text-lg font-black text-slate-900">
                                {{ $hasSettlement ? (optional($kyb)->settlement_bank_name ?? 'Settlement Account') : 'Not Configured' }}
                            </div>
                        </div>
                    </div>
                    <span class="inline-flex items-center gap-1.5 text-xs font-extrabold px-3 py-1 rounded-full border {{ $hasSettlement ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-amber-50 text-amber-700 border-amber-200' }}">
                        <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
                        {{ $hasSettlement ? 'READY' : 'SETUP NEEDED' }}
                    </span>
                </div>

                <div class="mt-6 bg-slate-50/90 border border-slate-200/70 rounded-2xl p-4 space-y-3">
                    <div class="flex justify-between items-center text-sm">
                        <span class="text-slate-500 font-medium">Account Name</span>
                        <span class="text-slate-900 font-bold text-right truncate max-w-[14rem] sm:max-w-xs">
                            {{ $hasSettlement ? (optional($kyb)->settlement_account_name ?? '—') : '—' }}
                        </span>
                    </div>
                    <div class="border-t border-slate-200/60 pt-3 flex justify-between items-center text-sm">
                        <span class="text-slate-500 font-medium">Account Number</span>
                        <div class="flex items-center gap-2">
                            <span class="text-slate-900 font-extrabold font-mono text-base tracking-wider">
                                {{ $hasSettlement ? (optional($kyb)->settlement_account_number ?? '—') : '—' }}
                            </span>
                            @if($hasSettlement && optional($kyb)->settlement_account_number)
                                <button
                                    type="button"
                                    @click="navigator.clipboard.writeText('{{ optional($kyb)->settlement_account_number }}'); copiedSettlement = true; setTimeout(() => copiedSettlement = false, 2000)"
                                    class="px-2 py-1 rounded-lg bg-white border border-slate-200 text-xs font-bold text-slate-600 hover:text-emerald-600 hover:border-emerald-200 transition cursor-pointer"
                                >
                                    <span class="fa" :class="copiedSettlement ? 'fa-check text-emerald-600' : 'fa-copy'"></span>
                                    <span x-text="copiedSettlement ? 'Copied' : 'Copy'"></span>
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-5 flex items-center gap-3">
                <a href="{{ route('onboarding') }}" class="inline-flex flex-1 items-center justify-center px-5 py-3.5 rounded-2xl bg-slate-900 hover:bg-slate-800 text-white text-sm font-bold transition shadow-sm">
                    <span>{{ $hasSettlement ? 'Update Settlement Bank' : 'Configure Settlement Bank' }}</span>
                    <span class="fa fa-arrow-right ml-2 text-xs"></span>
                </a>
                @if($hasSettlement)
                    <a href="{{ route('transfer.index') }}" class="inline-flex items-center justify-center px-5 py-3.5 rounded-2xl bg-emerald-50 hover:bg-emerald-100 text-emerald-700 text-sm font-extrabold transition">
                        Withdraw
                    </a>
                @endif
            </div>
        </div>

        <!-- Dedicated Virtual Account Card -->
        <div class="bg-white rounded-3xl p-6 sm:p-7 shadow-sm border border-slate-200/80 flex flex-col justify-between"
             x-data="{ copiedVa: false }">
            <div>
                <div class="flex items-start justify-between gap-4">
                    <div class="flex items-center gap-3.5">
                        <div class="h-12 w-12 rounded-2xl bg-blue-50 text-blue-600 border border-blue-200/60 flex items-center justify-center shrink-0">
                            <span class="fa fa-building-columns text-xl"></span>
                        </div>
                        <div>
                            <div class="text-xs text-slate-400 font-extrabold uppercase tracking-wider">Collection Account</div>
                            <div class="mt-0.5 text-lg font-black text-slate-900">
                                {{ $virtualAccount?->bank_name ?? 'Virtual Account Not Generated' }}
                            </div>
                        </div>
                    </div>
                    <span class="inline-flex items-center gap-1.5 text-xs font-extrabold px-3 py-1 rounded-full border {{ $virtualAccount ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-slate-100 text-slate-600 border-slate-200' }}">
                        <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
                        {{ $virtualAccount ? 'ACTIVE' : 'INACTIVE' }}
                    </span>
                </div>

                <div class="mt-6 bg-slate-50/90 border border-slate-200/70 rounded-2xl p-4 space-y-3">
                    <div class="flex justify-between items-center text-sm">
                        <span class="text-slate-500 font-medium">Account Name</span>
                        <span class="text-slate-900 font-bold text-right truncate max-w-[14rem] sm:max-w-xs">
                            {{ $virtualAccount?->account_name ?? '—' }}
                        </span>
                    </div>
                    <div class="border-t border-slate-200/60 pt-3 flex justify-between items-center text-sm">
                        <span class="text-slate-500 font-medium">Account Number</span>
                        <div class="flex items-center gap-2">
                            <span class="text-slate-900 font-extrabold font-mono text-base tracking-wider">
                                {{ $virtualAccount?->account_number ?? '—' }}
                            </span>
                            @if($virtualAccount?->account_number)
                                <button
                                    type="button"
                                    @click="navigator.clipboard.writeText('{{ $virtualAccount->account_number }}'); copiedVa = true; setTimeout(() => copiedVa = false, 2000)"
                                    class="px-2 py-1 rounded-lg bg-white border border-slate-200 text-xs font-bold text-slate-600 hover:text-emerald-600 hover:border-emerald-200 transition cursor-pointer"
                                >
                                    <span class="fa" :class="copiedVa ? 'fa-check text-emerald-600' : 'fa-copy'"></span>
                                    <span x-text="copiedVa ? 'Copied' : 'Copy'"></span>
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-5">
                <a href="{{ route('gateway.virtual-accounts') }}" class="inline-flex w-full items-center justify-center px-5 py-3.5 rounded-2xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold transition shadow-sm">
                    <span>{{ $virtualAccount ? 'Manage Virtual Accounts' : 'Generate Virtual Account' }}</span>
                    <span class="fa fa-arrow-right ml-2 text-xs"></span>
                </a>
            </div>
        </div>
    </div>

    <!-- Activity Section: Recent Gateway Transactions & Recent Withdrawals -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Recent Gateway Transactions -->
        <div class="lg:col-span-7 bg-white rounded-3xl shadow-sm border border-slate-200/80 overflow-hidden flex flex-col">
            <div class="p-6 pb-4 border-b border-slate-100 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="h-10 w-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                        <span class="fa fa-arrow-right-arrow-left"></span>
                    </div>
                    <div>
                        <h3 class="text-base sm:text-lg font-extrabold text-slate-900">Recent Gateway Transactions</h3>
                        <p class="text-xs text-slate-500">Latest incoming customer payments</p>
                    </div>
                </div>
                <a href="{{ route('gateway.transactions') }}" class="text-xs sm:text-sm font-bold text-emerald-600 hover:text-emerald-700 flex items-center gap-1.5 px-3 py-1.5 rounded-xl hover:bg-emerald-50 transition">
                    <span>View all</span>
                    <span class="fa fa-chevron-right text-[10px]"></span>
                </a>
            </div>

            <div class="overflow-x-auto flex-1">
                <table class="w-full text-sm">
                    <thead class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400 bg-slate-50/80 border-b border-slate-100">
                        <tr>
                            <th class="py-3.5 px-5 text-left">Reference</th>
                            <th class="py-3.5 px-4 text-left">Amount</th>
                            <th class="py-3.5 px-4 text-left">Method</th>
                            <th class="py-3.5 px-5 text-right">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($recentGatewayTransactions as $tx)
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="py-3.5 px-5">
                                    <div class="font-bold text-slate-900 font-mono text-xs sm:text-sm truncate max-w-[10rem] sm:max-w-[13rem]" title="{{ $tx->reference }}">
                                        {{ $tx->reference }}
                                    </div>
                                    <div class="text-[11px] text-slate-400 mt-0.5">
                                        {{ optional($tx->created_at)->format('d M Y, h:i A') }}
                                    </div>
                                </td>
                                <td class="py-3.5 px-4 font-extrabold text-slate-900 whitespace-nowrap">
                                    <x-naira-symbol class="inline-block h-3.5 w-3.5 -mt-0.5 text-slate-500" />{{ formatNumber(($tx->amount ?? 0) / 100) }}
                                </td>
                                <td class="py-3.5 px-4">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-lg text-xs font-bold bg-slate-100 text-slate-700">
                                        {{ strtoupper($tx->method ?: 'N/A') }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-5 text-right">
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
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-14 px-6 text-center">
                                    <div class="h-14 w-14 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3 text-xl">
                                        <span class="fa fa-inbox"></span>
                                    </div>
                                    <p class="font-bold text-slate-700 text-sm">No gateway transactions yet</p>
                                    <p class="text-xs text-slate-400 mt-1">Payments processed via your API or virtual accounts will show up here.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Recent Withdrawals -->
        <div class="lg:col-span-5 bg-white rounded-3xl shadow-sm border border-slate-200/80 overflow-hidden flex flex-col">
            <div class="p-6 pb-4 border-b border-slate-100 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="h-10 w-10 rounded-xl bg-teal-50 text-teal-600 flex items-center justify-center">
                        <span class="fa fa-paper-plane"></span>
                    </div>
                    <div>
                        <h3 class="text-base sm:text-lg font-extrabold text-slate-900">Recent Withdrawals</h3>
                        <p class="text-xs text-slate-500">Payouts to your settlement bank</p>
                    </div>
                </div>
                <a href="{{ route('transfer.index') }}" class="text-xs sm:text-sm font-bold text-emerald-600 hover:text-emerald-700 flex items-center gap-1.5 px-3 py-1.5 rounded-xl hover:bg-emerald-50 transition">
                    <span>Withdraw</span>
                    <span class="fa fa-chevron-right text-[10px]"></span>
                </a>
            </div>

            <div class="p-5 space-y-3 flex-1">
                @forelse ($recentWithdrawals as $w)
                    <a href="{{ route('transfer.receipt', $w->hash_id) }}" class="group block p-4 rounded-2xl border border-slate-200/70 hover:bg-slate-50/80 hover:border-emerald-300 transition-all duration-200">
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex items-start gap-3 min-w-0">
                                <div class="h-10 w-10 rounded-xl bg-slate-100 group-hover:bg-emerald-50 text-slate-600 group-hover:text-emerald-600 flex items-center justify-center shrink-0 transition">
                                    <span class="fa fa-building-columns text-sm"></span>
                                </div>
                                <div class="min-w-0">
                                    <div class="text-sm font-extrabold text-slate-900 truncate">
                                        {{ $w->account_name ?: ($w->bank_name ?? 'Settlement Bank') }}
                                    </div>
                                    <div class="text-xs text-slate-500 mt-0.5 truncate">
                                        {{ $w->bank_name ?? 'Bank' }} • <span class="font-mono">{{ $w->account_number ?? '' }}</span>
                                    </div>
                                    <div class="text-[11px] text-slate-400 mt-1 flex items-center gap-1">
                                        <span class="fa fa-clock"></span>
                                        <span>{{ optional($w->created_at)->format('d M Y, h:i A') }}</span>
                                    </div>
                                </div>
                            </div>

                            <div class="text-right shrink-0">
                                <div class="text-sm sm:text-base font-black text-slate-900 whitespace-nowrap">
                                    <x-naira-symbol class="inline-block h-3.5 w-3.5 -mt-0.5 text-slate-500" />{{ formatNumber(($w->amount ?? 0) + ($w->fee ?? 0)) }}
                                </div>
                                <div class="mt-1.5">
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-extrabold
                                        @if($w->status === 'success') bg-emerald-50 text-emerald-700 border border-emerald-200
                                        @elseif($w->status === 'failed') bg-rose-50 text-rose-700 border border-rose-200
                                        @else bg-amber-50 text-amber-700 border border-amber-200 @endif
                                    ">
                                        <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
                                        {{ strtoupper($w->status) }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </a>
                @empty
                    <div class="py-12 px-4 text-center">
                        <div class="h-14 w-14 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3 text-xl">
                            <span class="fa fa-arrow-up-from-bracket"></span>
                        </div>
                        <p class="font-bold text-slate-700 text-sm">No withdrawals yet</p>
                        <p class="text-xs text-slate-400 mt-1">Your bank settlement payouts and receipts will appear here.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<x-slot:headerTitle>Dashboard</x-slot:headerTitle>

@push('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
    <style>
        .swiper-button-next,
        .swiper-button-prev {
            color: white !important;
            width: 34px !important;
            height: 34px !important;
            background: rgba(0, 0, 0, 0.25);
            backdrop-filter: blur(4px);
            border-radius: 9999px;
        }
        .swiper-button-next:after,
        .swiper-button-prev:after {
            font-size: 14px !important;
            font-weight: bold;
        }
        .swiper-pagination-bullet {
            background: white !important;
            opacity: 0.6;
        }
        .swiper-pagination-bullet-active {
            opacity: 1;
            background: white !important;
            width: 18px !important;
            border-radius: 9999px !important;
        }
    </style>
@endpush

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const swiper = new Swiper('.mySwiper', {
                loop: true,
                autoplay: {
                    delay: 4500,
                    disableOnInteraction: false,
                },
                pagination: {
                    el: '.swiper-pagination',
                    clickable: true,
                },
                navigation: {
                    nextEl: '.swiper-button-next',
                    prevEl: '.swiper-button-prev',
                },
            });
        });
    </script>
@endpush
