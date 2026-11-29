<form wire:submit.prevent="login" class="w-full space-y-5">
    {{-- Form Header --}}
    <div class="space-y-1.5 text-center sm:text-left">
        <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200/70 text-[11px] font-extrabold uppercase tracking-wider">
            <i class="fa fa-shield-halved text-[10px]"></i>
            <span>Merchant Portal</span>
        </div>
        <h2 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">
            Welcome back 👋
        </h2>
        <p class="text-xs sm:text-sm text-slate-500">
            Enter your credentials to access your {{ config('app.name') }} dashboard.
        </p>
    </div>

    {{-- Email Input --}}
    <div class="space-y-1.5">
        <label for="email" class="block text-xs font-extrabold uppercase tracking-wider text-slate-700">
            Email Address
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
                placeholder="you@company.com"
                class="block w-full pl-10 pr-4 py-3 text-sm font-medium text-slate-900 bg-slate-50/80 border border-slate-200 rounded-xl placeholder:text-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition"
            />
        </div>
        <x-input-error :messages="$errors->get('email')" class="mt-1" />
    </div>

    {{-- Password Input --}}
    <div class="space-y-1.5">
        <div class="flex items-center justify-between">
            <label for="password" class="block text-xs font-extrabold uppercase tracking-wider text-slate-700">
                Password
            </label>
            <a
                href="{{ route('forgot_password') }}"
                class="text-xs font-bold text-emerald-600 hover:text-emerald-700 hover:underline focus:outline-none"
            >
                {{ __('Forgot password?') }}
            </a>
        </div>

        <div class="relative" x-data="{ show: false }">
            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400 pointer-events-none">
                <i class="fa fa-lock text-sm"></i>
            </span>
            <input
                id="password"
                :type="show ? 'text' : 'password'"
                wire:model="password"
                required
                autocomplete="current-password"
                placeholder="••••••••••••"
                class="block w-full pl-10 pr-11 py-3 text-sm font-medium text-slate-900 bg-slate-50/80 border border-slate-200 rounded-xl placeholder:text-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition"
            />
            <button
                type="button"
                class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-700 cursor-pointer"
                x-on:click="show = !show"
                tabindex="-1"
                title="Toggle password visibility"
            >
                <i class="fa text-sm" :class="{ 'fa-eye-slash': show, 'fa-eye': !show }" aria-hidden="true"></i>
            </button>
        </div>

        <x-input-error :messages="$errors->get('password')" class="mt-1" />
    </div>

    {{-- Remember Me --}}
    <div class="flex items-center justify-between pt-0.5">
        <label for="remember_me" class="inline-flex items-center cursor-pointer select-none">
            <input
                id="remember_me"
                type="checkbox"
                class="h-4 w-4 rounded border-slate-300 text-emerald-600 focus:ring-emerald-500"
                wire:model="remember"
            >
            <span class="ml-2 text-xs sm:text-sm font-medium text-slate-600">
                {{ __('Keep me signed in') }}
            </span>
        </label>
    </div>

    {{-- Submit Button --}}
    <div class="pt-1">
        <button
            type="submit"
            wire:loading.attr="disabled"
            class="w-full py-3.5 px-5 rounded-xl font-extrabold text-sm text-white shadow-lg shadow-emerald-600/20 hover:shadow-emerald-600/30 transition-all duration-200 flex items-center justify-center gap-2 cursor-pointer disabled:opacity-70"
            style="background: linear-gradient(135deg, #059669 0%, #047857 100%);"
        >
            <span wire:loading.remove wire:target="login" class="inline-flex items-center gap-2">
                <span>{{ __('Sign In to Dashboard') }}</span>
                <i class="fa fa-arrow-right text-xs"></i>
            </span>
            <span wire:loading wire:target="login" class="inline-flex items-center gap-2">
                <i class="fa fa-spinner fa-spin"></i>
                <span>Signing in...</span>
            </span>
        </button>
    </div>

    {{-- Divider & Sign Up Link --}}
    <div class="pt-4 border-t border-slate-100 text-center">
        <p class="text-xs sm:text-sm text-slate-500">
            Don't have a merchant account?
            <a href="{{ route('register') }}" class="font-extrabold text-emerald-600 hover:text-emerald-700 hover:underline ml-1">
                Create an Account →
            </a>
        </p>
    </div>
</form>

