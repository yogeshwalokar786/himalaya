<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\BlogCategory;
use App\Models\PolicyPage;
use App\Models\Project;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SitemapController extends Controller
{
    public static function buildEntries(array $settings): array
    {
        $entries = [];
        $defaultFreq = in_array($settings['sitemap_default_changefreq'] ?? 'weekly', ['daily', 'weekly', 'monthly'], true)
            ? $settings['sitemap_default_changefreq']
            : 'weekly';

        if (($settings['sitemap_include_static'] ?? '1') === '1') {
            $staticPages = [
                ['url' => route('home'), 'priority' => '1.0', 'changefreq' => 'daily', 'type' => 'Page'],
                ['url' => route('projects'), 'priority' => '0.9', 'changefreq' => $defaultFreq, 'type' => 'Page'],
                ['url' => route('about'), 'priority' => '0.8', 'changefreq' => 'monthly', 'type' => 'Page'],
                ['url' => route('directors'), 'priority' => '0.7', 'changefreq' => 'monthly', 'type' => 'Page'],
                ['url' => route('media'), 'priority' => '0.7', 'changefreq' => $defaultFreq, 'type' => 'Page'],
                ['url' => route('blogs'), 'priority' => '0.8', 'changefreq' => 'daily', 'type' => 'Page'],
                ['url' => route('career'), 'priority' => '0.7', 'changefreq' => $defaultFreq, 'type' => 'Page'],
                ['url' => route('nri-corner'), 'priority' => '0.7', 'changefreq' => 'monthly', 'type' => 'Page'],
                ['url' => route('faqs'), 'priority' => '0.7', 'changefreq' => 'monthly', 'type' => 'Page'],
                ['url' => route('contact'), 'priority' => '0.8', 'changefreq' => 'monthly', 'type' => 'Page'],
            ];

            foreach ($staticPages as $page) {
                $entries[] = [
                    'loc' => $page['url'],
                    'lastmod' => now()->toAtomString(),
                    'changefreq' => $page['changefreq'],
                    'priority' => $page['priority'],
                    'type' => $page['type'],
                ];
            }
        }

        $formatDate = static function ($dt): string {
            if ($dt instanceof \DateTimeInterface) {
                return $dt->format(DATE_ATOM);
            }
            if (is_string($dt) && trim($dt) !== '') {
                try {
                    return \Illuminate\Support\Carbon::parse($dt)->toAtomString();
                } catch (\Throwable $e) {
                    return now()->toAtomString();
                }
            }

            return now()->toAtomString();
        };

        if (($settings['sitemap_include_projects'] ?? '1') === '1' && Schema::hasTable('projects')) {
            try {
                $projects = Project::where('is_active', true)->orderBy('sort_order')->orderByDesc('id')->get();
                foreach ($projects as $project) {
                    if (empty($project->slug)) {
                        continue;
                    }
                    $entries[] = [
                        'loc' => route('project.show', ['slug' => $project->slug]),
                        'lastmod' => $formatDate($project->updated_at),
                        'changefreq' => $defaultFreq,
                        'priority' => $project->stage === 'current' ? '0.9' : '0.8',
                        'type' => 'Project',
                    ];
                }
            } catch (\Throwable $e) {
                // Skip if schema mismatch
            }
        }

        if (($settings['sitemap_include_blogs'] ?? '1') === '1' && Schema::hasTable('blogs')) {
            try {
                $blogs = Blog::where('is_published', true)->orderByDesc('published_at')->orderByDesc('id')->get();
                foreach ($blogs as $blog) {
                    if (empty($blog->slug)) {
                        continue;
                    }
                    $entries[] = [
                        'loc' => route('blog.show', ['slug' => $blog->slug]),
                        'lastmod' => $formatDate($blog->updated_at ?? $blog->published_at),
                        'changefreq' => $defaultFreq,
                        'priority' => '0.7',
                        'type' => 'Blog',
                    ];
                }
            } catch (\Throwable $e) {
                // Skip if schema mismatch
            }
        }

        if (($settings['sitemap_include_categories'] ?? '1') === '1' && Schema::hasTable('blog_categories')) {
            try {
                $categories = BlogCategory::where('is_active', true)->orderBy('name')->get();
                foreach ($categories as $category) {
                    if (empty($category->slug)) {
                        continue;
                    }
                    $entries[] = [
                        'loc' => route('blogs.category', ['slug' => $category->slug]),
                        'lastmod' => $formatDate($category->updated_at),
                        'changefreq' => $defaultFreq,
                        'priority' => '0.6',
                        'type' => 'Category',
                    ];
                }
            } catch (\Throwable $e) {
                // Skip if schema mismatch
            }
        }

        if (($settings['sitemap_include_policies'] ?? '1') === '1' && Schema::hasTable('policy_pages')) {
            try {
                $policies = PolicyPage::where('is_active', true)->orderBy('sort_order')->orderBy('id')->get();
                foreach ($policies as $policy) {
                    if (empty($policy->slug)) {
                        continue;
                    }
                    $entries[] = [
                        'loc' => route('policy.show', ['slug' => $policy->slug]),
                        'lastmod' => $formatDate($policy->updated_at),
                        'changefreq' => 'yearly',
                        'priority' => '0.4',
                        'type' => 'Policy',
                    ];
                }
            } catch (\Throwable $e) {
                // Skip if schema mismatch
            }
        }

        $customLines = preg_split('/\r\n|\r|\n/', (string) ($settings['sitemap_custom_urls'] ?? ''));
        foreach ($customLines as $line) {
            $raw = trim((string) $line);
            if ($raw === '') {
                continue;
            }
            $loc = preg_match('#^https?://#i', $raw) ? $raw : url('/' . ltrim($raw, '/'));
            $entries[] = [
                'loc' => $loc,
                'lastmod' => now()->toAtomString(),
                'changefreq' => $defaultFreq,
                'priority' => '0.6',
                'type' => 'Custom',
            ];
        }

        // Deduplicate by loc while preserving first occurrence
        $seen = [];
        $unique = [];
        foreach ($entries as $entry) {
            if (isset($seen[$entry['loc']])) {
                continue;
            }
            $seen[$entry['loc']] = true;
            $unique[] = $entry;
        }

        return $unique;
    }

    public static function buildXml(array $entries): string
    {
        $lines = [
            '<?xml version="1.0" encoding="UTF-8"?>',
            '<urlset xmlns="http://www.sitemaps.org/schemas/0.9">',
        ];

        foreach ($entries as $entry) {
            $lines[] = '  <url>';
            $lines[] = '    <loc>' . htmlspecialchars($entry['loc'], ENT_XML1 | ENT_QUOTES, 'UTF-8') . '</loc>';
            if (! empty($entry['lastmod'])) {
                $lines[] = '    <lastmod>' . htmlspecialchars($entry['lastmod'], ENT_XML1 | ENT_QUOTES, 'UTF-8') . '</lastmod>';
            }
            if (! empty($entry['changefreq'])) {
                $lines[] = '    <changefreq>' . htmlspecialchars($entry['changefreq'], ENT_XML1 | ENT_QUOTES, 'UTF-8') . '</changefreq>';
            }
            if (! empty($entry['priority'])) {
                $lines[] = '    <priority>' . htmlspecialchars($entry['priority'], ENT_XML1 | ENT_QUOTES, 'UTF-8') . '</priority>';
            }
            $lines[] = '  </url>';
        }

        $lines[] = '</urlset>';

        return implode("\n", $lines) . "\n";
    }

    public function index(): View
    {
        SiteSetting::clearCache();
        $settings = SiteSetting::allCached();
        $entries = self::buildEntries($settings);
        $xmlPreview = self::buildXml($entries);

        $sitemapFile = public_path('sitemap.xml');
        $fileExists = File::exists($sitemapFile);
        $fileSize = $fileExists ? File::size($sitemapFile) : 0;
        $fileUpdatedAt = $fileExists ? date('d M Y, h:i A', File::lastModified($sitemapFile)) : null;

        return view('admin.sitemap', compact('settings', 'entries', 'xmlPreview', 'fileExists', 'fileSize', 'fileUpdatedAt'));
    }

    public function generate(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'sitemap_default_changefreq' => ['required', 'in:daily,weekly,monthly'],
            'sitemap_custom_urls' => ['nullable', 'string', 'max:10000'],
        ]);

        $payload = [
            'sitemap_include_static' => $request->boolean('sitemap_include_static') ? '1' : '0',
            'sitemap_include_projects' => $request->boolean('sitemap_include_projects') ? '1' : '0',
            'sitemap_include_blogs' => $request->boolean('sitemap_include_blogs') ? '1' : '0',
            'sitemap_include_categories' => $request->boolean('sitemap_include_categories') ? '1' : '0',
            'sitemap_include_policies' => $request->boolean('sitemap_include_policies') ? '1' : '0',
            'sitemap_default_changefreq' => $data['sitemap_default_changefreq'],
            'sitemap_custom_urls' => trim((string) ($data['sitemap_custom_urls'] ?? '')),
            'sitemap_last_generated_at' => now()->format('d M Y, h:i A'),
        ];

        SiteSetting::setValues($payload);
        SiteSetting::clearCache();

        $settings = SiteSetting::allCached();
        $entries = self::buildEntries($settings);
        $xml = self::buildXml($entries);

        File::put(public_path('sitemap.xml'), $xml);

        // Ensure robots.txt references the sitemap URL cleanly
        $robotsPath = public_path('robots.txt');
        $sitemapLine = 'Sitemap: ' . url('/sitemap.xml');
        $robotsContent = File::exists($robotsPath) ? File::get($robotsPath) : "User-agent: *\nDisallow:\n";
        if (! preg_match('/^Sitemap:\s*.+$/mi', $robotsContent)) {
            $robotsContent = rtrim($robotsContent) . "\n\n" . $sitemapLine . "\n";
            File::put($robotsPath, $robotsContent);
        } else {
            $robotsContent = preg_replace('/^Sitemap:\s*.+$/mi', $sitemapLine, $robotsContent);
            File::put($robotsPath, $robotsContent);
        }

        return back()->with('success', 'Sitemap generated with ' . count($entries) . ' URLs and saved to /sitemap.xml.');
    }

    public function download(): StreamedResponse
    {
        $settings = SiteSetting::allCached();
        $entries = self::buildEntries($settings);
        $xml = self::buildXml($entries);

        return response()->streamDownload(function () use ($xml) {
            echo $xml;
        }, 'sitemap.xml', ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    public function publicXml(): Response
    {
        $settings = SiteSetting::allCached();
        $entries = self::buildEntries($settings);
        $xml = self::buildXml($entries);

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }
}
