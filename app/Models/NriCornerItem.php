<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NriCornerItem extends Model
{
    protected $fillable = [
        'section',
        'group_key',
        'group_label',
        'label',
        'title',
        'body',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }
}
