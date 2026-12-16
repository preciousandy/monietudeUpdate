<div class="p-4 lg:p-8 max-w-7xl mx-auto space-y-6">
    <x-loading-spinner wire:target="repush,saveWebhookUrl" />

    <!-- Top Webhook Endpoint Configuration Card -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-5 sm:p-7">
        <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
            <div class="flex items-start gap-3.5 max-w-lg">
                <div class="h-11 w-11 rounded-2xl bg-emerald-50 text-emerald-600 border border-emerald-200/60 flex items-center justify-center text-lg shrink-0 mt-0.5">
                    <span class="fa fa-plug"></span>
                </div>
                <div>
                    <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900">Webhook Events</h1>
                    <p class="text-xs sm:text-sm text-slate-500 mt-1">
                        Configure your default webhook listener URL, inspect real-time HTTP delivery logs, and repush events with one click.
                    </p>
                </div>
            </div>

            <form wire:submit.prevent="saveWebhookUrl" class="w-full lg:max-w-xl bg-slate-50/80 border border-slate-200/70 rounded-2xl p-4 space-y-2.5">
                <label for="merchant_webhook_url" class="block text-xs font-extrabold text-slate-600 uppercase tracking-wider">
                    Default Webhook Endpoint URL
                </label>
                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5">
                    <div class="relative flex-1 min-w-0">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400 pointer-events-none">
                            <span class="fa fa-link text-xs"></span>
                        </span>
                        <input
                            id="merchant_webhook_url"
                            wire:model.defer="merchant_webhook_url"
                            type="url"
                            placeholder="https://yourapp.com/webhooks/payments"
                            class="block w-full pl-9 pr-3.5 py-2.5 rounded-xl border border-slate-300 bg-white font-mono text-xs sm:text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition"
                        />
                    </div>
                    <button
                        type="submit"
                        wire:loading.attr="disabled"
                        class="w-full sm:w-auto shrink-0 inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl font-extrabold text-xs sm:text-sm text-white shadow-sm hover:opacity-95 transition cursor-pointer"
                        style="background-color: #059669; color: #ffffff;"
                    >
                        <span class="fa fa-floppy-disk"></span>
                        <span>Save Endpoint</span>
                    </button>
                </div>
                <x-input-error :messages="$errors->get('merchant_webhook_url')" class="mt-1" />
                <p class="text-[11px] text-slate-500">
                    Receives <code class="font-mono text-slate-700 bg-white px-1.5 py-0.5 rounded border border-slate-200">payment.success</code> and <code class="font-mono text-slate-700 bg-white px-1.5 py-0.5 rounded border border-slate-200">virtual_account.funding.success</code> events.
                </p>
            </form>
        </div>
    </div>

    <!-- Filters Bar -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-5">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <x-input-label value="Delivery Status" class="text-xs font-bold text-slate-600 uppercase tracking-wider" />
                <select wire:model.live="status" class="w-full mt-1.5 rounded-xl border-slate-200 bg-slate-50/70 text-sm font-medium text-slate-800 focus:bg-white focus:border-emerald-500 focus:ring-emerald-500">
                    <option value="">All Delivery Statuses</option>
                    <option value="delivered">Delivered (2xx)</option>
                    <option value="failed">Failed / Pending</option>
                </select>
            </div>

            <div>
                <x-input-label value="Event Type" class="text-xs font-bold text-slate-600 uppercase tracking-wider" />
                <select wire:model.live="event" class="w-full mt-1.5 rounded-xl border-slate-200 bg-slate-50/70 text-sm font-medium text-slate-800 focus:bg-white focus:border-emerald-500 focus:ring-emerald-500">
                    <option value="">All Webhook Events</option>
                    <option value="payment.success">Payment Success (payment.success)</option>
                    <option value="virtual_account.funding.success">Virtual Account Funding (virtual_account.funding.success)</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Webhook Deliveries Table -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-slate-600">
                <thead class="text-[11px] font-extrabold uppercase tracking-wider bg-slate-50/80 text-slate-400 border-b border-slate-100">
                    <tr>
                        <th class="px-6 py-4">Event</th>
                        <th class="px-5 py-4">Reference</th>
                        <th class="px-5 py-4">Destination URL</th>
                        <th class="px-4 py-4 text-center">Attempts</th>
                        <th class="px-4 py-4">HTTP Code</th>
                        <th class="px-4 py-4">Delivered</th>
                        <th class="px-5 py-4">Last Attempt</th>
                        <th class="px-6 py-4 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($deliveries as $d)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="px-6 py-4">
                                <div class="font-bold text-slate-900 font-mono text-xs">{{ $d->event ?? '-' }}</div>
                                <div class="text-[11px] text-slate-400 mt-0.5 capitalize">{{ str_replace('_', ' ', $d->payload['type'] ?? 'event') }}</div>
                            </td>
                            <td class="px-5 py-4 font-bold text-slate-900 font-mono text-xs whitespace-nowrap">
                                {{ $d->reference ?? $d->transaction?->reference ?? '-' }}
                            </td>
                            <td class="px-5 py-4">
                                <div class="max-w-xs truncate font-mono text-xs text-slate-700" title="{{ $d->url }}">{{ $d->url }}</div>
                                @if($d->error_message)
                                    <div class="text-[11px] text-rose-600 font-medium mt-1 max-w-xs truncate" title="{{ $d->error_message }}">
                                        {{ $d->error_message }}
                                    </div>
                                @endif
                            </td>
                            <td class="px-4 py-4 text-center font-bold text-slate-800">{{ $d->attempts }}</td>
                            <td class="px-4 py-4">
                                @if($d->response_status)
                                    <span class="px-2.5 py-1 rounded-lg text-xs font-extrabold font-mono {{ ($d->response_status >= 200 && $d->response_status < 300) ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-rose-50 text-rose-700 border border-rose-200' }}">
                                        {{ $d->response_status }}
                                    </span>
                                @else
                                    <span class="px-2.5 py-1 rounded-lg text-xs font-bold bg-slate-100 text-slate-500">—</span>
                                @endif
                            </td>
                            <td class="px-4 py-4">
                                @if($d->delivered_at)
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-extrabold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
                                        YES
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-extrabold bg-rose-50 text-rose-700 border border-rose-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
                                        NO
                                    </span>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-xs text-slate-500 whitespace-nowrap">
                                {{ $d->last_attempt_at ? $d->last_attempt_at->format('d M Y, H:i') : '—' }}
                            </td>
                            <td class="px-6 py-4 text-right">
                                <button
                                    type="button"
                                    wire:click="repush({{ $d->id }})"
                                    class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl bg-emerald-50 hover:bg-emerald-600 text-emerald-700 hover:text-white text-xs font-extrabold border border-emerald-200 transition cursor-pointer"
                                >
                                    <span class="fa fa-rotate-right"></span>
                                    <span>Repush</span>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-16 text-center">
                                <div class="h-14 w-14 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3 text-xl">
                                    <span class="fa fa-plug-circle-Bolt"></span>
                                </div>
                                <p class="font-bold text-slate-700 text-sm">No webhook deliveries recorded yet</p>
                                <p class="text-xs text-slate-400 mt-1">Once your endpoint receives payment notifications, delivery logs will appear here.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($deliveries->hasPages())
            <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/50">
                {{ $deliveries->links() }}
            </div>
        @endif
    </div>

    <x-slot:headerTitle>
        Webhook Events
    </x-slot:headerTitle>
</div>
