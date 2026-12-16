<div class=" ">
    <div class=" flex justify-between items-center mb-6">
        <h2 class=" text-2xl font-bold">
            API Keys Management
        </h2>
    </div>

    <div class="relative overflow-x-auto shadow-md sm:rounded-lg mt-8">
        <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
            <thead class="text-xs text-black bg-gray-50 dark:bg-gray-700 dark:text-gray-400 uppercase">
                <tr>
                    <th scope="col" class="px-6 py-3">
                        API Service
                    </th>
                    <th scope="col" class="px-6 py-3">
                        Key Value
                    </th>
                    <th scope="col" class="px-6 py-3">
                        Description
                    </th>
                    <th scope="col" class="px-6 py-3">
                        Action
                    </th>
                </tr>
            </thead>
            <tbody>
                @foreach ($apiKeys as $index => $apiKey)
                <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-sky-50 dark:hover:bg-gray-600">
                    <td class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                        {{ $apiKey['display_name'] }}
                    </td>
                    <td class="px-6 py-4 w-1/3">
                        <x-text-input wire:model="values.{{ $index }}.value" type="password" class="w-full" placeholder="Enter API key..." />
                        <x-input-error :messages="$errors->get('values.' . $index . '.value')" class="mt-1" />
                    </td>
                    <td class="px-6 py-4 w-1/4">
                        <x-text-input wire:model="values.{{ $index }}.description" type="text" class="w-full" placeholder="Enter description..." />
                    </td>
                    <td class="px-6 py-4">
                        <x-primary-button wire:click="updateApiKey({{ $index }})" class="rounded-xl text-xs" wire:loading.attr="disabled" wire:target="updateApiKey({{ $index }})">
                            <span wire:loading.remove wire:target="updateApiKey({{ $index }})">
                                <span class="fa fa-save mr-1"></span> Update
                            </span>
                            <span wire:loading wire:target="updateApiKey({{ $index }})">
                                <span class="fa fa-spinner fa-spin mr-1"></span> Updating...
                            </span>
                        </x-primary-button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-6 p-4 bg-yellow-50 border-l-4 border-yellow-400 rounded">
        <div class="flex">
            <div class="flex-shrink-0">
                <span class="fa fa-exclamation-triangle text-yellow-400"></span>
            </div>
            <div class="ml-3">
                <p class="text-sm text-yellow-700">
                    <strong>Security Notice:</strong> API keys are sensitive information. Make sure to use secure keys and never share them publicly. Keys are masked for security.
                </p>
            </div>
        </div>
    </div>

    {{-- MERCHANT API KEYS SECTION --}}
    <div class="mt-10 bg-white rounded-2xl border border-slate-200 shadow-sm p-5 sm:p-6 space-y-4">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3 border-b border-slate-100 pb-4">
            <div>
                <h3 class="text-lg font-black text-slate-900 flex items-center gap-2">
                    <i class="fa fa-code text-emerald-600"></i>
                    <span>Merchant API Keys ({{ isset($merchantKeys) ? $merchantKeys->count() : 0 }})</span>
                </h3>
                <p class="text-xs text-slate-500 mt-0.5">View all merchants' API keys and disable, re-enable, or delete keys instantly.</p>
            </div>

            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2">
                <select wire:model.live="merchantStatusFilter" class="text-xs rounded-xl border border-slate-200 px-3 py-2 bg-slate-50 font-bold text-slate-700 focus:bg-white focus:ring-2 focus:ring-emerald-500">
                    <option value="all">All Statuses</option>
                    <option value="active">Active Only</option>
                    <option value="disabled">Disabled Only</option>
                </select>
                <input
                    type="text"
                    wire:model.live.debounce.300ms="merchantSearch"
                    placeholder="Search merchant, email, prefix..."
                    class="w-full sm:w-64 text-xs rounded-xl border border-slate-200 px-3 py-2 bg-slate-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500"
                />
            </div>
        </div>

        <div class="overflow-x-auto rounded-xl border border-slate-200">
            <table class="min-w-[960px] w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50 text-slate-600 font-bold uppercase tracking-wider text-[11px] border-b border-slate-200">
                        <th class="py-3 px-4">Merchant</th>
                        <th class="py-3 px-4">Key Label</th>
                        <th class="py-3 px-4">API Key</th>
                        <th class="py-3 px-4">Webhook URL</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4">Last Used / Created</th>
                        <th class="py-3 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($merchantKeys as $mKey)
                        @php
                            $isDisabled = !is_null($mKey->revoked_at);
                            $plainToken = $mKey->plain_token;
                            $webhookUrl = $mKey->user?->merchant_webhook_url;
                        @endphp
                        <tr class="{{ $isDisabled ? 'bg-rose-50/30' : 'hover:bg-slate-50' }} transition" x-data="{ revealKey: false, copiedKey: false, copiedWh: false }">
                            <td class="py-3 px-4">
                                @if($mKey->user)
                                    <a href="{{ route('admin.users.show', $mKey->user->hash_id ?? $mKey->user->id) }}" class="font-bold text-slate-900 hover:text-emerald-700 hover:underline">
                                        {{ $mKey->user->name }}
                                    </a>
                                    <div class="text-[11px] font-mono text-slate-500">{{ $mKey->user->email }}</div>
                                @else
                                    <span class="text-slate-400">User #{{ $mKey->user_id }}</span>
                                @endif
                            </td>
                            <td class="py-3 px-4 font-bold text-slate-800">
                                {{ $mKey->name ?: 'Default API Key' }}
                            </td>
                            <td class="py-3 px-4 font-mono">
                                <div class="flex items-center gap-1.5 flex-wrap">
                                    <span class="px-2 py-1 rounded-lg text-[11px] font-bold break-all" style="background-color: #0f172a; color: #34d399;">
                                        @if($plainToken)
                                            <span x-show="!revealKey">{{ $mKey->token_prefix }}••••••••</span>
                                            <span x-show="revealKey" x-cloak>{{ $plainToken }}</span>
                                        @else
                                            {{ $mKey->token_prefix }}••••••••
                                        @endif
                                    </span>
                                    @if($plainToken)
                                        <button type="button" @click="revealKey = !revealKey" class="px-2 py-1 rounded bg-slate-100 hover:bg-slate-200 text-slate-700 text-[10px] font-sans font-bold cursor-pointer" title="Reveal/Hide">
                                            <i class="fa" :class="revealKey ? 'fa-eye-slash' : 'fa-eye'"></i>
                                        </button>
                                        <button type="button" @click="navigator.clipboard.writeText('{{ $plainToken }}'); copiedKey = true; setTimeout(() => copiedKey = false, 2000)" class="px-2 py-1 rounded bg-emerald-50 border border-emerald-200 text-emerald-700 text-[10px] font-sans font-extrabold cursor-pointer">
                                            <i class="fa" :class="copiedKey ? 'fa-check' : 'fa-copy'"></i>
                                            <span x-text="copiedKey ? 'Copied!' : 'Copy'"></span>
                                        </button>
                                    @else
                                        <button type="button" @click="navigator.clipboard.writeText('{{ $mKey->token_prefix }}'); copiedKey = true; setTimeout(() => copiedKey = false, 2000)" class="px-2 py-1 rounded bg-slate-100 text-slate-600 text-[10px] font-sans font-bold cursor-pointer" title="Legacy key only stored hash">
                                            <i class="fa" :class="copiedKey ? 'fa-check text-emerald-600' : 'fa-copy'"></i>
                                            <span x-text="copiedKey ? 'Copied' : 'Prefix'"></span>
                                        </button>
                                    @endif
                                </div>
                            </td>
                            <td class="py-3 px-4">
                                @if(!empty($webhookUrl))
                                    <div class="flex items-center gap-1.5 max-w-[240px]">
                                        <span class="font-mono text-[11px] text-slate-700 truncate" title="{{ $webhookUrl }}">{{ $webhookUrl }}</span>
                                        <button type="button" @click="navigator.clipboard.writeText('{{ $webhookUrl }}'); copiedWh = true; setTimeout(() => copiedWh = false, 2000)" class="px-1.5 py-0.5 rounded bg-slate-100 hover:bg-slate-200 text-slate-600 text-[10px] shrink-0 cursor-pointer" title="Copy Webhook URL">
                                            <i class="fa" :class="copiedWh ? 'fa-check text-emerald-600' : 'fa-copy'"></i>
                                        </button>
                                    </div>
                                @else
                                    <span class="text-slate-400 text-[11px] italic">Not set</span>
                                @endif
                            </td>
                            <td class="py-3 px-4">
                                @if($isDisabled)
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase bg-rose-100 text-rose-700 border border-rose-200">
                                        <i class="fa fa-ban text-[9px]"></i> Disabled
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase bg-emerald-100 text-emerald-700 border border-emerald-200">
                                        <i class="fa fa-check-circle text-[9px]"></i> Active
                                    </span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-[11px] text-slate-500">
                                <div>Last used: <strong class="text-slate-700">{{ $mKey->last_used_at ? $mKey->last_used_at->diffForHumans() : 'Never' }}</strong></div>
                                <div class="text-[10px] text-slate-400">Created: {{ $mKey->created_at ? $mKey->created_at->format('M d, Y H:i') : 'N/A' }}</div>
                            </td>
                            <td class="py-3 px-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center justify-end gap-1.5">
                                    @if($isDisabled)
                                        <button
                                            type="button"
                                            wire:click="enableMerchantKey({{ $mKey->id }})"
                                            class="px-2.5 py-1.5 rounded-lg text-[11px] font-extrabold text-white cursor-pointer"
                                            style="background-color: #059669; color: #ffffff;"
                                        >
                                            <i class="fa fa-check mr-1"></i> Enable
                                        </button>
                                    @else
                                        <button
                                            type="button"
                                            wire:click="disableMerchantKey({{ $mKey->id }})"
                                            wire:confirm="Disable API key {{ $mKey->token_prefix }}...?"
                                            class="px-2.5 py-1.5 rounded-lg text-[11px] font-extrabold text-white cursor-pointer"
                                            style="background-color: #d97706; color: #ffffff;"
                                        >
                                            <i class="fa fa-ban mr-1"></i> Disable
                                        </button>
                                    @endif

                                    <button
                                        type="button"
                                        wire:click="deleteMerchantKey({{ $mKey->id }})"
                                        wire:confirm="Permanently delete API key {{ $mKey->token_prefix }}...?"
                                        class="px-2.5 py-1.5 rounded-lg text-[11px] font-extrabold text-white cursor-pointer"
                                        style="background-color: #e11d48; color: #ffffff;"
                                    >
                                        <i class="fa fa-trash mr-1"></i> Delete
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-slate-400 text-xs">
                                No merchant API keys found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>