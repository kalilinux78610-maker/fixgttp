@if($mcqPassed ?? false)
    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
        Passed (MCQ)
    </span>
@elseif($submission)
    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
        {{ $submission->status === 'approved' ? 'bg-green-100 text-green-800' : ($submission->status === 'rejected' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') }}">
        {{ ucfirst($submission->status) }}
    </span>
@else
    <span class="text-gray-300 dark:text-gray-600">—</span>
@endif
