<div class="custom-academic-switcher-wrapper">
    <x-filament::dropdown placement="bottom-end">
        <x-slot name="trigger">
            <button class="custom-academic-switcher" type="button">
                <x-filament::icon
                    icon="phosphor-calendar-blank"
                    class="custom-academic-icon"
                />
                <span class="custom-academic-select" style="padding-right: 0 !important; cursor: pointer; text-align: left;">
                    @if($academicYearId)
                        {{ $years->firstWhere('id', $academicYearId)?->name ?? 'All Academic Years' }}
                    @else
                        All Academic Years
                    @endif
                </span>
                <div class="custom-academic-caret">
                    <x-filament::icon
                        icon="phosphor-caret-down"
                        class="custom-academic-caret-icon"
                    />
                </div>
            </button>
        </x-slot>

        <x-filament::dropdown.list>
            <x-filament::dropdown.list.item wire:click="$set('academicYearId', null)" :color="empty($academicYearId) ? 'primary' : 'gray'">
                All Academic Years
            </x-filament::dropdown.list.item>
            @foreach($years as $year)
                <x-filament::dropdown.list.item wire:click="$set('academicYearId', '{{ $year->id }}')" :color="$academicYearId == $year->id ? 'primary' : 'gray'">
                    {{ $year->name }}
                </x-filament::dropdown.list.item>
            @endforeach
        </x-filament::dropdown.list>
    </x-filament::dropdown>
</div>
