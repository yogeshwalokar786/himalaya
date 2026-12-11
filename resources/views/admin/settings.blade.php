@extends('admin.layout')

@section('title', 'Settings — Himalaya Infra Admin')
@section('kicker', 'CONFIGURATION')
@section('heading', 'Site Settings')

@section('content')
  <form method="POST" action="{{ route('admin.settings.update') }}" id="settingsForm">
    @csrf
    @method('PUT')

    <div class="admin-panel" style="padding: 1rem 1.25rem; margin-bottom: 1.25rem; display: flex; align-items: center; justify-content: space-between; gap: 1rem; flex-wrap: wrap;">
      <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;" role="tablist" aria-label="Settings Sections">
        <button type="button" class="btn btn-gold btn-sm" data-settings-tab="general">General Settings</button>
        <button type="button" class="btn btn-outline-dark btn-sm" data-settings-tab="contact">Contact Page</button>
        <button type="button" class="btn btn-outline-dark btn-sm" data-settings-tab="home">Home (Counters &amp; SEO)</button>
        <button type="button" class="btn btn-outline-dark btn-sm" data-settings-tab="about">About Page SEO</button>
        <button type="button" class="btn btn-outline-dark btn-sm" data-settings-tab="all-seo">All Pages SEO</button>
      </div>
      <button type="submit" class="btn btn-gold btn-sm">Save All Settings</button>
    </div>

    <!-- TAB 1: GENERAL SETTINGS -->
    <div data-settings-panel="general">
      <div class="admin-editor-layout">
        <div class="admin-editor-main">
          <section class="admin-panel">
            <div class="admin-panel-head"><div><h2>Brand &amp; Site Identity</h2></div></div>
            <div class="admin-form-grid">
              <div class="admin-field">
                <label for="setSiteName">Site Name *</label>
                <input type="text" id="setSiteName" name="site_name" value="{{ old('site_name', $settings['site_name']) }}" required />
              </div>

              <div class="admin-field">
                <label for="setLegalName">Legal / Company Name</label>
                <input type="text" id="setLegalName" name="site_legal_name" value="{{ old('site_legal_name', $settings['site_legal_name']) }}" />
              </div>

              <div class="admin-field">
                <label for="setTagline">Default Tagline</label>
                <input type="text" id="setTagline" name="site_tagline" value="{{ old('site_tagline', $settings['site_tagline']) }}" />
              </div>

              <div class="admin-field">
                <label for="setWatermark">Footer Watermark Word</label>
                <input type="text" id="setWatermark" name="footer_watermark" value="{{ old('footer_watermark', $settings['footer_watermark']) }}" placeholder="e.g. himalaya" />
              </div>
            </div>
          </section>

          <section class="admin-panel">
            <div class="admin-panel-head"><div><h2>Social Media Links</h2></div></div>
            <div class="admin-form-grid">
              <div class="admin-field">
                <label for="setLinkedin">LinkedIn URL</label>
                <input type="url" id="setLinkedin" name="social_linkedin" value="{{ old('social_linkedin', $settings['social_linkedin']) }}" placeholder="https://linkedin.com/..." />
              </div>
              <div class="admin-field">
                <label for="setInstagram">Instagram URL</label>
                <input type="url" id="setInstagram" name="social_instagram" value="{{ old('social_instagram', $settings['social_instagram']) }}" placeholder="https://instagram.com/..." />
              </div>
              <div class="admin-field">
                <label for="setYoutube">YouTube URL</label>
                <input type="url" id="setYoutube" name="social_youtube" value="{{ old('social_youtube', $settings['social_youtube']) }}" placeholder="https://youtube.com/..." />
              </div>
              <div class="admin-field">
                <label for="setFacebook">Facebook URL</label>
                <input type="url" id="setFacebook" name="social_facebook" value="{{ old('social_facebook', $settings['social_facebook']) }}" placeholder="https://facebook.com/..." />
              </div>
            </div>
          </section>
        </div>

        <aside class="admin-editor-aside">
          <section class="admin-panel">
            <div class="admin-panel-head"><div><h2>Header Logo</h2></div></div>
            <div class="admin-aside-stack">
              @php
                $logoVal = old('logo_path', $settings['logo_path']);
                $logoExists = $logoVal && \Illuminate\Support\Facades\File::exists(public_path($logoVal));
              @endphp
              <div style="background: #111318; padding: 0.75rem; border-radius: 10px; text-align: center;" id="setLogoWrap" @if (! $logoExists) hidden @endif>
                <img
                  @if ($logoExists) src="{{ asset($logoVal) }}" @endif
                  alt="Site Logo Preview"
                  id="setLogoPreview"
                  style="max-height: 54px; max-width: 100%; object-fit: contain;"
                  onerror="this.hidden=true; document.getElementById('setLogoWrap').hidden=true;"
                />
              </div>
              <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                <button type="button" class="btn btn-outline-dark btn-sm" style="flex: 1;" data-fm-target="setLogoPath" data-fm-preview="setLogoPreview" data-fm-type="image">
                  Select / Upload Logo
                </button>
                <button type="button" class="btn btn-danger-outline btn-sm" data-clear-setting="setLogoPath" data-clear-preview="setLogoPreview" data-clear-wrap="setLogoWrap" @if (! $logoVal) hidden @endif>
                  Remove
                </button>
              </div>
              <input type="hidden" id="setLogoPath" name="logo_path" value="{{ $logoVal }}" />
            </div>
          </section>

          <section class="admin-panel">
            <div class="admin-panel-head"><div><h2>Footer Logo (optional)</h2></div></div>
            <div class="admin-aside-stack">
              @php
                $fLogoVal = old('footer_logo_path', $settings['footer_logo_path']);
                $fLogoExists = $fLogoVal && \Illuminate\Support\Facades\File::exists(public_path($fLogoVal));
              @endphp
              <div style="background: #111318; padding: 0.75rem; border-radius: 10px; text-align: center;" id="setFooterLogoWrap" @if (! $fLogoExists) hidden @endif>
                <img
                  @if ($fLogoExists) src="{{ asset($fLogoVal) }}" @endif
                  alt="Footer Logo Preview"
                  id="setFooterLogoPreview"
                  style="max-height: 54px; max-width: 100%; object-fit: contain;"
                  onerror="this.hidden=true; document.getElementById('setFooterLogoWrap').hidden=true;"
                />
              </div>
              <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                <button type="button" class="btn btn-outline-dark btn-sm" style="flex: 1;" data-fm-target="setFooterLogoPath" data-fm-preview="setFooterLogoPreview" data-fm-type="image">
                  Select / Upload
                </button>
                <button type="button" class="btn btn-danger-outline btn-sm" data-clear-setting="setFooterLogoPath" data-clear-preview="setFooterLogoPreview" data-clear-wrap="setFooterLogoWrap" @if (! $fLogoVal) hidden @endif>
                  Remove
                </button>
              </div>
              <input type="hidden" id="setFooterLogoPath" name="footer_logo_path" value="{{ $fLogoVal }}" />
            </div>
          </section>

          <section class="admin-panel">
            <div class="admin-panel-head"><div><h2>Favicon</h2></div></div>
            <div class="admin-aside-stack">
              @php
                $favVal = old('favicon_path', $settings['favicon_path']);
                $favExists = $favVal && \Illuminate\Support\Facades\File::exists(public_path($favVal));
              @endphp
              <div style="background: #f9fafb; border: 1px solid #e5e7eb; padding: 0.75rem; border-radius: 10px; text-align: center;" id="setFavWrap" @if (! $favExists) hidden @endif>
                <img
                  @if ($favExists) src="{{ asset($favVal) }}" @endif
                  alt="Favicon Preview"
                  id="setFavPreview"
                  style="width: 36px; height: 36px; object-fit: contain;"
                  onerror="this.hidden=true; document.getElementById('setFavWrap').hidden=true;"
                />
              </div>
              <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                <button type="button" class="btn btn-outline-dark btn-sm" style="flex: 1;" data-fm-target="setFavPath" data-fm-preview="setFavPreview" data-fm-type="image">
                  Select / Upload Favicon
                </button>
                <button type="button" class="btn btn-danger-outline btn-sm" data-clear-setting="setFavPath" data-clear-preview="setFavPreview" data-clear-wrap="setFavWrap" @if (! $favVal) hidden @endif>
                  Remove
                </button>
              </div>
              <input type="hidden" id="setFavPath" name="favicon_path" value="{{ $favVal }}" />
            </div>
          </section>
        </aside>
      </div>
    </div>

    <!-- TAB 2: CONTACT PAGE -->
    <div data-settings-panel="contact" hidden>
      <section class="admin-panel">
        <div class="admin-panel-head"><div><h2>Primary Contact Details</h2></div></div>
        <div class="admin-form-grid">
          <div class="admin-field">
            <label for="setPhone">Phone Number</label>
            <input type="text" id="setPhone" name="phone" value="{{ old('phone', $settings['phone']) }}" placeholder="+91 98230 00000" />
          </div>

          <div class="admin-field">
            <label for="setWhatsapp">WhatsApp Number (with country code)</label>
            <input type="text" id="setWhatsapp" name="whatsapp_number" value="{{ old('whatsapp_number', $settings['whatsapp_number']) }}" placeholder="919823000000" />
          </div>

          <div class="admin-field">
            <label for="setEmail">Official Email</label>
            <input type="email" id="setEmail" name="email" value="{{ old('email', $settings['email']) }}" placeholder="info@himalayainfra.com" />
          </div>

          <div class="admin-field">
            <label for="setHours">Office Hours</label>
            <input type="text" id="setHours" name="office_hours" value="{{ old('office_hours', $settings['office_hours']) }}" placeholder="Mon – Sun: 10:00 AM – 7:00 PM" />
          </div>
        </div>
      </section>

      <section class="admin-panel">
        <div class="admin-panel-head"><div><h2>Corporate Office &amp; Location</h2></div></div>
        <div class="admin-form-grid">
          <div class="admin-field">
            <label for="setCity">City / Region (Footer)</label>
            <input type="text" id="setCity" name="office_city" value="{{ old('office_city', $settings['office_city']) }}" placeholder="Nagpur, Maharashtra, India" />
          </div>

          <div class="admin-field">
            <label for="setMapUrl">Google Maps Share URL</label>
            <input type="url" id="setMapUrl" name="office_map_url" value="{{ old('office_map_url', $settings['office_map_url']) }}" placeholder="https://maps.google.com/..." />
          </div>

          <div class="admin-field admin-field-span-full">
            <label for="setAddress">Full Office Address</label>
            <textarea id="setAddress" name="office_address" rows="2">{{ old('office_address', $settings['office_address']) }}</textarea>
          </div>

          <div class="admin-field admin-field-span-full">
            <label for="setMapEmbed">Google Maps Embed URL (iframe src)</label>
            <input type="url" id="setMapEmbed" name="office_map_embed_url" value="{{ old('office_map_embed_url', $settings['office_map_embed_url']) }}" placeholder="https://maps.google.com/maps?..." />
          </div>
        </div>
      </section>
    </div>

    <!-- TAB 3: HOME PAGE COUNTERS & SEO -->
    <div data-settings-panel="home" hidden>
      <section class="admin-panel">
        <div class="admin-panel-head"><div><h2>Homepage Counters (4 Blocks)</h2></div></div>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 1rem;">
          @foreach ($counters as $idx => $counter)
            <div style="border: 1px solid #e5e7eb; border-radius: 10px; padding: 1rem; background: #fafafa;">
              <strong style="display: block; margin-bottom: 0.65rem; font-size: 0.85rem; color: #8c6a1f;">Counter #{{ $idx + 1 }}</strong>
              <div class="admin-form-grid">
                <div class="admin-field">
                  <label>Number</label>
                  <input type="text" name="counters[{{ $idx }}][value]" value="{{ old("counters.{$idx}.value", $counter['value'] ?? '') }}" placeholder="e.g. 37" />
                </div>
                <div class="admin-field">
                  <label>Suffix</label>
                  <input type="text" name="counters[{{ $idx }}][suffix]" value="{{ old("counters.{$idx}.suffix", $counter['suffix'] ?? '+') }}" placeholder="+" />
                </div>
                <div class="admin-field admin-field-span-full">
                  <label>Title</label>
                  <input type="text" name="counters[{{ $idx }}][title]" value="{{ old("counters.{$idx}.title", $counter['title'] ?? '') }}" placeholder="e.g. Years experience" />
                </div>
                <div class="admin-field admin-field-span-full">
                  <label>Subtitle</label>
                  <input type="text" name="counters[{{ $idx }}][desc]" value="{{ old("counters.{$idx}.desc", $counter['desc'] ?? '') }}" />
                </div>
              </div>
            </div>
          @endforeach
        </div>
      </section>

      <section class="admin-panel">
        <div class="admin-panel-head"><div><h2>Home Page SEO &amp; Open Graph</h2></div></div>
        @include('admin.partials.page-seo-fields', ['pageKey' => 'home', 'pageMeta' => $seoPages['home']])
      </section>
    </div>

    <!-- TAB 4: ABOUT PAGE SEO -->
    <div data-settings-panel="about" hidden>
      <section class="admin-panel">
        <div class="admin-panel-head"><div><h2>About Page SEO &amp; Open Graph</h2></div></div>
        @include('admin.partials.page-seo-fields', ['pageKey' => 'about', 'pageMeta' => $seoPages['about']])
      </section>
    </div>

    <!-- TAB 5: ALL PAGES SEO -->
    <div data-settings-panel="all-seo" hidden>
      @foreach ($seoPages as $pageKey => $pageMeta)
        @if (! in_array($pageKey, ['home', 'about'], true))
          <section class="admin-panel">
            <div class="admin-panel-head">
              <div>
                <h2>{{ $pageMeta['label'] }} <small style="font-weight: 400; color: #6b7280;">({{ $pageMeta['url'] }})</small></h2>
              </div>
            </div>
            @include('admin.partials.page-seo-fields', ['pageKey' => $pageKey, 'pageMeta' => $pageMeta])
          </section>
        @endif
      @endforeach
    </div>

    <div style="margin-top: 1rem; display: flex; justify-content: flex-end;">
      <button type="submit" class="btn btn-gold">Save All Settings</button>
    </div>
  </form>
