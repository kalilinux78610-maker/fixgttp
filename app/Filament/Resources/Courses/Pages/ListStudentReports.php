<?php

namespace App\Filament\Resources\Courses\Pages;

use App\Filament\Resources\Courses\StudentReportResource;
use Filament\Resources\Pages\ListRecords;

class ListStudentReports extends ListRecords
{
    protected static string $resource = StudentReportResource::class;

    public function approveSubmission($submissionId)
    {
        $submission = \App\Models\StudentProgress::find($submissionId);
        if ($submission) {
            $submission->update([
                'status' => 'approved',
                'reviewed_by' => \Illuminate\Support\Facades\Auth::id(),
                'reviewed_at' => now(),
            ]);
            \Filament\Notifications\Notification::make()
                ->title('Submission approved successfully.')
                ->success()
                ->send();
        }
    }

    public function rejectSubmission($submissionId)
    {
        $submission = \App\Models\StudentProgress::find($submissionId);
        if ($submission) {
            $submission->update([
                'status' => 'rejected',
                'reviewed_by' => \Illuminate\Support\Facades\Auth::id(),
                'reviewed_at' => now(),
            ]);
            \Filament\Notifications\Notification::make()
                ->title('Submission rejected.')
                ->danger()
                ->send();
        }
    }
}
