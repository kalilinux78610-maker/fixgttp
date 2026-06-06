<?php

namespace App\Models;
use App\Traits\Auditable;


use Illuminate\Database\Eloquent\Model;

class McqQuestion extends Model
{
    use Auditable;
    protected $fillable = [
        'module_id',
        'submodule_id',
        'question_text',
        'question_image',
        'explanation',
        'points',
        'order',
    ];

    public $timestamps = false;

    protected static function booted(): void
    {
        static::creating(function (McqQuestion $question): void {
            if ($question->submodule_id && ! $question->module_id) {
                $question->module_id = Submodule::query()
                    ->whereKey($question->submodule_id)
                    ->value('module_id');
            }
        });
    }

    public function module()
    {
        return $this->belongsTo(Module::class);
    }

    public function submodule()
    {
        return $this->belongsTo(Submodule::class);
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
