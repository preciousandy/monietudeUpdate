<div class="p-4 sm:p-6 bg-slate-50 min-h-screen space-y-5 max-w-xl mx-auto pb-24 text-slate-800">
    
    <!-- Merchant Profile & Wallet Banner Card -->
    <div class="relative overflow-hidden rounded-3xl p-5 shadow-xl border border-emerald-500/30 text-white" 
         style="background: linear-gradient(135deg, #022c22 0%, #042f2e 50%, #065f46 100%);">
        <!-- Subtle decorative glow -->
        <div class="absolute -right-10 -bottom-10 w-40 h-40 bg-emerald-500/10 rounded-full blur-2xl pointer-events-none"></div>
        <div class="absolute -left-10 -top-10 w-32 h-32 bg-emerald-400/10 rounded-full blur-xl pointer-events-none"></div>

        <div class="relative z-10 flex items-start justify-between gap-3">
            <div class="flex items-center gap-3.5 min-w-0">
                <div class="relative shrink-0">
                    <img src="{{ auth()->user()->profile_photo }}" alt="User Profile" class="h-12 w-12 rounded-2xl object-cover ring-2 ring-emerald-400/40 shadow-md">
                    <span class="absolute -bottom-1 -right-1 w-3.5 h-3.5 bg-emerald-400 border-2 border-[#022c22] rounded-full"></span>
                </div>
                <div class="min-w-0">
                    <h3 class="font-extrabold text-base text-white tracking-tight truncate">
                        {{ auth()->user()->name }}
                    </h3>
                    <p class="text-xs text-emerald-200/80 truncate font-mono mt-0.5">
                        {{ auth()->user()->email }}
                    </p>
                    @if(auth()->user()->company_name)
                        <span class="inline-block mt-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-400/30 truncate">
                            {{ auth()->user()->company_name }}
                        </span>
                    @endif
                </div>
            </div>

            <!-- KYC / Account Verification Status -->
            <div class="shrink-0">
                <span @class([
                    'inline-flex items-center gap-1 px-2.5 py-1 text-[11px] font-extrabold rounded-full border shadow-sm',
                    'bg-emerald-500/20 text-emerald-300 border-emerald-400/30' => auth()->user()->kyc_status == 'Verified',
                    'bg-amber-500/20 text-amber-300 border-amber-400/30' => auth()->user()->kyc_status == 'Pending',
                    'bg-rose-500/20 text-rose-300 border-rose-400/30' => auth()->user()->kyc_status == 'Unverified',
                ])>
                    <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
                    {{ ucfirst(auth()->user()->kyc_status ?? 'Unverified') }}
                </span>
            </div>
        </div>

        <!-- Available Balance Bar -->
        <div class="mt-5 pt-4 border-t border-white/10 flex items-center justify-between">
            <div>
                <span class="text-[10px] font-bold uppercase tracking-widest text-emerald-200/80 block">AVAILABLE WALLET BALANCE</span>
                <div class="text-xl font-extrabold text-white mt-0.5 font-sans flex items-center gap-1">
                    <x-naira-symbol class="inline-block h-4 w-4 text-emerald-300 -mt-0.5" />
                    <span>{{ formatNumber(auth()->user()->wallet_balance) }}</span>
                </div>
            </div>
            <a href="{{ route('transfer.index') }}" @click="showMobileMenu = false" class="px-3 py-2 rounded-xl bg-emerald-500 hover:bg-emerald-400 text-white font-bold text-xs shadow transition flex items-center gap-1.5">
                <span class="fa fa-paper-plane text-xs"></span>
                <span>Transfer</span>
            </a>
        </div>
    </div>

    <!-- MAIN MENU -->
    <section class="space-y-2">
        <div class="px-2 flex items-center justify-between text-xs font-extrabold uppercase tracking-wider text-slate-400">
            <span>Main Menu</span>
            <span class="w-8 h-0.5 bg-slate-200 rounded-full"></span>
        </div>

        <div class="bg-white rounded-2xl p-1.5 shadow-sm border border-slate-200/80 divide-y divide-slate-100">
            
            <!-- Home -->
            <a href="{{route('home')}}" @click="showMobileMenu = false" class="group flex items-center justify-between p-3 rounded-xl hover:bg-slate-50 transition duration-150">
                <div class="flex items-center gap-3.5 min-w-0">
                    <div class="h-10 w-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-base shrink-0 group-hover:scale-105 group-hover:bg-emerald-600 group-hover:text-white transition">
                        <span class="fa fa-home"></span>
                    </div>
                    <div>
                        <div class="font-bold text-sm text-slate-900 group-hover:text-emerald-700 transition">Home</div>
                        <div class="text-xs text-slate-400 truncate">Dashboard overview & metrics</div>
                    </div>
                </div>
                <span class="fa fa-chevron-right text-xs text-slate-300 group-hover:text-emerald-600 group-hover:translate-x-1 transition"></span>
            </a>

            <!-- Transactions -->
            <a href="{{route('gateway.transactions')}}" @click="showMobileMenu = false" class="group flex items-center justify-between p-3 rounded-xl hover:bg-slate-50 transition duration-150">
                <div class="flex items-center gap-3.5 min-w-0">
                    <div class="h-10 w-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-base shrink-0 group-hover:scale-105 group-hover:bg-blue-600 group-hover:text-white transition">
                        <span class="fa fa-receipt"></span>
                    </div>
                    <div>
                        <div class="font-bold text-sm text-slate-900 group-hover:text-blue-700 transition">Transactions</div>
                        <div class="text-xs text-slate-400 truncate">Gateway logs & status</div>
                    </div>
                </div>
                <span class="fa fa-chevron-right text-xs text-slate-300 group-hover:text-blue-600 group-hover:translate-x-1 transition"></span>
            </a>

            <!-- Cards -->
            <a href="{{route('coming-soon')}}" @click="showMobileMenu = false" class="group flex items-center justify-between p-3 rounded-xl hover:bg-slate-50 transition duration-150">
                <div class="flex items-center gap-3.5 min-w-0">
                    <div class="h-10 w-10 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center text-base shrink-0 group-hover:scale-105 group-hover:bg-purple-600 group-hover:text-white transition">
                        <span class="fa fa-credit-card"></span>
                    </div>
                    <div>
                        <div class="font-bold text-sm text-slate-900 group-hover:text-purple-700 transition flex items-center gap-2">
                            <span>Cards</span>
                            <span class="px-2 py-0.5 text-[10px] font-extrabold rounded-full bg-purple-100 text-purple-700">Soon</span>
                        </div>
                        <div class="text-xs text-slate-400 truncate">Virtual & physical card issuing</div>
                    </div>
                </div>
                <span class="fa fa-chevron-right text-xs text-slate-300 group-hover:text-purple-600 group-hover:translate-x-1 transition"></span>
            </a>

            <!-- Virtual Accounts -->
            <a href="{{route('gateway.virtual-accounts')}}" @click="showMobileMenu = false" class="group flex items-center justify-between p-3 rounded-xl hover:bg-slate-50 transition duration-150">
                <div class="flex items-center gap-3.5 min-w-0">
                    <div class="h-10 w-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-base shrink-0 group-hover:scale-105 group-hover:bg-indigo-600 group-hover:text-white transition">
                        <span class="fa fa-building-columns"></span>
                    </div>
                    <div>
                        <div class="font-bold text-sm text-slate-900 group-hover:text-indigo-700 transition">Virtual Accounts</div>
                        <div class="text-xs text-slate-400 truncate">Dedicated merchant accounts</div>
                    </div>
                </div>
                <span class="fa fa-chevron-right text-xs text-slate-300 group-hover:text-indigo-600 group-hover:translate-x-1 transition"></span>
            </a>

            <!-- Transfers -->
            <a href="{{route('transfer.index')}}" @click="showMobileMenu = false" class="group flex items-center justify-between p-3 rounded-xl hover:bg-slate-50 transition duration-150">
                <div class="flex items-center gap-3.5 min-w-0">
                    <div class="h-10 w-10 rounded-xl bg-teal-50 text-teal-600 flex items-center justify-center text-base shrink-0 group-hover:scale-105 group-hover:bg-teal-600 group-hover:text-white transition">
                        <span class="fa fa-paper-plane"></span>
                    </div>
                    <div>
                        <div class="font-bold text-sm text-slate-900 group-hover:text-teal-700 transition">Transfers</div>
                        <div class="text-xs text-slate-400 truncate">Instant bank settlement & payouts</div>
                    </div>
                </div>
                <span class="fa fa-chevron-right text-xs text-slate-300 group-hover:text-teal-600 group-hover:translate-x-1 transition"></span>
            </a>

            <!-- Webhook Events -->
            <a href="{{route('gateway.webhooks')}}" @click="showMobileMenu = false" class="group flex items-center justify-between p-3 rounded-xl hover:bg-slate-50 transition duration-150">
                <div class="flex items-center gap-3.5 min-w-0">
                    <div class="h-10 w-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-base shrink-0 group-hover:scale-105 group-hover:bg-amber-600 group-hover:text-white transition">
                        <span class="fa fa-plug"></span>
                    </div>
                    <div>
                        <div class="font-bold text-sm text-slate-900 group-hover:text-amber-700 transition">Webhook Events</div>
                        <div class="text-xs text-slate-400 truncate">Real-time payment notifications</div>
                    </div>
                </div>
                <span class="fa fa-chevron-right text-xs text-slate-300 group-hover:text-amber-600 group-hover:translate-x-1 transition"></span>
            </a>

            <!-- Preferences -->
            <a href="{{route('gateway.preferences')}}" @click="showMobileMenu = false" class="group flex items-center justify-between p-3 rounded-xl hover:bg-slate-50 transition duration-150">
                <div class="flex items-center gap-3.5 min-w-0">
                    <div class="h-10 w-10 rounded-xl bg-cyan-50 text-cyan-600 flex items-center justify-center text-base shrink-0 group-hover:scale-105 group-hover:bg-cyan-600 group-hover:text-white transition">
                        <span class="fa fa-sliders"></span>
                    </div>
                    <div>
                        <div class="font-bold text-sm text-slate-900 group-hover:text-cyan-700 transition">Preferences</div>
                        <div class="text-xs text-slate-400 truncate">Charge modes & settings</div>
                    </div>
                </div>
                <span class="fa fa-chevron-right text-xs text-slate-300 group-hover:text-cyan-600 group-hover:translate-x-1 transition"></span>
            </a>
            
            <!-- API Keys -->
            <a href="{{route('gateway.api-keys')}}" @click="showMobileMenu = false" class="group flex items-center justify-between p-3 rounded-xl hover:bg-slate-50 transition duration-150">
                <div class="flex items-center gap-3.5 min-w-0">
                    <div class="h-10 w-10 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center text-base shrink-0 group-hover:scale-105 group-hover:bg-rose-600 group-hover:text-white transition">
                        <span class="fa fa-key"></span>
                    </div>
                    <div>
                        <div class="font-bold text-sm text-slate-900 group-hover:text-rose-700 transition">API Keys</div>
                        <div class="text-xs text-slate-400 truncate">Secret keys & credentials</div>
                    </div>
                </div>
                <span class="fa fa-chevron-right text-xs text-slate-300 group-hover:text-rose-600 group-hover:translate-x-1 transition"></span>
            </a>

            <!-- Documentation -->
            <a href="{{route('gateway.docs')}}" @click="showMobileMenu = false" class="group flex items-center justify-between p-3 rounded-xl hover:bg-slate-50 transition duration-150">
                <div class="flex items-center gap-3.5 min-w-0">
                    <div class="h-10 w-10 rounded-xl bg-violet-50 text-violet-600 flex items-center justify-center text-base shrink-0 group-hover:scale-105 group-hover:bg-violet-600 group-hover:text-white transition">
                        <span class="fa fa-book-open"></span>
                    </div>
                    <div>
                        <div class="font-bold text-sm text-slate-900 group-hover:text-violet-700 transition">Documentation</div>
                        <div class="text-xs text-slate-400 truncate">API reference & endpoints</div>
                    </div>
                </div>
                <span class="fa fa-chevron-right text-xs text-slate-300 group-hover:text-violet-600 group-hover:translate-x-1 transition"></span>
            </a>

        </div>
    </section>

    <!-- ACCOUNT SECTION -->
    <section class="space-y-2">
        <div class="px-2 flex items-center justify-between text-xs font-extrabold uppercase tracking-wider text-slate-400">
            <span>Account</span>
            <span class="w-8 h-0.5 bg-slate-200 rounded-full"></span>
        </div>

        <div class="bg-white rounded-2xl p-1.5 shadow-sm border border-slate-200/80 divide-y divide-slate-100">
            
            <!-- Profile Settings -->
            <a href="{{route('profile')}}" @click="showMobileMenu = false" class="group flex items-center justify-between p-3 rounded-xl hover:bg-slate-50 transition duration-150">
                <div class="flex items-center gap-3.5 min-w-0">
                    <div class="h-10 w-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-base shrink-0 group-hover:scale-105 group-hover:bg-emerald-600 group-hover:text-white transition">
                        <span class="fa fa-user-circle"></span>
                    </div>
                    <div>
                        <div class="font-bold text-sm text-slate-900 group-hover:text-emerald-700 transition">Profile Settings</div>
                        <div class="text-xs text-slate-400 truncate">Personal details & information</div>
                    </div>
                </div>
                <span class="fa fa-chevron-right text-xs text-slate-300 group-hover:text-emerald-600 group-hover:translate-x-1 transition"></span>
            </a>

            <!-- Edit Company Details -->
            <a href="{{route('contact-support')}}" @click="showMobileMenu = false" class="group flex items-center justify-between p-3 rounded-xl hover:bg-slate-50 transition duration-150">
                <div class="flex items-center gap-3.5 min-w-0">
                    <div class="h-10 w-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-base shrink-0 group-hover:scale-105 group-hover:bg-blue-600 group-hover:text-white transition">
                        <span class="fa fa-user-pen"></span>
                    </div>
                    <div>
                        <div class="font-bold text-sm text-slate-900 group-hover:text-blue-700 transition">Edit Company Details</div>
                        <div class="text-xs text-slate-400 truncate">Business name & information</div>
                    </div>
                </div>
                <span class="fa fa-chevron-right text-xs text-slate-300 group-hover:text-blue-600 group-hover:translate-x-1 transition"></span>
            </a>

            <!-- Account Verification -->
            @if (strtolower(auth()->user()->kyc_status ?? '') === 'verified')
                <div class="flex items-center justify-between p-3 rounded-xl bg-slate-50/80 border border-slate-100 cursor-not-allowed opacity-90 select-none">
                    <div class="flex items-center gap-3.5 min-w-0">
                        <div class="h-10 w-10 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center text-base shrink-0 shadow-sm">
                            <span class="fa fa-shield-check"></span>
                        </div>
                        <div>
                            <div class="font-bold text-sm text-slate-800">Account Verification</div>
                            <div class="text-xs text-emerald-700 font-semibold">Verified Merchant Account</div>
                        </div>
                    </div>
                    <span class="inline-block px-2.5 py-0.5 text-[10px] font-extrabold rounded-full bg-emerald-100 text-emerald-700 border border-emerald-300 shadow-sm">
                        Verified
                    </span>
                </div>
            @else
                <a href="{{route('onboarding')}}" @click="showMobileMenu = false" class="group flex items-center justify-between p-3 rounded-xl hover:bg-slate-50 transition duration-150">
                    <div class="flex items-center gap-3.5 min-w-0">
                        <div class="h-10 w-10 rounded-xl bg-teal-50 text-teal-600 flex items-center justify-center text-base shrink-0 group-hover:scale-105 group-hover:bg-teal-600 group-hover:text-white transition">
                            <span class="fa fa-id-card"></span>
                        </div>
                        <div>
                            <div class="font-bold text-sm text-slate-900 group-hover:text-teal-700 transition">Account Verification</div>
                            <div class="text-xs text-slate-400 truncate">Identity & compliance status</div>
                        </div>
                    </div>
                    <span @class([
                        'inline-block px-2.5 py-0.5 text-[10px] font-extrabold rounded-full', 
                        'bg-amber-100 text-amber-700' => strtolower(auth()->user()->kyc_status ?? '') == 'pending',
                        'bg-rose-100 text-rose-700' => strtolower(auth()->user()->kyc_status ?? '') != 'pending',
                    ])>
                        {{ ucfirst(auth()->user()->kyc_status ?? 'Unverified') }}
                    </span>
                </a>
            @endif

            <!-- Transaction History -->
            <a href="{{route('transaction-history')}}" @click="showMobileMenu = false" class="group flex items-center justify-between p-3 rounded-xl hover:bg-slate-50 transition duration-150">
                <div class="flex items-center gap-3.5 min-w-0">
                    <div class="h-10 w-10 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center text-base shrink-0 group-hover:scale-105 group-hover:bg-slate-700 group-hover:text-white transition">
                        <span class="fa fa-clock-rotate-left"></span>
                    </div>
                    <div>
                        <div class="font-bold text-sm text-slate-900 group-hover:text-slate-700 transition">Transaction History</div>
                        <div class="text-xs text-slate-400 truncate">Wallet ledger statement</div>
                    </div>
                </div>
                <span class="fa fa-chevron-right text-xs text-slate-300 group-hover:text-slate-600 group-hover:translate-x-1 transition"></span>
            </a>

        </div>
    </section>

    <!-- SECURITY -->
    <section class="space-y-2">
        <div class="px-2 flex items-center justify-between text-xs font-extrabold uppercase tracking-wider text-slate-400">
            <span>Security</span>
            <span class="w-8 h-0.5 bg-slate-200 rounded-full"></span>
        </div>

        <div class="bg-white rounded-2xl p-1.5 shadow-sm border border-slate-200/80 divide-y divide-slate-100">
            
            <!-- Change Password -->
            <a href="{{route('profile.change-password')}}" @click="showMobileMenu = false" class="group flex items-center justify-between p-3 rounded-xl hover:bg-slate-50 transition duration-150">
                <div class="flex items-center gap-3.5 min-w-0">
                    <div class="h-10 w-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-base shrink-0 group-hover:scale-105 group-hover:bg-amber-600 group-hover:text-white transition">
                        <span class="fa fa-key"></span>
                    </div>
                    <div>
                        <div class="font-bold text-sm text-slate-900 group-hover:text-amber-700 transition">Change Password</div>
                        <div class="text-xs text-slate-400 truncate">Update account password</div>
                    </div>
                </div>
                <span class="fa fa-chevron-right text-xs text-slate-300 group-hover:text-amber-600 group-hover:translate-x-1 transition"></span>
            </a>

            <!-- Change Transaction PIN -->
            <a href="{{route('profile.change-transfer-pin')}}" @click="showMobileMenu = false" class="group flex items-center justify-between p-3 rounded-xl hover:bg-slate-50 transition duration-150">
                <div class="flex items-center gap-3.5 min-w-0">
                    <div class="h-10 w-10 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center text-base shrink-0 group-hover:scale-105 group-hover:bg-rose-600 group-hover:text-white transition">
                        <span class="fa fa-lock"></span>
                    </div>
                    <div>
                        <div class="font-bold text-sm text-slate-900 group-hover:text-rose-700 transition">Change Transaction PIN</div>
                        <div class="text-xs text-slate-400 truncate">4-digit transfer security pin</div>
                    </div>
                </div>
                <span class="fa fa-chevron-right text-xs text-slate-300 group-hover:text-rose-600 group-hover:translate-x-1 transition"></span>
            </a>

        </div>
    </section>

    <!-- RESOURCES & SUPPORT -->
    <section class="space-y-2">
        <div class="px-2 flex items-center justify-between text-xs font-extrabold uppercase tracking-wider text-slate-400">
            <span>Resources & Support</span>
            <span class="w-8 h-0.5 bg-slate-200 rounded-full"></span>
        </div>

        <div class="bg-white rounded-2xl p-1.5 shadow-sm border border-slate-200/80 divide-y divide-slate-100">
            
            <!-- Live Chat Support -->
            <a href="{{route('live-chat-welcome')}}" @click="showMobileMenu = false" class="group flex items-center justify-between p-3 rounded-xl hover:bg-slate-50 transition duration-150">
                <div class="flex items-center gap-3.5 min-w-0">
                    <div class="h-10 w-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-base shrink-0 group-hover:scale-105 group-hover:bg-emerald-600 group-hover:text-white transition">
                        <span class="fa fa-comments"></span>
                    </div>
                    <div>
                        <div class="font-bold text-sm text-slate-900 group-hover:text-emerald-700 transition">Live Chat Support</div>
                        <div class="text-xs text-slate-400 truncate">Chat directly with support</div>
                    </div>
                </div>
                <span class="fa fa-chevron-right text-xs text-slate-300 group-hover:text-emerald-600 group-hover:translate-x-1 transition"></span>
            </a>

            <!-- Send Report / Feedback -->
            <a href="{{route('feedback.create')}}" @click="showMobileMenu = false" class="group flex items-center justify-between p-3 rounded-xl hover:bg-slate-50 transition duration-150">
                <div class="flex items-center gap-3.5 min-w-0">
                    <div class="h-10 w-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-base shrink-0 group-hover:scale-105 group-hover:bg-blue-600 group-hover:text-white transition">
                        <span class="fa fa-envelope"></span>
                    </div>
                    <div>
                        <div class="font-bold text-sm text-slate-900 group-hover:text-blue-700 transition">Send Report / Feedback</div>
                        <div class="text-xs text-slate-400 truncate">Report issues or send feedback</div>
                    </div>
                </div>
                <span class="fa fa-chevron-right text-xs text-slate-300 group-hover:text-blue-600 group-hover:translate-x-1 transition"></span>
            </a>

            <!-- Terms & Conditions -->
            <a href="{{route('terms-and-conditions')}}" target="_blank" class="group flex items-center justify-between p-3 rounded-xl hover:bg-slate-50 transition duration-150">
                <div class="flex items-center gap-3.5 min-w-0">
                    <div class="h-10 w-10 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center text-base shrink-0 group-hover:scale-105 group-hover:bg-slate-700 group-hover:text-white transition">
                        <span class="fa fa-file text-base"></span>
                    </div>
                    <div>
                        <div class="font-bold text-sm text-slate-900 group-hover:text-slate-700 transition">Terms & Conditions</div>
                        <div class="text-xs text-slate-400 truncate">Service policies & legal terms</div>
                    </div>
                </div>
                <span class="fa fa-arrow-up-right-from-square text-xs text-slate-300 group-hover:text-slate-600 transition"></span>
            </a>

        </div>
    </section>

    <!-- LOGOUT BUTTON -->
    <div class="pt-2">
        <button 
            type="button"
            class="w-full p-4 font-extrabold text-red-600 bg-rose-50 hover:bg-rose-100 border border-rose-200/80 rounded-2xl transition duration-150 shadow-sm flex items-center justify-center gap-2.5 cursor-pointer text-sm" 
            wire:click="logout"
        >
            <span class="fa fa-arrow-right-from-bracket text-base"></span>
            <span>Log Out Account</span>
        </button>
    </div>

</div>
