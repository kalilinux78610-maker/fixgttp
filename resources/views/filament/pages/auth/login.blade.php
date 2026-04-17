<x-filament-panels::page.simple>
    <form wire:submit="authenticate" style="display: flex; flex-direction: column;">
        {{ $this->form }}

        <div style="margin-top: 3rem; display: flex; flex-direction: column; padding-top: 1.5rem;">
            <x-filament::button type="submit" class="w-full py-3 text-lg font-bold">
                {{ $this->step === 1 ? 'Login' : 'Verify OTP' }}
            </x-filament::button>

            @if($this->step === 1)
                <div class="text-center pt-2">
                    <x-filament::link :href="filament()->getRequestPasswordResetUrl()" class="text-sm">
                        Forgot password?
                    </x-filament::link>
                </div>
            @endif

            @if($this->step === 2)
                <div class="text-center text-sm">
                    <x-filament::link wire:click="resendOtp" class="cursor-pointer">
                        Resend Code
                    </x-filament::link>
                </div>
            @endif
        </div>
    </form>
</x-filament-panels::page.simple>