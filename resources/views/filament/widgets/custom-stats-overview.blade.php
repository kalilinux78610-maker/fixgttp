<x-filament-widgets::widget class="fi-wi-stats-overview">
    <div @class([
        'grid gap-6',
        'grid-cols-1 md:grid-cols-2 lg:grid-cols-3' => count($this->getCachedStats()) === 3,
        'grid-cols-1 md:grid-cols-2 lg:grid-cols-4' => count($this->getCachedStats()) === 4,
    ])>
        @foreach ($this->getCachedStats() as $stat)
            <x-premium-stat-card
                :title="$stat->getLabel()"
                :value="$stat->getValue()"
                :description="$stat->getDescription()"
                :color="$stat->getColor() ?? 'blue'"
            >
                <x-slot:icon>
                    @if ($icon = $stat->getIcon())
                        <x-filament::icon
                            :icon="$icon"
                            class="w-8 h-8 text-white"
                        />
                    @endif
                </x-slot:icon>
            </x-premium-stat-card>
        @endforeach
    </div>
</x-filament-widgets::widget>
