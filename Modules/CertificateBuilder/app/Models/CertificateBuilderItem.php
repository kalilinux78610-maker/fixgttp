<?php

namespace Modules\CertificateBuilder\App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CertificateBuilderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'certificate_builder_id',
        'element_id',
        'element_type',
        'text_content',
        'image_path',
        'font_family',
        'font_size',
        'font_style',
        'font_weight',
        'color',
        'text_align',
        'x_position',
        'y_position',
        'width',
        'height',
        'rotation',
        'z_index',
        'text_decoration',
        'is_locked',
    ];

    public function certificateBuilder()
    {
        return $this->belongsTo(CertificateBuilder::class);
    }
}
