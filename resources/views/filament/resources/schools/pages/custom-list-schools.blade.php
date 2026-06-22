<x-filament-panels::page>
    <div class="space-y-[32px] w-full max-w-[1440px] mx-auto pb-10">

        <!-- 1. VIBRANT STATS SECTION -->
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6">
            <x-premium-stat-card
                title="Total Institutes"
                :value="$this->stats['total']"
                description="Registered in network"
                color="blue"
            >
                <x-slot:icon>
                    <x-heroicon-o-building-library class="w-8 h-8 text-white" />
                </x-slot:icon>
            </x-premium-stat-card>

            <x-premium-stat-card
                title="Active Institutes"
                :value="$this->stats['active']"
                description="Currently operating"
                color="emerald"
            >
                <x-slot:icon>
                    <x-heroicon-o-check-circle class="w-8 h-8 text-white" />
                </x-slot:icon>
            </x-premium-stat-card>

            <x-premium-stat-card
                title="Total Schools"
                :value="$this->stats['schools']"
                description="Registered schools"
                color="violet"
            >
                <x-slot:icon>
                    <x-heroicon-o-academic-cap class="w-8 h-8 text-white" />
                </x-slot:icon>
            </x-premium-stat-card>

            <x-premium-stat-card
                title="Total Colleges"
                :value="$this->stats['colleges']"
                description="Registered colleges"
                color="amber"
            >
                <x-slot:icon>
                    <x-heroicon-o-building-office-2 class="w-8 h-8 text-white" />
                </x-slot:icon>
            </x-premium-stat-card>
        </div>

        <!-- 2. GLASSMORPHIC FILTER & ACTION SECTION -->
        <x-premium-filter-bar searchPlaceholder="Search institutes by name, email, phone...">
            <x-slot:filters>
                <div class="relative w-48 group">
                    <select wire:model.live="type" class="block w-full py-2 px-3 rounded-xl border border-gray-200 bg-white text-gray-900 focus:ring-indigo-500 focus:border-indigo-500 text-sm shadow-sm transition-all dark:border-slate-700/50 dark:bg-slate-900/50 dark:text-white hover:border-indigo-300 dark:hover:border-indigo-500/50">
                        <option value="">All Types</option>
                        <option value="school">School</option>
                        <option value="college">College</option>
                    </select>
                </div>

                <div class="relative w-48 group">
                    <select wire:model.live="status" class="block w-full py-2 px-3 rounded-xl border border-gray-200 bg-white text-gray-900 focus:ring-indigo-500 focus:border-indigo-500 text-sm shadow-sm transition-all dark:border-slate-700/50 dark:bg-slate-900/50 dark:text-white hover:border-indigo-300 dark:hover:border-indigo-500/50">
                        <option value="">All Statuses</option>
                        <option value="1">Active</option>
                        <option value="0">Inactive</option>
                    </select>
                </div>

                @if($this->type !== '' || $this->status !== '')
                    <button wire:click="resetFilters" type="button" class="inline-flex items-center text-sm font-semibold text-rose-500 hover:text-rose-600 dark:text-rose-400 dark:hover:text-rose-300 bg-rose-50 hover:bg-rose-100 dark:bg-rose-500/10 dark:hover:bg-rose-500/20 px-3 py-1.5 rounded-lg transition-colors">
                        <x-heroicon-o-x-mark class="w-4 h-4 mr-1" />
                        Clear Filters
                    </button>
                @endif
            </x-slot:filters>

            <x-slot:actions>
                <a href="{{ route('export.schools', ['format' => 'csv']) }}" target="_blank" class="inline-flex items-center px-4 py-2.5 border border-gray-200 dark:border-slate-700/50 rounded-xl text-sm font-semibold text-gray-700 dark:text-gray-300 bg-white dark:bg-slate-800/40 hover:bg-gray-50 dark:hover:bg-slate-700/50 shadow-sm transition-all backdrop-blur-sm">
                    <x-heroicon-o-arrow-down-tray class="w-4 h-4 mr-2 text-indigo-500 dark:text-indigo-400" />
                    Export
                </a>
                <a href="{{ \App\Filament\Resources\Schools\SchoolResource::getUrl('create') }}" class="inline-flex items-center px-4 py-2.5 border border-transparent rounded-xl text-sm font-semibold text-white bg-indigo-600 hover:bg-indigo-700 shadow-md shadow-indigo-500/20 transition-all focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    <x-heroicon-o-plus class="w-4 h-4 mr-2" />
                    Create Institute
                </a>
            </x-slot:actions>
        </x-premium-filter-bar>

        <!-- 4. PREMIUM INSTITUTE GRID -->
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
            @forelse($this->schools as $record)
                <div class="group relative bg-white dark:bg-slate-800/40 rounded-2xl border border-gray-200 border-b-[4px] border-b-gray-300 dark:border-slate-700/50 dark:border-b-slate-900 shadow-md hover:shadow-xl hover:shadow-indigo-500/10 dark:hover:shadow-[0_0_25px_rgba(79,70,229,0.1)] hover:-translate-y-1 transition-all duration-300 flex flex-col overflow-hidden">
                    
                    <!-- Card Header -->
                    <div class="p-6 flex items-start gap-5">
                        <!-- Logo with glow -->
                        <div class="relative w-16 h-16 rounded-2xl bg-gray-50 dark:bg-slate-900/50 border border-gray-100 dark:border-slate-700/50 flex items-center justify-center overflow-hidden shrink-0 group-hover:border-indigo-200 dark:group-hover:border-indigo-500/30 transition-colors">
                            @if($record->logo)
                                <img src="{{ \Illuminate\Support\Facades\Storage::url($record->logo) }}" alt="{{ $record->name }}" class="w-full h-full object-cover">
                            @else
                                <x-heroicon-o-building-office class="w-8 h-8 text-gray-400 dark:text-slate-500 group-hover:text-indigo-500 dark:group-hover:text-indigo-400 transition-colors" />
                            @endif
                        </div>

                        <!-- Title & Badges -->
                        <div class="flex-1 min-w-0 pt-1">
                            <h4 class="text-lg font-bold text-gray-900 dark:text-white truncate group-hover:text-indigo-600 dark:group-hover:text-indigo-400 transition-colors">
                                {{ $record->name }}
                            </h4>
                            <div class="mt-2.5 flex items-center gap-2 flex-wrap">
                                <!-- Type Badge -->
                                @if($record->institute === 'school')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-semibold bg-indigo-50 dark:bg-indigo-500/10 text-indigo-700 dark:text-indigo-300 border border-indigo-200/50 dark:border-indigo-500/20">School</span>
                                @elseif($record->institute === 'college')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-semibold bg-emerald-50 dark:bg-emerald-500/10 text-emerald-700 dark:text-emerald-300 border border-emerald-200/50 dark:border-emerald-500/20">College</span>
                                @endif
                                
                                <!-- Status Badge -->
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-semibold bg-green-50 dark:bg-green-500/10 text-green-700 dark:text-green-300 border border-green-200/50 dark:border-green-500/20">
                                    Active
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Contact Info -->
                    <div class="px-6 pb-6 flex-1 flex flex-col gap-3">
                        <div class="flex items-center text-sm text-gray-600 dark:text-slate-400">
                            <x-heroicon-o-envelope class="w-4 h-4 mr-3 text-gray-400 dark:text-slate-500" />
                            <span class="truncate">{{ $record->email ?? 'N/A' }}</span>
                        </div>
                        <div class="flex items-center text-sm text-gray-600 dark:text-slate-400">
                            <x-heroicon-o-phone class="w-4 h-4 mr-3 text-gray-400 dark:text-slate-500" />
                            <span>{{ $record->phone ?? 'N/A' }}</span>
                        </div>
                        <div class="flex items-start text-sm text-gray-600 dark:text-slate-400">
                            <x-heroicon-o-map-pin class="w-4 h-4 mr-3 mt-0.5 text-gray-400 dark:text-slate-500 shrink-0" />
                            <span class="line-clamp-2 leading-snug">{{ $record->address ?? 'No address provided' }}</span>
                        </div>
                        <div class="flex items-center text-sm text-gray-600 dark:text-slate-400 mt-1">
                            <x-heroicon-o-user class="w-4 h-4 mr-3 text-gray-400 dark:text-slate-500" />
                            <span class="truncate font-medium {{ $record->principals->count() ? 'text-gray-900 dark:text-slate-200' : 'text-gray-500 dark:text-slate-500' }}">
                                {{ $record->principals->pluck('name')->join(', ') ?: 'No Principal Assigned' }}
                            </span>
                        </div>
                    </div>

                    <!-- Card Stats (Students/Classes) -->
                    <div class="px-6 py-3.5 bg-gray-50/80 dark:bg-slate-900/40 border-t border-gray-100 dark:border-slate-700/50 flex justify-between items-center text-xs font-semibold text-gray-500 dark:text-slate-400">
                        <div class="flex items-center group-hover:text-indigo-600 dark:group-hover:text-indigo-400 transition-colors">
                            <x-heroicon-m-academic-cap class="w-4 h-4 mr-1.5 opacity-70" />
                            <span class="text-gray-700 dark:text-slate-300 mr-1">{{ $record->students()->count() }}</span> Students
                        </div>
                        <div class="flex items-center group-hover:text-indigo-600 dark:group-hover:text-indigo-400 transition-colors">
                            <x-heroicon-m-user-group class="w-4 h-4 mr-1.5 opacity-70" />
                            <span class="text-gray-700 dark:text-slate-300 mr-1">{{ $record->classes()->count() }}</span> Classes
                        </div>
                    </div>

                    <!-- Quick Actions Footer -->
                    <div class="px-6 py-3 border-t border-gray-100 dark:border-slate-700/50 flex items-center justify-end gap-3 bg-white dark:bg-slate-800/40">
                        <a href="{{ \App\Filament\Resources\Schools\SchoolResource::getUrl('edit', ['record' => $record]) }}" class="text-xs font-bold text-slate-500 hover:text-indigo-600 dark:text-slate-400 dark:hover:text-indigo-400 px-3 py-1.5 rounded-lg hover:bg-indigo-50 dark:hover:bg-indigo-500/10 transition-all">
                            Edit
                        </a>
                        <a href="{{ \App\Filament\Resources\Schools\SchoolResource::getUrl('edit', ['record' => $record]) }}" class="text-xs font-bold text-white bg-slate-900 hover:bg-indigo-600 dark:bg-slate-700 dark:hover:bg-indigo-500 px-4 py-1.5 rounded-lg shadow-sm transition-all">
                            View Details
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-16 flex flex-col items-center justify-center text-center bg-white/50 dark:bg-slate-800/30 backdrop-blur-sm rounded-2xl border-2 border-gray-200 dark:border-slate-700/50 border-dashed">
                    <div class="p-4 bg-gray-50 dark:bg-slate-900/50 rounded-full mb-4">
                        <x-heroicon-o-building-office-2 class="w-10 h-10 text-gray-400 dark:text-slate-500" />
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white">No institutes found</h3>
                    <p class="mt-2 text-sm text-gray-500 dark:text-slate-400 max-w-sm">Try adjusting your filters or search query to find what you're looking for.</p>
                    <button wire:click="resetFilters" class="mt-4 px-4 py-2 text-sm font-medium text-primary-600 bg-primary-50 dark:bg-primary-900/30 rounded-lg hover:bg-primary-100 transition-colors">
                        Clear all filters
                    </button>
                </div>
            @endforelse
        </div>

        <!-- 5. PAGINATION -->
        <div class="mt-[32px]">
            {{ $this->schools->links('filament.resources.schools.pages.custom-pagination') }}
        </div>

    </div>
</x-filament-panels::page>
