<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class PageHeader extends Model
{
    protected $fillable = [
        'page_key',
        'page_label',
        'pill',
        'title',
        'subtitle',
        'image_path',
    ];

    private static ?array $cachedByKey = null;

    public static function defaults(): array
    {
        return [
            'about' => [
                'page_label' => 'About Us',
                'pill' => 'ABOUT HIMALAYA INFRA PROJECTS',
                'title' => 'Shaping Nagpur\'s Skyline with <span class="text-gold">Engineering Trust</span> Since 1987.',
                'subtitle' => 'Combining over four decades of civil engineering leadership in Vidarbha with contemporary architecture, transparent governance, and sustainable urban communities.',
                'image_path' => 'assets/hero-architecture.jpg',
            ],
            'projects' => [
                'page_label' => 'Projects',
                'pill' => 'PORTFOLIO · NAGPUR',
                'title' => 'Current, Upcoming &amp; <span class="text-gold">Past</span> Landmarks.',
                'subtitle' => 'Explore our active developments, upcoming launches, and delivered residential and commercial communities across Nagpur since 1987.',
                'image_path' => 'assets/project-sunshine.jpg',
            ],
            'media' => [
                'page_label' => 'Media & Press',
                'pill' => 'PRESS & MEDIA ARCHIVE · NAGPUR',
                'title' => 'Himalaya Infra in the <span class="text-gold">News</span>.',
                'subtitle' => 'Explore our official print press archive across leading regional and national publications.',
                'image_path' => 'assets/project-empire.jpg',
            ],
            'career' => [
                'page_label' => 'Career',
                'pill' => 'CAREERS · NAGPUR',
                'title' => 'Join Our <span class="text-gold">Dynamic</span> &amp; Growing Team.',
                'subtitle' => 'Build enduring residential and commercial landmarks across Nagpur alongside experienced civil engineers, architects, and project leaders.',
                'image_path' => 'assets/hero-architecture.jpg',
            ],
            'blogs' => [
                'page_label' => 'Blogs & Insights',
                'pill' => 'INSIGHTS & PERSPECTIVES · NAGPUR',
                'title' => 'Architecture, Urbanism &amp; <span class="text-gold">Living</span>.',
                'subtitle' => "Thought leadership from Himalaya Infra Projects on sustainable construction, Nagpur's emerging corridors, and informed homebuying.",
                'image_path' => 'assets/project-sunshine.jpg',
            ],
            'contact' => [
                'page_label' => 'Contact Us',
                'pill' => 'GET IN TOUCH · NAGPUR',
                'title' => 'Connect Directly with <span class="text-gold">Himalaya Infra</span>.',
                'subtitle' => 'Reach our Nagpur sales, NRI advisory, or corporate office team directly by phone, WhatsApp, email, or visit us in person.',
                'image_path' => 'assets/project-capital.jpg',
            ],
            'directors' => [
                'page_label' => 'Board of Directors',
                'pill' => 'EXECUTIVE LEADERSHIP · EST. 1987',
                'title' => 'Board of <span class="text-gold">Directors</span>.',
                'subtitle' => 'Civil engineering leadership combining over four decades of local trust in Nagpur with international structural and design expertise.',
                'image_path' => 'assets/hero-architecture.jpg',
            ],
            'nri-corner' => [
                'page_label' => 'NRI Corner',
                'pill' => 'NRI CORNER · GLOBAL INVESTOR DESK',
                'title' => 'Invest in Nagpur\'s <span class="text-gold">Growth</span> From Anywhere.',
                'subtitle' => 'Transparent, MahaRERA-compliant residential and commercial investments backed by 38+ years of engineering trust.',
                'image_path' => 'assets/project-capital.jpg',
            ],
            'faqs' => [
                'page_label' => 'FAQs',
                'pill' => 'HELP CENTER · NAGPUR',
                'title' => 'Frequently Asked <span class="text-gold">Questions</span>.',
                'subtitle' => 'Clear answers on booking, MahaRERA compliance, financing, NRI purchases, and resale support at Himalaya Infra Projects.',
                'image_path' => 'assets/hero-architecture.jpg',
            ],
        ];
    }

    public static function ensureSeeded(): void
    {
        if (! Schema::hasTable('page_headers')) {
            Schema::create('page_headers', function (Blueprint $table) {
                $table->id();
                $table->string('page_key', 60)->unique();
                $table->string('page_label', 100);
                $table->string('pill')->nullable();
                $table->string('title', 500);
                $table->text('subtitle')->nullable();
                $table->string('image_path')->nullable();
                $table->timestamps();
            });
        }

        $now = now();
        foreach (self::defaults() as $key => $row) {
            self::firstOrCreate(
                ['page_key' => $key],
                [
                    'page_label' => $row['page_label'],
                    'pill' => $row['pill'],
                    'title' => $row['title'],
                    'subtitle' => $row['subtitle'],
                    'image_path' => $row['image_path'],
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
        }
    }

    public static function forPage(string $key): array
    {
        if (self::$cachedByKey === null) {
            $map = self::defaults();
            try {
                if (Schema::hasTable('page_headers')) {
                    $rows = self::query()->get();
                    foreach ($rows as $row) {
                        $map[$row->page_key] = [
                            'page_label' => $row->page_label,
                            'pill' => (string) ($row->pill ?? ''),
                            'title' => (string) ($row->title ?? ''),
                            'subtitle' => (string) ($row->subtitle ?? ''),
                            'image_path' => (string) ($row->image_path ?? ''),
                        ];
                    }
                }
            } catch (\Throwable $e) {
                // Fallback to defaults if DB unavailable
            }
            self::$cachedByKey = $map;
        }

        return self::$cachedByKey[$key] ?? [
            'page_label' => ucfirst($key),
            'pill' => '',
            'title' => ucfirst($key),
            'subtitle' => '',
            'image_path' => 'assets/hero-architecture.jpg',
        ];
    }

    public static function clearCache(): void
    {
        self::$cachedByKey = null;
    }
}
