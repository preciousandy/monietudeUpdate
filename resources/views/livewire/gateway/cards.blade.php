<div class="p-4 lg:p-6 max-w-6xl mx-auto space-y-8">
    <!-- Header Banner -->
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 lg:p-8 flex flex-col md:flex-row items-center justify-between gap-6 relative overflow-hidden">
        <div class="space-y-3 z-10 max-w-xl">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-ping"></span>
                COMING SOON
            </span>
            <h1 class="text-3xl lg:text-4xl font-extrabold text-gray-900 tracking-tight">
                Virtual & Physical Cards for Your Business
            </h1>
            <p class="text-base text-gray-600 leading-relaxed">
                Issue instant USD & NGN corporate virtual cards for global advertising, software subscriptions, and international vendor payments with granular spend limits.
            </p>

            @if($notified)
                <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-900 rounded-xl text-sm font-semibold flex items-center gap-2 shadow-sm">
                    <span class="fa fa-circle-check text-emerald-600 text-lg"></span>
                    <span>You're on the early access list! We'll email you the instant Cards are live.</span>
                </div>
            @else
                <form wire:submit.prevent="notifyMe" class="flex flex-col sm:flex-row items-center gap-3 pt-2">
                    <input type="email" wire:model="email" required placeholder="Enter your business email" class="w-full sm:w-80 h-12 px-4 rounded-xl border border-gray-300 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 text-sm font-medium text-gray-900 shadow-sm" />
                    <button type="submit" class="w-full sm:w-auto h-12 px-6 rounded-xl bg-[#059669] hover:bg-[#047857] text-white font-bold text-sm shadow-md transition-all flex items-center justify-center gap-2 cursor-pointer shrink-0">
                        <span class="fa fa-bell"></span> Notify Me at Launch
                    </button>
                </form>
            @endif
        </div>

        <!-- 3D Card Graphic Visual -->
        <div class="relative w-full max-w-sm shrink-0 flex justify-center py-4">
            <!-- Back Secondary Card Mockup -->
            <div class="w-72 h-44 rounded-2xl bg-gradient-to-tr from-slate-900 via-slate-800 to-slate-900 p-5 text-white shadow-xl transform rotate-6 border border-slate-700/60 absolute top-2 right-4 opacity-75">
                <div class="flex justify-between items-start">
                    <span class="text-xs font-mono tracking-widest text-slate-400">PHYSICAL CARD</span>
                    <span class="font-bold text-sm text-slate-300">VISA</span>
                </div>
                <div class="mt-8 font-mono text-sm tracking-widest text-slate-400">•••• •••• •••• 9812</div>
            </div>

            <!-- Front Primary Card Mockup -->
            <div class="w-80 h-48 rounded-2xl bg-gradient-to-tr from-[#022c22] via-[#042f2e] to-[#065f46] p-6 text-white shadow-2xl border border-emerald-500/30 transform -rotate-3 hover:rotate-0 transition duration-300 relative z-10">
                <div class="flex justify-between items-start">
                    <div class="flex items-center gap-2">
                        <span class="text-base font-extrabold tracking-wider text-emerald-400">MONIETUDE</span>
                        <span class="text-[10px] px-2 py-0.5 rounded bg-emerald-500/20 text-emerald-300 font-bold border border-emerald-400/30">BUSINESS</span>
                    </div>
                    <span class="fa fa-wifi text-emerald-300 text-lg opacity-80"></span>
                </div>

                <div class="mt-4 flex items-center gap-3">
                    <div class="w-10 h-7 rounded bg-gradient-to-r from-amber-300 to-amber-500 border border-amber-200/50 shadow-inner flex items-center justify-center">
                        <div class="w-6 h-4 border border-amber-600/40 rounded-sm"></div>
                    </div>
                </div>

                <div class="mt-4 font-mono text-lg tracking-widest text-emerald-100 font-bold drop-shadow-sm">
                    4532 •••• •••• 8019
                </div>

                <div class="mt-3 flex justify-between items-end">
                    <div>
                        <div class="text-[9px] uppercase tracking-wider text-emerald-300/80">Card Holder</div>
                        <div class="text-xs font-semibold tracking-wide text-white uppercase">{{ auth()->user()->name ?? 'BUSINESS CUSTOMER' }}</div>
                    </div>
                    <div class="text-right">
                        <div class="text-[9px] uppercase tracking-wider text-emerald-300/80">VALID THRU</div>
                        <div class="text-xs font-mono font-bold text-white">12/28</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Feature Grid Teaser -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white border border-gray-200 rounded-2xl p-6 shadow-sm hover:border-emerald-300 hover:shadow-md transition">
            <div class="w-12 h-12 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center text-xl mb-4">
                <span class="fa fa-globe"></span>
            </div>
            <h3 class="text-lg font-bold text-gray-900 mb-2">Multi-Currency Cards</h3>
            <p class="text-sm text-gray-600 leading-relaxed">
                Issue instant USD & NGN virtual cards to pay for Facebook Ads, Google Ads, AWS, OpenAI, and international software seamlessly.
            </p>
        </div>

        <div class="bg-white border border-gray-200 rounded-2xl p-6 shadow-sm hover:border-emerald-300 hover:shadow-md transition">
            <div class="w-12 h-12 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center text-xl mb-4">
                <span class="fa fa-sliders"></span>
            </div>
            <h3 class="text-lg font-bold text-gray-900 mb-2">Granular Spend Controls</h3>
            <p class="text-sm text-gray-600 leading-relaxed">
                Set daily or monthly spend caps per card, freeze or unfreeze cards with a single click, and lock cards to specific vendors.
            </p>
        </div>

        <div class="bg-white border border-gray-200 rounded-2xl p-6 shadow-sm hover:border-emerald-300 hover:shadow-md transition">
            <div class="w-12 h-12 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center text-xl mb-4">
                <span class="fa fa-[#059669] fa-box text-[#059669]"></span>
            </div>
            <h3 class="text-lg font-bold text-gray-900 mb-2">Physical Cards Delivered</h3>
            <p class="text-sm text-gray-600 leading-relaxed">
                Request custom-branded contactless physical debit cards for your executives and team members with doorstep delivery.
            </p>
        </div>
    </div>

    <x-slot:headerTitle>
        Cards
    </x-slot:headerTitle>
</div>
