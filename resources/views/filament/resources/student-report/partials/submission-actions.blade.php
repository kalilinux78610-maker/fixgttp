@if($submission)
    <div class="flex justify-end items-center space-x-2">
        @if($submission->file_path)
            <a href="{{ asset('storage/' . $submission->file_path) }}" target="_blank"
               class="px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded-lg shadow-sm text-xs font-bold transition-all inline-flex items-center">
                View Proof
            </a>
        @endif

        @if($submission->status !== 'approved')
            <button type="button"
                    wire:click="approveSubmission({{ $submission->id }})"
                    class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg shadow-sm text-xs font-bold transition-all">
                Approve
            </button>
        @endif

        @if($submission->status !== 'rejected')
            <button type="button"
                    wire:click="rejectSubmission({{ $submission->id }})"
                    class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg shadow-sm text-xs font-bold transition-all">
                Reject
            </button>
        @endif
    </div>
@endif
