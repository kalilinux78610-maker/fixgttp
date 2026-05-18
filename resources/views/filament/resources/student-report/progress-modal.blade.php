<div class="space-y-6">
    <!-- Student Header -->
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
                    <span><strong>Academic Year:</strong> 2024-25</span>
                @else
                    <span><strong>College Name:</strong> {{ $student->school?->name }}</span>
                    <span><strong>Enrollment Number:</strong> {{ $student->admission_number }}</span>
                    <span><strong>Program:</strong> {{ $student->program }}</span>
                    <span><strong>Department:</strong> {{ $student->department }}</span>
                    <span><strong>Semester:</strong> {{ $student->semester }}</span>
                    <span><strong>Academic Year:</strong> 2024-25</span>
                @endif
            </div>
        </div>
    </div>

    <!-- Courses Progress -->
    @foreach($courses as $course)
        @php
            $progress = $course->calculateProgress($student->user_id);
            $modules = $course->modules;
        @endphp
        <div class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-xl overflow-hidden shadow-sm">
            <div class="p-4 bg-gray-50 dark:bg-gray-800 flex flex-col md:flex-row justify-between md:items-center gap-4 border-b border-gray-100 dark:border-gray-700">
                <div>
                    <h3 class="font-bold text-lg text-primary-600">{{ $course->title }}</h3>
                    <p class="text-xs text-gray-500 mt-1">Course Progress: {{ $progress }}%</p>
                </div>
                <div class="flex items-center space-x-3">
                    <div class="w-48 bg-gray-200 rounded-full h-3 dark:bg-gray-700">
                        <div class="bg-primary-600 h-3 rounded-full transition-all duration-500" style="width: {{ $progress }}%"></div>
                    </div>
                </div>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="text-xs text-gray-500 uppercase bg-gray-50/50 dark:bg-gray-800/50">
                        <tr>
                            <th class="px-6 py-3">Module Name</th>
                            <th class="px-6 py-3 text-center">Status</th>
                            <th class="px-6 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                        @foreach($modules as $module)
                            @php
                                $submission = $student->user->studentProgress()
                                    ->where('module_id', $module->id)
                                    ->first();
                            @endphp
                            <tr class="hover:bg-gray-50/50 dark:hover:bg-gray-800/50 transition-colors">
                                <td class="px-6 py-4 font-medium">{{ $module->title }}</td>
                                <td class="px-6 py-4 text-center">
                                    @if($submission)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                            {{ $submission->status === 'approved' ? 'bg-green-100 text-green-800' : ($submission->status === 'rejected' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') }}">
                                            {{ ucfirst($submission->status) }}
                                        </span>
                                    @else
                                        <span class="text-gray-300 dark:text-gray-600">—</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right">
                                    @if($submission && $submission->file_path)
                                        <div class="flex justify-end items-center space-x-2">
                                            @if($submission->status !== 'approved')
                                                <a href="{{ asset('storage/' . $submission->file_path) }}" target="_blank" 
                                                   wire:click="approveSubmission({{ $submission->id }})"
                                                   class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg shadow-sm text-xs font-bold transition-all flex items-center">
                                                    <svg class="w-3.5 h-3.5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                                    View & Approve
                                                </a>
                                            @else
                                                <a href="{{ asset('storage/' . $submission->file_path) }}" target="_blank" 
                                                   class="px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded-lg shadow-sm text-xs font-bold transition-all flex items-center">
                                                    <svg class="w-3.5 h-3.5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                                    View Proof
                                                </a>
                                            @endif
                                            
                                            @if($submission->status !== 'rejected')
                                                <button type="button" 
                                                        wire:click="rejectSubmission({{ $submission->id }})"
                                                        class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg shadow-sm text-xs font-bold transition-all flex items-center">
                                                    <svg class="w-3.5 h-3.5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                                    Reject
                                                </button>
                                            @endif
                                        </div>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endforeach
</div>
