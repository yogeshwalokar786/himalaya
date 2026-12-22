<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NriCornerConfig extends Model
{
    protected $fillable = [
        'guide_tag',
        'guide_title',
        'steps_tag',
        'steps_title',
        'steps_lead',
        'faqs_tag',
        'faqs_title',
        'faqs_lead',
        'cta_tag',
        'cta_title',
        'cta_wa_text',
        'cta_wa_message',
        'cta_secondary_text',
    ];
}
