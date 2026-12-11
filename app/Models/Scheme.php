<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Scheme extends Model
{
    public const STYLES = [
        'auto' => 'Auto (Generated)',
        'monogram' => 'Monogram + Title',
        'serif' => 'Classic Serif',
        'bold_box' => 'Bold Boxed',
        'serif_italic' => 'Italic Serif',
        'outline_badge' => 'Outlined Badge',
        'tracked' => 'Tracked Uppercase',
    ];

    protected $fillable = [
        'name',
        'design_style',
        'subtitle',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'sort_order' => 'integer',
        'is_active' => 'boolean',
    ];

    public function getMonogramAttribute(): string
    {
        $words = preg_split('/\s+/', trim((string) $this->name)) ?: [];
        $letters = '';
        foreach ($words as $w) {
            $clean = preg_replace('/[^A-Za-z0-9]/', '', $w);
            if ($clean !== '') {
                $letters .= strtoupper($clean[0]);
            }
            if (strlen($letters) >= 2) {
                break;
            }
        }

        return $letters !== '' ? $letters : 'HI';
    }
}
