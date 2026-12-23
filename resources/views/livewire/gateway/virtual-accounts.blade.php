<div class="p-4 lg:p-8 max-w-7xl mx-auto space-y-6">
    <x-loading-spinner wire:target="generate" />

    <!-- Virtual Account Update Announcement Banner -->
    <x-va-announcement-banner />

    <!-- Top Card: Dedicated Merchant Virtual Account -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-5 sm:p-7">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 border-b border-slate-100 pb-5 mb-6">
            <div class="flex items-center gap-3.5">
                <div class="h-11 w-11 rounded-2xl bg-emerald-50 text-emerald-600 border border-emerald-200/60 flex items-center justify-center text-lg shrink-0">
                    <span class="fa fa-building-columns"></span>
                </div>
                <div>
                    <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900">Virtual Bank Accounts</h2>
                    <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Dedicated virtual bank accounts for instant collections and bank transfer checkouts</p>
                </div>
            </div>
            <div class="flex items-center gap-2">
                @if(isset($virtualAccountEnabled) && !$virtualAccountEnabled)
                    <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs font-extrabold bg-rose-50 text-rose-700 border border-rose-200">
                        <span class="w-2 h-2 rounded-full bg-rose-500"></span>
                        Virtual Account Creation Temporarily Disabled
                    </span>
                @else
                    <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs font-extrabold bg-emerald-50 text-emerald-700 border border-emerald-200">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        PalmPay Instant Settlement Enabled
                    </span>
                @endif
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <!-- Current Main Merchant Account Showcase -->
            <div class="lg:col-span-7 rounded-3xl p-6 sm:p-7 relative overflow-hidden text-white shadow-xl border border-emerald-500/30 flex flex-col justify-between"
                 style="background: linear-gradient(135deg, #022c22 0%, #064e3b 55%, #059669 100%);"
                 x-data="{ copiedMainVa: false }">
                <div class="absolute -right-10 -bottom-10 w-44 h-44 bg-emerald-400/15 rounded-full blur-2xl pointer-events-none"></div>

                <div class="relative z-10 flex items-center justify-between mb-6">
                    <span class="inline-flex items-center gap-2 text-xs font-extrabold uppercase tracking-wider text-emerald-200">
                        <span class="fa fa-building-shield"></span>
                        Merchant Primary Collection Account
                    </span>
                    @if($virtualAccount)
                        <span class="px-3 py-1 rounded-full text-xs font-extrabold bg-emerald-400/20 text-emerald-200 border border-emerald-300/30">
                            ACTIVE
                        </span>
                    @else
                        <span class="px-3 py-1 rounded-full text-xs font-extrabold bg-white/10 text-emerald-100 border border-white/15">
                            NOT GENERATED
                        </span>
                    @endif
                </div>

                @if($virtualAccount)
                    <div class="relative z-10 space-y-5">
                        <div>
                            <span class="text-[11px] uppercase tracking-widest text-emerald-200/80 font-bold block">Account Number</span>
                            <div class="flex items-center gap-3 mt-1">
                                <span class="text-2xl sm:text-4xl font-black text-white tracking-widest font-mono">
                                    {{ $virtualAccount->account_number }}
                                </span>
                                <button
                                    type="button"
                                    @click="navigator.clipboard.writeText('{{ $virtualAccount->account_number }}'); copiedMainVa = true; setTimeout(() => copiedMainVa = false, 2000)"
                                    class="px-3 py-1.5 rounded-xl bg-white/15 hover:bg-white/25 text-white border border-white/20 text-xs font-bold transition flex items-center gap-1.5 cursor-pointer"
                                >
                                    <span class="fa" :class="copiedMainVa ? 'fa-check text-emerald-300' : 'fa-copy'"></span>
                                    <span x-text="copiedMainVa ? 'Copied!' : 'Copy'">Copy</span>
                                </button>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-4 border-t border-white/15">
                            <div>
                                <span class="text-[11px] uppercase tracking-wider text-emerald-200/80 font-bold block">Receiving Bank</span>
                                <span class="text-sm sm:text-base font-extrabold text-white mt-0.5 block">{{ $virtualAccount->bank_name }}</span>
                            </div>
                            <div>
                                <span class="text-[11px] uppercase tracking-wider text-emerald-200/80 font-bold block">Account Name</span>
                                <span class="text-sm sm:text-base font-extrabold text-white mt-0.5 block truncate">{{ $virtualAccount->account_name }}</span>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="relative z-10 py-8 text-center">
                        <div class="h-14 w-14 rounded-2xl bg-white/10 text-emerald-200 flex items-center justify-center mx-auto mb-3 text-2xl">
                            <span class="fa fa-building-columns"></span>
                        </div>
                        <p class="font-bold text-white text-base">No Dedicated Virtual Account Yet</p>
                        <p class="text-xs text-emerald-100/80 mt-1 max-w-sm mx-auto">
                            Enter your 11-digit BVN on the right to generate your dedicated merchant virtual account in seconds.
                        </p>
                    </div>
                @endif
            </div>

            <!-- Generate New Virtual Account Form -->
            <div class="lg:col-span-5 border border-slate-200/80 rounded-3xl p-6 bg-slate-50/60 flex flex-col justify-between">
                <div>
                    <div class="flex items-center gap-2.5 mb-4">
                        <div class="h-9 w-9 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center text-sm">
                            <span class="fa fa-plus"></span>
                        </div>
                        <div>
                            <h3 class="font-extrabold text-slate-900 text-base">Generate Dedicated Account</h3>
                            <p class="text-xs text-slate-500">Instant NUBAN generation via BVN verification</p>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <div>
                            <x-input-label value="Banking Provider" class="text-xs font-bold text-slate-600 uppercase tracking-wider" />
                            <div class="mt-1.5 p-3.5 border border-emerald-200 bg-emerald-50/70 rounded-2xl flex items-center justify-between text-emerald-950 font-bold text-sm">
                                <span class="flex items-center gap-2">
                                    <span class="fa fa-check-circle text-emerald-600"></span>
                                    <span>PalmPay Dedicated Account</span>
                                </span>
                                <span class="text-[11px] font-extrabold bg-emerald-200/80 px-2.5 py-0.5 rounded-full text-emerald-900">Active</span>
                            </div>
                        </div>

                        <div>
                            <x-input-label value="BVN (11-Digit Verification)" class="text-xs font-bold text-slate-600 uppercase tracking-wider" />
                            <x-text-input wire:model.defer="bvn" placeholder="Enter your 11-digit BVN" class="w-full mt-1.5 font-mono text-sm !rounded-xl !border-slate-200 !bg-white" />
                            <x-input-error :messages="$errors->get('bvn')" class="mt-1" />
                        </div>
                    </div>
                </div>

                <div class="mt-6">
                    <x-primary-button wire:click="generate" class="w-full justify-center !rounded-2xl !py-3.5 text-sm font-extrabold shadow-md">
                        <span class="fa fa-bolt mr-2"></span>
                        Generate Virtual Account
                    </x-primary-button>
                </div>
            </div>
        </div>
    </div>

    <!-- All Customer & API Virtual Accounts Table -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="px-6 py-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h3 class="text-base sm:text-lg font-extrabold text-slate-900">Customer & API Virtual Accounts</h3>
                <p class="text-xs text-slate-500">Virtual accounts dynamically created for your customers via API or checkout</p>
            </div>
            <span class="text-xs font-extrabold text-emerald-700 bg-emerald-50 border border-emerald-200 px-3.5 py-1.5 rounded-full w-fit">
                Total Accounts: {{ $allAccounts->total() }}
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100 text-left text-sm">
                <thead class="bg-slate-50/80 text-slate-400 font-extrabold text-[11px] uppercase tracking-wider">
                    <tr>
                        <th class="px-6 py-4">Account Details</th>
                        <th class="px-5 py-4">Bank</th>
                        <th class="px-5 py-4">Customer / Contact</th>
                        <th class="px-5 py-4">Provider</th>
                        <th class="px-6 py-4 text-right">Created Date</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white font-medium text-slate-800">
                    @forelse($allAccounts as $acc)
                        <tr class="hover:bg-slate-50/80 transition" x-data="{ copiedRow: false }">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center gap-2">
                                    <span class="font-mono font-extrabold text-slate-900 text-sm tracking-wide">{{ $acc->account_number }}</span>
                                    <button
                                        type="button"
                                        @click="navigator.clipboard.writeText('{{ $acc->account_number }}'); copiedRow = true; setTimeout(() => copiedRow = false, 2000)"
                                        class="text-slate-400 hover:text-emerald-600 transition cursor-pointer"
                                        title="Copy Account Number"
                                    >
                                        <span class="fa text-xs" :class="copiedRow ? 'fa-check text-emerald-600' : 'fa-copy'"></span>
                                    </button>
                                </div>
                                <div class="text-xs text-slate-500 font-semibold mt-0.5">{{ $acc->account_name }}</div>
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap">
                                <span class="font-bold text-slate-900">{{ $acc->bank_name ?? 'Virtual Bank' }}</span>
                                @if($acc->bank_code)
                                    <div class="text-xs font-mono text-slate-400">{{ $acc->bank_code }}</div>
                                @endif
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap">
                                <div class="text-xs font-bold text-slate-900">{{ $acc->customer_email ?? 'N/A' }}</div>
                                <div class="text-xs text-slate-400 font-mono mt-0.5">{{ $acc->customer_phone ?? 'N/A' }}</div>
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-extrabold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
                                    {{ ucfirst($acc->provider ?? 'PalmPay') }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-xs text-slate-500">
                                {{ $acc->created_at ? $acc->created_at->format('d M Y, H:i') : 'N/A' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-16 text-center">
                                <div class="h-14 w-14 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3 text-xl">
                                    <span class="fa fa-building-columns"></span>
                                </div>
                                <p class="font-bold text-slate-700 text-sm">No customer virtual accounts created yet</p>
                                <p class="text-xs text-slate-400 mt-1">Accounts created through your API integration will appear here.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($allAccounts->hasPages())
            <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/50">
                {{ $allAccounts->links() }}
            </div>
        @endif
    </div>

    <x-slot:headerTitle>
        Virtual Accounts
    </x-slot:headerTitle>
</div>
