<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HeroSlide extends Model
{
    protected $fillable = [
        'media_type',
        'eyebrow',
        'title',
        'subtitle',
        'video_path',
        'image_path',
        'primary_btn_text',
        'primary_btn_url',
        'primary_btn_color',
        'secondary_btn_text',
        'secondary_btn_url',
        'secondary_btn_color',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }
}
