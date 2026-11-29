@props([
    'title',
    'value',
    'if_currency' => false,
    'icon' => null,
    'color' => 'emerald'
])

@php
    $colorMap = [
        'emerald' => ['bg' => 'bg-emerald-50 text-emerald-600 border-emerald-100', 'accent' => 'text-emerald-600'],
        'green' => ['bg' => 'bg-emerald-50 text-emerald-600 border-emerald-100', 'accent' => 'text-emerald-600'],
        'blue' => ['bg' => 'bg-blue-50 text-blue-600 border-blue-100', 'accent' => 'text-blue-600'],
        'indigo' => ['bg' => 'bg-indigo-50 text-indigo-600 border-indigo-100', 'accent' => 'text-indigo-600'],
        'purple' => ['bg' => 'bg-purple-50 text-purple-600 border-purple-100', 'accent' => 'text-purple-600'],
        'teal' => ['bg' => 'bg-teal-50 text-teal-600 border-teal-100', 'accent' => 'text-teal-600'],
        'yellow' => ['bg' => 'bg-amber-50 text-amber-600 border-amber-100', 'accent' => 'text-amber-600'],
        'amber' => ['bg' => 'bg-amber-50 text-amber-600 border-amber-100', 'accent' => 'text-amber-600'],
        'red' => ['bg' => 'bg-rose-50 text-rose-600 border-rose-100', 'accent' => 'text-rose-600'],
        'rose' => ['bg' => 'bg-rose-50 text-rose-600 border-rose-100', 'accent' => 'text-rose-600'],
        'gray' => ['bg' => 'bg-slate-100 text-slate-600 border-slate-200', 'accent' => 'text-slate-700'],
    ];
    $theme = $colorMap[$color] ?? $colorMap['emerald'];
    $formattedValue = is_numeric($value) ? number_format((float)$value, floor((float)$value) == (float)$value ? 0 : 2) : $value;
@endphp

<div class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200/80 shadow-sm hover:shadow-md transition-all duration-200 flex flex-col justify-between group overflow-hidden w-full min-w-0">
    <div class="flex items-start justify-between gap-2 sm:gap-3 mb-2 sm:mb-3 min-w-0">
        <span class="text-[11px] sm:text-xs font-semibold uppercase tracking-wider text-slate-500 truncate" title="{{ $title }}">
            {{ $title }}
        </span>
        @if($icon)
            <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-xl flex items-center justify-center border shrink-0 transition-transform group-hover:scale-105 {{ $theme['bg'] }}">
                <i class="fa {{ $icon }} text-sm sm:text-base"></i>
            </div>
        @endif
    </div>

    <div class="flex items-baseline flex-wrap gap-1 min-w-0 max-w-full">
        @if($if_currency)
            <span class="text-base sm:text-lg font-bold text-slate-700 select-none shrink-0">₦</span>
        @endif
        <h3 class="text-lg sm:text-xl lg:text-2xl font-black text-slate-900 tracking-tight truncate min-w-0 max-w-full" title="{{ $formattedValue }}">
            {{ $formattedValue }}
        </h3>
    </div>
</div>