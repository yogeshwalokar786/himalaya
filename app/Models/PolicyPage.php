<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PolicyPage extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'subtitle',
        'content',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'canonical_url',
        'og_title',
        'og_description',
        'og_image',
        'robots',
        'show_in_footer',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'show_in_footer' => 'boolean',
        'sort_order' => 'integer',
        'is_active' => 'boolean',
    ];
}
