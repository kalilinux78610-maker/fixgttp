<x-filament-panels::page.simple>
    <form wire:submit="submit" style="display: flex; flex-direction: column;" novalidate>
        {{ $this->form }}

        <div style="margin-top: 3rem; display: flex; flex-direction: column; gap: 1.5rem; padding-top: 1rem;">
            <x-filament::button type="submit" class="w-full py-3 text-lg font-bold">
                {{ match($this->step) { 1 => 'Send OTP', 2 => 'Verify OTP', 3 => 'Reset Password' } }}
            </x-filament::button>

            <div class="text-center">
                <x-filament::link :href="filament()->getLoginUrl()" class="text-sm">
                    Back to login
                </x-filament::link>
            </div>
        </div>
    </form>
</x-filament-panels::page.simple>
