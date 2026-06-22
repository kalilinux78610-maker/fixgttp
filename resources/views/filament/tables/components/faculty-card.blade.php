@php
    $record = $getRecord();
@endphp

<div class="p-4 flex flex-col h-full w-full group">
    <div class="absolute top-0 right-0 p-3 opacity-80 group-hover:opacity-100 transition-opacity">
        @if($record->is_active)
            <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-green-100 text-green-700 dark:bg-green-900/40 dark:text-green-400">
                Active
            </span>
        @else
            <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-400">
                Inactive
            </span>
        @endif
    </div>

    <!-- Avatar & Info -->
    <div class="flex items-center gap-4">
        <div class="w-14 h-14 rounded-xl overflow-hidden border border-gray-100 dark:border-gray-800 shadow-sm bg-gray-50 dark:bg-gray-800 flex items-center justify-center relative shrink-0">
            @if($record->image)
                <img src="{{ Storage::url($record->image) }}" class="w-full h-full object-cover">
            @else
                <x-filament::icon icon="heroicon-o-user" class="w-6 h-6 text-gray-400 dark:text-gray-500" />
            @endif
        </div>
        
        <div class="min-w-0">
            <h3 class="text-base font-bold text-gray-900 dark:text-white leading-tight truncate">
                {{ $record->user->name ?? 'Unknown Faculty' }}
            </h3>
            <p class="text-xs font-medium text-blue-600 dark:text-blue-400 mt-0.5 truncate">
                Faculty Member
            </p>
        </div>
    </div>

    <!-- Contact & Details -->
    <div class="mt-4 flex-1 space-y-2">
        <div class="flex items-center gap-2 text-sm text-gray-800 dark:text-gray-200">
            <x-filament::icon icon="heroicon-o-envelope" class="w-4 h-4 text-gray-500" />
            <span class="truncate">{{ $record->user->email ?? 'N/A' }}</span>
        </div>
        
        <div class="flex items-center gap-2 text-sm text-gray-800 dark:text-gray-200">
            <x-filament::icon icon="heroicon-o-building-library" class="w-4 h-4 text-gray-500 shrink-0" />
            <span class="truncate">{{ $record->school->name ?? 'No Institute' }}</span>
        </div>
    </div>

    <!-- Class Details Bottom Row -->
    <div class="mt-4 pt-3 border-t border-gray-100 dark:border-gray-800 flex items-center justify-between">
        @php
            $classAssigned = $record->class_id || $record->program;
        @endphp
        
        @if($classAssigned)
            <div class="flex flex-col">
                <span class="text-[10px] uppercase tracking-wider text-gray-400 font-semibold mb-0.5">Assigned To</span>
                <span class="text-xs font-medium text-gray-700 dark:text-gray-300">
                    {{ \App\Models\SchoolClass::find($record->class_id)?->name ?? $record->program ?? 'Specific Class' }}
                    @if($record->section) ({{ $record->section }}) @endif
                </span>
            </div>
        @else
            <span class="text-xs italic text-gray-400">No specific class assigned</span>
        @endif

        <div class="w-8 h-8 rounded-full bg-blue-50 dark:bg-blue-900/20 flex items-center justify-center shrink-0">
            <x-filament::icon icon="heroicon-o-briefcase" class="w-4 h-4 text-blue-600 dark:text-blue-400" />
        </div>
    </div>
</div>
