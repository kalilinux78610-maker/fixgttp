<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;

use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProjectStudent extends Pivot
{
    use SoftDeletes;

    protected $table = 'project_student';

    protected $fillable = [
        'project_id',
        'student_id',
        'status',
        'submission_notes',
        'submission_file',
        'submitted_at',
        'reviewed_at',
        'reviewed_by',
        'feedback',
        'grade',
    ];

    protected $casts = [
        'submitted_at' => 'datetime',
        'reviewed_at'  => 'datetime',
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}