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
        'quote',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'facts' => 'array',
        'sort_order' => 'integer',
        'is_active' => 'boolean',
    ];
}
