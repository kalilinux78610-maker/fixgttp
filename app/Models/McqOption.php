<?php

namespace App\Models;
use App\Traits\Auditable;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class McqOption extends Model
{
    use SoftDeletes;

    use Auditable;
    protected $fillable = [
        'question_id',
        'option_text',
        'is_correct',
        'order',
    ];

    protected $casts = [];


    public $timestamps = false;

    public function question()
    {
        return $this->belongsTo(McqQuestion::class, 'question_id');
    }
}
