@php
    use App\Models\Submodule;
@endphp
<div class="space-y-6">
    {{-- Student Profile Header --}}
    <div class="flex flex-col sm:flex-row items-center sm:items-start space-y-4 sm:space-y-0 sm:space-x-6 p-6 bg-white dark:bg-gray-900 rounded-xl ring-1 ring-gray-950/5 dark:ring-white/10 shadow-sm">
        <img src="{{ $student->image ? asset('storage/' . $student->image) : 'https://ui-avatars.com/api/?name=' . urlencode($student->user->name) }}"
             class="w-24 h-24 rounded-full object-cover ring-4 ring-primary-50 dark:ring-primary-900/50 shadow-sm">
        <div class="flex-1 w-full text-center sm:text-left">
            <h2 class="text-2xl font-bold text-gray-950 dark:text-white tracking-tight">{{ $student->user->name }}</h2>
            <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm text-gray-600 dark:text-gray-400">
                @if(strtolower($student->institute) === 'school')
                    <div class="flex flex-col"><span class="text-xs font-medium text-gray-500 uppercase tracking-wider">School Name</span><span class="font-medium text-gray-950 dark:text-white">{{ $student->school?->name }}</span></div>
                    <div class="flex flex-col"><span class="text-xs font-medium text-gray-500 uppercase tracking-wider">Roll Number</span><span class="font-medium text-gray-950 dark:text-white">{{ $student->roll_number }}</span></div>
                    <div class="flex flex-col"><span class="text-xs font-medium text-gray-500 uppercase tracking-wider">Class</span><span class="font-medium text-gray-950 dark:text-white">{{ $student->schoolClass?->name }}</span></div>
                    <div class="flex flex-col"><span class="text-xs font-medium text-gray-500 uppercase tracking-wider">Section</span><span class="font-medium text-gray-950 dark:text-white">{{ $student->section }}</span></div>
                @else
                    <div class="flex flex-col"><span class="text-xs font-medium text-gray-500 uppercase tracking-wider">College Name</span><span class="font-medium text-gray-950 dark:text-white">{{ $student->school?->name }}</span></div>
                    <div class="flex flex-col"><span class="text-xs font-medium text-gray-500 uppercase tracking-wider">Enrollment Number</span><span class="font-medium text-gray-950 dark:text-white">{{ $student->admission_number }}</span></div>
                    <div class="flex flex-col"><span class="text-xs font-medium text-gray-500 uppercase tracking-wider">Program</span><span class="font-medium text-gray-950 dark:text-white">{{ $student->program }}</span></div>
                    <div class="flex flex-col"><span class="text-xs font-medium text-gray-500 uppercase tracking-wider">Semester / Dept</span><span class="font-medium text-gray-950 dark:text-white">{{ $student->semester }} ({{ $student->department }})</span></div>
                @endif
            </div>
        </div>
    </div>

    @forelse($courses as $course)
        @php
            $progress = $course->calculateProgress($student->user_id);
            $modules = $course->modules;
        @endphp
        <div class="bg-white dark:bg-gray-900 rounded-xl overflow-hidden ring-1 ring-gray-950/5 dark:ring-white/10 shadow-sm transition-all hover:shadow-md">
            {{-- Course Progress Header --}}
            <div class="p-5 bg-gray-50/80 dark:bg-gray-800/80 flex flex-col md:flex-row justify-between md:items-center gap-4 border-b border-gray-100 dark:border-gray-800">
                <div class="flex-1">
                    <h3 class="font-semibold text-lg text-gray-950 dark:text-white">{{ $course->title }}</h3>
                    <div class="flex items-center gap-2 mt-1">
                        <span class="inline-flex items-center rounded-md bg-primary-50 px-2 py-1 text-xs font-medium text-primary-700 ring-1 ring-inset ring-primary-700/10 dark:bg-primary-400/10 dark:text-primary-400 dark:ring-primary-400/30">Course Progress</span>
                        <span class="text-sm font-medium text-gray-700 dark:text-gray-300">{{ $progress }}%</span>
                    </div>
                </div>
                <div class="w-full md:w-64 bg-gray-200 dark:bg-gray-700 rounded-full h-2.5 overflow-hidden ring-1 ring-inset ring-gray-950/10 dark:ring-white/10">
                    <div class="bg-primary-600 h-2.5 rounded-full transition-all duration-700 ease-out" @style(["width: {$progress}%"])></div>
                </div>
            </div>

            {{-- Modules Table --}}
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="text-xs text-gray-600 dark:text-gray-300 uppercase bg-white dark:bg-gray-900 border-b border-gray-200 dark:border-gray-800 font-semibold tracking-wider">
                        <tr>
                            <th class="px-6 py-4">Unit / Session</th>
                            <th class="px-6 py-4 text-center">Type</th>
                            <th class="px-6 py-4 text-center">Status</th>
                            <th class="px-6 py-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-800/60">
                        @foreach($modules as $module)
                            @php
                                $criterias = $module->criterias ?? collect();
                            @endphp

                            @if($module->use_submodules)
                                <tr class="bg-gray-50/50 dark:bg-gray-800/40">
                                    <td class="px-6 py-3.5 font-semibold text-gray-900 dark:text-gray-100" colspan="4">
                                        {{ $module->title }}
                                        <span class="ml-2 text-xs font-medium text-gray-500 bg-white dark:bg-gray-900 px-2 py-0.5 rounded-md border border-gray-200 dark:border-gray-700">
                                            {{ $module->submodules->count() }} sessions{{ $criterias->isNotEmpty() ? ', graded criteria' : '' }}
                                        </span>
                                    </td>
                                </tr>

                                @forelse($module->submodules->sortBy('order') as $submodule)
                                    @if($criterias->isNotEmpty())
                                        @foreach($criterias as $criteria)
                                            @php
                                                $submissionKey = 'submodule:' . $submodule->id . ':criteria:' . $criteria->id;
                                                $submission = $submissions[$submissionKey] ?? null;
                                                $isMcqPassed = ($submodule->type === 'mcq_test') && isset($mcqPassed['submodule:' . $submodule->id]);
                                            @endphp
                                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-colors">
                                                <td class="px-6 py-4 pl-10">
                                                    <div class="flex items-start">
                                                        <span class="text-gray-300 dark:text-gray-600 mr-3 mt-0.5">↳</span>
                                                        <div>
                                                            <div class="font-medium text-gray-900 dark:text-gray-200">{{ $submodule->title }}</div>
                                                            <div class="text-xs text-gray-500 mt-1">{{ $criteria->label }}</div>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="px-6 py-4 text-center">
                                                    <span class="inline-flex items-center rounded-md bg-gray-50 px-2 py-1 text-xs font-medium text-gray-600 ring-1 ring-inset ring-gray-500/10 dark:bg-gray-400/10 dark:text-gray-400 dark:ring-gray-400/20">
                                                        {{ Submodule::typeOptions()[$submodule->type] ?? $submodule->type }}
                                                    </span>
                                                </td>
                                                <td class="px-6 py-4 text-center">
                                                    @include('filament.resources.student-report.partials.submission-status', [
                                                        'submission' => $submission,
                                                        'mcqPassed' => $isMcqPassed,
                                                    ])
                                                </td>
                                                <td class="px-6 py-4 text-right">
                                                    @include('filament.resources.student-report.partials.submission-actions', ['submission' => $submission])
                                                </td>
                                            </tr>
                                        @endforeach
                                    @else
                                        @php
                                            $submission = $submissions['submodule:' . $submodule->id] ?? null;
                                            $isMcqPassed = ($submodule->type === 'mcq_test') && isset($mcqPassed['submodule:' . $submodule->id]);
                                        @endphp
                                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-colors">
                                            <td class="px-6 py-4 pl-10">
                                                <div class="flex items-center">
                                                    <span class="text-gray-300 dark:text-gray-600 mr-3">↳</span>
                                                    <span class="font-medium text-gray-900 dark:text-gray-200">{{ $submodule->title }}</span>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 text-center">
                                                <div class="flex flex-col items-center gap-1">
                                                    <span class="inline-flex items-center rounded-md bg-gray-50 px-2 py-1 text-xs font-medium text-gray-600 ring-1 ring-inset ring-gray-500/10 dark:bg-gray-400/10 dark:text-gray-400 dark:ring-gray-400/20">
                                                        {{ Submodule::typeOptions()[$submodule->type] ?? $submodule->type }}
                                                    </span>
                                                    @if($submodule->delivery_mode)
                                                        <span class="text-[10px] text-gray-400 uppercase tracking-wider">{{ Submodule::deliveryModeOptions()[$submodule->delivery_mode] ?? '' }}</span>
                                                    @endif
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 text-center">
                                                @include('filament.resources.student-report.partials.submission-status', [
                                                    'submission' => $submission,
                                                    'mcqPassed' => $isMcqPassed,
                                                ])
                                            </td>
                                            <td class="px-6 py-4 text-right">
                                                @include('filament.resources.student-report.partials.submission-actions', ['submission' => $submission])
                                            </td>
                                        </tr>
                                    @endif
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-6 py-4 pl-10 text-gray-400 dark:text-gray-500 italic text-sm">No sessions defined for this unit.</td>
                                    </tr>
                                @endforelse
                            @elseif($criterias->isNotEmpty())
                                <tr class="bg-gray-50/50 dark:bg-gray-800/40">
                                    <td class="px-6 py-3.5 font-semibold text-gray-900 dark:text-gray-100" colspan="4">
                                        {{ $module->title }}
                                        <span class="ml-2 text-xs font-medium text-gray-500 bg-white dark:bg-gray-900 px-2 py-0.5 rounded-md border border-gray-200 dark:border-gray-700">(graded criteria)</span>
                                    </td>
                                </tr>
                                @foreach($criterias as $criteria)
                                    @php
                                        $submission = $submissions['criteria:' . $criteria->id] ?? null;
                                    @endphp
                                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-colors">
                                        <td class="px-6 py-4 pl-10">
                                            <div class="flex items-center">
                                                <span class="text-gray-300 dark:text-gray-600 mr-3">↳</span>
                                                <span class="font-medium text-gray-900 dark:text-gray-200">{{ $criteria->label }}</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 text-center text-xs text-gray-500">{{ $criteria->input_type }}</td>
                                        <td class="px-6 py-4 text-center">
                                            @include('filament.resources.student-report.partials.submission-status', ['submission' => $submission])
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            @include('filament.resources.student-report.partials.submission-actions', ['submission' => $submission])
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                @php
                                    $submission = $submissions['module:' . $module->id] ?? null;
                                    $isMcq = $module->type === 'mcq_test' || $module->mcq_enabled;
                                    $mcqPassedRow = $isMcq && isset($mcqPassed['module:' . $module->id]);
                                @endphp
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-colors">
                                    <td class="px-6 py-4 font-semibold text-gray-900 dark:text-gray-100">{{ $module->title }}</td>
                                    <td class="px-6 py-4 text-center">
                                        <span class="inline-flex items-center rounded-md bg-gray-50 px-2 py-1 text-xs font-medium text-gray-600 ring-1 ring-inset ring-gray-500/10 dark:bg-gray-400/10 dark:text-gray-400 dark:ring-gray-400/20">
                                            {{ $module->type ? (Submodule::typeOptions()[$module->type] ?? $module->type) : '—' }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        @include('filament.resources.student-report.partials.submission-status', [
                                            'submission' => $submission,
                                            'mcqPassed' => $mcqPassedRow,
                                        ])
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        @include('filament.resources.student-report.partials.submission-actions', ['submission' => $submission])
                                    </td>
                                </tr>
                            @endif
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @empty
        <div class="p-8 text-center bg-white dark:bg-gray-900 rounded-xl ring-1 ring-gray-950/5 dark:ring-white/10 shadow-sm">
            <x-heroicon-o-academic-cap class="mx-auto h-12 w-12 text-gray-300 dark:text-gray-600 mb-4" />
            <p class="text-gray-500 dark:text-gray-400 text-sm font-medium">No published courses are available for this student.</p>
        </div>
    @endforelse
</div>
