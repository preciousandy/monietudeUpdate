<form wire:submit.prevent="login" class="w-full space-y-5">
    {{-- Quick Sign In / Register Tab Switcher --}}
    <div class="grid grid-cols-2 p-1 rounded-2xl bg-slate-100 border border-slate-200/80 text-xs font-extrabold">
        <div class="py-2 px-3 rounded-xl bg-white text-slate-900 shadow-2xs text-center flex items-center justify-center gap-1.5">
            <i class="fa fa-right-to-bracket text-emerald-600"></i>
            <span>Sign In</span>
        </div>
        <a href="{{ route('register') }}" class="py-2 px-3 rounded-xl text-slate-500 hover:text-slate-900 text-center flex items-center justify-center gap-1.5 transition">
            <i class="fa fa-user-plus text-slate-400"></i>
            <span>Create Account</span>
        </a>
    </div>

    {{-- Form Header --}}
    <div class="space-y-1 pt-1">
        <h2 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">
            Welcome back 👋
        </h2>
        <p class="text-xs sm:text-sm text-slate-500">
            Sign in with your registered email to access your {{ config('app.name') }} merchant account.
        </p>
    </div>

    {{-- Email Input --}}
    <div class="space-y-1.5">
        <label for="email" class="block text-xs font-extrabold uppercase tracking-wider text-slate-700">
            Merchant Email Address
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
                class="block w-full pl-10 pr-4 py-3 text-sm font-semibold text-slate-900 bg-slate-50/90 border border-slate-200 rounded-xl placeholder:text-slate-400 placeholder:font-normal focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition"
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
                placeholder="Enter your password"
                class="block w-full pl-10 pr-11 py-3 text-sm font-semibold text-slate-900 bg-slate-50/90 border border-slate-200 rounded-xl placeholder:text-slate-400 placeholder:font-normal focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition"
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

    {{-- Remember Me & Security Pill --}}
    <div class="flex items-center justify-between pt-0.5">
        <label for="remember_me" class="inline-flex items-center cursor-pointer select-none">
            <input
                id="remember_me"
                type="checkbox"
                class="h-4 w-4 rounded border-slate-300 text-emerald-600 focus:ring-emerald-500"
                wire:model="remember"
            >
            <span class="ml-2 text-xs font-semibold text-slate-600">
                {{ __('Keep me signed in') }}
            </span>
        </label>

        <span class="inline-flex items-center gap-1 text-[11px] font-bold text-slate-400">
            <i class="fa fa-shield-halved text-emerald-600"></i> 2FA Protected
        </span>
    </div>

    {{-- Submit Button --}}
    <div class="pt-1">
        <button
            type="submit"
            wire:loading.attr="disabled"
            class="w-full py-3.5 px-5 rounded-xl font-extrabold text-sm text-white shadow-lg shadow-emerald-600/25 hover:shadow-emerald-600/35 transition-all duration-200 flex items-center justify-center gap-2 cursor-pointer disabled:opacity-70"
            style="background: linear-gradient(135deg, #059669 0%, #047857 100%);"
        >
            <span wire:loading.remove wire:target="login" class="inline-flex items-center gap-2">
                <span>{{ __('Sign In to Dashboard') }}</span>
                <i class="fa fa-arrow-right text-xs"></i>
            </span>
            <span wire:loading wire:target="login" class="inline-flex items-center gap-2">
                <i class="fa fa-spinner fa-spin"></i>
                <span>Authenticating...</span>
            </span>
        </button>
    </div>

    {{-- Divider & Sign Up Link --}}
    <div class="pt-4 border-t border-slate-100 text-center">
        <p class="text-xs sm:text-sm text-slate-500">
            New to {{ config('app.name') }}?
            <a href="{{ route('register') }}" class="font-extrabold text-emerald-600 hover:text-emerald-700 hover:underline ml-1">
                Create a Merchant Account →
            </a>
        </p>
    </div>
</form>
