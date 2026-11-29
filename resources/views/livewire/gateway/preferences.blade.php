<div class="p-4 lg:p-8 max-w-5xl mx-auto space-y-6">
    <x-loading-spinner wire:target="savePreferences" />

    <!-- Page Header -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-5 sm:p-6 flex items-center gap-3.5">
        <div class="h-11 w-11 rounded-2xl bg-emerald-50 text-emerald-600 border border-emerald-200/60 flex items-center justify-center text-lg shrink-0">
            <span class="fa fa-sliders"></span>
        </div>
        <div>
            <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900">Gateway Preferences</h1>
            <p class="text-xs sm:text-sm text-slate-500">Configure your default payment routing provider and transaction fee bearer mode</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Default Provider Card -->
        <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden flex flex-col justify-between">
            <div>
                <div class="px-6 py-5 bg-slate-50/80 border-b border-slate-100 flex items-center gap-3">
                    <div class="h-9 w-9 rounded-xl bg-emerald-100/80 text-emerald-700 flex items-center justify-center text-sm">
                        <span class="fa fa-route"></span>
                    </div>
                    <div>
                        <div class="font-extrabold text-slate-900 text-base">Default Payment Provider</div>
                        <div class="text-xs text-slate-500">Applied to <code class="font-mono">POST /api/gateway/payments/initiate</code></div>
                    </div>
                </div>

                <div class="p-6 space-y-5">
                    <div>
                        <x-input-label value="Preferred Routing Provider" class="text-xs font-bold text-slate-600 uppercase tracking-wider" />
                        <select wire:model.defer="preferred_provider" class="w-full mt-1.5 rounded-xl border-slate-200 bg-slate-50/70 text-sm font-semibold text-slate-800 focus:bg-white focus:border-emerald-500 focus:ring-emerald-500">
                            <option value="">Automatic (System Smart Routing)</option>
                            <option value="palmpay" @disabled(!$enablePalmPay)>PalmPay</option>
                        </select>
                        <x-input-error :messages="$errors->get('preferred_provider')" class="mt-2" />
                    </div>

                    <div class="p-4 rounded-2xl border border-slate-200/80 bg-slate-50/50 flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="h-10 w-10 rounded-xl bg-emerald-50 text-emerald-600 border border-emerald-200/60 flex items-center justify-center">
                                <span class="fa fa-building-columns"></span>
                            </div>
                            <div>
                                <div class="font-extrabold text-slate-900 text-sm">PalmPay Gateway</div>
                                <div class="text-xs text-slate-500">Direct virtual account & checkout rail</div>
                            </div>
                        </div>
                        @if($enablePalmPay)
                            <span class="inline-flex items-center gap-1.5 text-xs font-extrabold bg-emerald-50 text-emerald-700 border border-emerald-200 px-3 py-1 rounded-full">
                                <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
                                Enabled
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 text-xs font-extrabold bg-rose-50 text-rose-700 border border-rose-200 px-3 py-1 rounded-full">
                                <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
                                Disabled
                            </span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Gateway Fee Payer Card -->
        <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden flex flex-col justify-between">
            <div>
                <div class="px-6 py-5 bg-slate-50/80 border-b border-slate-100 flex items-center gap-3">
                    <div class="h-9 w-9 rounded-xl bg-blue-100/80 text-blue-700 flex items-center justify-center text-sm">
                        <span class="fa fa-percent"></span>
                    </div>
                    <div>
                        <div class="font-extrabold text-slate-900 text-base">Gateway Fee Bearer</div>
                        <div class="text-xs text-slate-500">Choose who absorbs the transaction processing fee</div>
                    </div>
                </div>

                <div class="p-6 space-y-5">
                    <div>
                        <x-input-label value="Who pays the gateway fees?" class="text-xs font-bold text-slate-600 uppercase tracking-wider" />
                        <select wire:model.defer="gateway_charge_mode" class="w-full mt-1.5 rounded-xl border-slate-200 bg-slate-50/70 text-sm font-semibold text-slate-800 focus:bg-white focus:border-emerald-500 focus:ring-emerald-500">
                            <option value="merchant">Merchant (Deducted from settled amount)</option>
                            <option value="customer">Customer (Added to customer checkout total)</option>
                        </select>
                        <x-input-error :messages="$errors->get('gateway_charge_mode')" class="mt-2" />
                    </div>

                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/70 text-xs text-slate-600 space-y-1.5">
                        <div class="font-extrabold text-slate-800 flex items-center gap-1.5">
                            <span class="fa fa-circle-info text-emerald-600"></span>
                            <span>How Fee Bearer Works</span>
                        </div>
                        <p><strong>Merchant Bears Fee:</strong> Customer pays exact invoice amount; fee is deducted before wallet settlement.</p>
                        <p><strong>Customer Bears Fee:</strong> Processing fee is added on top of the checkout amount so you receive the full net amount.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="flex items-center justify-end">
        <x-primary-button wire:click="savePreferences" class="!rounded-2xl !px-8 !py-3.5 font-extrabold text-sm shadow-md">
            <span class="fa fa-check mr-2"></span>
            Save Gateway Preferences
        </x-primary-button>
    </div>

    <x-slot:headerTitle>
        Gateway Preferences
    </x-slot:headerTitle>
</div>
