<div class="flex items-center gap-3 me-4 border-r border-gray-200 dark:border-white/10 pr-4">
    <span class="text-sm font-medium text-gray-500 dark:text-gray-400 whitespace-nowrap hidden sm:inline-block">Academic Year:</span>
    <select wire:model.live="academicYearId" class="block w-36 rounded-lg border-gray-300 bg-white py-1.5 pl-3 pr-8 text-sm text-gray-900 shadow-sm focus:border-primary-500 focus:ring-primary-500 dark:border-white/10 dark:bg-white/5 dark:text-white">
        <option value="">All Years</option>
        @foreach($years as $year)
            <option value="{{ $year->id }}">{{ $year->name }}</option>
        @endforeach
    </select>
</div>
