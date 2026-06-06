<?php

namespace App\Models;
use App\Traits\Auditable;

use Illuminate\Database\Eloquent\Model;

class McqOption extends Model
{
    use Auditable;
    protected $fillable = [
        'question_id',
        'option_text',
        'is_correct',
        'order',
    ];

    public $timestamps = false;

    public function question()
    {
        return $this->belongsTo(McqQuestion::class, 'question_id');
    }
}
