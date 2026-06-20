@props(['searchPlaceholder' => 'Search...'])

<div class="bg-white dark:bg-slate-800/40 backdrop-blur-xl rounded-2xl px-6 py-4 border border-gray-200 dark:border-slate-700/50 shadow-sm flex flex-col lg:flex-row lg:items-center justify-between gap-4">
    
    <div class="flex flex-col lg:flex-row lg:items-center gap-4 w-full lg:w-auto">
        @if(isset($filters))
            <div class="flex items-center gap-2 text-indigo-600 dark:text-indigo-400 font-semibold bg-indigo-50 dark:bg-indigo-500/10 px-4 py-2 rounded-xl">
                <x-heroicon-o-funnel class="w-5 h-5" />
                <span class="text-sm tracking-wider">FILTER</span>
            </div>
            
            <div class="flex items-center gap-3 flex-wrap">
                {{ $filters }}
            </div>
        @endif
    </div>
    
    <div class="flex items-center gap-4 w-full lg:w-auto justify-end">
        <div class="relative w-full lg:w-80 group">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <x-heroicon-s-magnifying-glass class="h-5 w-5 text-gray-400 group-focus-within:text-indigo-500 transition-colors" />
            </div>
            <input wire:model.live="search" type="text" class="block w-full pl-10 pr-3 py-2 border border-gray-200 rounded-xl leading-5 bg-white placeholder-gray-400 focus:outline-none focus:bg-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm transition-all shadow-sm dark:bg-slate-900/50 dark:border-slate-700/50 dark:text-white dark:focus:ring-indigo-500/50 hover:border-indigo-300 dark:hover:border-indigo-500/50" placeholder="{{ $searchPlaceholder }}">
        </div>

        @if(isset($actions))
            <div class="flex items-center gap-3">
                {{ $actions }}
            </div>
        @endif
    </div>
</div>
