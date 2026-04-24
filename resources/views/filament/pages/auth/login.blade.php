<x-auth-layout>
    <div class="mb-10">
        <!-- <h1 class="text-4xl font-extrabold text-white mb-3 tracking-tight">{{ $this->getHeading() }}</h1> -->
        <!-- <p class="text-white/60 text-lg">Welcome back! Please sign in to access your portal.</p> -->
    </div>

    <form wire:submit="authenticate" class="space-y-6">
        {{ $this->form }}

        <div class="flex flex-col gap-5 pt-10">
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
            @endif
        </div>
    </form>
</x-auth-layout>