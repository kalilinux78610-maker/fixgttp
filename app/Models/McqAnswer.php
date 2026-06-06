<?php

namespace App\Models;
use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Model;

class McqAnswer extends Model
{
    use Auditable;
    protected $fillable = [
        'attempt_id',
        'question_id',
        'selected_option_ids',
        'is_correct',
    ];

    public $timestamps = false;

    protected $casts = [
        'selected_option_ids' => 'array',
    ];

    public function attempt()
    {
        return $this->belongsTo(McqAttempt::class, 'attempt_id');
    }

    public function question()
    {
        return $this->belongsTo(McqQuestion::class, 'question_id');
    }
}
