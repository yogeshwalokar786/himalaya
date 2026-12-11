<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class SettingController extends Controller
{
    private function ensureSettingsTable(): void
    {
        if (! Schema::hasTable('site_settings')) {
            Schema::create('site_settings', function (Blueprint $table) {
                $table->id();
                $table->string('key')->unique();
                $table->longText('value')->nullable();
                $table->timestamps();
            });
        }
    }

    public function index(): View
    {
        $this->ensureSettingsTable();
        SiteSetting::clearCache();
        $settings = SiteSetting::allCached();
        $counters = json_decode((string) ($settings['home_counters'] ?? '[]'), true);
        if (! is_array($counters) || count($counters) < 4) {
            $counters = SiteSetting::defaultCounters();
        }
        $seoPages = SiteSetting::seoPages();

        return view('admin.settings', compact('settings', 'counters', 'seoPages'));
    }

    public function update(Request $request): RedirectResponse
    {
        $this->ensureSettingsTable();

        $data = $request->validate([
            'site_name' => ['required', 'string', 'max:255'],
            'site_legal_name' => ['nullable', 'string', 'max:255'],
            'site_tagline' => ['nullable', 'string', 'max:255'],
            'logo_path' => ['nullable', 'string', 'max:255'],
            'footer_logo_path' => ['nullable', 'string', 'max:255'],
            'favicon_path' => ['nullable', 'string', 'max:255'],
            'footer_watermark' => ['nullable', 'string', 'max:60'],
            'phone' => ['nullable', 'string', 'max:60'],
            'whatsapp_number' => ['nullable', 'string', 'max:40'],
            'email' => ['nullable', 'email', 'max:255'],
            'office_hours' => ['nullable', 'string', 'max:255'],
            'office_city' => ['nullable', 'string', 'max:255'],
            'office_address' => ['nullable', 'string', 'max:500'],
            'office_map_url' => ['nullable', 'string', 'max:500'],
            'office_map_embed_url' => ['nullable', 'string', 'max:1000'],
            'social_linkedin' => ['nullable', 'string', 'max:500'],
            'social_instagram' => ['nullable', 'string', 'max:500'],
            'social_youtube' => ['nullable', 'string', 'max:500'],
            'social_facebook' => ['nullable', 'string', 'max:500'],
        ]);

        $counters = collect($request->input('counters', []))
            ->take(4)
            ->map(fn ($row) => [
                'value' => trim((string) ($row['value'] ?? '0')),
                'suffix' => trim((string) ($row['suffix'] ?? '')),
                'title' => trim((string) ($row['title'] ?? '')),
                'desc' => trim((string) ($row['desc'] ?? '')),
            ])
            ->values()
            ->all();

        $seoFields = ['meta_title', 'meta_description', 'meta_keywords', 'canonical_url', 'robots', 'og_title', 'og_description', 'og_image'];
        $seoInput = $request->input('seo', []);

        $whatsappDigits = preg_replace('/\D+/', '', (string) ($data['whatsapp_number'] ?? ''));

        $payload = [];
        foreach ($data as $k => $v) {
            $payload[$k] = (string) ($v ?? '');
        }
        $payload['whatsapp_number'] = $whatsappDigits;
        $payload['home_counters'] = json_encode($counters, JSON_UNESCAPED_UNICODE);

        foreach (array_keys(SiteSetting::seoPages()) as $pageKey) {
            $pageSeo = is_array($seoInput[$pageKey] ?? null) ? $seoInput[$pageKey] : [];
            foreach ($seoFields as $field) {
                $payload["seo_{$pageKey}_{$field}"] = trim((string) ($pageSeo[$field] ?? ''));
            }
        }

        try {
            SiteSetting::setValues($payload);
        } catch (\Throwable $e) {
            Log::error('Site settings update failed', ['error' => $e->getMessage()]);

            return back()->withInput()->withErrors(['settings' => 'Could not save settings: ' . $e->getMessage()]);
        }

        return back()->with('success', 'Site settings updated.');
    }
}
