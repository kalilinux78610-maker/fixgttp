@php
    $record = $getRecord();
@endphp

<div class="flex flex-col h-full w-full">
    <!-- Header -->
    <div class="flex items-start gap-4">
        <!-- Avatar/Logo -->
        <div class="saas-avatar-wrapper flex-shrink-0">
            @if($record->logo)
                <img src="{{ Storage::url($record->logo) }}" alt="{{ $record->name }}" class="w-full h-full object-cover rounded-xl">
            @else
                <x-filament::icon icon="heroicon-o-building-office-2" class="w-6 h-6 text-gray-400 dark:text-gray-500" />
            @endif
        </div>

        <!-- Title & Badges -->
        <div class="flex-1 min-w-0">
            <h3 class="card-title truncate leading-tight">
                {{ $record->name }}
            </h3>
            <div class="mt-1.5 flex items-center gap-2 flex-wrap">
                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium badge-school">
                    {{ ucfirst($record->institute ?? 'School') }}
                </span>
                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium badge-active">
                    <x-filament::icon icon="heroicon-m-check-circle" class="w-3 h-3 mr-1" />
                    Active
                </span>
                @if($record->nationalCoordinators()->exists())
                    <span class="text-xs text-gray-500 dark:text-gray-400 flex items-center gap-1">
                        <x-filament::icon icon="heroicon-s-star" class="w-3 h-3 text-yellow-500" />
                        Coordinated
                    </span>
                @endif
            </div>
        </div>
    </div>

    <!-- Contact Info Details -->
    <div class="flex-1 space-y-3 mt-4 pt-4 card-divider">
        @if($record->email)
            <div class="flex items-center gap-3 text-[14px] card-text">
                <x-filament::icon icon="heroicon-o-envelope" class="w-4 h-4 shrink-0" style="color: #64748B;" />
                <span class="truncate">{{ $record->email }}</span>
            </div>
        @endif
        
        @if($record->phone)
            <div class="flex items-center gap-3 text-[14px] card-text">
                <x-filament::icon icon="heroicon-o-phone" class="w-4 h-4 shrink-0" style="color: #64748B;" />
                <span class="truncate">{{ $record->phone }}</span>
            </div>
        @endif

        @if($record->address)
            <div class="flex items-start gap-3 text-[14px] card-text">
                <x-filament::icon icon="heroicon-o-map-pin" class="w-4 h-4 shrink-0 mt-0.5" style="color: #64748B;" />
                <span class="line-clamp-2 leading-relaxed">{{ $record->address }}</span>
            </div>
        @endif
    </div>

    <!-- Footer Stats / Principals -->
    <div class="flex items-center justify-between mt-4 pt-4 card-divider">
        <div class="flex items-center gap-2">
            <div class="flex -space-x-2 overflow-hidden">
                @foreach($record->principals->take(3) as $principal)
                    <div class="inline-block h-6 w-6 rounded-full ring-2 ring-white dark:ring-gray-900 bg-gray-200 dark:bg-gray-700 flex items-center justify-center text-[10px] font-medium text-gray-600 dark:text-gray-300" title="{{ $principal->name }}">
                        {{ substr($principal->name, 0, 2) }}
                    </div>
                @endforeach
                @if($record->principals->count() > 3)
                    <div class="inline-block h-6 w-6 rounded-full ring-2 ring-white dark:ring-gray-900 bg-gray-100 dark:bg-gray-800 flex items-center justify-center text-[10px] font-medium text-gray-500">
                        +{{ $record->principals->count() - 3 }}
                    </div>
                @endif
            </div>
            <span class="text-xs font-medium text-gray-500 dark:text-gray-400">
                @if($record->principals->count() > 0)
                    {{ $record->principals->count() }} Principal(s)
                @else
                    No Principal
                @endif
            </span>
        </div>
        
        <div class="flex items-center gap-1.5 text-xs font-medium text-gray-500 dark:text-gray-400 bg-gray-50 dark:bg-gray-800/50 px-2.5 py-1 rounded-md">
            <x-filament::icon icon="heroicon-m-academic-cap" class="w-4 h-4 shrink-0" />
            <span>{{ $record->students()->count() }}</span>
        </div>
    </div>
</div>
