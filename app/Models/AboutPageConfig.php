<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AboutPageConfig extends Model
{
    protected $fillable = [
        'overview_image',
        'overview_badge_year',
        'overview_badge_caption',
        'overview_tag',
        'overview_title',
        'overview_body',
        'overview_quote',
        'vision_pill',
        'vision_title',
        'vision_lead',
        'vision_bg_image',
        'milestones_tag',
        'milestones_title',
        'directors_tag',
        'directors_title',
        'directors_lead',
        'promoter_tag',
        'promoter_title',
        'promoter_lead',
        'promoter_body',
        'promoter_credentials_label',
        'tete_pill',
        'tete_title',
        'tete_lead',
        'tete_image',
        'tete_quote_tag',
        'tete_quote',
        'tete_quote_author',
        'showcase_tag',
        'showcase_title',
        'showcase_subtitle',
        'showcase_description',
        'showcase_cta_text',
        'showcase_image',
    ];
}
