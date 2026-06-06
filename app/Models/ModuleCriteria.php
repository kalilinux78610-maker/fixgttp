<?php

namespace App\Models;
use App\Traits\Auditable;


use Illuminate\Database\Eloquent\Model;

class ModuleCriteria extends Model
{
    use Auditable;
    protected $fillable = [
        'module_id',
        'label',
        'input_type',
        'is_required',
        'needs_approval',
        'helper_text',
        'external_url',
        'accepted_file_types',
        'max_file_size_mb',
        'order',
    ];

    public $timestamps = false;

    public function module()
    {
        return $this->belongsTo(Module::class);
    }

    public function studentProgress()
    {
        return $this->hasMany(StudentProgress::class, 'criteria_id');
    }
}
