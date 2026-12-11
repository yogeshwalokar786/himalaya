<?php

namespace Database\Seeders;

use App\Models\HeroSlide;
use Illuminate\Database\Seeder;

class HeroSlideSeeder extends Seeder
{
    public function run(): void
    {
        HeroSlide::updateOrCreate(
            ['id' => 1],
            [
                'media_type' => 'video',
                'eyebrow' => "NAGPUR'S TRUSTED REAL ESTATE GROUP",
                'title' => 'Crafting <em>Timeless</em> Spaces,<br />Built on Trust.',
                'subtitle' => 'Over four decades of sustainable residences and commercial landmarks across Nagpur.',
                'video_path' => 'assets/himalaya-signature-optimized.mp4',
                'image_path' => null,
                'primary_btn_text' => 'Explore Developments',
                'primary_btn_url' => '#projects',
                'secondary_btn_text' => '37+ Years of Legacy',
                'secondary_btn_url' => '#legacy',
                'sort_order' => 0,
                'is_active' => true,
            ]
        );

        HeroSlide::updateOrCreate(
            ['id' => 2],
            [
                'media_type' => 'video',
                'eyebrow' => "NAGPUR'S TRUSTED REAL ESTATE GROUP",
                'title' => 'Himalaya <em>Signature</em><br />Architectural Film.',
                'subtitle' => 'Full-resolution architectural showcase from Himalaya Infra Projects.',
                'video_path' => 'assets/Himalaya Signature.mp4',
                'image_path' => null,
                'primary_btn_text' => 'Explore Developments',
                'primary_btn_url' => '#projects',
                'secondary_btn_text' => '37+ Years of Legacy',
                'secondary_btn_url' => '#legacy',
                'sort_order' => 0,
                'is_active' => false,
            ]
        );
    }
}
