<x-filament-panels::page>
    <div class="space-y-[32px] w-full max-w-[1440px] mx-auto pb-10">

        <!-- 1. VIBRANT STATS SECTION -->
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6">
            <x-premium-stat-card
                title="Total Faculty"
                :value="$this->stats['total']"
                description="Registered staff"
                color="blue"
            >
                <x-slot:icon>
                    <x-heroicon-o-users class="w-8 h-8 text-white" />
                </x-slot:icon>
            </x-premium-stat-card>

            <x-premium-stat-card
                title="Active Faculty"
                :value="$this->stats['active']"
                description="Currently teaching"
                color="emerald"
            >
                <x-slot:icon>
                    <x-heroicon-o-check-circle class="w-8 h-8 text-white" />
                </x-slot:icon>
            </x-premium-stat-card>

            <x-premium-stat-card
                title="Schools"
                :value="$this->stats['schools']"
                description="Assigned Schools"
                color="violet"
            >
                <x-slot:icon>
                    <x-heroicon-o-building-office class="w-8 h-8 text-white" />
                </x-slot:icon>
            </x-premium-stat-card>

            <x-premium-stat-card
                title="Colleges"
                :value="$this->stats['colleges']"
                description="Assigned Colleges"
                color="rose"
            >
                <x-slot:icon>
                    <x-heroicon-o-building-library class="w-8 h-8 text-white" />
                </x-slot:icon>
            </x-premium-stat-card>
        </div>

        <!-- 2. GLASSMORPHIC FILTER & ACTION SECTION -->
        <x-premium-filter-bar searchPlaceholder="Search faculty by name, email, roll no...">
            <x-slot:filters>
                <div class="relative w-48 group">
                    <select wire:model.live="institute_type" class="block w-full py-2 px-3 rounded-xl border border-gray-200 bg-white text-gray-900 focus:ring-indigo-500 focus:border-indigo-500 text-sm shadow-sm transition-all dark:border-slate-700/50 dark:bg-slate-900/50 dark:text-white hover:border-indigo-300 dark:hover:border-indigo-500/50">
                        <option value="">All Institutes</option>
                        <option value="school">School</option>
                        <option value="college">College</option>
                    </select>
                </div>

                @if($institute_type === 'school')
                <div class="relative w-48 group">
                    <select wire:model.live="school_id" class="block w-full py-2 px-3 rounded-xl border border-gray-200 bg-white text-gray-900 focus:ring-indigo-500 focus:border-indigo-500 text-sm shadow-sm transition-all dark:border-slate-700/50 dark:bg-slate-900/50 dark:text-white hover:border-indigo-300 dark:hover:border-indigo-500/50">
                        <option value="">Select School</option>
                        @foreach($this->schools as $id => $name)
                            <option value="{{ $id }}">{{ $name }}</option>
                        @endforeach
                    </select>
                </div>
                @endif

                @if($institute_type === 'college')
                <div class="relative w-48 group">
                    <select wire:model.live="college_id" class="block w-full py-2 px-3 rounded-xl border border-gray-200 bg-white text-gray-900 focus:ring-indigo-500 focus:border-indigo-500 text-sm shadow-sm transition-all dark:border-slate-700/50 dark:bg-slate-900/50 dark:text-white hover:border-indigo-300 dark:hover:border-indigo-500/50">
                        <option value="">Select College</option>
                        @foreach($this->colleges as $id => $name)
                            <option value="{{ $id }}">{{ $name }}</option>
                        @endforeach
                    </select>
                </div>
                @endif

                @if($this->institute_type !== '')
                    <button wire:click="resetFilters" type="button" class="inline-flex items-center text-sm font-semibold text-rose-500 hover:text-rose-600 dark:text-rose-400 dark:hover:text-rose-300 bg-rose-50 hover:bg-rose-100 dark:bg-rose-500/10 dark:hover:bg-rose-500/20 px-3 py-1.5 rounded-lg transition-colors">
                        <x-heroicon-o-x-mark class="w-4 h-4 mr-1" />
                        Clear Filters
                    </button>
                @endif
            </x-slot:filters>

            <x-slot:actions>
                <a href="{{ \App\Filament\Resources\Faculties\FacultyResource::getUrl('create') }}" class="inline-flex items-center px-4 py-2.5 border border-transparent rounded-xl text-sm font-semibold text-white bg-indigo-600 hover:bg-indigo-700 shadow-md shadow-indigo-500/20 transition-all focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    <x-heroicon-o-plus class="w-4 h-4 mr-2" />
                    Register Faculty
                </a>
            </x-slot:actions>
        </x-premium-filter-bar>

        <!-- 3. PREMIUM FACULTY GRID -->
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 lg:grid-cols-3 gap-6">
            @forelse($this->faculties as $faculty)
                <div class="group relative bg-white dark:bg-slate-800/40 rounded-2xl border border-gray-200 border-b-[4px] border-b-gray-300 dark:border-slate-700/50 dark:border-b-slate-900 shadow-md hover:shadow-xl hover:shadow-indigo-500/10 dark:hover:shadow-[0_0_25px_rgba(79,70,229,0.1)] hover:-translate-y-1 transition-all duration-300 flex flex-col overflow-hidden">
                    
                    <!-- Card Header -->
                    <div class="p-6 flex items-start gap-5">
                        <!-- Avatar -->
                        <div class="relative w-16 h-16 rounded-2xl bg-indigo-50 dark:bg-indigo-900/30 border border-indigo-100 dark:border-indigo-500/30 flex items-center justify-center overflow-hidden shrink-0 group-hover:border-indigo-300 dark:group-hover:border-indigo-400 transition-colors">
                            @if($faculty->image && isset($faculty->image[0]))
                                <img src="{{ \Illuminate\Support\Facades\Storage::url($faculty->image[0]) }}" alt="{{ $faculty->user->name ?? 'Faculty' }}" class="w-full h-full object-cover">
                            @else
                                <span class="text-2xl font-bold text-indigo-500 dark:text-indigo-400">
                                    {{ substr($faculty->user->name ?? 'F', 0, 1) }}
                                </span>
                            @endif
                        </div>

                        <!-- Title & Badges -->
                        <div class="flex-1 min-w-0 pt-1">
                            <h4 class="text-lg font-bold text-gray-900 dark:text-white truncate group-hover:text-indigo-600 dark:group-hover:text-indigo-400 transition-colors">
                                {{ $faculty->user->name ?? 'Unknown Faculty' }}
                            </h4>
                            <div class="mt-2.5 flex items-center gap-2 flex-wrap">
                                <!-- ID/Roll Number -->
                                <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-bold bg-slate-100 text-slate-600 dark:bg-slate-700 dark:text-slate-300 border border-slate-200 dark:border-slate-600">
                                    {{ $faculty->roll_number ?? 'No ID' }}
                                </span>

                                <!-- Status Badge -->
                                @if($faculty->is_active)
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-bold bg-emerald-50 text-emerald-600 border border-emerald-200 dark:bg-emerald-500/10 dark:text-emerald-400 dark:border-emerald-500/20">
                                        Active
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-bold bg-rose-50 text-rose-600 border border-rose-200 dark:bg-rose-500/10 dark:text-rose-400 dark:border-rose-500/20">
                                        Inactive
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Contact & Info List -->
                    <div class="px-6 pb-6 flex-1">
                        <div class="space-y-3">
                            <!-- Department -->
                            <div class="flex items-center text-sm">
                                <x-heroicon-o-academic-cap class="w-4 h-4 mr-3 text-indigo-400 dark:text-indigo-500 shrink-0" />
                                <span class="text-gray-600 dark:text-gray-300 truncate font-medium">
                                    Dept: {{ !empty($faculty->department) ? (is_array($faculty->department) ? implode(', ', $faculty->department) : $faculty->department) : 'N/A' }}
                                </span>
                            </div>
                            
                            <!-- Email -->
                            <div class="flex items-center text-sm">
                                <x-heroicon-o-envelope class="w-4 h-4 mr-3 text-slate-400 shrink-0" />
                                <span class="text-gray-600 dark:text-gray-300 truncate">
                                    {{ $faculty->user->email ?? 'No email' }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Card Footer Actions -->
                    <div class="px-6 py-3 border-t border-gray-100 dark:border-slate-700/50 flex items-center justify-between bg-gray-50 dark:bg-slate-800/80">
                        <div class="text-xs font-semibold text-slate-500 dark:text-slate-400">
                            {{ $faculty->school->name ?? 'No Institute' }}
                        </div>
                        <div class="flex gap-2">
                            <a href="{{ \App\Filament\Resources\Faculties\FacultyResource::getUrl('edit', ['record' => $faculty]) }}" class="text-xs font-bold text-white bg-slate-900 hover:bg-indigo-600 dark:bg-indigo-600 dark:hover:bg-indigo-500 px-3 py-1.5 rounded-lg transition-all shadow-sm">
                                Edit Faculty
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full bg-white dark:bg-slate-800/40 backdrop-blur-sm rounded-2xl border border-gray-200 dark:border-slate-700/50 p-12 text-center">
                    <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-gray-50 dark:bg-slate-800 mb-4">
                        <x-heroicon-o-users class="w-8 h-8 text-gray-400" />
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-1">No faculty found</h3>
                    <p class="text-gray-500 dark:text-gray-400 text-sm">Try adjusting your search or filters.</p>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        <div class="mt-6">
            {{ $this->faculties->links() }}
        </div>
    </div>
</x-filament-panels::page>
