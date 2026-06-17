<?php

namespace Modules\CertificateBuilder\App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Course;

class CertificateBuilder extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'background',
    ];

    public function items()
    {
        return $this->hasMany(CertificateBuilderItem::class);
    }

    public function courses()
    {
        return $this->hasMany(Course::class);
    }
}
