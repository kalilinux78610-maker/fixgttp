<x-auth-layout>
    <div class="mb-10">
        <!-- <h1 class="text-4xl font-extrabold text-white mb-3 tracking-tight">{{ $this->getHeading() }}</h1> -->
        <!-- <p class="text-white/60 text-lg">Welcome back! Please sign in to access your portal.</p> -->
    </div>

    @if(session()->has('error'))
        <div style="color: #ef4444; background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.2); padding: 12px; border-radius: 8px; text-align: center; margin-bottom: 16px; font-size: 0.875rem;" role="alert">
            {{ session('error') }}
        </div>
    @endif

    <form wire:submit="authenticate" class="space-y-6" novalidate>
        {{ $this->form }}

        <div class="flex flex-col gap-5 pt-4">
            @if($this->step === 1)
                <div class="text-right">
                    <x-filament::link :href="filament()->getRequestPasswordResetUrl()">
                        Forgot your password?
                    </x-filament::link>
                </div>
            @endif

            <x-filament::button type="submit">
                {{ $this->step === 1 ? 'Sign In' : 'Verify Account' }}
            </x-filament::button>

            @if($this->step === 2)
                <div class="text-center">
                    <x-filament::link wire:click="resendOtp" class="cursor-pointer">
                        Didn't receive the code? Resend now
                    </x-filament::link>
                </div>
           <div class="text-center">
                <x-filament::link :href="filament()->getLoginUrl()">
                    Back to sign in
                </x-filament::link>
            </div>
            @endif
   @if($this->step === 2)
    <div
        class="text-center mb-3 text-sm text-gray-500 otp-timer-text"
        x-data="{
            expiresAt: {{ $this->otpExpiresAt ?? 0 }},
            timeLeft: '--:--',
            timer: null,
            start() {
                clearInterval(this.timer);
                this.tick();
                this.timer = setInterval(() => this.tick(), 1000);
            },
            tick() {
                const now  = Math.floor(Date.now() / 1000);
                const left = this.expiresAt - now;
                if (left <= 0) {
                    this.timeLeft = 'Expired';
                    clearInterval(this.timer);
                    return;
                }
                const m = Math.floor(left / 60);
                const s = left % 60;
                this.timeLeft = m + ':' + (s < 10 ? '0' : '') + s;
            }
        }"
        x-init="start()"
        x-on:otp-resent.window="expiresAt = $event.detail.expiresAt; start()"
    >
        OTP expires in:
        <span class="font-bold text-red-500 otp-timer-value" x-text="timeLeft"></span>
    </div>
@endif
        </div>
    </form>
</x-auth-layout>