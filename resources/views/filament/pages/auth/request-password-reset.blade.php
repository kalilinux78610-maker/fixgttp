<x-auth-layout>
    
    <div class="mb-10">
        <!-- <h1 class="text-4xl font-extrabold text-white mb-3 tracking-tight">{{ $this->getHeading() }}</h1> -->
        <p class="text-white text-xl font-medium leading-relaxed">
            Enter your email address and we'll send you a link to reset your password.
        </p>
    </div>

    <form wire:submit="request" class="space-y-6" novalidate>
        {{ $this->form }}

        <div class="flex flex-col gap-5 pt-10">
            <x-filament::button type="submit">
                Send Reset Link
            </x-filament::button>

            <div class="text-center">
                <x-filament::link :href="filament()->getLoginUrl()">
                    Back to sign in
                </x-filament::link>
            </div>
        </div>
    </form>
</x-auth-layout>
