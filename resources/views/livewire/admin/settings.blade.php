<div>
    <div class="flex justify-between items-center">
        <h2 class="text-xl font-semibold text-gray-900">
            System & Gateway Settings
        </h2>

        <x-primary-button wire:click="save" class="rounded-xl w-40">
            Save Settings
        </x-primary-button>
    </div>

    <!-- Gateway Providers -->
    <div class="mt-6 bg-white rounded-xl p-4 shadow-sm border border-gray-100">
        <div class="font-semibold text-gray-900">Gateway Providers</div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-3 mt-3">
            <div class="flex items-center justify-between p-3 border border-gray-200 rounded-lg">
                <div>
                    <div class="font-medium text-gray-900">Flutterwave</div>
                </div>
                <label class="inline-flex items-center cursor-pointer">
                    <input type="checkbox" wire:model.defer="enable_flutterwave" class="sr-only peer">
                    <div class="relative w-14 h-7 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-indigo-300 rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:start-[4px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-6 after:w-6 after:transition-all peer-checked:bg-indigo-600"></div>
                </label>
            </div>
            <div class="flex items-center justify-between p-3 border border-gray-200 rounded-lg">
                <div>
                    <div class="font-medium text-gray-900">PalmPay</div>
                </div>
                <label class="inline-flex items-center cursor-pointer">
                    <input type="checkbox" wire:model.defer="enable_palmpay" class="sr-only peer">
                    <div class="relative w-14 h-7 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-indigo-300 rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:start-[4px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-6 after:w-6 after:transition-all peer-checked:bg-indigo-600"></div>
                </label>
            </div>
            <div class="md:col-span-2 flex flex-col sm:flex-row sm:items-center justify-between gap-3 p-3.5 border rounded-xl {{ $require_customer_bvn_nin ? 'border-emerald-200 bg-emerald-50/40' : 'border-amber-200 bg-amber-50/40' }}">
                <div>
                    <div class="font-semibold text-gray-900 flex items-center gap-2">
                        <span>Require Customer BVN / NIN for Virtual Accounts</span>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold uppercase {{ $require_customer_bvn_nin ? 'bg-emerald-600 text-white' : 'bg-amber-500 text-white' }}">
                            {{ $require_customer_bvn_nin ? 'ON' : 'OFF' }}
                        </span>
                    </div>
                    <p class="text-xs text-gray-600 mt-0.5">
                        When <strong>ON</strong>, <code class="font-mono bg-white px-1 py-0.5 rounded border border-gray-200">POST /api/gateway/virtual-accounts</code> requires each customer's 11-digit <code class="font-mono">bvn</code> or <code class="font-mono">nin</code> (<code class="font-mono">personal_nin</code>). When <strong>OFF</strong>, BVN/NIN is optional and falls back to the merchant's BVN if omitted.
                    </p>
                </div>
                <label class="inline-flex items-center cursor-pointer shrink-0">
                    <input type="checkbox" wire:model.live="require_customer_bvn_nin" class="sr-only peer">
                    <div class="relative w-14 h-7 bg-gray-300 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-emerald-300 rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:start-[4px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-6 after:w-6 after:transition-all peer-checked:bg-emerald-600"></div>
                </label>
            </div>

            <!-- Fallback BVN Input for Virtual Account Creation -->
            <div class="md:col-span-2 p-4 border border-slate-200 rounded-xl bg-slate-50/70 space-y-2.5">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                    <div>
                        <label for="fallback_bvn" class="font-bold text-sm text-gray-900 flex items-center gap-2">
                            <i class="fa fa-id-card text-indigo-600"></i>
                            <span>Fallback BVN (Virtual Account Creation)</span>
                        </label>
                        <p class="text-xs text-gray-500 mt-0.5">
                            Used as the default fallback BVN for merchant user virtual account creation when a BVN is not supplied (and customer BVN/NIN requirement is OFF).
                        </p>
                    </div>
                    <span class="text-[11px] font-mono bg-white border border-slate-200 px-2.5 py-1 rounded-lg text-slate-600 shrink-0">
                        Default: <strong>{{ \App\Helpers\SettingHelper::FALLBACK_BVN }}</strong>
                    </span>
                </div>
                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5">
                    <input
                        id="fallback_bvn"
                        type="text"
                        inputmode="numeric"
                        maxlength="11"
                        wire:model.defer="fallback_bvn"
                        placeholder="{{ \App\Helpers\SettingHelper::FALLBACK_BVN }}"
                        class="flex-1 rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 font-mono text-sm font-bold text-slate-900 placeholder:text-slate-400 focus:border-indigo-500 focus:ring-indigo-500"
                    />
                    <button
                        type="button"
                        wire:click="saveFallbackBvn"
                        class="px-5 py-2.5 rounded-xl font-extrabold text-xs uppercase tracking-wider text-white shadow-sm cursor-pointer shrink-0"
                        style="background-color: #4f46e5; color: #ffffff;"
                    >
                        <i class="fa fa-floppy-disk mr-1"></i> Save Fallback BVN
                    </button>
                </div>
                <x-input-error :messages="$errors->get('fallback_bvn')" class="mt-1" />
            </div>
        </div>
        <div class="mt-3">
            <x-primary-button wire:click="saveGatewaySettings" class="rounded-xl w-full md:w-auto">
                Save Gateway Settings
            </x-primary-button>
        </div>
    </div>

    <!-- Payment Features Control (ON / OFF Switches) -->
    <div class="mt-6 bg-white rounded-xl p-5 shadow-sm border border-gray-100 space-y-4">
        <div class="border-b border-gray-100 pb-3">
            <div class="font-bold text-gray-900 text-base flex items-center gap-2">
                <i class="fa fa-sliders text-emerald-600"></i>
                <span>Payment Features Control (Turn ON / OFF)</span>
            </div>
            <p class="text-xs text-gray-500 mt-0.5">
                Instantly enable or disable individual payment channels across the Gateway API, Payment Links, Checkout page, and Merchant Dashboard. Changes take effect immediately.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-3.5">
            <!-- Virtual Account -->
            <div class="flex items-center justify-between gap-3 p-4 border rounded-xl transition {{ $feature_virtual_account ? 'border-emerald-200 bg-emerald-50/30' : 'border-rose-200 bg-rose-50/30' }}">
                <div class="flex items-start gap-3">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0 {{ $feature_virtual_account ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                        <i class="fa fa-building-columns"></i>
                    </div>
                    <div>
                        <div class="font-bold text-sm text-gray-900 flex items-center gap-2">
                            <span>Virtual Account</span>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold uppercase {{ $feature_virtual_account ? 'bg-emerald-600 text-white' : 'bg-rose-600 text-white' }}" style="background-color: {{ $feature_virtual_account ? '#059669' : '#e11d48' }}; color: #ffffff;">
                                {{ $feature_virtual_account ? 'ON' : 'OFF' }}
                            </span>
                        </div>
                        <p class="text-xs text-gray-500 mt-0.5">Dedicated virtual account creation via API &amp; dashboard.</p>
                    </div>
                </div>
                <label class="inline-flex items-center cursor-pointer shrink-0">
                    <input type="checkbox" wire:model.live="feature_virtual_account" class="sr-only peer">
                    <div class="relative w-14 h-7 bg-gray-300 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-emerald-300 rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:start-[4px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-6 after:w-6 after:transition-all peer-checked:bg-emerald-600"></div>
                </label>
            </div>

            <!-- Dynamic Checkout (Bank Transfer) -->
            <div class="flex items-center justify-between gap-3 p-4 border rounded-xl transition {{ $feature_dynamic_checkout ? 'border-emerald-200 bg-emerald-50/30' : 'border-rose-200 bg-rose-50/30' }}">
                <div class="flex items-start gap-3">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0 {{ $feature_dynamic_checkout ? 'bg-blue-100 text-blue-700' : 'bg-rose-100 text-rose-700' }}">
                        <i class="fa fa-bolt"></i>
                    </div>
                    <div>
                        <div class="font-bold text-sm text-gray-900 flex items-center gap-2">
                            <span>Dynamic Checkout (Bank Transfer)</span>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold uppercase" style="background-color: {{ $feature_dynamic_checkout ? '#059669' : '#e11d48' }}; color: #ffffff;">
                                {{ $feature_dynamic_checkout ? 'ON' : 'OFF' }}
                            </span>
                        </div>
                        <p class="text-xs text-gray-500 mt-0.5">One-time dynamic transfer checkout (<code class="font-mono">method=transfer</code>).</p>
                    </div>
                </div>
                <label class="inline-flex items-center cursor-pointer shrink-0">
                    <input type="checkbox" wire:model.live="feature_dynamic_checkout" class="sr-only peer">
                    <div class="relative w-14 h-7 bg-gray-300 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-emerald-300 rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:start-[4px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-6 after:w-6 after:transition-all peer-checked:bg-emerald-600"></div>
                </label>
            </div>

            <!-- Card Payment -->
            <div class="flex items-center justify-between gap-3 p-4 border rounded-xl transition {{ $feature_card_payment ? 'border-emerald-200 bg-emerald-50/30' : 'border-rose-200 bg-rose-50/30' }}">
                <div class="flex items-start gap-3">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0 {{ $feature_card_payment ? 'bg-indigo-100 text-indigo-700' : 'bg-rose-100 text-rose-700' }}">
                        <i class="fa fa-credit-card"></i>
                    </div>
                    <div>
                        <div class="font-bold text-sm text-gray-900 flex items-center gap-2">
                            <span>Card Payment</span>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold uppercase" style="background-color: {{ $feature_card_payment ? '#059669' : '#e11d48' }}; color: #ffffff;">
                                {{ $feature_card_payment ? 'ON' : 'OFF' }}
                            </span>
                        </div>
                        <p class="text-xs text-gray-500 mt-0.5">Visa, Mastercard &amp; Verve checkout (<code class="font-mono">method=card</code>).</p>
                    </div>
                </div>
                <label class="inline-flex items-center cursor-pointer shrink-0">
                    <input type="checkbox" wire:model.live="feature_card_payment" class="sr-only peer">
                    <div class="relative w-14 h-7 bg-gray-300 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-emerald-300 rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:start-[4px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-6 after:w-6 after:transition-all peer-checked:bg-emerald-600"></div>
                </label>
            </div>

            <!-- USSD Payment -->
            <div class="flex items-center justify-between gap-3 p-4 border rounded-xl transition {{ $feature_ussd_payment ? 'border-emerald-200 bg-emerald-50/30' : 'border-rose-200 bg-rose-50/30' }}">
                <div class="flex items-start gap-3">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0 {{ $feature_ussd_payment ? 'bg-amber-100 text-amber-700' : 'bg-rose-100 text-rose-700' }}">
                        <i class="fa fa-mobile-screen-button"></i>
                    </div>
                    <div>
                        <div class="font-bold text-sm text-gray-900 flex items-center gap-2">
                            <span>USSD Payment</span>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold uppercase" style="background-color: {{ $feature_ussd_payment ? '#059669' : '#e11d48' }}; color: #ffffff;">
                                {{ $feature_ussd_payment ? 'ON' : 'OFF' }}
                            </span>
                        </div>
                        <p class="text-xs text-gray-500 mt-0.5">Bank USSD dial-code checkout (<code class="font-mono">method=ussd</code>).</p>
                    </div>
                </div>
                <label class="inline-flex items-center cursor-pointer shrink-0">
                    <input type="checkbox" wire:model.live="feature_ussd_payment" class="sr-only peer">
                    <div class="relative w-14 h-7 bg-gray-300 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-emerald-300 rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:start-[4px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-6 after:w-6 after:transition-all peer-checked:bg-emerald-600"></div>
                </label>
            </div>
        </div>
    </div>

    <!-- Virtual Account Update Banner (User Announcement) -->
    <div class="mt-6 bg-white rounded-xl p-5 shadow-sm border border-gray-100 space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-gray-100 pb-3">
            <div>
                <div class="font-bold text-gray-900 text-base flex items-center gap-2">
                    <i class="fa fa-bullhorn text-indigo-600"></i>
                    <span>Virtual Account Update Banner (User Dashboard &amp; Virtual Accounts)</span>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold uppercase {{ $va_announcement_enabled ? 'bg-emerald-600 text-white' : 'bg-gray-300 text-gray-700' }}">
                        {{ $va_announcement_enabled ? 'VISIBLE' : 'HIDDEN' }}
                    </span>
                </div>
                <p class="text-xs text-gray-500 mt-0.5">
                    Display an announcement banner to all merchants notifying them about updates to Virtual Accounts. Turn off anytime to hide it.
                </p>
            </div>
            <label class="inline-flex items-center cursor-pointer shrink-0">
                <input type="checkbox" wire:model.live="va_announcement_enabled" class="sr-only peer">
                <div class="relative w-14 h-7 bg-gray-300 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-indigo-300 rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:start-[4px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-6 after:w-6 after:transition-all peer-checked:bg-indigo-600"></div>
            </label>
        </div>

        <div class="grid grid-cols-1 gap-3.5">
            <div>
                <x-input-label value="Banner Title" class="text-xs font-bold uppercase text-gray-600" />
                <x-text-input wire:model.defer="va_announcement_title" type="text" class="w-full mt-1" placeholder="e.g., New Update: Virtual Account API" />
                <x-input-error :messages="$errors->get('va_announcement_title')" class="mt-1" />
            </div>

            <div>
                <x-input-label value="Banner Message (Shown to Users)" class="text-xs font-bold uppercase text-gray-600" />
                <textarea
                    wire:model.defer="va_announcement_message"
                    rows="3"
                    placeholder="Write the update announcement merchants should see..."
                    class="w-full mt-1 rounded-xl border border-gray-300 bg-white p-3 text-sm text-gray-900 focus:border-indigo-500 focus:ring-indigo-500"
                ></textarea>
                <x-input-error :messages="$errors->get('va_announcement_message')" class="mt-1" />
            </div>

            <div class="flex items-center justify-end">
                <button
                    type="button"
                    wire:click="saveVaAnnouncement"
                    class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl font-extrabold text-xs uppercase tracking-wider text-white shadow-sm cursor-pointer"
                    style="background-color: #4f46e5; color: #ffffff;"
                >
                    <i class="fa fa-floppy-disk"></i>
                    <span>Save Banner Text</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Charges Quick Configuration Overview -->
    <div class="mt-6 bg-white rounded-xl p-5 shadow-sm border border-gray-100">
        <div class="font-bold text-gray-900 text-base mb-1 flex items-center gap-2">
            <i class="fa fa-percent text-emerald-600"></i> Payment & Withdrawal Charge Settings
        </div>
        <p class="text-xs text-gray-500 mb-4">Set percentage (%) and flat (₦) charges for Card, Dynamic, Virtual, and Withdrawal transactions. Changes apply when you click <strong>Save Settings</strong>.</p>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <!-- Card Payment Charge -->
            <div class="p-4 rounded-xl border border-emerald-100 bg-emerald-50/30">
                <div class="font-bold text-xs uppercase tracking-wider text-emerald-800 mb-2 flex items-center gap-1.5">
                    <i class="fa fa-credit-card"></i> Card Payment
                </div>
                @foreach ($values as $index => $item)
                    @if ($item['key'] === \App\Helpers\SettingHelper::CARD_PAYMENT_FIXED_FEE)
                        <div class="mb-2">
                            <label class="text-[11px] font-medium text-gray-600 block mb-0.5">Flat Fee (₦)</label>
                            <x-text-input wire:model="values.{{$index}}.value" type="text" class="w-full text-xs" />
                        </div>
                    @elseif ($item['key'] === \App\Helpers\SettingHelper::CARD_PAYMENT_PERCENTAGE_FEE)
                        <div>
                            <label class="text-[11px] font-medium text-gray-600 block mb-0.5">Percentage (%)</label>
                            <x-text-input wire:model="values.{{$index}}.value" type="text" class="w-full text-xs" />
                        </div>
                    @endif
                @endforeach
            </div>

            <!-- Dynamic Payment Charge -->
            <div class="p-4 rounded-xl border border-blue-100 bg-blue-50/30">
                <div class="font-bold text-xs uppercase tracking-wider text-blue-800 mb-2 flex items-center gap-1.5">
                    <i class="fa fa-bolt"></i> Dynamic Payment
                </div>
                @foreach ($values as $index => $item)
                    @if ($item['key'] === \App\Helpers\SettingHelper::DYNAMIC_PAYMENT_FIXED_FEE)
                        <div class="mb-2">
                            <label class="text-[11px] font-medium text-gray-600 block mb-0.5">Flat Fee (₦)</label>
                            <x-text-input wire:model="values.{{$index}}.value" type="text" class="w-full text-xs" />
                        </div>
                    @elseif ($item['key'] === \App\Helpers\SettingHelper::DYNAMIC_PAYMENT_PERCENTAGE_FEE)
                        <div>
                            <label class="text-[11px] font-medium text-gray-600 block mb-0.5">Percentage (%)</label>
                            <x-text-input wire:model="values.{{$index}}.value" type="text" class="w-full text-xs" />
                        </div>
                    @endif
                @endforeach
            </div>

            <!-- Virtual Payment Charge -->
            <div class="p-4 rounded-xl border border-indigo-100 bg-indigo-50/30">
                <div class="font-bold text-xs uppercase tracking-wider text-indigo-800 mb-2 flex items-center gap-1.5">
                    <i class="fa fa-building-columns"></i> Virtual Payment
                </div>
                @foreach ($values as $index => $item)
                    @if ($item['key'] === \App\Helpers\SettingHelper::VIRTUAL_ACCOUNT_FIXED_FEE)
                        <div class="mb-2">
                            <label class="text-[11px] font-medium text-gray-600 block mb-0.5">Flat Fee (₦)</label>
                            <x-text-input wire:model="values.{{$index}}.value" type="text" class="w-full text-xs" />
                        </div>
                    @elseif ($item['key'] === \App\Helpers\SettingHelper::VIRTUAL_ACCOUNT_PERCENTAGE_FEE)
                        <div>
                            <label class="text-[11px] font-medium text-gray-600 block mb-0.5">Percentage (%)</label>
                            <x-text-input wire:model="values.{{$index}}.value" type="text" class="w-full text-xs" />
                        </div>
                    @endif
                @endforeach
            </div>

            <!-- Withdrawal Charge -->
            <div class="p-4 rounded-xl border border-amber-100 bg-amber-50/30">
                <div class="font-bold text-xs uppercase tracking-wider text-amber-800 mb-2 flex items-center gap-1.5">
                    <i class="fa fa-arrow-up-from-bracket"></i> Withdrawal
                </div>
                @foreach ($values as $index => $item)
                    @if ($item['key'] === \App\Helpers\SettingHelper::WITHDRAWAL_FIXED_FEE)
                        <div class="mb-2">
                            <label class="text-[11px] font-medium text-gray-600 block mb-0.5">Flat Fee (₦)</label>
                            <x-text-input wire:model="values.{{$index}}.value" type="text" class="w-full text-xs" />
                        </div>
                    @elseif ($item['key'] === \App\Helpers\SettingHelper::WITHDRAWAL_PERCENTAGE_FEE)
                        <div>
                            <label class="text-[11px] font-medium text-gray-600 block mb-0.5">Percentage (%)</label>
                            <x-text-input wire:model="values.{{$index}}.value" type="text" class="w-full text-xs" />
                        </div>
                    @endif
                @endforeach
            </div>
        </div>
    </div>

    <!-- System Storage Link Fix -->
    <div class="mt-6 bg-white rounded-xl p-4 shadow-sm border border-gray-100 flex items-center justify-between">
        <div>
            <div class="font-semibold text-gray-900 flex items-center gap-2">
                <i class="fa fa-wrench text-amber-600"></i> System Storage & File Links
            </div>
            <p class="text-xs text-gray-500 mt-1">If uploaded documents, face videos, or logos display as broken 404 links, click to recreate the public storage symlink.</p>
        </div>
        <livewire:admin.fix-storage-link buttonText="Fix Storage Link" />
    </div>

    <!-- Add Setting -->
    <div class="mt-6 bg-white rounded-xl p-4 shadow-sm border border-gray-100">
        <div class="font-semibold text-gray-900">Add Setting</div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-3 mt-3">
            <div>
                <x-input-label value="Key" />
                <x-text-input wire:model.defer="new_key" type="text" class="w-full mt-1" />
                <x-input-error :messages="$errors->get('new_key')" class="mt-2" />
            </div>
            <div>
                <x-input-label value="Value" />
                <x-text-input wire:model.defer="new_value" type="text" class="w-full mt-1" />
                <x-input-error :messages="$errors->get('new_value')" class="mt-2" />
            </div>
            <div class="flex items-end">
                <x-primary-button wire:click="addSetting" class="rounded-xl w-full">
                    Add
                </x-primary-button>
            </div>
        </div>
    </div>

    <!-- All System Settings Table -->
    <div class="relative overflow-x-auto shadow-md sm:rounded-lg mt-8">
        <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
            <thead class="text-xs text-black bg-gray-50 dark:bg-gray-700 dark:text-gray-400 uppercase">
                <tr>
                    <th scope="col" class="px-6 py-3">
                        Setting Key
                    </th>
                    <th scope="col" class="px-6 py-3">
                        Value
                    </th>
                    <th scope="col" class="px-6 py-3">
                        Type
                    </th>
                </tr>
            </thead>
            <tbody>
                @foreach ($settings as $setting)
                <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-sky-50 dark:hover:bg-gray-600">
                    <td class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                        {{ucfirst(str_replace("_", " ", $setting->key))}}
                    </td>
                    <td class="px-6 py-4">
                        <x-text-input wire:model="values.{{$loop->index}}.value" type="text" />
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 rounded text-xs font-semibold {{ $setting->type === 'percentage' ? 'bg-purple-100 text-purple-800' : 'bg-gray-100 text-gray-800' }}">
                            {{$setting->type}}
                        </span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
