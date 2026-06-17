<x-filament-panels::page>
    <div class="mb-4">
        @php
            $counts = $this->getEntityCounts();
        @endphp
        <x-filament::tabs>
            @foreach ([
                'users' => 'Users',
                'students' => 'Students',
                'faculties' => 'Faculties',
                'schools' => 'Schools',
                'courses' => 'Courses',
                'modules' => 'Modules',
                'events' => 'Events',
                'notices' => 'Notices',
            ] as $key => $label)
                <x-filament::tabs.item
                    :active="$activeEntity === $key"
                    wire:click="$set('activeEntity', '{{ $key }}')"
                    badge="{{ $counts[$key] ?? 0 }}"
                >
                    {{ $label }}
                </x-filament::tabs.item>
            @endforeach
        </x-filament::tabs>
    </div>

    <div>
        {{ $this->table }}
    </div>
</x-filament-panels::page>
