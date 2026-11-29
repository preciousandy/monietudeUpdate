<div class="p-4 lg:p-8 max-w-xl mx-auto w-full" @if($transfer->status === 'pending') wire:poll.5s="checkAndRefreshStatus" @endif>
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xl overflow-hidden">
        <!-- Receipt Header Banner -->
        <div class="p-6 sm:p-8 text-white relative overflow-hidden"
             style="background: linear-gradient(135deg, #022c22 0%, #064e3b 55%, #059669 100%);">
            <div class="flex justify-between items-center">
                <div class="bg-white/95 px-3 py-1.5 rounded-xl">
                    <img src="{{ asset('logo/mtd.png') }}" alt="Logo" class="h-7 object-contain" onerror="this.onerror=null; this.src='{{ asset('logo/pzwhlogo.png') }}';">
                </div>
                <span class="text-xs font-extrabold uppercase tracking-widest text-emerald-200 bg-white/10 px-3 py-1 rounded-full border border-white/15">
                    Transfer Receipt
                </span>
            </div>

            <div class="mt-6 text-center">
                <p class="text-xs font-bold uppercase tracking-wider text-emerald-200/80">Payout Amount</p>
                <p class="text-3xl sm:text-4xl font-black text-white mt-1">
                    <x-naira-symbol class="inline-block h-6 w-6 sm:h-8 sm:w-8 -mt-1 text-emerald-300" />{{ formatNumber($transfer->amount) }}
                </p>

                <div class="mt-3">
                    <span class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full text-xs font-extrabold
                        @if($transfer->status === 'success') bg-emerald-400/20 text-emerald-200 border border-emerald-300/30
                        @elseif($transfer->status === 'failed') bg-rose-500/30 text-rose-200 border border-rose-400/30
                        @else bg-amber-400/25 text-amber-200 border border-amber-300/30 @endif
                    ">
                        <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
                        {{ strtoupper($transfer->status) }}
                    </span>
                </div>

                @if($transfer->status === 'failed' && $transfer->getFailureReason())
                    <div class="mt-3 text-xs text-rose-100 bg-rose-950/60 p-2.5 px-3.5 rounded-xl border border-rose-400/30 inline-block">
                        <span class="fa fa-circle-info mr-1"></span> Reason: {{ $transfer->getFailureReason() }}
                    </div>
                @endif

                <p class="text-xs text-emerald-200/80 mt-3">
                    {{ $transfer->created_at->format('d M Y • h:i A') }}
                </p>
            </div>
        </div>

        <!-- Receipt Breakdown -->
        <div class="p-6 sm:p-8 space-y-4 text-sm">
            <div class="flex justify-between items-center py-2 border-b border-slate-100">
                <span class="text-slate-500 font-medium">Transaction Type</span>
                <span class="font-extrabold text-emerald-700 capitalize">{{ $transfer->type }} Transfer</span>
            </div>
            <div class="flex justify-between items-center py-2 border-b border-slate-100">
                <span class="text-slate-500 font-medium">Recipient Name</span>
                <span class="font-bold text-slate-900 text-right">{{ $transfer->account_name }}</span>
            </div>
            @if($transfer->bank_name)
                <div class="flex justify-between items-center py-2 border-b border-slate-100">
                    <span class="text-slate-500 font-medium">Destination Bank</span>
                    <span class="font-bold text-slate-900 text-right">{{ $transfer->bank_name }}</span>
                </div>
            @endif
            <div class="flex justify-between items-center py-2 border-b border-slate-100">
                <span class="text-slate-500 font-medium">Account Number</span>
                <span class="font-extrabold font-mono text-slate-900">{{ $transfer->account_number }}</span>
            </div>
            <div class="flex justify-between items-center py-2 border-b border-slate-100">
                <span class="text-slate-500 font-medium">Transfer Fee</span>
                <span class="font-bold text-slate-900"><x-naira-symbol class="inline-block h-3.5 w-3.5 -mt-0.5" />{{ formatNumber($transfer->fee) }}</span>
            </div>
            <div class="flex justify-between items-center py-2 border-b border-slate-100">
                <span class="text-slate-500 font-medium">Remarks</span>
                <span class="font-semibold text-slate-700 text-right">{{ $transfer->description ?: '—' }}</span>
            </div>
            <div class="flex justify-between items-center py-2">
                <span class="text-slate-500 font-medium">Reference</span>
                <span class="font-mono font-bold text-xs text-slate-800 bg-slate-100 px-2.5 py-1 rounded-lg">{{ $transfer->reference }}</span>
            </div>
        </div>
    </div>

    <!-- Receipt Actions -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mt-6 print:hidden">
        <x-primary-button @click="print()" class="justify-center !rounded-2xl !py-3.5 font-extrabold text-sm">
            <span class="fa fa-print mr-2"></span> Print Receipt
        </x-primary-button>

        <a href="{{ route('live-chat-welcome') }}" class="inline-flex items-center justify-center gap-2 py-3.5 px-5 rounded-2xl bg-rose-50 hover:bg-rose-100 text-rose-700 font-extrabold text-sm transition">
            <i class="fa-solid fa-circle-exclamation"></i>
            <span>Report Issue</span>
        </a>
    </div>

    <x-slot:headerTitle>
        Transfer Receipt
    </x-slot:headerTitle>
</div>
