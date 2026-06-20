@php
    $record = $getRecord();
@endphp

<div class="p-4 flex flex-col h-full w-full group">
    <!-- Top Ribbon / Status -->
    <div class="absolute top-0 right-0 p-3 opacity-80 group-hover:opacity-100 transition-opacity">
        @if($record->is_active)
            <span class="flex w-2.5 h-2.5 relative">
                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                <span class="relative inline-flex rounded-full w-2.5 h-2.5 bg-green-500"></span>
            </span>
        @else
            <span class="flex w-2.5 h-2.5 relative">
                <span class="relative inline-flex rounded-full w-2.5 h-2.5 bg-red-500"></span>
            </span>
        @endif
    </div>

    <!-- Avatar & Basic Info -->
    <div class="flex flex-col items-center text-center mt-2">
        <div class="w-16 h-16 rounded-full overflow-hidden border-2 border-white dark:border-gray-800 shadow-sm bg-gray-100 dark:bg-gray-800 flex items-center justify-center relative">
            @if($record->image)
                <img src="{{ Storage::url($record->image) }}" class="w-full h-full object-cover">
            @else
                <span class="text-xl font-bold text-gray-500 dark:text-gray-400">{{ substr($record->user->name ?? 'S', 0, 1) }}</span>
            @endif
        </div>
        
        <h3 class="mt-3 text-base font-bold text-gray-900 dark:text-white leading-tight">
            {{ $record->user->name ?? 'Unknown Student' }}
        </h3>
        
        @if($record->roll_number)
            <span class="mt-1 inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-gray-100 text-gray-600 dark:bg-gray-800 dark:text-gray-400">
                Roll: {{ $record->roll_number }}
            </span>
        @endif
    </div>

    <!-- Metadata Section -->
    <div class="mt-5 bg-gray-50 dark:bg-gray-800/50 rounded-xl p-3 space-y-2 border border-gray-100 dark:border-gray-800/50 flex-1">
        
        <!-- Institute / Class -->
        <div>
            <p class="text-[10px] uppercase tracking-wider text-gray-400 font-semibold mb-0.5">Institute</p>
            <p class="text-xs font-medium text-gray-700 dark:text-gray-300 truncate" title="{{ $record->school->name ?? 'N/A' }}">
                {{ $record->school->name ?? 'N/A' }}
            </p>
        </div>

        <div>
            <p class="text-[10px] uppercase tracking-wider text-gray-400 font-semibold mb-0.5">Class / Program</p>
            <p class="text-xs font-bold text-blue-600 dark:text-blue-400 truncate">
                {{ $record->schoolClass->name ?? $record->program ?? 'N/A' }} 
                @if($record->section)
                    <span class="font-normal text-gray-500 dark:text-gray-400">({{ $record->section }})</span>
                @endif
            </p>
        </div>

        @if($record->department || $record->semester)
            <div class="flex items-center justify-between pt-1">
                @if($record->department)
                    <div class="truncate pr-2">
                        <p class="text-[10px] uppercase tracking-wider text-gray-400 font-semibold mb-0.5">Dept</p>
                        <p class="text-[11px] font-medium text-gray-600 dark:text-gray-200 truncate">{{ $record->department }}</p>
                    </div>
                @endif
                @if($record->semester)
                    <div class="text-right shrink-0">
                        <p class="text-[10px] uppercase tracking-wider text-gray-400 font-semibold mb-0.5">Sem</p>
                        <p class="text-[11px] font-medium text-gray-600 dark:text-gray-200">{{ $record->semester }}</p>
                    </div>
                @endif
            </div>
        @endif
    </div>
</div>
