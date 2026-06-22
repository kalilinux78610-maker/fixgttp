@php
    $record = $getRecord();
@endphp

<div class="p-4 flex flex-col h-full w-full">
    <div class="flex items-start justify-between mb-4">
        <div>
            <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-gray-100 text-gray-600 dark:bg-gray-800 dark:text-gray-400 mb-2">
                {{ $record->institute === 'school' ? 'School Class' : 'College Class' }}
            </span>
            <h3 class="text-lg font-extrabold text-gray-900 dark:text-white leading-tight">
                {{ $record->name }}
                @if($record->section)
                    <span class="text-blue-600 dark:text-blue-400 font-medium">({{ $record->section }})</span>
                @endif
            </h3>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1 truncate">
                {{ $record->school->name ?? 'No Institute Assigned' }}
            </p>
        </div>
        
        <div class="w-10 h-10 rounded-xl bg-blue-50 dark:bg-blue-900/20 flex items-center justify-center flex-shrink-0">
            <x-filament::icon icon="heroicon-o-academic-cap" class="w-5 h-5 text-blue-600 dark:text-blue-400" />
        </div>
    </div>

    <!-- Details Grid -->
    <div class="mt-auto grid grid-cols-2 gap-3 pt-4 border-t border-gray-100 dark:border-gray-800">
        @if($record->program)
            <div>
                <span class="block text-[10px] uppercase tracking-wider text-gray-400 dark:text-gray-500 font-semibold mb-0.5">Program</span>
                <span class="block text-sm font-medium text-gray-900 dark:text-gray-200 truncate">{{ $record->program }}</span>
            </div>
        @endif

        @if($record->department)
            <div>
                <span class="block text-[10px] uppercase tracking-wider text-gray-400 dark:text-gray-500 font-semibold mb-0.5">Department</span>
                <span class="block text-sm font-medium text-gray-900 dark:text-gray-200 truncate">{{ $record->department }}</span>
            </div>
        @endif

        @if($record->semester)
            <div>
                <span class="block text-[10px] uppercase tracking-wider text-gray-400 dark:text-gray-500 font-semibold mb-0.5">Semester</span>
                <span class="block text-sm font-medium text-gray-900 dark:text-gray-200 truncate">{{ $record->semester }}</span>
            </div>
        @endif

        <div>
            <span class="block text-[10px] uppercase tracking-wider text-gray-400 dark:text-gray-500 font-semibold mb-0.5">Students</span>
            <span class="block text-sm font-medium text-gray-900 dark:text-gray-200">{{ $record->students()->count() }}</span>
        </div>
    </div>
</div>
