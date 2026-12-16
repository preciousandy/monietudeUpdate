<div class=" px-4 py-6">

    <div class=" flex justify-between items-center">
        <h2 class=" text-xl font-semibold">
            User Profile
        </h2>

        <div class=" flex  items-center gap-x-2">
            <a href="{{ route('admin.users.impersonate', $user->id) }}" target="_blank" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-sm rounded-xl flex items-center gap-2 shadow-sm transition-colors cursor-pointer" title="Login into this user's account">
                <i class="fa fa-sign-in-alt"></i> Login as User
            </a>
            <livewire:edit-user-info :user="$user" />
            <livewire:change-user-account-status :user="$user" />
            <livewire:change-user-level :user="$user" />
            <livewire:send-message-to-single-user :user="$user" />
            <livewire:change-user-role :user="$user" />
        </div>
    </div>

    <div class=" mt-6 grid grid-cols-6 gap-x-4">
        <section class=" bg-white shadow p-12 rounded-xl flex gap-x-8 col-span-4">
            <img src="{{asset($user->profile_photo)}}" alt="" class=" h-40 w-40 object-cover rounded-full">

            <div>
                <h2 class=" text-3xl font-black">
                    {{$user->name}}
                </h2>


                <div class=" text-base mt-6 space-y-4">
                    <div class=" grid grid-cols-2 gap-x-8">
                        <p>
                            <span class=" fa fa-user mr-1"></span> <span class=" font-medium ">{{ config('app.name') }} Tag:</span>
                        </p>
                        <p class="">
                            {{'@'}}{{$user->username}}
                        </p>
                    </div>
                    {{-- other name --}}
                    <div class=" grid grid-cols-2 gap-x-8">
                        <p>
                            <span class=" fa fa-user-tie mr-1"></span> <span class=" font-medium mr-6">Other Name:</span>
                        </p>
                        <p class="">
                            {{$user->kyc->other_names ?? 'N/A'}}
                        </p>
                    </div>
                    <div class=" grid grid-cols-2 gap-x-8">
                        <p>
                            <span class=" fa fa-envelope mr-1"></span> <span class=" font-medium mr-6">Email:</span>
                        </p>
                        <p class="">
                            {{$user->email}}
                        </p>
                    </div>
                    <div class=" grid grid-cols-2 gap-x-8">
                        <p>
                            <span class=" fa fa-phone mr-1"></span> <span class=" font-medium mr-6">Phone:</span>
                        </p>
                        <p class="">
                            {{$user->phone}}
                        </p>
                    </div>
                    <div class=" grid grid-cols-2 gap-x-8">
                        <p>
                            <span class=" fa fa-award mr-1"></span> <span class=" font-medium mr-6">Level:</span>
                        </p>
                        <div class=" flex items-center gap-2 mt-1">
                            <img src="{{asset('badges/' . $user->level .'.png')}}" alt="" class=" h-7">
                            <h4>
                                {{ucfirst($user->level)}} Badge
                            </h4>
                        </div>
                    </div>
                    <div class=" grid grid-cols-2 gap-x-8">
                        <p>
                            <span class=" fa fa-passport mr-1"></span> <span class=" font-medium mr-6">Account Status</span>
                        </p>
                        <div class="space-y-1">
                            <p class="{{$user->account_status}} w-fit">
                                {{$user->account_status}}
                            </p>
                            @if($user->account_status === 'suspended' && $user->suspended_until)
                            <p class="text-sm text-gray-600">
                                <span class="fa fa-clock mr-1"></span>
                                Until: {{$user->suspended_until->format('M j, Y \a\t g:i A')}}
                            </p>
                            @if($user->suspension_reason)
                            <p class="text-sm text-gray-600">
                                <span class="fa fa-info-circle mr-1"></span>
                                Reason: {{$user->suspension_reason}}
                            </p>
                            @endif
                            @endif
                        </div>
                    </div>
                    <div class=" grid grid-cols-2 gap-x-8">
                        <p>
                            <span class=" fa fa-key mr-1"></span> <span class=" font-medium mr-6">Roles:</span>
                        </p>
                        <p class="">
                            {{implode(", ", $user->roles->pluck('name')->toArray())}}
                        </p>
                    </div>
                    <div class=" grid grid-cols-2 gap-x-8">
                        <p>
                            <span class=" fa fa-calendar mr-1"></span> <span class=" font-medium mr-6">Joined:</span>
                        </p>
                        <p class="">
                            {{$user->created_at->diffForHumans()}}
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <section class="bg-white shadow p-6 rounded-xl col-span-2" x-data="{showAddMoney: false}">

            <div class=" flex justify-between items-center">
                <div class=" ">
                    <h4 class=" font-medium text-lg"> <span class=" fa fa-wallet mr-2"></span> Wallet Balance</h4>

                    <h2 class=" font-black text-3xl mt-2">
                        <x-naira-symbol /> {{formatNumber($user->wallet_balance)}}
                    </h2>
                </div>

                <button class=" p-3" @click="showAddMoney = !showAddMoney">
                    <span class=" fa fa-edit text-3xl"></span>
                </button>
            </div>

            <form x-show="showAddMoney" x-cloak x-transition class=" mt-4 w-full " wire:submit.prevent='updateBalance'>
                <div class="  w-full">
                    <div class=" mb-2">
                        <x-input-label for="amount" :value="__('Edit User Balance')" />
                        <x-text-input id="amount" class="block mt-1 w-full py-3" type="number" step="0.01" wire:model="userBalance" required placeholder="wallet balance..." />
                        <x-input-error :messages="$errors->get('userBalance')" class="mt-1" />
                    </div>

                    <x-primary-button class="    rounded-lg">
                        <span class=" fa fa-plus-circle mr-2"></span> Update Balance
                    </x-primary-button>
                </div>

            </form>

        </section>
    </div>

    {{-- FINANCIAL RECONCILIATION & LEAKAGE AUDIT PANEL --}}
    @if(!empty($walletAudit))
        <div class="mt-6 bg-white rounded-2xl border {{ $walletAudit['is_over_withdrawn'] ? 'border-rose-300 shadow-rose-100/50' : ($walletAudit['is_excess_balance'] ? 'border-amber-300 shadow-amber-100/50' : 'border-slate-200') }} shadow-sm p-5 sm:p-6 space-y-5">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-100 pb-4">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full {{ $walletAudit['is_over_withdrawn'] ? 'bg-rose-600 animate-ping' : ($walletAudit['is_excess_balance'] ? 'bg-amber-500' : 'bg-emerald-500') }}"></span>
                        <h3 class="text-base sm:text-lg font-black text-slate-900">
                            Financial Reconciliation & Leakage Audit (In vs. Out vs. Wallet)
                        </h3>
                    </div>
                    <p class="text-xs text-slate-500 mt-0.5">
                        Forensic audit comparing all-time paid gateway inflows against total bank withdrawals and actual wallet balance.
                    </p>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    @if(($walletAudit['variance'] ?? 0) > 0.50)
                        <button
                            type="button"
                            wire:click="autoDebitThisUser"
                            wire:confirm="Auto-debit ₦{{ number_format($walletAudit['variance'], 2) }} from this user? Their wallet balance will be adjusted from ₦{{ number_format($walletAudit['actual_balance'], 2) }} to {{ $walletAudit['expected_balance'] < 0 ? '-₦' . number_format(abs($walletAudit['expected_balance']), 2) : '₦' . number_format($walletAudit['expected_balance'], 2) }}."
                            class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-black uppercase shadow-sm cursor-pointer transition"
                            style="background-color: #0f172a; color: #ffffff;"
                        >
                            <i class="fa fa-bolt text-amber-400"></i>
                            <span>
                                Auto-Debit -₦{{ number_format($walletAudit['variance'], 2) }}
                                @if($walletAudit['expected_balance'] < 0)
                                    (Set to -₦{{ number_format(abs($walletAudit['expected_balance']), 2) }})
                                @endif
                            </span>
                        </button>
                    @endif

                    @if(!empty($walletAudit['is_auto_debited_negative']))
                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-black uppercase shadow-xs" style="background-color: #7f1d1d; color: #ffffff;">
                            <i class="fa fa-minus-circle"></i>
                            Negative Balance Applied: -₦{{ number_format(abs($walletAudit['actual_balance']), 2) }}
                        </span>
                    @elseif($walletAudit['is_over_withdrawn'])
                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-black uppercase shadow-xs" style="background-color: #e11d48; color: #ffffff;">
                            <i class="fa fa-triangle-exclamation"></i>
                            Owes Platform: ₦{{ number_format($walletAudit['over_withdrawn_amount'], 2) }} (Over-Withdrawn)
                        </span>
                    @elseif($walletAudit['is_excess_balance'])
                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-black uppercase shadow-xs" style="background-color: #f59e0b; color: #ffffff;">
                            <i class="fa fa-coins"></i>
                            Excess Balance in Wallet: +₦{{ number_format($walletAudit['variance'], 2) }}
                        </span>
                    @elseif($walletAudit['is_flagged'])
                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-black uppercase bg-purple-100 text-purple-800 border border-purple-200">
                            <i class="fa fa-circle-info"></i>
                            {{ $walletAudit['status_label'] }}
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-black uppercase bg-emerald-100 text-emerald-800 border border-emerald-200">
                            <i class="fa fa-check-circle"></i>
                            100% Balanced (₦0.00 Variance)
                        </span>
                    @endif
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                {{-- 1. Net Paid Inflow --}}
                <div class="rounded-xl p-4 bg-emerald-50/50 border border-emerald-200/70">
                    <div class="text-[11px] font-bold uppercase tracking-wider text-emerald-700">1. Total Net Inflow (In)</div>
                    <div class="text-xl font-black text-emerald-800 mt-1">
                        ₦{{ number_format($walletAudit['total_net_inflow'], 2) }}
                    </div>
                    <div class="mt-2 space-y-0.5 text-[11px] text-slate-600">
                        <div>Paid Gateway Txns: <strong>{{ number_format($walletAudit['paid_gateway_count']) }}</strong></div>
                        <div>Gross Collected: <strong>₦{{ number_format($walletAudit['gross_inflow'], 2) }}</strong></div>
                        <div>Gateway Fees: <strong class="text-rose-600">-₦{{ number_format($walletAudit['gateway_fees'], 2) }}</strong></div>
                        @if($walletAudit['downgraded_paid_count'] > 0)
                            <div class="text-amber-700 font-bold pt-1">
                                ⚠ {{ $walletAudit['downgraded_paid_count'] }} paid txn in 'paying' status (₦{{ number_format($walletAudit['downgraded_paid_net'], 2) }} net)
                            </div>
                        @endif
                    </div>
                </div>

                {{-- 2. Total Deducted Withdrawals --}}
                <div class="rounded-xl p-4 bg-rose-50/50 border border-rose-200/70">
                    <div class="text-[11px] font-bold uppercase tracking-wider text-rose-700">2. Withdrawals Deducted (Out)</div>
                    <div class="text-xl font-black text-rose-700 mt-1">
                        ₦{{ number_format($walletAudit['total_deducted_outflow'], 2) }}
                    </div>
                    <div class="mt-2 space-y-0.5 text-[11px] text-slate-600">
                        <div>Success Transfers ({{ number_format($walletAudit['success_transfer_count']) }}): <strong>₦{{ number_format($walletAudit['success_transfer_total'], 2) }}</strong></div>
                        <div class="text-[10px] text-slate-500">Principal: ₦{{ number_format($walletAudit['success_transfer_principal'], 2) }} + Fee: ₦{{ number_format($walletAudit['success_transfer_fee'], 2) }}</div>
                        @if($walletAudit['pending_transfer_count'] > 0)
                            <div class="text-amber-700 font-bold pt-0.5">
                                Pending ({{ $walletAudit['pending_transfer_count'] }}): ₦{{ number_format($walletAudit['pending_transfer_total'], 2) }}
                            </div>
                        @endif
                    </div>
                </div>

                {{-- 3. Failed Transfers vs Refunds --}}
                <div class="rounded-xl p-4 bg-slate-50 border border-slate-200">
                    <div class="text-[11px] font-bold uppercase tracking-wider text-slate-600">3. Failed TFs vs. Refunds</div>
                    <div class="text-xl font-black {{ abs($walletAudit['refund_discrepancy']) > 0.50 ? 'text-rose-600' : 'text-slate-900' }} mt-1">
                        {{ $walletAudit['refund_discrepancy'] > 0 ? '+₦' . number_format($walletAudit['refund_discrepancy'], 2) : ($walletAudit['refund_discrepancy'] < 0 ? '-₦' . number_format(abs($walletAudit['refund_discrepancy']), 2) : '₦0.00') }}
                    </div>
                    <div class="mt-2 space-y-0.5 text-[11px] text-slate-600">
                        <div>Failed Transfers ({{ $walletAudit['failed_transfer_count'] }}): <strong>₦{{ number_format($walletAudit['failed_transfer_total'], 2) }}</strong></div>
                        <div>Refunds Credited ({{ $walletAudit['refund_count'] }}): <strong>₦{{ number_format($walletAudit['refund_total'], 2) }}</strong></div>
                        @if($walletAudit['has_double_refund'])
                            <div class="text-rose-600 font-black pt-0.5">
                                ⚠ Double Refund: +₦{{ number_format($walletAudit['double_refund_extra'], 2) }}
                            </div>
                        @endif
                        @if($walletAudit['has_unrefunded_failed'])
                            <div class="text-amber-700 font-bold pt-0.5">
                                ⚠ Unrefunded Failed: -₦{{ number_format($walletAudit['unrefunded_failed_amount'], 2) }}
                            </div>
                        @endif
                    </div>
                </div>

                {{-- 4. Pure Expected Balance & Amount User Must Balance Us --}}
                <div class="rounded-xl p-4 border" style="{{ $walletAudit['is_over_withdrawn'] ? 'background-color: #fff1f2; border-color: #fecdd3;' : ($walletAudit['is_excess_balance'] ? 'background-color: #fffbeb; border-color: #fde68a;' : 'background-color: #f8fafc; border-color: #e2e8f0;') }}">
                    <div class="text-[11px] font-bold uppercase tracking-wider {{ $walletAudit['expected_balance'] < -0.50 ? 'text-rose-700' : 'text-slate-700' }}">
                        4. Expected Balance & Settlement
                    </div>
                    <div class="text-xl font-black {{ $walletAudit['expected_balance'] < -0.50 ? 'text-rose-700' : 'text-slate-900' }} mt-1">
                        {{ $walletAudit['expected_balance'] < 0 ? '-₦' . number_format(abs($walletAudit['expected_balance']), 2) : '₦' . number_format($walletAudit['expected_balance'], 2) }}
                    </div>
                    <div class="mt-2 space-y-1 text-[11px] text-slate-700">
                        <div>
                            Actual Wallet Now:
                            <strong class="{{ $walletAudit['actual_balance'] < 0 ? 'text-rose-700' : 'text-slate-900' }}">
                                {{ $walletAudit['actual_balance'] < 0 ? '-₦' . number_format(abs($walletAudit['actual_balance']), 2) : '₦' . number_format($walletAudit['actual_balance'], 2) }}
                            </strong>
                        </div>
                        <div>
                            Unrecovered Variance:
                            <strong class="{{ $walletAudit['variance'] > 0.50 ? 'text-rose-600' : 'text-emerald-700' }}">
                                {{ $walletAudit['variance'] > 0.50 ? '+₦' . number_format($walletAudit['variance'], 2) : '₦0.00' }}
                            </strong>
                        </div>
                        @if(!empty($walletAudit['is_auto_debited_negative']))
                            <div class="pt-1 border-t border-rose-200 text-rose-800 font-black">
                                ✓ Negative balance (-₦{{ number_format(abs($walletAudit['actual_balance']), 2) }}) applied — incoming deposits will automatically pay off this debt.
                            </div>
                        @elseif($walletAudit['is_over_withdrawn'])
                            <div class="pt-1 border-t border-rose-200 text-rose-700 font-black">
                                User must balance us: ₦{{ number_format($walletAudit['over_withdrawn_amount'], 2) }} (click Auto-Debit above to set wallet to -₦{{ number_format($walletAudit['over_withdrawn_amount'], 2) }})
                            </div>
                        @elseif($walletAudit['is_excess_balance'])
                            <div class="pt-1 border-t border-amber-200 text-amber-800 font-black">
                                Click Auto-Debit above to deduct ₦{{ number_format($walletAudit['variance'], 2) }} (sets wallet to ₦{{ number_format($walletAudit['expected_balance'], 2) }})
                            </div>
                        @else
                            <div class="text-emerald-700 font-bold pt-0.5">✓ No balance owed</div>
                        @endif
                    </div>
                </div>
            </div>

            @if(!empty($walletAudit['double_refund_refs']) || !empty($walletAudit['unrefunded_transfers_list']))
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 pt-2">
                    @if(!empty($walletAudit['double_refund_refs']))
                        <div class="rounded-xl bg-rose-50 border border-rose-200 p-3.5 text-xs text-rose-900">
                            <div class="font-black uppercase tracking-wider text-[11px] text-rose-700 mb-1 flex items-center gap-1.5">
                                <i class="fa fa-clone"></i> Duplicate Refund References Detected (+₦{{ number_format($walletAudit['double_refund_extra'], 2) }})
                            </div>
                            <p class="text-[11px] text-rose-800">
                                The following failed transfer refund reference(s) were credited multiple times to this user's wallet:
                                <strong class="font-mono">{{ implode(', ', $walletAudit['double_refund_refs']) }}</strong>
                            </p>
                        </div>
                    @endif

                    @if(!empty($walletAudit['unrefunded_transfers_list']))
                        <div class="rounded-xl bg-amber-50 border border-amber-200 p-3.5 text-xs text-amber-900">
                            <div class="font-black uppercase tracking-wider text-[11px] text-amber-800 mb-1 flex items-center gap-1.5">
                                <i class="fa fa-circle-exclamation"></i> Failed Transfers Without Refund Credit ({{ count($walletAudit['unrefunded_transfers_list']) }})
                            </div>
                            <div class="space-y-1 text-[11px]">
                                @foreach($walletAudit['unrefunded_transfers_list'] as $urt)
                                    <div class="flex items-center justify-between font-mono bg-white/80 px-2.5 py-1 rounded border border-amber-200/70">
                                        <span>#{{ $urt['id'] }} • {{ $urt['reference'] }} ({{ $urt['created_at'] }})</span>
                                        <strong class="text-amber-900">₦{{ number_format($urt['total'], 2) }}</strong>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            @endif
        </div>
    @endif

    {{-- USER OTP & MERCHANT API KEYS MANAGEMENT PANEL --}}
    <div class="mt-6 grid grid-cols-1 lg:grid-cols-12 gap-5">
        {{-- Active User OTP Card --}}
        <div class="lg:col-span-4 bg-white rounded-2xl border border-slate-200 shadow-sm p-5 space-y-4">
            <div class="flex items-center justify-between gap-2 border-b border-slate-100 pb-3">
                <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-xl bg-indigo-50 text-indigo-600 border border-indigo-100 flex items-center justify-center text-sm shrink-0">
                        <i class="fa fa-key"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-black text-slate-900">User OTP Code</h3>
                        <p class="text-[11px] text-slate-500">Latest verification OTP for {{ $user->email }}</p>
                    </div>
                </div>
                <button
                    type="button"
                    wire:click="refreshUser"
                    class="px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-[11px] font-bold transition cursor-pointer"
                    title="Refresh OTP"
                >
                    <i class="fa fa-rotate-right mr-1"></i> Refresh
                </button>
            </div>

            <div class="flex items-center justify-between text-xs bg-slate-50 rounded-xl px-3 py-2 border border-slate-100">
                <span class="text-slate-500 font-medium">Email OTP Status:</span>
                @if($user->is_otp_verified)
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold uppercase bg-emerald-100 text-emerald-700">Verified</span>
                @else
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold uppercase bg-amber-100 text-amber-800">Not Verified</span>
                @endif
            </div>

            @if(isset($userOtps) && $userOtps->count() > 0)
                <div class="space-y-2.5">
                    @foreach($userOtps as $otpItem)
                        @php
                            $isExpired = $otpItem->expires_at && $otpItem->expires_at->isPast();
                        @endphp
                        <div class="p-3.5 rounded-xl border {{ $isExpired ? 'bg-slate-50 border-slate-200' : 'bg-emerald-50/70 border-emerald-200' }}" x-data="{ copiedOtp: false }">
                            <div class="flex items-center justify-between gap-2">
                                <div class="font-mono text-2xl font-black tracking-[0.25em] {{ $isExpired ? 'text-slate-400 line-through' : 'text-slate-900' }}">
                                    {{ $otpItem->otp }}
                                </div>
                                <div class="flex items-center gap-1.5">
                                    <button
                                        type="button"
                                        @click="navigator.clipboard.writeText('{{ $otpItem->otp }}'); copiedOtp = true; setTimeout(() => copiedOtp = false, 2000)"
                                        class="px-2.5 py-1 rounded-lg bg-white border border-slate-200 text-slate-700 hover:text-emerald-700 text-[11px] font-bold shadow-2xs cursor-pointer"
                                    >
                                        <i class="fa" :class="copiedOtp ? 'fa-check text-emerald-600' : 'fa-copy'"></i>
                                        <span x-text="copiedOtp ? 'Copied' : 'Copy'"></span>
                                    </button>
                                </div>
                            </div>
                            <div class="mt-2 flex items-center justify-between text-[11px]">
                                @if($isExpired)
                                    <span class="px-2 py-0.5 rounded-full font-bold uppercase text-[10px] bg-rose-100 text-rose-700">Expired</span>
                                @else
                                    <span class="px-2 py-0.5 rounded-full font-bold uppercase text-[10px] bg-emerald-600 text-white">Active</span>
                                @endif
                                <span class="text-slate-500">
                                    {{ $otpItem->expires_at ? ($isExpired ? 'Expired ' . $otpItem->expires_at->diffForHumans() : 'Expires ' . $otpItem->expires_at->diffForHumans()) : '' }}
                                </span>
                            </div>
                            <div class="mt-1 text-[10px] text-slate-400">
                                Generated: {{ $otpItem->created_at ? $otpItem->created_at->format('M d, Y • H:i:s') : 'N/A' }}
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="p-6 text-center rounded-xl bg-slate-50 border border-dashed border-slate-200 space-y-1">
                    <i class="fa fa-shield-check text-xl text-slate-300"></i>
                    <p class="text-xs font-bold text-slate-600">No Active OTP Found</p>
                    <p class="text-[11px] text-slate-400">OTPs appear here whenever the user requests a login or verification code.</p>
                </div>
            @endif
        </div>

        {{-- Merchant API Keys & Webhook URL Management Card --}}
        <div class="lg:col-span-8 bg-white rounded-2xl border border-slate-200 shadow-sm p-5 space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-slate-100 pb-3">
                <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 border border-emerald-100 flex items-center justify-center text-sm shrink-0">
                        <i class="fa fa-code"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-black text-slate-900">
                            Merchant API Keys &amp; Webhook URL ({{ isset($merchantApiKeys) ? $merchantApiKeys->count() : 0 }})
                        </h3>
                        <p class="text-[11px] text-slate-500">View webhook URL, copy full API keys, disable, re-enable, or delete keys.</p>
                    </div>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <span class="text-[11px] font-mono text-slate-500 bg-slate-100 px-2.5 py-1 rounded-lg">
                        Merchant ID: <strong class="text-slate-800">{{ $user->merchant_id ?? 'N/A' }}</strong>
                    </span>
                    <button
                        type="button"
                        wire:click="generateApiKeyForUser"
                        wire:confirm="Generate a new API key for {{ $user->email }}?"
                        class="px-3 py-1.5 rounded-lg text-[11px] font-extrabold text-white transition cursor-pointer shadow-2xs"
                        style="background-color: #059669; color: #ffffff;"
                    >
                        <i class="fa fa-plus mr-1"></i> Generate Key
                    </button>
                </div>
            </div>

            {{-- Merchant Webhook URL Box --}}
            <div class="rounded-xl bg-slate-50 border border-slate-200/80 p-3.5 space-y-2" x-data="{ editingWebhook: false, copiedWebhook: false }">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div class="flex items-center gap-1.5 text-[11px] font-extrabold uppercase tracking-wider text-slate-600">
                        <i class="fa fa-plug text-emerald-600"></i>
                        <span>Merchant Webhook Endpoint URL</span>
                    </div>
                    <div class="flex items-center gap-1.5">
                        @if(!empty($user->merchant_webhook_url))
                            <button
                                type="button"
                                @click="navigator.clipboard.writeText('{{ $user->merchant_webhook_url }}'); copiedWebhook = true; setTimeout(() => copiedWebhook = false, 2000)"
                                class="px-2.5 py-1 rounded-lg bg-white border border-slate-200 text-slate-700 hover:text-emerald-700 text-[11px] font-bold shadow-2xs cursor-pointer"
                            >
                                <i class="fa" :class="copiedWebhook ? 'fa-check text-emerald-600' : 'fa-copy'"></i>
                                <span x-text="copiedWebhook ? 'Copied' : 'Copy URL'"></span>
                            </button>
                        @endif
                        <button
                            type="button"
                            @click="editingWebhook = !editingWebhook"
                            class="px-2.5 py-1 rounded-lg bg-white border border-slate-200 text-slate-700 hover:text-indigo-700 text-[11px] font-bold shadow-2xs cursor-pointer"
                        >
                            <i class="fa fa-pen text-[10px] mr-1"></i>
                            <span x-text="editingWebhook ? 'Cancel' : 'Edit URL'"></span>
                        </button>
                    </div>
                </div>

                <div x-show="!editingWebhook">
                    @if(!empty($user->merchant_webhook_url))
                        <div class="font-mono text-xs text-slate-900 bg-white px-3 py-2 rounded-lg border border-slate-200 break-all">
                            {{ $user->merchant_webhook_url }}
                        </div>
                    @else
                        <div class="text-xs text-slate-400 italic">No webhook URL configured yet by this merchant.</div>
                    @endif
                </div>

                <form x-show="editingWebhook" x-cloak wire:submit.prevent="saveMerchantWebhookUrl" class="flex flex-col sm:flex-row gap-2 pt-1">
                    <input
                        type="url"
                        wire:model.defer="merchantWebhookUrl"
                        placeholder="https://merchant-site.com/webhooks/payments"
                        class="flex-1 rounded-lg border border-slate-300 bg-white px-3 py-2 font-mono text-xs text-slate-900 focus:outline-none focus:ring-2 focus:ring-emerald-500"
                    />
                    <button
                        type="submit"
                        @click="editingWebhook = false"
                        class="px-4 py-2 rounded-lg text-xs font-extrabold text-white cursor-pointer shrink-0"
                        style="background-color: #059669; color: #ffffff;"
                    >
                        Save URL
                    </button>
                </form>
                <x-input-error :messages="$errors->get('merchantWebhookUrl')" class="mt-1" />
            </div>

            @if(isset($merchantApiKeys) && $merchantApiKeys->count() > 0)
                <div class="overflow-x-auto rounded-xl border border-slate-200">
                    <table class="min-w-[680px] w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="bg-slate-50 text-slate-600 font-bold uppercase tracking-wider text-[10px] border-b border-slate-200">
                                <th class="py-2.5 px-3.5">Name / Label</th>
                                <th class="py-2.5 px-3.5">API Key</th>
                                <th class="py-2.5 px-3.5">Status</th>
                                <th class="py-2.5 px-3.5">Last Used / Created</th>
                                <th class="py-2.5 px-3.5 text-right">Admin Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($merchantApiKeys as $apiKey)
                                @php
                                    $isDisabled = !is_null($apiKey->revoked_at);
                                    $plainToken = $apiKey->plain_token;
                                @endphp
                                <tr class="{{ $isDisabled ? 'bg-rose-50/30' : 'hover:bg-slate-50' }} transition" x-data="{ revealKey: false, copiedKey: false }">
                                    <td class="py-3 px-3.5">
                                        <div class="font-bold text-slate-900">{{ $apiKey->name ?: 'Default API Key' }}</div>
                                        <div class="text-[10px] text-slate-400 font-mono">ID #{{ $apiKey->id }}</div>
                                    </td>
                                    <td class="py-3 px-3.5 font-mono">
                                        <div class="flex items-center gap-1.5 flex-wrap">
                                            <span class="px-2 py-1 rounded-lg text-[11px] font-bold break-all" style="background-color: #0f172a; color: #34d399;">
                                                @if($plainToken)
                                                    <span x-show="!revealKey">{{ $apiKey->token_prefix }}••••••••••••</span>
                                                    <span x-show="revealKey" x-cloak>{{ $plainToken }}</span>
                                                @else
                                                    {{ $apiKey->token_prefix }}••••••••
                                                @endif
                                            </span>

                                            @if($plainToken)
                                                <button
                                                    type="button"
                                                    @click="revealKey = !revealKey"
                                                    class="px-2 py-1 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-[10px] font-sans font-bold cursor-pointer"
                                                    title="Reveal or hide full API key"
                                                >
                                                    <i class="fa" :class="revealKey ? 'fa-eye-slash' : 'fa-eye'"></i>
                                                </button>
                                                <button
                                                    type="button"
                                                    @click="navigator.clipboard.writeText('{{ $plainToken }}'); copiedKey = true; setTimeout(() => copiedKey = false, 2000)"
                                                    class="px-2 py-1 rounded-lg bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 text-emerald-700 text-[10px] font-sans font-extrabold cursor-pointer"
                                                    title="Copy full API key"
                                                >
                                                    <i class="fa" :class="copiedKey ? 'fa-check' : 'fa-copy'"></i>
                                                    <span x-text="copiedKey ? 'Copied!' : 'Copy Key'"></span>
                                                </button>
                                            @else
                                                <button
                                                    type="button"
                                                    @click="navigator.clipboard.writeText('{{ $apiKey->token_prefix }}'); copiedKey = true; setTimeout(() => copiedKey = false, 2000)"
                                                    class="px-2 py-1 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-600 text-[10px] font-sans font-bold cursor-pointer"
                                                    title="Legacy key only stored hash; click Generate Key above for a full copyable key"
                                                >
                                                    <i class="fa" :class="copiedKey ? 'fa-check text-emerald-600' : 'fa-copy'"></i>
                                                    <span x-text="copiedKey ? 'Copied' : 'Prefix'"></span>
                                                </button>
                                            @endif
                                        </div>
                                        @if(!$plainToken)
                                            <div class="text-[10px] font-sans text-slate-400 mt-0.5">Legacy hashed key (generate new key for full copy)</div>
                                        @endif
                                    </td>
                                    <td class="py-3 px-3.5">
                                        @if($isDisabled)
                                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase bg-rose-100 text-rose-700 border border-rose-200">
                                                <i class="fa fa-ban text-[9px]"></i> Disabled
                                            </span>
                                            <div class="text-[10px] text-slate-400 mt-0.5">{{ $apiKey->revoked_at->format('M d, Y H:i') }}</div>
                                        @else
                                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase bg-emerald-100 text-emerald-700 border border-emerald-200">
                                                <i class="fa fa-check-circle text-[9px]"></i> Active
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-3 px-3.5 text-[11px] text-slate-500">
                                        <div>Last used: <strong class="text-slate-700">{{ $apiKey->last_used_at ? $apiKey->last_used_at->diffForHumans() : 'Never' }}</strong></div>
                                        <div class="text-[10px] text-slate-400">Created: {{ $apiKey->created_at ? $apiKey->created_at->format('M d, Y H:i') : 'N/A' }}</div>
                                    </td>
                                    <td class="py-3 px-3.5 text-right whitespace-nowrap">
                                        <div class="inline-flex items-center justify-end gap-1.5">
                                            @if($isDisabled)
                                                <button
                                                    type="button"
                                                    wire:click="enableApiKey({{ $apiKey->id }})"
                                                    class="px-2.5 py-1.5 rounded-lg text-[11px] font-extrabold text-white transition cursor-pointer shadow-2xs"
                                                    style="background-color: #059669; color: #ffffff;"
                                                >
                                                    <i class="fa fa-check mr-1"></i> Enable
                                                </button>
                                            @else
                                                <button
                                                    type="button"
                                                    wire:click="disableApiKey({{ $apiKey->id }})"
                                                    wire:confirm="Disable API key {{ $apiKey->token_prefix }}...? Requests using this key will immediately fail until re-enabled."
                                                    class="px-2.5 py-1.5 rounded-lg text-[11px] font-extrabold text-white transition cursor-pointer shadow-2xs"
                                                    style="background-color: #d97706; color: #ffffff;"
                                                >
                                                    <i class="fa fa-ban mr-1"></i> Disable
                                                </button>
                                            @endif

                                            <button
                                                type="button"
                                                wire:click="deleteApiKey({{ $apiKey->id }})"
                                                wire:confirm="Permanently DELETE API key {{ $apiKey->token_prefix }}...? This cannot be undone."
                                                class="px-2.5 py-1.5 rounded-lg text-[11px] font-extrabold text-white transition cursor-pointer shadow-2xs"
                                                style="background-color: #e11d48; color: #ffffff;"
                                            >
                                                <i class="fa fa-trash mr-1"></i> Delete
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="p-6 text-center rounded-xl bg-slate-50 border border-dashed border-slate-200 space-y-1">
                    <i class="fa fa-key text-xl text-slate-300"></i>
                    <p class="text-xs font-bold text-slate-600">No Merchant API Keys Generated Yet</p>
                    <p class="text-[11px] text-slate-400">API keys created by this merchant from their dashboard will appear here.</p>
                </div>
            @endif
        </div>
    </div>


    <div x-data="menu" class=" mt-8">
        <div class="flex gap-2 mb-6 border-b border-slate-200 overflow-x-auto pb-1">
            <template x-for="(tab, tabIndex) in tabMenu" :key="tabIndex">
                <button class="py-3 px-6 text-sm font-bold rounded-t-xl transition-all whitespace-nowrap border-b-2" :class="currentTab == tab ? 'border-emerald-600 bg-white text-emerald-700 shadow-xs' : 'border-transparent text-slate-500 hover:text-slate-900 bg-slate-100/70'" @click="currentTab = tab">
                    <span x-text="tab"></span>
                </button>
            </template>
        </div>

        <div x-show="currentTab == 'Transactions'">
            @livewire('admin.user-transaction-table', ['userId' => $user->id])
        </div>

        <div x-show="currentTab == 'Merchant & KYB Details'" class="space-y-6 bg-white p-6 rounded-3xl border border-slate-200 shadow-sm">
            @php
                $kyb = $user->merchantKyb;
            @endphp

            @if($kyb)
                <!-- KYC Status Banner & Action Bar -->
                <div x-data="{ activeKycModal: null }" class="space-y-4">
                    <div class="flex flex-col md:flex-row items-center justify-between gap-4 p-5 rounded-2xl border {{ $user->kyc_status === 'verified' ? 'bg-emerald-50 border-emerald-200 text-emerald-900' : ($user->kyc_status === 'pending' ? 'bg-amber-50 border-amber-200 text-amber-900' : 'bg-slate-50 border-slate-200 text-slate-900') }}">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-white flex items-center justify-center font-bold text-lg shadow-2xs">
                                <i class="fa fa-id-card {{ $user->kyc_status === 'verified' ? 'text-emerald-600' : 'text-amber-600' }}"></i>
                            </div>
                            <div>
                                <div class="flex items-center gap-2">
                                    <h3 class="font-extrabold text-base">
                                        KYC / Merchant Status: {{ $user->kyc_status === 'incomplete' ? 'Review Not Complete' : ucfirst($user->kyc_status) }}
                                    </h3>
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold uppercase {{ $user->kyc_status === 'verified' ? 'bg-emerald-200 text-emerald-800' : 'bg-amber-200 text-amber-800' }}">
                                        {{ $user->kyc_status === 'incomplete' ? 'Review Not Complete' : $user->kyc_status }}
                                    </span>
                                </div>
                                <p class="text-xs text-slate-500">Submitted: {{ $kyb->submitted_at ? $kyb->submitted_at->format('M d, Y • H:i') : $kyb->created_at->format('M d, Y') }}</p>
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center gap-2.5 w-full md:w-auto">
                            @if($user->kyc_status !== 'verified')
                                <button type="button" wire:click="approveKyc" class="px-4 py-2.5 rounded-xl font-extrabold text-xs uppercase tracking-wider text-white shadow-sm cursor-pointer" style="background-color: #059669; color: #ffffff;">
                                    <i class="fa fa-check-circle mr-1.5"></i> Approve KYC & Activate
                                </button>
                            @endif

                            <button type="button" @click="activeKycModal = (activeKycModal === 'incomplete' ? null : 'incomplete')" class="px-4 py-2.5 rounded-xl font-extrabold text-xs uppercase tracking-wider text-white shadow-sm cursor-pointer" style="background-color: #f59e0b; color: #ffffff;">
                                <i class="fa fa-clipboard-question mr-1.5"></i> Review Not Complete
                            </button>

                            <button type="button" @click="activeKycModal = (activeKycModal === 'reject' ? null : 'reject')" class="px-4 py-2.5 rounded-xl font-extrabold text-xs uppercase tracking-wider border cursor-pointer" style="background-color: #fff1f2; border-color: #e11d48; color: #be123c;">
                                <i class="fa fa-times-circle mr-1.5"></i> Reject KYB
                            </button>
                        </div>
                    </div>

                    @if(!empty($kyb->admin_comment))
                        <div class="p-4 rounded-2xl border" style="background-color: #fffbeb; border-color: #fcd34d; color: #78350f;">
                            <div class="text-xs font-extrabold uppercase tracking-wider mb-1">
                                <i class="fa fa-comment-dots mr-1"></i> Last Admin Review Comment Sent to Merchant
                            </div>
                            <p class="text-xs font-semibold whitespace-pre-line">{{ $kyb->admin_comment }}</p>
                        </div>
                    @endif

                    <!-- Review Not Complete Panel -->
                    <div x-show="activeKycModal === 'incomplete'" x-cloak class="p-5 rounded-2xl border space-y-3" style="background-color: #fffbeb; border-color: #fcd34d;">
                        <h4 class="font-extrabold text-sm" style="color: #78350f;">Mark KYB Review Not Complete & Send Issues to Merchant</h4>
                        <textarea wire:model="incompleteComment" placeholder="Explain what is missing or needs correction (e.g., Missing face verification video, unclear ID document)..." rows="3" class="w-full rounded-xl bg-white border border-amber-300 p-3 text-sm"></textarea>
                        <x-input-error class="mt-1" :messages="$errors->get('incompleteComment')" />
                        <div class="flex justify-end gap-2">
                            <button type="button" @click="activeKycModal = null" class="px-4 py-2 text-xs font-bold text-slate-600 bg-white rounded-xl border border-slate-200">Cancel</button>
                            <button type="button" wire:click="markKycIncomplete" class="px-4 py-2 rounded-xl text-xs font-extrabold uppercase text-white cursor-pointer" style="background-color: #d97706; color: #ffffff;">
                                Send Comment & Mark Incomplete
                            </button>
                        </div>
                    </div>

                    <!-- Reject KYB Panel -->
                    <div x-show="activeKycModal === 'reject'" x-cloak class="p-5 rounded-2xl border border-rose-200 bg-rose-50 space-y-3">
                        <h4 class="font-extrabold text-sm text-rose-900">Reject KYB Submission</h4>
                        <textarea wire:model="rejectReason" placeholder="Reason for rejection..." rows="3" class="w-full rounded-xl bg-white border border-rose-300 p-3 text-sm"></textarea>
                        <x-input-error class="mt-1" :messages="$errors->get('rejectReason')" />
                        <div class="flex justify-end gap-2">
                            <button type="button" @click="activeKycModal = null" class="px-4 py-2 text-xs font-bold text-slate-600 bg-white rounded-xl border border-slate-200">Cancel</button>
                            <x-primary-button wire:click="rejectKyc" class="!bg-rose-600">Confirm Rejection</x-primary-button>
                        </div>
                    </div>
                </div>

                <!-- Face Video Preview & Core Business Header -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <!-- Face Media -->
                    <div class="bg-slate-900 text-white p-4 rounded-2xl flex flex-col items-center justify-center text-center space-y-2" style="background-color: #0f172a; color: #ffffff;">
                        <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Recorded Face Media</span>
                        <div class="w-32 h-32 rounded-full overflow-hidden border-2 border-emerald-400 bg-black flex items-center justify-center">
                            @if(!empty($kyb->face_image_path))
                                @if(str_contains($kyb->face_image_path, '.mp4') || str_contains($kyb->face_image_path, '.webm') || str_contains($kyb->face_image_path, '.3gp'))
                                    <video src="{{ asset('storage/' . ltrim($kyb->face_image_path, '/')) }}" controls autoplay loop muted class="w-full h-full object-cover"></video>
                                @else
                                    <img src="{{ asset('storage/' . ltrim($kyb->face_image_path, '/')) }}" class="w-full h-full object-cover">
                                @endif
                            @else
                                <span class="text-xs text-slate-500">No Media</span>
                            @endif
                        </div>
                    </div>

                    <!-- Business Details -->
                    <div class="bg-slate-50 p-4 rounded-2xl border border-slate-200/80 space-y-1.5 text-xs">
                        <h4 class="font-extrabold text-sm text-slate-900 border-b pb-2 border-slate-200 flex items-center gap-2">
                            <i class="fa fa-building text-blue-600"></i> Business Credentials
                        </h4>
                        <p><strong>Business Name:</strong> {{ $kyb->business_name ?? 'N/A' }}</p>
                        <p><strong>Business Type:</strong> {{ $kyb->business_type ?? 'Unregistered' }}</p>
                        <p><strong>BVN:</strong> <span class="font-mono font-bold text-slate-900">{{ $kyb->bvn ?? $user->bvn ?? 'N/A' }}</span></p>
                        <p><strong>CAC Reg No:</strong> {{ $kyb->cac_registration_number ?? 'N/A' }}</p>
                        <p><strong>Business Email:</strong> {{ $kyb->business_email ?? 'N/A' }}</p>
                        <p><strong>Business Phone:</strong> {{ $kyb->business_phone ?? 'N/A' }}</p>
                        <p><strong>Website:</strong> {{ $kyb->business_website ?? 'N/A' }}</p>
                    </div>

                    <!-- Settlement Account -->
                    <div class="bg-slate-50 p-4 rounded-2xl border border-slate-200/80 space-y-1.5 text-xs">
                        <h4 class="font-extrabold text-sm text-slate-900 border-b pb-2 border-slate-200 flex items-center gap-2">
                            <i class="fa fa-university text-purple-600"></i> Settlement Bank Account
                        </h4>
                        <p><strong>Bank Name:</strong> {{ $kyb->settlement_bank_name ?? 'N/A' }}</p>
                        <p><strong>Account Number:</strong> <span class="font-mono font-bold text-slate-900">{{ $kyb->settlement_account_number ?? 'N/A' }}</span></p>
                        <p><strong>Account Name:</strong> {{ $kyb->settlement_account_name ?? 'N/A' }}</p>
                        <p><strong>Verification:</strong> {{ $kyb->settlement_verified_at ? $kyb->settlement_verified_at->format('M d, Y H:i') : 'Manual' }}</p>
                    </div>
                </div>

                <!-- Document Upload Attachments -->
                <div class="space-y-3 pt-2">
                    <h4 class="font-extrabold text-xs uppercase tracking-wider text-slate-500">Uploaded Verification Documents</h4>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                        @if(!empty($kyb->identity_document_path))
                            <a href="{{ asset('storage/' . ltrim($kyb->identity_document_path, '/')) }}" target="_blank" class="p-3 bg-slate-50 border border-slate-200 rounded-xl hover:border-emerald-500 flex items-center justify-between text-xs group">
                                <span><i class="fa fa-id-card text-emerald-600 mr-2"></i> Identity Document</span>
                                <span class="font-bold text-emerald-600 group-hover:underline">View <i class="fa fa-arrow-up-right-from-square"></i></span>
                            </a>
                        @endif
                        @if(!empty($kyb->proof_of_address_path))
                            <a href="{{ asset('storage/' . ltrim($kyb->proof_of_address_path, '/')) }}" target="_blank" class="p-3 bg-slate-50 border border-slate-200 rounded-xl hover:border-emerald-500 flex items-center justify-between text-xs group">
                                <span><i class="fa fa-file-invoice text-blue-600 mr-2"></i> Proof of Address</span>
                                <span class="font-bold text-blue-600 group-hover:underline">View <i class="fa fa-arrow-up-right-from-square"></i></span>
                            </a>
                        @endif
                        @if(!empty($kyb->business_resolution_path))
                            <a href="{{ asset('storage/' . ltrim($kyb->business_resolution_path, '/')) }}" target="_blank" class="p-3 bg-slate-50 border border-slate-200 rounded-xl hover:border-emerald-500 flex items-center justify-between text-xs group">
                                <span><i class="fa fa-file-contract text-purple-600 mr-2"></i> Business Resolution</span>
                                <span class="font-bold text-purple-600 group-hover:underline">View <i class="fa fa-arrow-up-right-from-square"></i></span>
                            </a>
                        @endif
                        @if(!empty($kyb->company_profile_path))
                            <a href="{{ asset('storage/' . ltrim($kyb->company_profile_path, '/')) }}" target="_blank" class="p-3 bg-slate-50 border border-slate-200 rounded-xl hover:border-emerald-500 flex items-center justify-between text-xs group">
                                <span><i class="fa fa-folder-open text-amber-600 mr-2"></i> Company Profile</span>
                                <span class="font-bold text-amber-600 group-hover:underline">View <i class="fa fa-arrow-up-right-from-square"></i></span>
                            </a>
                        @endif
                        @if(!empty($kyb->status_report_path))
                            <a href="{{ asset('storage/' . ltrim($kyb->status_report_path, '/')) }}" target="_blank" class="p-3 bg-slate-50 border border-slate-200 rounded-xl hover:border-emerald-500 flex items-center justify-between text-xs group">
                                <span><i class="fa fa-chart-pie text-teal-600 mr-2"></i> Status Report</span>
                                <span class="font-bold text-teal-600 group-hover:underline">View <i class="fa fa-arrow-up-right-from-square"></i></span>
                            </a>
                        @endif
                    </div>
                </div>

                <!-- API Keys & Credentials Section -->
                <div class="space-y-3 pt-2">
                    <h4 class="font-extrabold text-xs uppercase tracking-wider text-slate-500">Merchant API Keys</h4>
                    @if(isset($merchantApiKeys) && $merchantApiKeys->count() > 0)
                        <div class="space-y-2">
                            @foreach($merchantApiKeys as $key)
                                @php $isKeyDisabled = !is_null($key->revoked_at); @endphp
                                <div class="p-3 bg-slate-900 text-white rounded-xl flex flex-wrap items-center justify-between gap-2 text-xs font-mono" style="background-color: #0f172a; color: #ffffff;">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase" style="{{ $isKeyDisabled ? 'background-color: #9f1239; color: #ffffff;' : 'background-color: #065f46; color: #a7f3d0;' }}">
                                            {{ $isKeyDisabled ? 'DISABLED' : 'ACTIVE' }}
                                        </span>
                                        <span class="font-sans font-bold text-slate-200">{{ $key->name ?: 'Default Key' }}</span>
                                        <span class="text-emerald-400">{{ $key->token_prefix }}••••••••</span>
                                        <span class="text-[10px] text-slate-400">Created: {{ $key->created_at->format('M d, Y') }}</span>
                                    </div>
                                    <div class="flex items-center gap-1.5 font-sans">
                                        @if($isKeyDisabled)
                                            <button type="button" wire:click="enableApiKey({{ $key->id }})" class="px-2.5 py-1 rounded-lg text-[11px] font-bold text-white cursor-pointer" style="background-color: #059669;">
                                                Enable
                                            </button>
                                        @else
                                            <button type="button" wire:click="disableApiKey({{ $key->id }})" wire:confirm="Disable this API key?" class="px-2.5 py-1 rounded-lg text-[11px] font-bold text-white cursor-pointer" style="background-color: #d97706;">
                                                Disable
                                            </button>
                                        @endif
                                        <button type="button" wire:click="deleteApiKey({{ $key->id }})" wire:confirm="Permanently delete this API key?" class="px-2.5 py-1 rounded-lg text-[11px] font-bold text-white cursor-pointer" style="background-color: #e11d48;">
                                            Delete
                                        </button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-xs text-slate-500">No merchant API keys generated yet.</p>
                    @endif
                </div>
            @else
                <div class="p-8 text-center space-y-2">
                    <i class="fa fa-briefcase-slash text-4xl text-slate-300"></i>
                    <p class="text-sm font-bold text-slate-600">No Merchant KYB Submission Found</p>
                    <p class="text-xs text-slate-400">This user has not completed merchant onboarding yet.</p>
                </div>
            @endif
        </div>

        <div x-show="currentTab == 'Referrals'">
            @livewire('admin.user-referrals-table', ['userId' => $user->id])
        </div>

    </div>

</div>

@push('scripts')
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('menu', () => ({
            currentTab: 'Transactions',
            tabMenu: [
                'Transactions',
                'Merchant & KYB Details',
                'Referrals',
            ],
            changeTab(tab) {
                this.currentTab = tab
            }
        }))
    })
</script>
@endpush
