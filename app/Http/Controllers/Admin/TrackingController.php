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

class TrackingController extends Controller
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

        return view('admin.tracking', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $this->ensureSettingsTable();

        $data = $request->validate([
            'gtm_container_id' => ['nullable', 'string', 'max:60'],
            'ga4_measurement_id' => ['nullable', 'string', 'max:60'],
            'google_ads_id' => ['nullable', 'string', 'max:60'],
            'meta_pixel_id' => ['nullable', 'string', 'max:60'],
            'clarity_project_id' => ['nullable', 'string', 'max:60'],
            'google_site_verification' => ['nullable', 'string', 'max:255'],
            'bing_site_verification' => ['nullable', 'string', 'max:255'],
            'meta_domain_verification' => ['nullable', 'string', 'max:255'],
            'custom_head_scripts' => ['nullable', 'string', 'max:20000'],
            'custom_body_start_scripts' => ['nullable', 'string', 'max:20000'],
            'custom_body_end_scripts' => ['nullable', 'string', 'max:20000'],
        ]);

        $toggles = [
            'tracking_enabled',
            'gtm_enabled',
            'ga4_enabled',
            'google_ads_enabled',
            'meta_pixel_enabled',
            'clarity_enabled',
            'google_verify_enabled',
            'bing_verify_enabled',
            'meta_verify_enabled',
            'custom_head_enabled',
            'custom_body_start_enabled',
            'custom_body_end_enabled',
        ];

        $payload = [];
        foreach ($toggles as $toggleKey) {
            $payload[$toggleKey] = $request->boolean($toggleKey) ? '1' : '0';
        }

        foreach ($data as $key => $value) {
            $payload[$key] = trim((string) ($value ?? ''));
        }

        try {
            SiteSetting::setValues($payload);
        } catch (\Throwable $e) {
            Log::error('Tracking settings update failed', ['error' => $e->getMessage()]);

            return back()->withInput()->withErrors(['tracking' => 'Could not save tracking settings: ' . $e->getMessage()]);
        }

        return back()->with('success', 'Analytics, tags & pixel settings updated.');
    }
}
