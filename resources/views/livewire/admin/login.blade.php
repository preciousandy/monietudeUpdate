<div class="min-h-screen w-full flex flex-col justify-between p-4 sm:p-8 relative overflow-hidden"
     style="background: radial-gradient(circle at 20% 20%, rgba(16, 185, 129, 0.15) 0%, transparent 45%), linear-gradient(135deg, #022c22 0%, #0f172a 60%, #020617 100%);">

    <div class="max-w-5xl w-full mx-auto flex items-center justify-between relative z-10">
        <a href="{{ route('welcome') }}" class="inline-flex items-center gap-3">
            <div class="h-10 w-10 rounded-xl bg-white/10 border border-white/20 flex items-center justify-center p-1.5 shadow-md">
                <img src="{{ asset('logo/mtd.png') }}" alt="{{ config('app.name') }}" class="h-full w-full object-contain" />
            </div>
            <div>
                <span class="text-lg font-black text-white block leading-none">{{ config('app.name') }}</span>
                <span class="text-[10px] font-bold uppercase tracking-widest text-emerald-400">Admin Command Center</span>
            </div>
        </a>
    </div>

    <div class="w-full max-w-md mx-auto my-auto py-6 relative z-10">
        <x-auth-session-status class="mb-4" :status="session('status')" />

        <div class="bg-white rounded-3xl border border-slate-200 shadow-2xl overflow-hidden">
            <div class="h-1.5 w-full" style="background: linear-gradient(90deg, #059669 0%, #10b981 50%, #0f172a 100%);"></div>

            <form wire:submit.prevent="login" class="p-6 sm:p-8 lg:p-10 space-y-5">
                @csrf

                <div class="text-center space-y-1.5">
                    <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-slate-900 text-emerald-400 text-[11px] font-extrabold uppercase tracking-wider">
                        <i class="fa fa-user-shield text-[10px]"></i>
                        <span>Restricted Access</span>
                    </div>
                    <h3 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">Admin Portal Login</h3>
                    <p class="text-xs sm:text-sm text-slate-500">Sign in with your administrator credentials</p>
                </div>

                <div class="space-y-1.5">
                    <label for="email" class="block text-xs font-extrabold uppercase tracking-wider text-slate-700">
                        Admin Email
                    </label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400 pointer-events-none">
                            <i class="fa fa-envelope text-sm"></i>
                        </span>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            wire:model="email"
                            required
                            autofocus
                            autocomplete="email"
                            placeholder="admin@monietude.com"
                            class="block w-full pl-10 pr-4 py-3 text-sm font-semibold text-slate-900 bg-slate-50 border border-slate-200 rounded-xl placeholder:text-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition"
                        />
                    </div>
                    <x-input-error :messages="$errors->get('email')" class="mt-1" />
                </div>

                <div class="space-y-1.5">
                    <label for="password" class="block text-xs font-extrabold uppercase tracking-wider text-slate-700">
                        Password
                    </label>
                    <div class="relative" x-data="{ show: false }">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400 pointer-events-none">
                            <i class="fa fa-lock text-sm"></i>
                        </span>
                        <input
                            id="password"
                            :type="show ? 'text' : 'password'"
                            wire:model="password"
                            required
                            autocomplete="current-password"
                            placeholder="••••••••••••"
                            class="block w-full pl-10 pr-11 py-3 text-sm font-semibold text-slate-900 bg-slate-50 border border-slate-200 rounded-xl placeholder:text-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition"
                        />
                        <button
                            type="button"
                            class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-700 cursor-pointer"
                            x-on:click="show = !show"
                            tabindex="-1"
                        >
                            <i class="fa text-sm" :class="{ 'fa-eye-slash': show, 'fa-eye': !show }"></i>
                        </button>
                    </div>
                    <x-input-error :messages="$errors->get('password')" class="mt-1" />
                </div>

                <div class="flex items-center justify-between pt-0.5">
                    <label for="remember_me" class="inline-flex items-center cursor-pointer select-none">
                        <input id="remember_me" type="checkbox" class="h-4 w-4 rounded border-slate-300 text-emerald-600 focus:ring-emerald-500" wire:model="remember">
                        <span class="ml-2 text-xs font-semibold text-slate-600">{{ __('Remember session') }}</span>
                    </label>
                    <a href="{{ route('forgot_password') }}" class="text-xs font-bold text-emerald-600 hover:text-emerald-700 hover:underline">
                        Forgot password?
                    </a>
                </div>

                <button
                    type="submit"
                    wire:loading.attr="disabled"
                    class="w-full py-3.5 px-5 rounded-xl font-extrabold text-sm text-white shadow-lg transition-all duration-200 flex items-center justify-center gap-2 cursor-pointer"
                    style="background: linear-gradient(135deg, #0f172a 0%, #059669 100%);"
                >
                    <span wire:loading.remove wire:target="login" class="inline-flex items-center gap-2">
                        <i class="fa fa-lock text-xs"></i>
                        <span>{{ __('Secure Admin Login') }}</span>
                    </span>
                    <span wire:loading wire:target="login" class="inline-flex items-center gap-2">
                        <i class="fa fa-spinner fa-spin"></i>
                        <span>Authenticating...</span>
                    </span>
                </button>
            </form>
        </div>
    </div>

    <div class="text-center text-xs text-slate-400 relative z-10">
        &copy; {{ date('Y') }} {{ config('app.name') }} Administrative System
    </div>
</div>
