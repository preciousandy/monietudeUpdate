<div class="p-4 lg:p-8 max-w-7xl mx-auto space-y-6" x-data="{ showToken: false, copyText: '' }">
    <x-loading-spinner wire:target="createKey,revokeKey" />

    <!-- Page Header Banner -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="flex items-center gap-3.5">
            <div class="h-11 w-11 rounded-2xl bg-emerald-50 text-emerald-600 border border-emerald-200/60 flex items-center justify-center text-lg shrink-0">
                <span class="fa fa-key"></span>
            </div>
            <div>
                <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900">API Keys & Credentials</h1>
                <p class="text-xs sm:text-sm text-slate-500">Generate and manage secret bearer tokens to authenticate your server-to-server API requests</p>
            </div>
        </div>

        <a href="{{ route('gateway.docs') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200/80 text-slate-700 text-xs font-extrabold transition shrink-0">
            <span class="fa fa-book-open text-emerald-600"></span>
            <span>Read API Documentation</span>
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Create API Key Card -->
        <div class="lg:col-span-4">
            <div class="bg-white border border-slate-200/80 rounded-3xl p-6 shadow-sm space-y-5">
                <div class="flex items-center gap-3">
                    <div class="h-10 w-10 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center">
                        <span class="fa fa-plus"></span>
                    </div>
                    <div>
                        <h3 class="font-extrabold text-slate-900 text-base">Create New API Key</h3>
                        <p class="text-xs text-slate-500">Issue a new secret token</p>
                    </div>
                </div>

                <div class="space-y-4">
                    <div>
                        <x-input-label value="Key Label / Environment" class="text-xs font-bold text-slate-600 uppercase tracking-wider" />
                        <x-text-input wire:model.defer="name" placeholder="e.g., Production Backend" class="w-full mt-1.5 !rounded-xl !border-slate-200" />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <x-primary-button wire:click="createKey" class="w-full justify-center !rounded-2xl !py-3.5 font-extrabold text-sm shadow-md">
                        <span class="fa fa-key mr-2"></span>
                        Generate Secret Key
                    </x-primary-button>
                </div>

                <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200/70 text-xs text-slate-500 space-y-1">
                    <div class="font-bold text-slate-700 flex items-center gap-1.5">
                        <span class="fa fa-shield-halved text-emerald-600"></span>
                        <span>Security Best Practice</span>
                    </div>
                    <p>Never expose your API key in client-side code or public repositories. Rotate keys immediately if compromised.</p>
                </div>

                @if($createdToken)
                    <div class="bg-emerald-50 border-2 border-emerald-300 rounded-2xl p-5 shadow-sm" x-data="{ copied: false }">
                        <div class="flex items-center gap-2 mb-2">
                            <span class="fa fa-circle-check text-emerald-600 text-base"></span>
                            <h4 class="font-extrabold text-emerald-950 text-sm">API Key Generated!</h4>
                        </div>
                        <p class="text-xs text-emerald-800 mb-3">
                            Copy and store this key safely now. For your security, it will not be shown again.
                        </p>

                        <div class="relative">
                            <div class="font-mono text-xs bg-white border border-emerald-200 rounded-xl p-3.5 pr-12 break-all select-all text-slate-900 font-bold">
                                {{ $createdToken }}
                            </div>
                            <button
                                type="button"
                                @click="navigator.clipboard.writeText('{{ $createdToken }}'); copied = true; setTimeout(() => copied = false, 2000)"
                                class="absolute top-2.5 right-2.5 p-2 bg-emerald-600 hover:bg-emerald-700 rounded-lg text-white transition duration-200 cursor-pointer"
                                title="Copy API Key"
                            >
                                <span class="fa text-xs" :class="copied ? 'fa-check' : 'fa-copy'"></span>
                            </button>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <!-- API Keys List -->
        <div class="lg:col-span-8">
            <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
                <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between">
                    <h3 class="font-extrabold text-slate-900 text-base flex items-center gap-2">
                        <span>Issued API Keys</span>
                    </h3>
                    <span class="text-xs font-extrabold text-slate-600 bg-slate-100 px-3 py-1 rounded-full">
                        {{ count($keys) }} Key(s)
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="text-[11px] uppercase bg-slate-50/80 text-slate-400 font-extrabold tracking-wider border-b border-slate-100">
                            <tr>
                                <th class="px-6 py-4">Name</th>
                                <th class="px-5 py-4">Token Prefix</th>
                                <th class="px-5 py-4">Created</th>
                                <th class="px-5 py-4">Last Used</th>
                                <th class="px-5 py-4">Status</th>
                                <th class="px-6 py-4 text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($keys as $key)
                                <tr class="hover:bg-slate-50/80 transition duration-150">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-700 border border-emerald-200/60 flex items-center justify-center font-extrabold text-xs">
                                                {{ strtoupper(substr($key->name ?? 'K', 0, 1)) }}
                                            </div>
                                            <span class="font-bold text-slate-900">{{ $key->name ?? 'Untitled Key' }}</span>
                                        </div>
                                    </td>
                                    <td class="px-5 py-4">
                                        <code class="font-mono text-xs font-bold bg-slate-100 text-slate-700 px-2.5 py-1 rounded-lg border border-slate-200/60">
                                            {{ $key->token_prefix }}••••••••
                                        </code>
                                    </td>
                                    <td class="px-5 py-4 text-xs text-slate-500 whitespace-nowrap">
                                        {{ $key->created_at->format('d M Y') }}
                                    </td>
                                    <td class="px-5 py-4 text-xs text-slate-500 whitespace-nowrap">
                                        {{ $key->last_used_at ? $key->last_used_at->format('d M Y, H:i') : 'Never used' }}
                                    </td>
                                    <td class="px-5 py-4">
                                        @if($key->revoked_at)
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-extrabold bg-rose-50 text-rose-700 border border-rose-200">
                                                <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
                                                Revoked
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-extrabold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
                                                Active
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        @if(!$key->revoked_at)
                                            <button
                                                type="button"
                                                wire:click="revokeKey({{ $key->id }})"
                                                wire:confirm="Are you sure you want to revoke this API key? Any integration using it will stop working immediately."
                                                class="inline-flex items-center gap-1.5 text-xs font-extrabold text-rose-600 hover:text-rose-700 bg-rose-50 hover:bg-rose-100 px-3 py-1.5 rounded-xl transition duration-150 cursor-pointer"
                                            >
                                                <span class="fa fa-ban"></span>
                                                <span>Revoke</span>
                                            </button>
                                        @else
                                            <span class="text-xs text-slate-400 font-semibold">—</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-16 text-center">
                                        <div class="flex flex-col items-center justify-center">
                                            <div class="w-14 h-14 bg-slate-100 rounded-2xl flex items-center justify-center mb-3 text-slate-400 text-xl">
                                                <span class="fa fa-key"></span>
                                            </div>
                                            <p class="text-slate-700 font-bold text-sm">No API keys generated yet</p>
                                            <p class="text-xs text-slate-400 mt-1">Create your first API key on the left to start integrating.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <x-slot:headerTitle>
        API Keys
    </x-slot:headerTitle>
</div>
