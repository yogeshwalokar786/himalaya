<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    protected $fillable = [
        'author_name',
        'author_initials',
        'role_project',
        'quote',
        'rating',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'rating' => 'integer',
        'sort_order' => 'integer',
        'is_active' => 'boolean',
    ];

    public function getDisplayInitialsAttribute(): string
    {
        $custom = strtoupper(trim((string) $this->author_initials));
        if ($custom !== '') {
            return substr($custom, 0, 3);
        }

        $words = preg_split('/\s+/', trim((string) $this->author_name)) ?: [];
        $letters = '';
        foreach ($words as $w) {
            $clean = preg_replace('/[^A-Za-z]/', '', $w);
            if ($clean !== '' && ! in_array(strtolower($clean), ['dr', 'mr', 'mrs', 'ms'], true)) {
                $letters .= strtoupper($clean[0]);
            }
            if (strlen($letters) >= 2) {
                break;
            }
        }

        return $letters !== '' ? $letters : 'HI';
    }
}
