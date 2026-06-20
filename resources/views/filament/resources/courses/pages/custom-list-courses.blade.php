<x-filament-panels::page>
    <div class="space-y-[32px] w-full max-w-[1440px] mx-auto pb-10">

        <!-- 1. VIBRANT STATS SECTION -->
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6">
            <x-premium-stat-card
                title="Total Courses"
                :value="$this->stats['total']"
                description="All curriculum"
                color="blue"
            >
                <x-slot:icon>
                    <x-heroicon-o-book-open class="w-8 h-8 text-white" />
                </x-slot:icon>
            </x-premium-stat-card>

            <x-premium-stat-card
                title="Published"
                :value="$this->stats['published']"
                description="Live courses"
                color="emerald"
            >
                <x-slot:icon>
                    <x-heroicon-o-check-circle class="w-8 h-8 text-white" />
                </x-slot:icon>
            </x-premium-stat-card>

            <x-premium-stat-card
                title="Drafts"
                :value="$this->stats['draft']"
                description="In development"
                color="amber"
            >
                <x-slot:icon>
                    <x-heroicon-o-document-text class="w-8 h-8 text-white" />
                </x-slot:icon>
            </x-premium-stat-card>

            <x-premium-stat-card
                title="Open Enrollment"
                :value="$this->stats['open']"
                description="Available to all"
                color="violet"
            >
                <x-slot:icon>
                    <x-heroicon-o-globe-alt class="w-8 h-8 text-white" />
                </x-slot:icon>
            </x-premium-stat-card>
        </div>

        <!-- 2. GLASSMORPHIC FILTER & ACTION SECTION -->
        <x-premium-filter-bar searchPlaceholder="Search courses by title or description...">
            <x-slot:filters>
                <div class="relative w-48 group">
                    <select wire:model.live="status" class="block w-full py-2 px-3 rounded-xl border border-gray-200 bg-white text-gray-900 focus:ring-indigo-500 focus:border-indigo-500 text-sm shadow-sm transition-all dark:border-slate-700/50 dark:bg-slate-900/50 dark:text-white hover:border-indigo-300 dark:hover:border-indigo-500/50">
                        <option value="">All Statuses</option>
                        <option value="published">Published</option>
                        <option value="draft">Draft</option>
                        <option value="archived">Archived</option>
                    </select>
                </div>

                <div class="relative w-48 group">
                    <select wire:model.live="enrollmentType" class="block w-full py-2 px-3 rounded-xl border border-gray-200 bg-white text-gray-900 focus:ring-indigo-500 focus:border-indigo-500 text-sm shadow-sm transition-all dark:border-slate-700/50 dark:bg-slate-900/50 dark:text-white hover:border-indigo-300 dark:hover:border-indigo-500/50">
                        <option value="">All Enrollment Types</option>
                        <option value="open">Open (All Institutes)</option>
                        <option value="invite">Invite (Selected)</option>
                    </select>
                </div>

                @if($this->status !== '' || $this->enrollmentType !== '')
                    <button wire:click="resetFilters" type="button" class="inline-flex items-center text-sm font-semibold text-rose-500 hover:text-rose-600 dark:text-rose-400 dark:hover:text-rose-300 bg-rose-50 hover:bg-rose-100 dark:bg-rose-500/10 dark:hover:bg-rose-500/20 px-3 py-1.5 rounded-lg transition-colors">
                        <x-heroicon-o-x-mark class="w-4 h-4 mr-1" />
                        Clear Filters
                    </button>
                @endif
            </x-slot:filters>

            <x-slot:actions>
                <a href="{{ \App\Filament\Resources\Courses\CourseResource::getUrl('create') }}" class="inline-flex items-center px-4 py-2.5 border border-transparent rounded-xl text-sm font-semibold text-white bg-indigo-600 hover:bg-indigo-700 shadow-md shadow-indigo-500/20 transition-all focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    <x-heroicon-o-plus class="w-4 h-4 mr-2" />
                    Create Course
                </a>
            </x-slot:actions>
        </x-premium-filter-bar>

        <!-- 3. PREMIUM COURSE GRID -->
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 lg:grid-cols-3 gap-6">
            @forelse($this->courses as $course)
                <div class="group relative bg-white dark:bg-slate-800/40 rounded-2xl border border-gray-200 border-b-[4px] border-b-gray-300 dark:border-slate-700/50 dark:border-b-slate-900 shadow-md hover:shadow-xl hover:shadow-indigo-500/10 dark:hover:shadow-[0_0_25px_rgba(79,70,229,0.1)] hover:-translate-y-1 transition-all duration-300 flex flex-col overflow-hidden">
                    
                    <!-- Card Header (Cover Image) -->
                    <div class="relative w-full h-40 bg-gray-100 dark:bg-slate-900 overflow-hidden shrink-0">
                        @if($course->cover_image)
                            <img src="{{ \Illuminate\Support\Facades\Storage::url($course->cover_image) }}" alt="{{ $course->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        @else
                            <div class="w-full h-full flex flex-col items-center justify-center text-gray-400 dark:text-slate-500 bg-gradient-to-br from-indigo-50 to-purple-50 dark:from-slate-800 dark:to-slate-900">
                                <x-heroicon-o-photo class="w-10 h-10 mb-2 opacity-50" />
                                <span class="text-xs font-medium uppercase tracking-wider opacity-70">No Cover Image</span>
                            </div>
                        @endif
                        
                        <!-- Floating Badges on Image -->
                        <div class="absolute top-3 left-3 flex flex-col gap-2">
                            @if($course->status === 'published')
                                <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-bold bg-emerald-500 text-white shadow-sm">
                                    Published
                                </span>
                            @elseif($course->status === 'draft')
                                <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-bold bg-amber-500 text-white shadow-sm">
                                    Draft
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-bold bg-slate-500 text-white shadow-sm">
                                    {{ ucfirst($course->status) }}
                                </span>
                            @endif
                        </div>

                        <div class="absolute top-3 right-3 flex flex-col gap-2">
                            @if($course->is_enrollable)
                                <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-bold bg-indigo-600 text-white shadow-sm backdrop-blur-md bg-opacity-90">
                                    Enrollable
                                </span>
                            @endif
                        </div>
                    </div>

                    <!-- Content Body -->
                    <div class="p-6 flex-1 flex flex-col">
                        <h4 class="text-lg font-bold text-gray-900 dark:text-white line-clamp-2 group-hover:text-indigo-600 dark:group-hover:text-indigo-400 transition-colors mb-3">
                            {{ $course->title ?? 'Untitled Course' }}
                        </h4>
                        
                        <p class="text-sm text-gray-500 dark:text-gray-400 line-clamp-2 mb-4 flex-1">
                            {{ $course->description ?? 'No description provided.' }}
                        </p>

                        <!-- Meta Info -->
                        <div class="space-y-2 mt-auto">
                            <!-- Enrollment Type -->
                            <div class="flex items-center justify-between text-sm">
                                <span class="flex items-center text-gray-500 dark:text-gray-400">
                                    <x-heroicon-o-globe-alt class="w-4 h-4 mr-2" />
                                    Access
                                </span>
                                <span class="font-medium text-gray-900 dark:text-white">
                                    {{ \App\Models\Course::enrollmentTypeLabel($course->enrollment_type) }}
                                </span>
                            </div>

                            <!-- Duration -->
                            @if($course->start_date && $course->end_date)
                            <div class="flex items-center justify-between text-sm">
                                <span class="flex items-center text-gray-500 dark:text-gray-400">
                                    <x-heroicon-o-calendar class="w-4 h-4 mr-2" />
                                    Duration
                                </span>
                                <span class="font-medium text-gray-900 dark:text-white">
                                    {{ $course->start_date->format('M d, Y') }} - {{ $course->end_date->format('M d, Y') }}
                                </span>
                            </div>
                            @endif
                        </div>
                    </div>

                    <!-- Card Footer Actions -->
                    <div class="px-6 py-4 border-t border-gray-100 dark:border-slate-700/50 flex items-center justify-between bg-gray-50 dark:bg-slate-800/80">
                        <div class="text-xs font-medium text-slate-500 dark:text-slate-400 flex items-center">
                            @if($course->institutes->count() > 0)
                                <span class="flex -space-x-2 mr-2">
                                    @foreach($course->institutes->take(3) as $institute)
                                        <div class="w-6 h-6 rounded-full bg-indigo-100 dark:bg-indigo-900/50 border-2 border-white dark:border-slate-800 flex items-center justify-center text-[10px] font-bold text-indigo-600 dark:text-indigo-400 z-10" title="{{ $institute->name }}">
                                            {{ substr($institute->name, 0, 1) }}
                                        </div>
                                    @endforeach
                                    @if($course->institutes->count() > 3)
                                        <div class="w-6 h-6 rounded-full bg-slate-100 dark:bg-slate-700 border-2 border-white dark:border-slate-800 flex items-center justify-center text-[10px] font-bold text-slate-600 dark:text-slate-300 z-0">
                                            +{{ $course->institutes->count() - 3 }}
                                        </div>
                                    @endif
                                </span>
                                {{ $course->institutes->count() }} Institutes
                            @else
                                No linked institutes
                            @endif
                        </div>
                        <div class="flex gap-2">
                            <a href="{{ \App\Filament\Resources\Courses\CourseResource::getUrl('edit', ['record' => $course]) }}" class="text-xs font-bold text-white bg-slate-900 hover:bg-indigo-600 dark:bg-indigo-600 dark:hover:bg-indigo-500 px-4 py-2 rounded-lg transition-all shadow-sm">
                                Edit Course
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full bg-white dark:bg-slate-800/40 backdrop-blur-sm rounded-2xl border border-gray-200 dark:border-slate-700/50 p-12 text-center">
                    <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-gray-50 dark:bg-slate-800 mb-4">
                        <x-heroicon-o-book-open class="w-8 h-8 text-gray-400" />
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-1">No courses found</h3>
                    <p class="text-gray-500 dark:text-gray-400 text-sm">Try adjusting your search or filters.</p>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        <div class="mt-6">
            {{ $this->courses->links() }}
        </div>
    </div>
</x-filament-panels::page>
