<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class McqQuestion extends Model
{
    protected $fillable = [
        'module_id',
        'question_text',
        'question_image',
        'explanation',
        'points',
        'order',
    ];

    public $timestamps = false;

    public function module()
    {
        return $this->belongsTo(Module::class);
    }

    public function options()
    {
        return $this->hasMany(McqOption::class, 'question_id')->orderBy('order');
    }

    public function answers()
    {
        return $this->hasMany(McqAnswer::class, 'question_id');
    }
}
