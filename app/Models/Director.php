<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Director extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'role',
        'badge',
        'kicker',
        'subtitle',
        'credentials',
        'short_bio',
        'full_bio',
        'image',
        'facts',
        'highlights_title',
        'highlights',
        'quote',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'facts' => 'array',
        'highlights' => 'array',
        'sort_order' => 'integer',
        'is_active' => 'boolean',
    ];
}
