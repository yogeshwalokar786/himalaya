@extends('admin.layout')

@section('title', 'Analytics & Pixels — Himalaya Infra Admin')
@section('kicker', 'MARKETING & TRACKING')
@section('heading', 'Analytics, Tags & Pixels')

@section('content')
  @php
    $trackingEnabled = ($settings['tracking_enabled'] ?? '1') === '1';
    $integrations = [
      ['label' => 'Google Tag Manager', 'val' => $settings['gtm_container_id'] ?? ''],
      ['label' => 'Google Analytics 4', 'val' => $settings['ga4_measurement_id'] ?? ''],
      ['label' => 'Google Ads Tag', 'val' => $settings['google_ads_id'] ?? ''],
      ['label' => 'Meta (Facebook) Pixel', 'val' => $settings['meta_pixel_id'] ?? ''],
      ['label' => 'Microsoft Clarity', 'val' => $settings['clarity_project_id'] ?? ''],
      ['label' => 'Google Search Console', 'val' => $settings['google_site_verification'] ?? ''],
      ['label' => 'Bing Webmaster', 'val' => $settings['bing_site_verification'] ?? ''],
      ['label' => 'Meta Domain Verify', 'val' => $settings['meta_domain_verification'] ?? ''],
    ];
    $activeCount = collect($integrations)->filter(fn ($i) => trim((string) $i['val']) !== '')->count();
  @endphp

  <form method="POST" action="{{ route('admin.tracking.update') }}">
    @csrf
    @method('PUT')

    <div class="admin-panel" style="padding: 1rem 1.25rem; margin-bottom: 1.25rem; display: flex; align-items: center; justify-content: space-between; gap: 1rem; flex-wrap: wrap;">
      <label style="display: inline-flex; align-items: center; gap: 0.7rem; cursor: pointer; font-weight: 600;">
        <input type="checkbox" name="tracking_enabled" value="1" {{ old('tracking_enabled', $trackingEnabled ? '1' : '') ? 'checked' : '' }} style="width: 18px; height: 18px; accent-color: #c9a24d;" />
        <span>Enable Tracking Scripts &amp; Pixels on Live Site</span>
      </label>
      <div style="display: flex; align-items: center; gap: 0.75rem;">
        <span class="admin-badge {{ $trackingEnabled ? 'badge-success' : 'badge-muted' }}">
          {{ $trackingEnabled ? $activeCount . ' Configured' : 'Paused' }}
        </span>
        <button type="submit" class="btn btn-gold btn-sm">Save Tracking Settings</button>
      </div>
    </div>

    <div class="admin-editor-layout">
      <div class="admin-editor-main" style="display: grid; gap: 1.25rem;">
        <!-- GOOGLE & ANALYTICS -->
        <section class="admin-panel">
          <div class="admin-panel-head">
            <div>
              <h2>Google Tag Manager, GA4 &amp; Analytics</h2>
              <p class="admin-hint">Enter only the container / measurement IDs below—scripts are automatically placed in &lt;head&gt; and &lt;body&gt;.</p>
            </div>
          </div>
          <div class="admin-form-grid">
            <div class="admin-field">
              <label for="trkGtm">Google Tag Manager (GTM) ID</label>
              <input type="text" id="trkGtm" name="gtm_container_id" value="{{ old('gtm_container_id', $settings['gtm_container_id'] ?? '') }}" placeholder="GTM-XXXXXXX" />
              <span class="admin-hint">Injects GTM script in &lt;head&gt; and &lt;noscript&gt; iframe after &lt;body&gt;.</span>
            </div>

            <div class="admin-field">
              <label for="trkGa4">Google Analytics 4 (GA4) Measurement ID</label>
              <input type="text" id="trkGa4" name="ga4_measurement_id" value="{{ old('ga4_measurement_id', $settings['ga4_measurement_id'] ?? '') }}" placeholder="G-XXXXXXXXXX" />
              <span class="admin-hint">Loads gtag.js and tracks page views automatically.</span>
            </div>

            <div class="admin-field">
              <label for="trkGads">Google Ads Tag / Conversion ID</label>
              <input type="text" id="trkGads" name="google_ads_id" value="{{ old('google_ads_id', $settings['google_ads_id'] ?? '') }}" placeholder="AW-XXXXXXXXX" />
              <span class="admin-hint">Configures Google Ads remarketing &amp; conversion tracking via gtag.</span>
            </div>

            <div class="admin-field">
              <label for="trkClarity">Microsoft Clarity Project ID</label>
              <input type="text" id="trkClarity" name="clarity_project_id" value="{{ old('clarity_project_id', $settings['clarity_project_id'] ?? '') }}" placeholder="e.g. k8x9yz12ab" />
              <span class="admin-hint">Heatmaps &amp; session recordings from clarity.microsoft.com.</span>
            </div>
          </div>
        </section>

        <!-- META PIXEL & DOMAIN VERIFICATION -->
        <section class="admin-panel">
          <div class="admin-panel-head">
            <div>
              <h2>Ad Pixels &amp; Site Ownership Verification</h2>
              <p class="admin-hint">Meta Pixel fires PageView automatically. Verification codes render as &lt;meta&gt; tags in &lt;head&gt;.</p>
            </div>
          </div>
          <div class="admin-form-grid">
            <div class="admin-field">
              <label for="trkMetaPixel">Meta (Facebook) Pixel ID</label>
              <input type="text" id="trkMetaPixel" name="meta_pixel_id" value="{{ old('meta_pixel_id', $settings['meta_pixel_id'] ?? '') }}" placeholder="e.g. 123456789012345" />
              <span class="admin-hint">Numeric Pixel ID from Meta Events Manager.</span>
            </div>

            <div class="admin-field">
              <label for="trkMetaDomain">Meta Domain Verification Code</label>
              <input type="text" id="trkMetaDomain" name="meta_domain_verification" value="{{ old('meta_domain_verification', $settings['meta_domain_verification'] ?? '') }}" placeholder="e.g. abcdef123456..." />
              <span class="admin-hint">Content attribute for <code>facebook-domain-verification</code> meta tag.</span>
            </div>

            <div class="admin-field">
              <label for="trkGsc">Google Search Console Verification</label>
              <input type="text" id="trkGsc" name="google_site_verification" value="{{ old('google_site_verification', $settings['google_site_verification'] ?? '') }}" placeholder="Verification content string" />
              <span class="admin-hint">Content attribute for <code>google-site-verification</code> meta tag.</span>
            </div>

            <div class="admin-field">
              <label for="trkBing">Bing Webmaster Verification</label>
              <input type="text" id="trkBing" name="bing_site_verification" value="{{ old('bing_site_verification', $settings['bing_site_verification'] ?? '') }}" placeholder="Verification content string" />
              <span class="admin-hint">Content attribute for <code>msvalidate.01</code> meta tag.</span>
            </div>
          </div>
        </section>

        <!-- CUSTOM SCRIPTS -->
        <section class="admin-panel">
          <div class="admin-panel-head">
            <div>
              <h2>Custom Head &amp; Body Scripts</h2>
              <p class="admin-hint">Paste full &lt;script&gt;, &lt;noscript&gt;, or JSON-LD tags for LinkedIn Insight, Hotjar, WhatsApp widgets, or custom pixels.</p>
            </div>
          </div>
          <div class="admin-form-grid">
            <div class="admin-field admin-field-span-full">
              <label for="trkHeadScripts">Custom &lt;head&gt; Scripts (before &lt;/head&gt;)</label>
              <textarea id="trkHeadScripts" name="custom_head_scripts" rows="5" style="font-family: monospace; font-size: 0.85rem;" placeholder="<!-- Paste scripts or meta tags for <head> -->">{{ old('custom_head_scripts', $settings['custom_head_scripts'] ?? '') }}</textarea>
            </div>

            <div class="admin-field admin-field-span-full">
              <label for="trkBodyStart">Custom &lt;body&gt; Top Scripts (right after &lt;body&gt;)</label>
              <textarea id="trkBodyStart" name="custom_body_start_scripts" rows="4" style="font-family: monospace; font-size: 0.85rem;" placeholder="<!-- Paste <noscript> or scripts for top of <body> -->">{{ old('custom_body_start_scripts', $settings['custom_body_start_scripts'] ?? '') }}</textarea>
            </div>

            <div class="admin-field admin-field-span-full">
              <label for="trkBodyEnd">Custom &lt;body&gt; Footer Scripts (before &lt;/body&gt;)</label>
              <textarea id="trkBodyEnd" name="custom_body_end_scripts" rows="5" style="font-family: monospace; font-size: 0.85rem;" placeholder="<!-- Paste chat widgets or footer scripts before </body> -->">{{ old('custom_body_end_scripts', $settings['custom_body_end_scripts'] ?? '') }}</textarea>
            </div>
          </div>
        </section>
      </div>

      <!-- SIDEBAR STATUS -->
      <aside class="admin-editor-side">
        <section class="admin-panel">
          <div class="admin-panel-head"><div><h2>Tag Status</h2></div></div>
          <div style="display: grid; gap: 0.65rem;">
            @foreach ($integrations as $item)
              @php($hasVal = trim((string) $item['val']) !== '')
              <div style="display: flex; align-items: center; justify-content: space-between; gap: 0.5rem; padding: 0.5rem 0; border-bottom: 1px solid rgba(17,19,24,0.08);">
                <span style="font-size: 0.88rem; font-weight: 500;">{{ $item['label'] }}</span>
                <span class="admin-badge {{ $hasVal ? 'badge-success' : 'badge-muted' }}">
                  {{ $hasVal ? 'Active' : 'Not Set' }}
                </span>
              </div>
            @endforeach
            <div style="display: flex; align-items: center; justify-content: space-between; gap: 0.5rem; padding: 0.5rem 0;">
              <span style="font-size: 0.88rem; font-weight: 500;">Custom Scripts</span>
              @php($hasCustom = trim((string) ($settings['custom_head_scripts'] ?? '')) !== '' || trim((string) ($settings['custom_body_start_scripts'] ?? '')) !== '' || trim((string) ($settings['custom_body_end_scripts'] ?? '')) !== '')
              <span class="admin-badge {{ $hasCustom ? 'badge-success' : 'badge-muted' }}">
                {{ $hasCustom ? 'Active' : 'Not Set' }}
              </span>
            </div>
          </div>
          <div style="margin-top: 1.25rem;">
            <button type="submit" class="btn btn-gold btn-full">Save Tracking Settings</button>
          </div>
        </section>
      </aside>
    </div>
  </form>
@endsection