@endsection

@push('scripts')
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const tabBtns = document.querySelectorAll('[data-settings-tab]');
      const panels = document.querySelectorAll('[data-settings-panel]');

      const activateTab = (key) => {
        tabBtns.forEach((b) => {
          const active = b.dataset.settingsTab === key;
          b.classList.toggle('btn-gold', active);
          b.classList.toggle('btn-outline-dark', !active);
        });
        panels.forEach((p) => {
          p.hidden = p.dataset.settingsPanel !== key;
        });
        try { sessionStorage.setItem('adminSettingsTab', key); } catch (e) {}
      };

      tabBtns.forEach((btn) => {
        btn.addEventListener('click', () => activateTab(btn.dataset.settingsTab));
      });

      let savedTab = 'general';
      try { savedTab = sessionStorage.getItem('adminSettingsTab') || 'general'; } catch (e) {}
      if (!document.querySelector(`[data-settings-panel="${savedTab}"]`)) savedTab = 'general';
      activateTab(savedTab);

      document.addEventListener('click', (e) => {
        const clr = e.target.closest('[data-clear-setting]');
        if (clr) {
          const input = document.getElementById(clr.dataset.clearSetting);
          const preview = document.getElementById(clr.dataset.clearPreview);
          const wrap = clr.dataset.clearWrap ? document.getElementById(clr.dataset.clearWrap) : null;
          if (input) input.value = '';
          if (preview) {
            preview.removeAttribute('src');
            preview.hidden = true;
          }
          if (wrap) wrap.hidden = true;
          clr.hidden = true;
        }
      });

      document.querySelectorAll('input[type="hidden"][id]').forEach((input) => {
        const clrBtn = document.querySelector(`[data-clear-setting="${input.id}"]`);
        if (!clrBtn) return;
        const wrapId = clrBtn.dataset.clearWrap;
        const wrap = wrapId ? document.getElementById(wrapId) : null;
        input.addEventListener('input', () => {
          const has = input.value.trim() !== '';
          if (wrap) wrap.hidden = !has;
          clrBtn.hidden = !has;
        });
      });
    });
  </script>
@endpush
