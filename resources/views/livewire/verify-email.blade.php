<div class="min-h-screen w-full bg-slate-50 flex flex-col justify-between p-4 sm:p-8">
    <x-loading-spinner wire:target="verify, resendOtp" />

    {{-- Top Header --}}
    <div class="max-w-5xl w-full mx-auto flex items-center justify-between">
        <a href="{{ route('welcome') }}" class="inline-flex items-center gap-2.5">
            <div class="h-10 w-10 rounded-xl bg-emerald-950 flex items-center justify-center p-1.5 shadow-sm">
                <img src="{{ asset('logo/mtd.png') }}" alt="{{ config('app.name') }}" class="h-full w-full object-contain" />
            </div>
            <div>
                <span class="text-lg font-black text-slate-900 block leading-none">{{ config('app.name') }}</span>
                <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-600">Security Verification</span>
            </div>
        </a>
    </div>

    {{-- Centered 2FA Card --}}
    <div class="w-full max-w-md mx-auto my-auto py-6">
        <div class="bg-white rounded-3xl border border-slate-200/90 shadow-xl shadow-slate-200/60 overflow-hidden">
            <div class="h-1.5 w-full" style="background: linear-gradient(90deg, #059669 0%, #10b981 50%, #0d9488 100%);"></div>

            <form method="POST" class="p-6 sm:p-8 lg:p-10 space-y-6" wire:submit.prevent="verify">
                @csrf

                <div class="text-center space-y-2">
                    <div class="h-14 w-14 rounded-2xl bg-emerald-50 border border-emerald-200/70 text-emerald-600 flex items-center justify-center mx-auto text-xl shadow-2xs">
                        <i class="fa fa-shield-halved"></i>
                    </div>
                    <h3 class="text-2xl font-black text-slate-900 tracking-tight">Two-Factor Authentication</h3>
                    <p class="text-xs sm:text-sm text-slate-500 leading-relaxed">
                        Enter the 6-digit security code sent to <strong class="text-slate-800">{{ mask_email(auth()->user()->email) }}</strong>. Check your spam folder if it hasn't arrived.
                    </p>
                </div>

                <div
                    x-data="{
                        focusNext(el, nextId) {
                            if (el.value.length === 1) {
                                const next = document.getElementById(nextId);
                                if (next) next.focus();
                            }
                        },
                        focusPrev(el, prevId) {
                            if (el.value.length === 0) {
                                const prev = document.getElementById(prevId);
                                if (prev) prev.focus();
                            }
                        },
                        initPin() {
                            $watch('$wire.pin', value => {
                                const digits = (value || '').split('');
                                for (let i = 0; i < 6; i++) {
                                    const input = document.getElementById(`pin-${i + 1}`);
                                    if (input) input.value = digits[i] || '';
                                }
                            });
                        }
                    }"
                    x-init="initPin()"
                    class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-3"
                >
                    <label class="block text-[11px] font-extrabold uppercase tracking-wider text-center text-slate-500">
                        6-Digit Verification Code
                    </label>
                    <div class="flex items-center justify-center gap-2 sm:gap-2.5">
                        <template x-for="i in 6" :key="i">
                            <input
                                type="password"
                                :id="'pin-' + i"
                                maxlength="1"
                                class="w-11 h-12 sm:w-12 sm:h-14 text-center text-xl font-black text-slate-900 bg-white border-2 border-slate-200 rounded-xl focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500 focus:outline-none transition shadow-2xs"
                                x-on:input="
                                    $wire.pin = Array.from(document.querySelectorAll('input[id^=pin-]')).map(input => input.value).join('');
                                    focusNext($el, 'pin-' + (i + 1))
                                "
                                x-on:keydown.backspace="focusPrev($el, 'pin-' + (i - 1))"
                                x-on:keydown="if (!/^[0-9]$/.test($event.key) && !['Backspace', 'Delete', 'ArrowLeft', 'ArrowRight', 'Tab'].includes($event.key)) $event.preventDefault()"
                                inputmode="numeric"
                                pattern="[0-9]*"
                            >
                        </template>
                    </div>
                </div>

                <div x-data="otpCountdown({{ $remainingTime }})" x-init="startCountdown()" class="text-center">
                    <div x-show="remainingTime > 0" class="text-xs font-semibold text-slate-500">
                        Didn't receive the code? Resend available in <span class="font-mono font-bold text-slate-800" x-text="formatTime(remainingTime)"></span>
                    </div>

                    <button
                        type="button"
                        x-show="remainingTime === 0"
                        x-on:click.prevent="resendOtp()"
                        wire:click="resendOtp"
                        class="text-xs font-extrabold text-emerald-600 hover:text-emerald-700 hover:underline cursor-pointer"
                    >
                        <i class="fa fa-rotate-right mr-1"></i> Resend Verification Code
                    </button>
                </div>

                <button
                    type="submit"
                    class="w-full py-3.5 px-5 rounded-xl font-extrabold text-sm text-white shadow-lg shadow-emerald-600/25 hover:shadow-emerald-600/35 transition-all duration-200 flex items-center justify-center gap-2 cursor-pointer"
                    style="background: linear-gradient(135deg, #059669 0%, #047857 100%);"
                >
                    <span>{{ __('Verify & Continue to Dashboard') }}</span>
                    <i class="fa fa-arrow-right text-xs"></i>
                </button>
            </form>
        </div>
    </div>

    <div class="text-center text-xs text-slate-400">
        &copy; {{ date('Y') }} {{ config('app.name') }}. Protected by 2FA security.
    </div>
</div>

@push('scripts')
<script>
    function otpCountdown(initialTime) {
        return {
            remainingTime: initialTime,
            startCountdown() {
                const countdownInterval = setInterval(() => {
                    if (this.remainingTime > 0) {
                        this.remainingTime--;
                    } else {
                        clearInterval(countdownInterval);
                    }
                }, 1000);
            },
            formatTime(time) {
                const minutes = Math.floor(time / 60);
                const seconds = time % 60;
                return `${minutes}:${seconds < 10 ? '0' : ''}${seconds}`;
            },
            resendOtp() {
                @this.call('resendOtp');
                this.remainingTime = initialTime;
                this.startCountdown();
            }
        }
    }
</script>
@endpush
