@php
    $vaBannerEnabled = (string) \App\Helpers\SettingHelper::get(\App\Helpers\SettingHelper::VA_ANNOUNCEMENT_ENABLED, '0') === '1';
    $vaBannerTitle = trim((string) \App\Helpers\SettingHelper::get(\App\Helpers\SettingHelper::VA_ANNOUNCEMENT_TITLE, 'New Update: Virtual Account API'));
    $vaBannerMessage = trim((string) \App\Helpers\SettingHelper::get(\App\Helpers\SettingHelper::VA_ANNOUNCEMENT_MESSAGE, ''));
@endphp

@if($vaBannerEnabled && $vaBannerMessage !== '')
    <div x-data="{ dismissed: false }" x-show="!dismissed" x-transition
         class="relative overflow-hidden rounded-3xl border border-indigo-200/90 bg-gradient-to-r from-indigo-50 via-blue-50/80 to-emerald-50/70 p-4 sm:p-5 shadow-sm">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-start gap-3.5 min-w-0">
                <div class="h-11 w-11 rounded-2xl bg-indigo-600 text-white flex items-center justify-center shrink-0 text-base shadow-sm" style="background-color: #4f46e5; color: #ffffff;">
                    <span class="fa fa-bullhorn"></span>
                </div>
                <div class="min-w-0">
                    <div class="flex items-center gap-2 flex-wrap">
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold uppercase tracking-wider bg-indigo-600 text-white" style="background-color: #4f46e5; color: #ffffff;">
                            New Update
                        </span>
                        <h3 class="text-sm sm:text-base font-extrabold text-slate-900">
                            {{ $vaBannerTitle ?: 'Virtual Account Update' }}
                        </h3>
                    </div>
                    <p class="mt-1 text-xs sm:text-sm text-slate-700 leading-relaxed whitespace-pre-line">{{ $vaBannerMessage }}</p>
                </div>
            </div>

            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ route('gateway.docs') }}"
                   class="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl font-extrabold text-xs text-white shadow-sm hover:opacity-95 transition whitespace-nowrap"
                   style="background-color: #059669; color: #ffffff;">
                    <span class="fa fa-book-open"></span>
                    <span>View API Docs</span>
                    <span class="fa fa-arrow-right text-[10px]"></span>
                </a>
                <button type="button" @click="dismissed = true"
                        class="h-9 w-9 rounded-xl bg-white/80 hover:bg-white border border-slate-200 text-slate-400 hover:text-slate-700 flex items-center justify-center transition cursor-pointer"
                        title="Dismiss">
                    <span class="fa fa-times text-xs"></span>
                </button>
            </div>
        </div>
    </div>
@endif

