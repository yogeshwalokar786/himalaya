<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'stage',
        'status_pill',
        'badge_label',
        'short_description',
        'subtitle',
        'overview_text',
        'hero_image',
        'brochure_path',
        'location',
        'config',
        'floors',
        'flats_per_floor',
        'parking',
        'status_year',
        'rera_number',
        'rera_url',
        'map_lat',
        'map_lng',
        'pillars',
        'amenities',
        'spatial_layouts',
        'gallery',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'canonical_url',
        'og_title',
        'og_description',
        'og_image',
        'robots',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'pillars' => 'array',
            'amenities' => 'array',
            'spatial_layouts' => 'array',
            'gallery' => 'array',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
            'map_lat' => 'float',
            'map_lng' => 'float',
        ];
    }
}
