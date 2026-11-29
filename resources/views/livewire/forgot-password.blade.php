<div class="min-h-screen w-full bg-slate-50 flex flex-col justify-between p-4 sm:p-8">
    {{-- Top Bar --}}
    <div class="max-w-5xl w-full mx-auto flex items-center justify-between">
        <a href="{{ route('welcome') }}" class="inline-flex items-center gap-2.5">
            <div class="h-10 w-10 rounded-xl bg-emerald-950 flex items-center justify-center p-1.5 shadow-sm">
                <img src="{{ asset('logo/mtd.png') }}" alt="{{ config('app.name') }}" class="h-full w-full object-contain" />
            </div>
            <div>
                <span class="text-lg font-black text-slate-900 block leading-none">{{ config('app.name') }}</span>
                <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-600">Account Recovery</span>
            </div>
        </a>

        <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-xs font-bold text-slate-700 hover:bg-slate-100 transition shadow-2xs">
            <i class="fa fa-arrow-left text-[10px]"></i>
            <span>Back to Sign In</span>
        </a>
    </div>

    {{-- Centered Recovery Card --}}
    <div class="w-full max-w-md mx-auto my-auto py-6">
        <x-auth-session-status class="mb-4" :status="session('status')" />

        <div class="bg-white rounded-3xl border border-slate-200/90 shadow-xl shadow-slate-200/60 overflow-hidden">
            <div class="h-1.5 w-full" style="background: linear-gradient(90deg, #059669 0%, #10b981 50%, #0d9488 100%);"></div>

            <form wire:submit.prevent="sendLink" class="p-6 sm:p-8 lg:p-10 space-y-5">
                <div class="space-y-2 text-center sm:text-left">
                    <div class="h-12 w-12 rounded-2xl bg-emerald-50 border border-emerald-200/70 text-emerald-600 flex items-center justify-center text-lg mx-auto sm:mx-0">
                        <i class="fa fa-key"></i>
                    </div>
                    <h3 class="text-2xl font-black text-slate-900 tracking-tight">
                        {{ __('Forgot your password?') }}
                    </h3>
                    <p class="text-xs sm:text-sm text-slate-500 leading-relaxed">
                        {{ __('No problem. Enter your registered email address and we will send you a secure password reset link.') }}
                    </p>
                </div>

                <div class="space-y-1.5">
                    <label for="email" class="block text-xs font-extrabold uppercase tracking-wider text-slate-700">
                        {{ __('Email Address') }}
                    </label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400 pointer-events-none">
                            <i class="fa fa-envelope text-sm"></i>
                        </span>
                        <input
                            id="email"
                            type="email"
                            wire:model="email"
                            required
                            autofocus
                            autocomplete="email"
                            placeholder="merchant@company.com"
                            class="block w-full pl-10 pr-4 py-3 text-sm font-semibold text-slate-900 bg-slate-50 border border-slate-200 rounded-xl placeholder:text-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition"
                        />
                    </div>
                    <x-input-error :messages="$errors->get('email')" class="mt-1" />
                </div>

                <button
                    type="submit"
                    wire:loading.attr="disabled"
                    class="w-full py-3.5 px-5 rounded-xl font-extrabold text-sm text-white shadow-lg shadow-emerald-600/25 hover:shadow-emerald-600/35 transition-all duration-200 flex items-center justify-center gap-2 cursor-pointer"
                    style="background: linear-gradient(135deg, #059669 0%, #047857 100%);"
                >
                    <span wire:loading.remove wire:target="sendLink" class="inline-flex items-center gap-2">
                        <span>{{ __('Send Password Reset Link') }}</span>
                        <i class="fa fa-paper-plane text-xs"></i>
                    </span>
                    <span wire:loading wire:target="sendLink" class="inline-flex items-center gap-2">
                        <i class="fa fa-spinner fa-spin"></i>
                        <span>Sending link...</span>
                    </span>
                </button>

                <div class="pt-4 border-t border-slate-100 text-center">
                    <a href="{{ route('login') }}" class="text-xs font-extrabold text-emerald-600 hover:text-emerald-700 hover:underline">
                        ← Return to Merchant Login
                    </a>
                </div>
            </form>
        </div>
    </div>

    <div class="text-center text-xs text-slate-400">
        &copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
    </div>
</div>
