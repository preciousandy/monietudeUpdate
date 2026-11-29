@php
    $ref = (string) ($transaction->reference ?? '');
    $msg = (string) ($transaction->message ?? '');
    $src = (string) ($transaction->source ?? '');

    if (stripos($msg, 'charge') !== false || $src === 'gateway_charge') {
        $categoryLabel = 'Gateway Charge';
    } elseif (str_starts_with($ref, 'VA_TX_') || stripos($msg, 'virtual account') !== false || stripos($msg, 'credited to your wallet from') !== false || $src === 'virtual_account') {
        $categoryLabel = 'Virtual Account';
    } elseif (stripos($msg, 'card') !== false || $src === 'card_payment') {
        $categoryLabel = 'Card Payment';
    } elseif (str_starts_with($ref, 'gtw_') || stripos($msg, 'Gateway payment') !== false || $src === 'checkout') {
        $categoryLabel = 'Checkout';
    } elseif ($src === 'bank_transfer') {
        $categoryLabel = 'Bank Transfer';
    } else {
        $categoryLabel = ucfirst(str_replace('_', ' ', $src ?: 'Transaction'));
    }
@endphp

<a class="block group" href="{{ route('transaction-receipt', $transaction->hash_id) }}">
    <div class="p-4 sm:p-5 bg-white rounded-2xl border border-slate-200/80 hover:border-emerald-300 border-l-4 {{ $transaction->status }}-border flex items-center justify-between gap-4 w-full shadow-sm hover:shadow-md transition-all duration-200">
        <div class="flex items-start gap-3.5 min-w-0">
            <div @class([
                'h-11 w-11 rounded-xl flex items-center justify-center shrink-0 text-sm',
                'bg-emerald-50 text-emerald-600' => $transaction->type == 'credit',
                'bg-rose-50 text-rose-600' => $transaction->type != 'credit',
            ])>
                <span class="fa {{ $transaction->type == 'credit' ? 'fa-arrow-down-left' : 'fa-arrow-up-right' }}"></span>
            </div>
            <div class="min-w-0">
                <p class="text-sm sm:text-base font-extrabold text-slate-900 group-hover:text-emerald-700 transition truncate">
                    {{ $transaction->message }}
                </p>
                <div class="flex items-center gap-2 mt-1 text-xs text-slate-500 flex-wrap">
                    <span class="font-bold text-slate-600 bg-slate-100 px-2 py-0.5 rounded-md">
                        {{ $categoryLabel }}
                    </span>
                    <span>•</span>
                    <span>{{ $transaction->created_at->format('d M Y, h:i A') }}</span>
                </div>
            </div>
        </div>

        <div class="text-right shrink-0">
            <p @class([
                'font-black whitespace-nowrap text-sm sm:text-lg',
                'text-emerald-600' => $transaction->type == 'credit',
                'text-slate-900' => $transaction->type != 'credit',
            ])>
                {{ $transaction->type == 'credit' ? '+' : '-' }}<x-naira-symbol class="inline-block h-3.5 w-3.5 -mt-0.5" />{{ formatNumber($transaction->amount) }}
            </p>
            <span class="{{ $transaction->status }} text-[10px] font-extrabold uppercase inline-block mt-1">
                {{ $transaction->status }}
            </span>
        </div>
    </div>
</a>
