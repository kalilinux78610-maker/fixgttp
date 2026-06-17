@php
    use App\Models\Submodule;
@endphp
<div class="space-y-6">
    <div class="flex items-center space-x-4 p-4 bg-gray-50 dark:bg-gray-800 rounded-xl border border-gray-100 dark:border-gray-700">
        <img src="{{ $student->image ? asset('storage/' . $student->image) : 'https://ui-avatars.com/api/?name=' . urlencode($student->user->name) }}"
             class="w-24 h-24 rounded-full object-cover border-2 border-primary-500 shadow-sm">
        <div class="flex-1">
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white">{{ $student->user->name }}</h2>
            <div class="text-sm text-gray-500 dark:text-gray-400 grid grid-cols-2 gap-x-6 gap-y-2 mt-2">
                @if(strtolower($student->institute) === 'school')
                    <span><strong>School Name:</strong> {{ $student->school?->name }}</span>
                    <span><strong>Roll Number:</strong> {{ $student->roll_number }}</span>
                    <span><strong>Class Name:</strong> {{ $student->schoolClass?->name }}</span>
                    <span><strong>Section:</strong> {{ $student->section }}</span>
                @else
                    <span><strong>College Name:</strong> {{ $student->school?->name }}</span>
                    <span><strong>Enrollment Number:</strong> {{ $student->admission_number }}</span>
                    <span><strong>Program:</strong> {{ $student->program }}</span>
                    <span><strong>Department:</strong> {{ $student->department }}</span>
                    <span><strong>Semester:</strong> {{ $student->semester }}</span>
                @endif
            </div>
        </div>
    </div>

    @forelse($courses as $course)
        @php
            $progress = $course->calculateProgress($student->user_id);
            $modules = $course->modules;
        @endphp
        <div class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-xl overflow-hidden shadow-sm">
            <div class="p-4 bg-gray-50 dark:bg-gray-800 flex flex-col md:flex-row justify-between md:items-center gap-4 border-b border-gray-100 dark:border-gray-700">
                <div>
                    <h3 class="font-bold text-lg text-primary-600">{{ $course->title }}</h3>
                    <p class="text-xs text-gray-500 mt-1">Course progress: {{ $progress }}%</p>
                </div>
                <div class="w-48 bg-gray-200 rounded-full h-3 dark:bg-gray-700">
                    <div class="bg-primary-600 h-3 rounded-full transition-all duration-500" @style(["width: {$progress}%"])></div>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="text-xs text-gray-500 uppercase bg-gray-50/50 dark:bg-gray-800/50">
                        <tr>
                            <th class="px-6 py-3">Unit / Session</th>
                            <th class="px-6 py-3 text-center">Type</th>
                            <th class="px-6 py-3 text-center">Status</th>
                            <th class="px-6 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                        @foreach($modules as $module)
                            @php
                                $criterias = $module->criterias ?? collect();
                            @endphp

                            @if($module->use_submodules)
                                <tr class="bg-gray-50/30 dark:bg-gray-800/30">
                                    <td class="px-6 py-3 font-semibold text-gray-700 dark:text-gray-200" colspan="4">
                                        {{ $module->title }}
                                        <span class="ml-2 text-xs font-normal text-gray-500">
                                            ({{ $module->submodules->count() }} sessions{{ $criterias->isNotEmpty() ? ', graded criteria' : '' }})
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
                                            <tr class="hover:bg-gray-50/50 dark:hover:bg-gray-800/50 transition-colors">
                                                <td class="px-6 py-3 pl-10">
                                                    <span class="text-gray-400 mr-2">↳</span>{{ $submodule->title }}
                                                    <span class="block text-xs text-gray-500 mt-0.5">{{ $criteria->label }}</span>
                                                </td>
                                                <td class="px-6 py-3 text-center text-xs">
                                                    {{ Submodule::typeOptions()[$submodule->type] ?? $submodule->type }}
                                                </td>
                                                <td class="px-6 py-3 text-center">
                                                    @include('filament.resources.student-report.partials.submission-status', [
                                                        'submission' => $submission,
                                                        'mcqPassed' => $isMcqPassed,
                                                    ])
                                                </td>
                                                <td class="px-6 py-3 text-right">
                                                    @include('filament.resources.student-report.partials.submission-actions', ['submission' => $submission])
                                                </td>
                                            </tr>
                                        @endforeach
                                    @else
                                        @php
                                            $submission = $submissions['submodule:' . $submodule->id] ?? null;
                                            $isMcqPassed = ($submodule->type === 'mcq_test') && isset($mcqPassed['submodule:' . $submodule->id]);
                                        @endphp
                                        <tr class="hover:bg-gray-50/50 dark:hover:bg-gray-800/50 transition-colors">
                                            <td class="px-6 py-3 pl-10">
                                                <span class="text-gray-400 mr-2">↳</span>{{ $submodule->title }}
                                            </td>
                                            <td class="px-6 py-3 text-center text-xs">
                                                {{ Submodule::typeOptions()[$submodule->type] ?? $submodule->type }}
                                                <span class="block text-gray-400">{{ Submodule::deliveryModeOptions()[$submodule->delivery_mode] ?? '' }}</span>
                                            </td>
                                            <td class="px-6 py-3 text-center">
                                                @include('filament.resources.student-report.partials.submission-status', [
                                                    'submission' => $submission,
                                                    'mcqPassed' => $isMcqPassed,
                                                ])
                                            </td>
                                            <td class="px-6 py-3 text-right">
                                                @include('filament.resources.student-report.partials.submission-actions', ['submission' => $submission])
                                            </td>
                                        </tr>
                                    @endif
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-6 py-3 pl-10 text-gray-400 italic">No sessions defined for this unit.</td>
                                    </tr>
                                @endforelse
                            @elseif($criterias->isNotEmpty())
                                <tr class="bg-gray-50/30 dark:bg-gray-800/30">
                                    <td class="px-6 py-3 font-semibold text-gray-700 dark:text-gray-200" colspan="4">
                                        {{ $module->title }}
                                        <span class="ml-2 text-xs font-normal text-gray-500">(graded criteria)</span>
                                    </td>
                                </tr>
                                @foreach($criterias as $criteria)
                                    @php
                                        $submission = $submissions['criteria:' . $criteria->id] ?? null;
                                    @endphp
                                    <tr class="hover:bg-gray-50/50 dark:hover:bg-gray-800/50 transition-colors">
                                        <td class="px-6 py-3 pl-10">
                                            <span class="text-gray-400 mr-2">↳</span>{{ $criteria->label }}
                                        </td>
                                        <td class="px-6 py-3 text-center text-xs">{{ $criteria->input_type }}</td>
                                        <td class="px-6 py-3 text-center">
                                            @include('filament.resources.student-report.partials.submission-status', ['submission' => $submission])
                                        </td>
                                        <td class="px-6 py-3 text-right">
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
                                <tr class="hover:bg-gray-50/50 dark:hover:bg-gray-800/50 transition-colors">
                                    <td class="px-6 py-4 font-medium">{{ $module->title }}</td>
                                    <td class="px-6 py-4 text-center text-xs">
                                        {{ $module->type ? (Submodule::typeOptions()[$module->type] ?? $module->type) : '—' }}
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
        <p class="text-gray-500 text-sm">No published courses are available for this student.</p>
    @endforelse
</div>
