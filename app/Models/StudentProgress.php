<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentProgress extends Model
{
    protected $fillable = [
        'user_id',
        'course_id',
        'module_id',
        'criteria_id',
        'status',
        'submitted_value',
        'file_path',
        'admin_note',
        'reviewed_by',
        'reviewed_at',
        'submitted_at',
    ];

    protected $table = 'student_progress';

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function module()
    {
        return $this->belongsTo(Module::class);
    }

    public function criteria()
    {
        return $this->belongsTo(ModuleCriteria::class, 'criteria_id');
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}
