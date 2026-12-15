<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class SiteSetting extends Model
{
    protected $fillable = ['key', 'value'];

    private static ?array $cached = null;

    public static function defaults(): array
    {
        return [
            'site_name' => 'Himalaya Infra Projects',
            'site_legal_name' => 'Himalaya Infra Projects (India) Pvt. Ltd.',
            'site_tagline' => "Shaping Nagpur's Skyline Since 1987",
            'logo_path' => 'assets/logo (1).png',
            'footer_logo_path' => '',
            'favicon_path' => '',
            'footer_watermark' => 'himalaya',
            'phone' => '+91 98230 00000',
            'whatsapp_number' => '919823000000',
            'email' => 'info@himalayainfra.com',
            'office_hours' => 'Mon – Sun: 10:00 AM – 7:00 PM',
            'office_city' => 'Nagpur, Maharashtra, India',
            'office_address' => '189, Cement Road, Dharampeth Extension, Shivaji Nagar, Nagpur – 440010',
            'office_map_url' => 'https://share.google/M8FqekXCwkyqa8mJa',
            'office_map_embed_url' => 'https://maps.google.com/maps?q=Himalaya+Infraprojects,+189+Cement+Road,+Shivaji+Nagar,+Nagpur&t=&z=17&ie=UTF8&iwloc=&output=embed',
            'office_locations' => '[]',
            'home_counters' => json_encode(self::defaultCounters(), JSON_UNESCAPED_UNICODE),
            'social_linkedin' => '',
            'social_instagram' => '',
            'social_youtube' => '',
            'social_facebook' => '',
            'tracking_enabled' => '1',
            'gtm_enabled' => '1',
            'gtm_container_id' => '',
            'ga4_enabled' => '1',
            'ga4_measurement_id' => '',
            'google_ads_enabled' => '1',
            'google_ads_id' => '',
            'meta_pixel_enabled' => '1',
            'meta_pixel_id' => '',
            'clarity_enabled' => '1',
            'clarity_project_id' => '',
            'google_verify_enabled' => '1',
            'google_site_verification' => '',
            'bing_verify_enabled' => '1',
            'bing_site_verification' => '',
            'meta_verify_enabled' => '1',
            'meta_domain_verification' => '',
            'custom_head_enabled' => '1',
            'custom_head_scripts' => '',
            'custom_body_start_enabled' => '1',
            'custom_body_start_scripts' => '',
            'custom_body_end_enabled' => '1',
            'custom_body_end_scripts' => '',
            'sitemap_include_static' => '1',
            'sitemap_include_projects' => '1',
            'sitemap_include_blogs' => '1',
            'sitemap_include_categories' => '1',
            'sitemap_include_policies' => '1',
            'sitemap_default_changefreq' => 'weekly',
            'sitemap_custom_urls' => '',
            'sitemap_last_generated_at' => '',
        ];
    }

    public static function defaultCounters(): array
    {
        return [
            ['value' => '37', 'suffix' => '+', 'title' => 'Years experience', 'desc' => "Shaping Nagpur's skyline with engineering trust since 1987"],
            ['value' => '30', 'suffix' => '+', 'title' => 'Projects completed', 'desc' => 'Residential enclaves, bungalows, and commercial landmarks'],
            ['value' => '265', 'suffix' => '+', 'title' => 'Skilled tradespeople', 'desc' => 'Engineers and craftsmen dedicated to structural quality'],
            ['value' => '3500', 'suffix' => '+', 'title' => 'Client satisfaction', 'desc' => 'Happy families living in sustainable Himalaya homes'],
        ];
    }

    public static function seoPages(): array
    {
        return [
            'home' => [
                'label' => 'Home Page',
                'url' => '/',
                'default_title' => 'Himalaya Infra Projects — Architectural Living & Landmark Developments | Nagpur',
                'default_desc' => 'Himalaya Infra Projects combines 37+ years of engineering excellence in Nagpur with timeless architectural design across luxury residences, twin bungalows, and commercial landmarks.',
            ],
            'about' => [
                'label' => 'About Us',
                'url' => '/about',
                'default_title' => 'About Us — Himalaya Infra Projects | Shaping Nagpur Since 1987',
                'default_desc' => 'Learn about Himalaya Infra Projects—founded in 1987 in Nagpur by Sunil Duddalwar. Over 37 years of civil engineering excellence, IGBC green living, and 30+ delivered landmarks.',
            ],
            'projects' => [
                'label' => 'Projects',
                'url' => '/projects',
                'default_title' => 'Projects — Himalaya Infra Projects | Current, Upcoming & Past Developments',
                'default_desc' => 'Explore Current, Upcoming, and Past residential and commercial projects by Himalaya Infra Projects across Nagpur.',
            ],
            'media' => [
                'label' => 'Media & Press',
                'url' => '/media',
                'default_title' => 'Media & Press — Himalaya Infra Projects | Nagpur',
                'default_desc' => 'Press coverage, newspaper clippings, and online news features of Himalaya Infra Projects across The Times of India, The Hitavada, Dainik Bhaskar, Navbharat, and Lokmat.',
            ],
            'career' => [
                'label' => 'Career',
                'url' => '/career',
                'default_title' => 'Careers — Himalaya Infra Projects | Nagpur',
                'default_desc' => 'Join Himalaya Infra Projects in Nagpur. Explore open positions for Civil Engineers, Junior Architects, Project Managers, Civil Supervisors, and Internships.',
            ],
            'blogs' => [
                'label' => 'Blogs & Insights',
                'url' => '/blogs',
                'default_title' => 'Blogs & Insights — Himalaya Infra Projects | Nagpur',
                'default_desc' => 'Read insights from Himalaya Infra Projects on Nagpur real estate corridors, CII-IGBC green architecture, MahaRERA homebuying checklists, and luxury residential design.',
            ],
            'contact' => [
                'label' => 'Contact Us',
                'url' => '/contact',
                'default_title' => 'Contact Us — Himalaya Infra Projects | Nagpur',
                'default_desc' => 'Get in touch with Himalaya Infra Projects in Nagpur via phone, WhatsApp, email, or visit our corporate office.',
            ],
            'directors' => [
                'label' => 'Board of Directors',
                'url' => '/directors',
                'default_title' => 'Board of Directors — Himalaya Infra Projects | Nagpur',
                'default_desc' => 'Meet the leadership of Himalaya Infra Projects: experienced civil engineering visionaries leading residential and commercial developments in Nagpur.',
            ],
            'nri-corner' => [
                'label' => 'NRI Corner',
                'url' => '/nri-corner',
                'default_title' => 'NRI Corner — Himalaya Infra Projects | Nagpur',
                'default_desc' => 'Dedicated NRI & OCI investment desk at Himalaya Infra Projects in Nagpur. FEMA rules, PoA documentation, repatriation guidance, and virtual walkthroughs.',
            ],
            'faqs' => [
                'label' => 'FAQs',
                'url' => '/faqs',
                'default_title' => 'FAQs — Himalaya Infra Projects | Nagpur',
                'default_desc' => 'Frequently asked questions about Himalaya Infra Projects, MahaRERA registration, booking process, home loans, resale properties, and NRI investments in Nagpur.',
            ],
        ];
    }

    public static function allCached(): array
    {
        if (self::$cached !== null) {
            return self::$cached;
        }

        $values = self::defaults();

        try {
            if (Schema::hasTable('site_settings')) {
                $rows = self::query()->pluck('value', 'key')->all();
                foreach ($rows as $k => $v) {
                    $values[$k] = (string) ($v ?? '');
                }
            }
        } catch (\Throwable $e) {
            // Fall back cleanly to defaults if database is not yet initialized
        }

        self::$cached = $values;

        return self::$cached;
    }

    public static function getValue(string $key, $default = null)
    {
        $all = self::allCached();

        return $all[$key] ?? $default;
    }

    public static function setValues(array $pairs): void
    {
        foreach ($pairs as $key => $value) {
            self::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }

        self::$cached = null;
    }

    public static function clearCache(): void
    {
        self::$cached = null;
    }
}
