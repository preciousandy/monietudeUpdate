<div class="p-4 lg:p-8 max-w-5xl mx-auto space-y-6">
    <x-loading-spinner wire:target="transfer,confirmUser,submit,test" />

    <!-- Balance Summary Header Card -->
    <div class="relative overflow-hidden rounded-3xl p-6 sm:p-8 shadow-xl text-white border border-emerald-500/30"
         style="background: linear-gradient(135deg, #022c22 0%, #064e3b 50%, #059669 100%);">
        <div class="absolute -right-10 -top-10 w-44 h-44 bg-emerald-400/15 rounded-full blur-2xl pointer-events-none"></div>

        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-5">
            <div>
                <div class="text-xs text-emerald-200 font-extrabold uppercase tracking-wider">Withdrawable Balance (Bank Transfer)</div>
                <div class="text-3xl sm:text-5xl font-black tracking-tight mt-1 flex items-baseline gap-1.5">
                    <x-naira-symbol class="inline-block h-6 w-6 sm:h-9 sm:w-9 -mt-1 text-emerald-300" />
                    <span>{{ formatNumber(auth()->user()->effective_withdrawable_balance) }}</span>
                </div>
            </div>
            <div class="pt-4 md:pt-0 border-t md:border-t-0 md:border-l border-white/15 md:pl-6">
                <div class="text-xs font-bold uppercase tracking-wider text-emerald-200/80">Total Main Wallet Balance</div>
                <div class="text-xl sm:text-2xl font-extrabold text-white mt-1 flex items-baseline gap-1">
                    <x-naira-symbol class="inline-block h-4 w-4 -mt-0.5 text-emerald-300" />
                    <span>{{ formatNumber(auth()->user()->wallet_balance) }}</span>
                </div>
            </div>
        </div>
        <div class="relative z-10 mt-5 pt-4 border-t border-white/15 text-xs text-emerald-100 flex items-center justify-between flex-wrap gap-2">
            <span class="flex items-center gap-2">
                <i class="fa fa-info-circle text-emerald-300 text-sm"></i>
                <span>Fresh deposits unlock for bank withdrawal 24 hours after deposit due to settlement policy.</span>
            </span>
            <a href="{{ route('transaction-history', ['source' => 'bank_transfer']) }}" class="font-bold text-white underline hover:text-emerald-200">
                View Payout History →
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6" x-data="{ showPreviewForm: @entangle('showPreviewForm') }">
        <!-- Withdrawal Form Card -->
        <div class="lg:col-span-7 bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6 sm:p-7">
            <div class="flex items-center justify-between gap-4 pb-5 border-b border-slate-100 mb-6">
                <div class="flex items-center gap-3">
                    <div class="h-10 w-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                        <span class="fa fa-paper-plane"></span>
                    </div>
                    <div>
                        <h2 class="text-lg sm:text-xl font-extrabold text-slate-900" wire:click="test">Withdraw to Settlement Account</h2>
                        <p class="text-xs text-slate-500">Enter the amount you wish to disburse</p>
                    </div>
                </div>
            </div>

            <form class="space-y-5">
                @if ($settlement_only)
                    <div class="bg-slate-50/90 border border-slate-200/80 rounded-2xl p-4">
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-xs font-extrabold uppercase tracking-wider text-slate-400">Verified Settlement Destination</span>
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-emerald-50 text-emerald-700 border border-emerald-200">LOCKED</span>
                        </div>
                        <div class="space-y-2.5 text-sm">
                            <div class="flex justify-between items-center">
                                <span class="text-slate-500 font-medium">Bank</span>
                                <span class="font-bold text-slate-900">{{ $bank_name }}</span>
                            </div>
                            <div class="flex justify-between items-center border-t border-slate-200/60 pt-2">
                                <span class="text-slate-500 font-medium">Account Number</span>
                                <span class="font-extrabold font-mono text-slate-900">{{ $bank_account_number }}</span>
                            </div>
                            <div class="flex justify-between items-center border-t border-slate-200/60 pt-2">
                                <span class="text-slate-500 font-medium">Account Name</span>
                                <span class="font-bold text-emerald-700 text-right">{{ $account_name }}</span>
                            </div>
                        </div>
                    </div>
                @else
                    <div x-data="{ 
                        isOpen: false,
                        selectedBank: @entangle('bank'),
                        selectedBankId: @entangle('bank_id'),
                        searchTerm: '',
                        banks: [
                            @foreach ($banks as $item)
                                { id: '{{$item['code'] ?? ''}}', name: '{{$item['name'] ?? ''}}' },
                            @endforeach
                        ],
                        filteredBanks() {
                            return this.searchTerm === ''
                                ? this.banks
                                : this.banks.filter(bank => 
                                    bank.name.toLowerCase().includes(this.searchTerm.toLowerCase())
                                  );
                        },
                        togglePopup(event) {
                            event.preventDefault();
                            this.isOpen = !this.isOpen;
                            if (this.isOpen) {
                                this.$nextTick(() => this.$refs.searchInput.focus());
                            }
                        },
                        selectBank(bank) {
                            this.selectedBank = bank;
                            this.selectedBankId = bank.id;
                            this.isOpen = false;
                            this.searchTerm = '';
                        }
                    }">
                        <x-input-label :value="__('Select Bank')" class="text-xs font-bold text-slate-600 uppercase tracking-wider" />

                        <div class="relative w-full">
                            <div @click="togglePopup" class="w-full flex items-center justify-between p-3.5 rounded-xl mt-1.5 cursor-pointer bg-slate-50 border border-slate-200 text-sm font-semibold text-slate-800" :class="{ 'border-emerald-500 ring-1 ring-emerald-500': isOpen }">
                                <span x-text="selectedBank ? selectedBank.name : 'Select a bank'"></span>
                                <span class="fa fa-chevron-down text-xs text-slate-400"></span>
                            </div>

                            <div x-show="isOpen" x-cloak x-transition class="fixed bg-slate-900/60 backdrop-blur-sm z-50 top-0 left-0 h-full w-full flex items-end lg:items-center lg:justify-center p-0 lg:p-4">
                                <div class="w-full bg-white border border-slate-200 rounded-t-3xl shadow-2xl px-4 py-5 lg:max-w-xl lg:rounded-3xl lg:p-6 max-h-[85vh] flex flex-col">
                                    <div class="flex justify-between items-center pb-3 border-b border-slate-100">
                                        <h3 class="font-extrabold text-slate-900 text-base lg:text-lg">
                                            Select Destination Bank
                                        </h3>
                                        <button type="button" @click="isOpen = false" class="w-8 h-8 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 flex items-center justify-center">
                                            <span class="fa fa-xmark"></span>
                                        </button>
                                    </div>
                                    <div class="mt-3">
                                        <input x-ref="searchInput" x-model="searchTerm" @keydown.escape.window="isOpen = false" type="text" placeholder="Search banks..." class="w-full p-3 border border-slate-200 rounded-xl text-sm focus:border-emerald-500 focus:ring-emerald-500" />
                                    </div>

                                    <div class="flex-1 overflow-y-auto mt-3 divide-y divide-slate-100">
                                        <template x-for="(bank, index) in filteredBanks()" :key="index">
                                            <div @click="selectBank(bank)" class="p-3 hover:bg-emerald-50/60 rounded-xl cursor-pointer flex items-center gap-3 transition">
                                                <img :src="`https://ui-avatars.com/api/?name=${bank.name}&background=059669&color=fff`" alt="" class="w-9 h-9 rounded-xl" />
                                                <p x-text="bank.name" class="text-sm font-bold text-slate-800"></p>
                                            </div>
                                        </template>
                                        <div x-show="filteredBanks().length === 0" class="p-6 text-slate-400 text-center text-sm">
                                            No matching banks found
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <input type="hidden" name="bank" x-bind:value="selectedBank ? selectedBank.id : ''">
                        <x-input-error class="mt-2" :messages="$errors->get('bank')" />
                    </div>
                @endif

                @if (!$settlement_only)
                    <div>
                        <x-input-label for="bank_account_number" :value="__('Account Number')" class="text-xs font-bold text-slate-600 uppercase tracking-wider" />
                        @if ($account_name)
                            <x-text-input id="bank_account_number" wire:model="bank_account_number" type="number" class="mt-1.5 block w-full !rounded-xl !border-slate-200 font-mono" required disabled />
                        @else
                            <x-text-input id="bank_account_number" wire:model="bank_account_number" type="number" class="mt-1.5 block w-full !rounded-xl !border-slate-200 font-mono" required />
                        @endif

                        <x-input-error class="mt-2" :messages="$errors->get('bank_account_number')" />

                        @if ($account_name)
                            <p class="font-bold text-emerald-800 bg-emerald-50 border border-emerald-200 text-xs sm:text-sm p-3 rounded-xl mt-2 flex items-center gap-2">
                                <span class="fa fa-check-circle text-emerald-600"></span>
                                <span>{{ $account_name }}</span>
                            </p>
                        @endif
                    </div>
                @endif

                @if ($account_name)
                    <div>
                        <x-input-label for="amount" :value="__('Withdrawal Amount (NGN)')" class="text-xs font-bold text-slate-600 uppercase tracking-wider" />
                        <x-text-input id="amount" type="number" placeholder="e.g. 50000" class="mt-1.5 block w-full !rounded-xl !border-slate-200 font-bold text-base" wire:model="amount" required />
                        <x-input-error class="mt-2" :messages="$errors->get('amount')" />
                    </div>

                    <div>
                        <x-input-label for="desc" :value="__('Narration / Remarks')" class="text-xs font-bold text-slate-600 uppercase tracking-wider" />
                        <x-text-input id="desc" type="text" placeholder="e.g. Merchant settlement payout" class="mt-1.5 block w-full !rounded-xl !border-slate-200 text-sm" wire:model="description" required />
                        <x-input-error class="mt-2" :messages="$errors->get('description')" />
                    </div>

                    <div class="pt-2">
                        <x-primary-button type="button" class="w-full !rounded-2xl !py-4 font-extrabold text-sm flex items-center justify-center gap-2 shadow-md" wire:click="submit" wire:loading.attr="disabled" wire:target="submit">
                            <span wire:loading.remove wire:target="submit">
                                <span class="fa fa-shield-check mr-1.5"></span>
                                {{ __('Review & Confirm Payout') }}
                            </span>
                            <span wire:loading wire:target="submit" class="flex items-center gap-2">
                                <i class="fa fa-spinner fa-spin"></i> {{ __('Preparing Payout...') }}
                            </span>
                        </x-primary-button>
                    </div>
                @else
                    <x-secondary-button type="button" class="!py-3.5 w-full justify-center !rounded-2xl bg-emerald-50 text-emerald-800 border-emerald-200 font-bold" wire:click="confirmUser">
                        <span class="fa fa-user-check mr-2"></span> {{ __('Verify Account Number') }}
                    </x-secondary-button>
                @endif
            </form>
        </div>

        <!-- Recent Transfers Panel -->
        <div class="lg:col-span-5 bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6 flex flex-col"
             x-data="{
                 currentTab: 'Recent',
                 tabMenu: ['Recent', 'Favourites'],
             }">
            <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-4">
                <h3 class="font-extrabold text-slate-900 text-base">Recent Payouts</h3>
                <div class="flex items-center gap-1 bg-slate-100 p-1 rounded-xl">
                    <template x-for="(tab, tabIndex) in tabMenu" :key="tabIndex">
                        <button
                            type="button"
                            class="px-3 py-1 text-xs font-bold rounded-lg transition cursor-pointer"
                            :class="currentTab == tab ? 'bg-white text-emerald-700 shadow-sm' : 'text-slate-500 hover:text-slate-800'"
                            @click="currentTab = tab"
                        >
                            <span x-text="tab"></span>
                        </button>
                    </template>
                </div>
            </div>

            <div class="flex-1" x-show="currentTab === 'Recent'" x-cloak x-transition>
                @if (count($recentTransfers) > 0)
                    <div class="space-y-3">
                        @foreach ($recentTransfers as $transferItem)
                            <a href="{{ route('transfer.bank', ['transfer' => $transferItem->hash_id]) }}" class="flex items-center gap-3.5 p-3 rounded-2xl border border-slate-100 hover:bg-slate-50 hover:border-emerald-200 transition">
                                <img src="{{ asset(randomImage($transferItem->account_name)) }}" alt="" class="h-10 w-10 rounded-xl object-cover shrink-0">
                                <div class="min-w-0 flex-1">
                                    <p class="font-extrabold text-slate-900 text-sm truncate">{{ $transferItem->account_name }}</p>
                                    <p class="text-xs text-slate-500 mt-0.5 truncate font-mono">{{ $transferItem->account_number }} • {{ $transferItem->bank_name }}</p>
                                </div>
                                <span class="fa fa-chevron-right text-xs text-slate-300"></span>
                            </a>
                        @endforeach
                    </div>
                    <a href="{{ route('transfer.bank.beneficiaries') }}" class="mt-4 block py-2.5 text-center text-xs font-extrabold text-emerald-600 hover:text-emerald-700 bg-emerald-50/70 rounded-xl transition">
                        View All Beneficiaries <span class="fa fa-chevron-right ml-1"></span>
                    </a>
                @else
                    <div class="py-12 text-center">
                        <div class="h-12 w-12 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-2.5">
                            <span class="fa fa-clock-rotate-left"></span>
                        </div>
                        <p class="text-sm font-bold text-slate-600">No recent transfers</p>
                        <p class="text-xs text-slate-400 mt-0.5">Your recent settlement payouts will appear here.</p>
                    </div>
                @endif
            </div>
        </div>

        {{-- Order Preview Modal --}}
        <div x-show="showPreviewForm" x-cloak x-transition class="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-sm flex items-end lg:justify-center lg:items-center p-0 lg:p-4 overflow-hidden">
            <div class="bg-white w-full rounded-t-3xl p-5 lg:max-w-lg lg:rounded-3xl lg:p-7 max-h-[92vh] overflow-y-auto shadow-2xl border border-slate-200">
                <div class="flex justify-between items-center pb-4 border-b border-slate-100">
                    <div>
                        <h3 class="text-lg font-extrabold text-slate-900">Confirm Payout</h3>
                        <p class="text-xs text-slate-500">Verify details and enter your 4-digit PIN</p>
                    </div>
                    <button type="button" class="w-8 h-8 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 flex items-center justify-center cursor-pointer" @click="showPreviewForm = false">
                        <span class="fa fa-xmark"></span>
                    </button>
                </div>

                <div class="text-center my-5 p-4 rounded-2xl bg-emerald-50/70 border border-emerald-200/70">
                    <span class="text-[11px] font-extrabold uppercase tracking-wider text-emerald-700">Total Debit Amount</span>
                    <p class="text-3xl font-black text-emerald-950 mt-1">
                        <x-naira-symbol class="inline-block h-6 w-6 -mt-1 text-emerald-600" />{{ formatNumber($totalAmount) }}
                    </p>
                </div>

                <div class="bg-slate-50 rounded-2xl p-4 space-y-2.5 text-sm border border-slate-200/70">
                    <div class="flex justify-between items-center">
                        <span class="text-slate-500">Destination Bank</span>
                        <span class="font-bold text-slate-900">{{ $bank_name }}</span>
                    </div>
                    <div class="flex justify-between items-center border-t border-slate-200/60 pt-2">
                        <span class="text-slate-500">Recipient Name</span>
                        <span class="font-bold text-slate-900 text-right">{{ $account_name }}</span>
                    </div>
                    <div class="flex justify-between items-center border-t border-slate-200/60 pt-2">
                        <span class="text-slate-500">Amount</span>
                        <span class="font-bold text-slate-900"><x-naira-symbol class="inline-block h-3.5 w-3.5 -mt-0.5" />{{ formatNumber($amount) }}</span>
                    </div>
                    <div class="flex justify-between items-center border-t border-slate-200/60 pt-2">
                        <span class="text-slate-500">Transfer Fee</span>
                        <span class="font-bold text-slate-900"><x-naira-symbol class="inline-block h-3.5 w-3.5 -mt-0.5" />{{ formatNumber($feeAmount) }}</span>
                    </div>
                    <div class="flex justify-between items-center border-t border-slate-200/60 pt-2">
                        <span class="text-slate-500">Remarks</span>
                        <span class="font-medium text-slate-700 text-right truncate max-w-[12rem]">{{ $description }}</span>
                    </div>
                </div>

                <div class="mt-4 bg-slate-50 p-3.5 rounded-2xl border border-slate-200/70 flex justify-between items-center">
                    <span class="text-xs text-slate-500 font-bold">Withdrawable Balance</span>
                    <span class="text-base font-extrabold text-emerald-700">
                        <x-naira-symbol class="inline-block h-3.5 w-3.5 -mt-0.5" />{{ formatNumber(auth()->user()->effective_withdrawable_balance) }}
                    </span>
                </div>

                <div class="mt-4">
                    <x-enter-pin />
                </div>

                <div x-data="{ isSubmitting: false }" class="mt-5">
                    <button
                        type="button"
                        class="w-full pr-btn !py-4 !rounded-2xl flex items-center justify-center gap-2 transition-all font-extrabold text-white shadow-lg select-none"
                        :class="{ 'opacity-50 cursor-not-allowed pointer-events-none': isSubmitting || $wire.isProcessing }"
                        :disabled="isSubmitting || $wire.isProcessing"
                        wire:loading.attr="disabled"
                        wire:target="transfer"
                        x-on:click="
                            if (isSubmitting) return false;
                            isSubmitting = true;
                            $wire.transfer().finally(() => {
                                isSubmitting = false;
                            });
                        "
                    >
                        <span wire:loading.remove wire:target="transfer">
                            <span x-show="!isSubmitting">{{ __('Authorize & Send Payout') }}</span>
                            <span x-show="isSubmitting" class="flex items-center justify-center gap-2" x-cloak>
                                <i class="fa fa-spinner fa-spin text-sm"></i> {{ __('Processing Transfer...') }}
                            </span>
                        </span>
                        <span wire:loading wire:target="transfer" class="flex items-center justify-center gap-2">
                            <i class="fa fa-spinner fa-spin text-sm"></i> {{ __('Processing Transfer...') }}
                        </span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <x-slot:headerTitle>
        Withdraw Funds
    </x-slot:headerTitle>
</div>
