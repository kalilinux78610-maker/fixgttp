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
                'reviewed_by' => auth()->id(),
                'reviewed_at' => now(),
            ]);
            $this->notify('success', 'Submission approved successfully.');
        }
    }

    public function rejectSubmission($submissionId)
    {
        $submission = \App\Models\StudentProgress::find($submissionId);
        if ($submission) {
            $submission->update([
                'status' => 'rejected',
                'reviewed_by' => auth()->id(),
                'reviewed_at' => now(),
            ]);
            $this->notify('danger', 'Submission rejected.');
        }
    }
}
