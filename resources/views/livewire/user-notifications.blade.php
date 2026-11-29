<div x-data="{ showNotificationModal: false }">
    <x-loading-spinner wire:target="loadMore,markAllAsRead,markAsRead" />

    <div class="relative">
        <button
            type="button"
            class="w-10 h-10 rounded-xl bg-emerald-50 hover:bg-emerald-100/80 text-emerald-600 flex items-center justify-center transition cursor-pointer relative"
            @click="showNotificationModal = true"
            title="Notifications"
        >
            <span class="fa fa-bell text-lg"></span>
            @if(auth()->user()->unreadNotifications->isNotEmpty())
                <span class="flex h-2.5 w-2.5 absolute top-2 right-2">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-rose-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-rose-600"></span>
                </span>
            @endif
        </button>
    </div>

    <!-- Slide-over Notification Drawer -->
    <div
        x-show="showNotificationModal"
        x-cloak
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-[99999] flex justify-end"
    >
        <div
            class="bg-white h-full w-full max-w-md shadow-2xl flex flex-col overflow-hidden"
            @click.outside="showNotificationModal = false"
        >
            <!-- Header -->
            <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between bg-white">
                <div class="flex items-center gap-2.5">
                    <div class="h-9 w-9 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                        <span class="fa fa-bell"></span>
                    </div>
                    <div>
                        <h3 class="text-base font-extrabold text-slate-900">Notifications</h3>
                        <p class="text-xs text-slate-500">Recent account & payment alerts</p>
                    </div>
                </div>
                <button
                    type="button"
                    class="w-8 h-8 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 flex items-center justify-center transition cursor-pointer"
                    @click="showNotificationModal = false"
                >
                    <span class="fa fa-xmark"></span>
                </button>
            </div>

            <!-- Action Bar -->
            @if($notifications->isNotEmpty())
                <div class="px-5 py-2.5 bg-slate-50 border-b border-slate-100 flex justify-between items-center">
                    <span class="text-xs font-semibold text-slate-500">
                        {{ auth()->user()->unreadNotifications->count() }} unread
                    </span>
                    <button
                        type="button"
                        class="text-xs font-bold text-emerald-600 hover:text-emerald-700 flex items-center gap-1.5 cursor-pointer"
                        wire:click="markAllAsRead"
                    >
                        <span class="fa fa-check-double"></span>
                        <span>Mark all as read</span>
                    </button>
                </div>
            @endif

            <!-- Notification Items -->
            <div class="flex-1 overflow-y-auto p-4 space-y-2.5">
                @forelse ($notifications as $notification)
                    <div
                        wire:click="markAsRead('{{ $notification->id }}')"
                        @class([
                            'rounded-2xl p-3.5 cursor-pointer text-sm flex items-start gap-3 transition border',
                            'bg-emerald-50/70 border-emerald-200/80 text-slate-900 shadow-sm' => !$notification->read_at,
                            'bg-white border-slate-100 text-slate-600 hover:bg-slate-50' => $notification->read_at,
                        ])
                    >
                        <div class="h-10 w-10 rounded-xl bg-emerald-100/80 text-emerald-700 flex items-center justify-center shrink-0 mt-0.5">
                            @if (isset($notification->data['topic']))
                                <x-render-notification-icon :type="$notification->data['topic']" />
                            @else
                                <x-lucide-bell class="h-5 text-emerald-600" />
                            @endif
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center justify-between gap-2">
                                <p class="font-bold text-slate-900 text-xs uppercase tracking-wider truncate">
                                    {{ ucfirst(str_replace('_', ' ', $notification->data['topic'] ?? 'Notification')) }}
                                </p>
                                @if(!$notification->read_at)
                                    <span class="w-2 h-2 rounded-full bg-emerald-500 shrink-0"></span>
                                @endif
                            </div>
                            <p class="text-slate-700 text-sm mt-1 leading-snug">{{ $notification->data['message'] ?? '' }}</p>
                            <p class="text-[11px] text-slate-400 mt-1.5">{{ $notification->created_at?->diffForHumans() }}</p>
                        </div>
                    </div>
                @empty
                    <div class="py-16 px-4 text-center">
                        <div class="h-16 w-16 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3 text-2xl">
                            <span class="fa fa-bell-slash"></span>
                        </div>
                        <p class="font-bold text-slate-700 text-sm">You're all caught up!</p>
                        <p class="text-xs text-slate-400 mt-1">New transaction and account alerts will appear here.</p>
                    </div>
                @endforelse

                @if ($notifications->hasMorePages())
                    <div class="pt-3 pb-2 text-center">
                        <button
                            type="button"
                            wire:click="loadMore"
                            class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition"
                        >
                            Load More Notifications
                        </button>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
