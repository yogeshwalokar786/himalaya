@extends('admin.layout')

@section('title', 'Analytics & Pixels — Himalaya Infra Admin')
@section('kicker', 'MARKETING & TRACKING')
@section('heading', 'Analytics, Tags & Pixels')

@section('content')
  @php
    $trackingEnabled = old('tracking_enabled', $settings['tracking_enabled'] ?? '1') === '1';

    $analyticsCards = [
      [
        'toggle' => 'gtm_enabled',
        'field' => 'gtm_container_id',
        'title' => 'Google Tag Manager',
        'subtitle' => 'Central container for tags & triggers',
        'placeholder' => 'GTM-XXXXXXX',
        'hint' => 'Injects GTM <script> in <head> and <noscript> in <body>.',
        'badge' => 'GTM',
        'tone' => 'blue',
      ],
      [
        'toggle' => 'ga4_enabled',
        'field' => 'ga4_measurement_id',
        'title' => 'Google Analytics 4',
        'subtitle' => 'Traffic, user behavior & events',
        'placeholder' => 'G-XXXXXXXXXX',
        'hint' => 'Loads gtag.js and tracks page views automatically.',
        'badge' => 'GA4',
        'tone' => 'amber',
      ],
      [
        'toggle' => 'google_ads_enabled',
        'field' => 'google_ads_id',
        'title' => 'Google Ads Tag',
        'subtitle' => 'Remarketing & ad conversion tracking',
        'placeholder' => 'AW-XXXXXXXXX',
        'hint' => 'Hooks your Google Ads ID into gtag.js.',
        'badge' => 'ADS',
        'tone' => 'emerald',
      ],
      [
        'toggle' => 'clarity_enabled',
        'field' => 'clarity_project_id',
        'title' => 'Microsoft Clarity',
        'subtitle' => 'Heatmaps & session recordings',
        'placeholder' => 'e.g. k8x9yz12ab',
        'hint' => 'Project ID from clarity.microsoft.com.',
        'badge' => 'CLR',
        'tone' => 'indigo',
      ],
      [
        'toggle' => 'meta_pixel_enabled',
        'field' => 'meta_pixel_id',
        'title' => 'Meta (Facebook) Pixel',
        'subtitle' => 'Instagram & Facebook ad attribution',
        'placeholder' => 'e.g. 123456789012345',
        'hint' => 'Numeric Pixel ID from Meta Events Manager (fires PageView).',
        'badge' => 'FB',
        'tone' => 'sky',
      ],
    ];

    $verificationCards = [
      [
        'toggle' => 'google_verify_enabled',
        'field' => 'google_site_verification',
        'title' => 'Google Search Console',
        'subtitle' => 'google-site-verification meta tag',
        'placeholder' => 'Paste verification content string',
        'hint' => 'Renders <meta name="google-site-verification" content="...">.',
        'badge' => 'GSC',
        'tone' => 'blue',
      ],
      [
        'toggle' => 'bing_verify_enabled',
        'field' => 'bing_site_verification',
        'title' => 'Bing Webmaster Tools',
        'subtitle' => 'msvalidate.01 meta tag',
        'placeholder' => 'Paste verification content string',
        'hint' => 'Renders <meta name="msvalidate.01" content="...">.',
        'badge' => 'BNG',
        'tone' => 'teal',
      ],
      [
        'toggle' => 'meta_verify_enabled',
        'field' => 'meta_domain_verification',
        'title' => 'Meta Domain Verification',
        'subtitle' => 'facebook-domain-verification meta tag',
        'placeholder' => 'Paste verification content string',
        'hint' => 'Renders <meta name="facebook-domain-verification" content="...">.',
        'badge' => 'DOM',
        'tone' => 'sky',
      ],
    ];

    $customCards = [
      [
        'toggle' => 'custom_head_enabled',
        'field' => 'custom_head_scripts',
        'title' => 'Custom <head> Scripts',
        'subtitle' => 'Injected before </head> (LinkedIn Insight, Hotjar, Schema JSON-LD)',
        'placeholder' => '<!-- Paste <script>, <meta>, or JSON-LD tags for <head> -->',
        'rows' => 4,
        'badge' => 'HEAD',
        'tone' => 'slate',
      ],
      [
        'toggle' => 'custom_body_start_enabled',
        'field' => 'custom_body_start_scripts',
        'title' => 'Custom <body> Top Scripts',
        'subtitle' => 'Injected immediately after <body> opens',
        'placeholder' => '<!-- Paste <noscript> or top-of-body tags -->',
        'rows' => 3,
        'badge' => 'TOP',
        'tone' => 'slate',
      ],
      [
        'toggle' => 'custom_body_end_enabled',
        'field' => 'custom_body_end_scripts',
        'title' => 'Custom <body> Footer Scripts',
        'subtitle' => 'Injected right before </body> (Chat widgets, custom event listeners)',
        'placeholder' => '<!-- Paste footer scripts or chat widgets before </body> -->',
        'rows' => 4,
        'badge' => 'END',
        'tone' => 'slate',
      ],
    ];
  @endphp

  <form method="POST" action="{{ route('admin.tracking.update') }}" class="trk-form">
    @csrf
    @method('PUT')

    <!-- MASTER CONTROL BAR -->
    <div class="trk-master-bar">
      <div class="trk-master-info">
        <label class="trk-switch" aria-label="Master tracking toggle">
          <input type="checkbox" name="tracking_enabled" value="1" id="trkMasterToggle" {{ $trackingEnabled ? 'checked' : '' }} />
          <span class="trk-switch-slider"></span>
        </label>
        <div>
          <div class="trk-master-title">
            Frontend Tracking &amp; Pixels
            <span class="trk-state-pill {{ $trackingEnabled ? 'is-on' : 'is-off' }}" id="trkMasterState">
              {{ $trackingEnabled ? 'Active' : 'Inactive' }}
            </span>
          </div>
          <p class="trk-master-sub">Master switch to enable or pause all analytics scripts &amp; pixels on the live website.</p>
        </div>
      </div>

      <button type="submit" class="btn btn-gold">Save All Changes</button>
    </div>

    <!-- SECTION 1: ANALYTICS & PIXELS -->
    <div class="trk-section">
      <div class="trk-section-head">
        <h2>Analytics &amp; Ad Pixels</h2>
        <p>Toggle each integration Active or Inactive independently without losing your saved IDs.</p>
      </div>

      <div class="trk-grid">
        @foreach ($analyticsCards as $card)
          @php
            $isOn = ($settings[$card['toggle']] ?? '1') === '1';
            $val = old($card['field'], $settings[$card['field']] ?? '');
          @endphp
          <div class="trk-card {{ $isOn ? '' : 'is-inactive' }}" data-trk-card>
            <div class="trk-card-head">
              <div class="trk-card-brand">
                <span class="trk-icon trk-tone-{{ $card['tone'] }}">{{ $card['badge'] }}</span>
                <div>
                  <h3>{{ $card['title'] }}</h3>
                  <p>{{ $card['subtitle'] }}</p>
                </div>
              </div>
              <div class="trk-toggle-wrap">
                <span class="trk-state-pill {{ $isOn ? 'is-on' : 'is-off' }}" data-trk-pill>
                  {{ $isOn ? 'Active' : 'Inactive' }}
                </span>
                <label class="trk-switch" aria-label="Toggle {{ $card['title'] }}">
                  <input type="checkbox" name="{{ $card['toggle'] }}" value="1" data-trk-toggle {{ $isOn ? 'checked' : '' }} />
                  <span class="trk-switch-slider"></span>
                </label>
              </div>
            </div>
            <div class="trk-card-body">
              <input
                type="text"
                name="{{ $card['field'] }}"
                value="{{ $val }}"
                placeholder="{{ $card['placeholder'] }}"
                class="trk-input"
              />
              <span class="trk-hint">{{ $card['hint'] }}</span>
            </div>
          </div>
        @endforeach
      </div>
    </div>

    <!-- SECTION 2: SITE VERIFICATION -->
    <div class="trk-section">
      <div class="trk-section-head">
        <h2>Search Engine &amp; Domain Verification</h2>
        <p>Meta verification tags added cleanly to &lt;head&gt; for Search Console, Bing, and Meta Business.</p>
      </div>

      <div class="trk-grid trk-grid-3">
        @foreach ($verificationCards as $card)
          @php
            $isOn = ($settings[$card['toggle']] ?? '1') === '1';
            $val = old($card['field'], $settings[$card['field']] ?? '');
          @endphp
          <div class="trk-card {{ $isOn ? '' : 'is-inactive' }}" data-trk-card>
            <div class="trk-card-head">
              <div class="trk-card-brand">
                <span class="trk-icon trk-tone-{{ $card['tone'] }}">{{ $card['badge'] }}</span>
                <div>
                  <h3>{{ $card['title'] }}</h3>
                  <p>{{ $card['subtitle'] }}</p>
                </div>
              </div>
              <div class="trk-toggle-wrap">
                <span class="trk-state-pill {{ $isOn ? 'is-on' : 'is-off' }}" data-trk-pill>
                  {{ $isOn ? 'Active' : 'Inactive' }}
                </span>
                <label class="trk-switch" aria-label="Toggle {{ $card['title'] }}">
                  <input type="checkbox" name="{{ $card['toggle'] }}" value="1" data-trk-toggle {{ $isOn ? 'checked' : '' }} />
                  <span class="trk-switch-slider"></span>
                </label>
              </div>
            </div>
            <div class="trk-card-body">
              <input
                type="text"
                name="{{ $card['field'] }}"
                value="{{ $val }}"
                placeholder="{{ $card['placeholder'] }}"
                class="trk-input"
              />
              <span class="trk-hint">{{ $card['hint'] }}</span>
            </div>
          </div>
        @endforeach
      </div>
    </div>

    <!-- SECTION 3: CUSTOM SCRIPTS -->
    <div class="trk-section">
      <div class="trk-section-head">
        <h2>Custom Scripts &amp; Third-Party Snippets</h2>
        <p>Paste raw HTML/JS snippets (LinkedIn, Hotjar, chat widgets, custom schema) and toggle each slot independently.</p>
      </div>

      <div class="trk-stack">
        @foreach ($customCards as $card)
          @php
            $isOn = ($settings[$card['toggle']] ?? '1') === '1';
            $val = old($card['field'], $settings[$card['field']] ?? '');
          @endphp
          <div class="trk-card {{ $isOn ? '' : 'is-inactive' }}" data-trk-card>
            <div class="trk-card-head">
              <div class="trk-card-brand">
                <span class="trk-icon trk-tone-{{ $card['tone'] }}">{{ $card['badge'] }}</span>
                <div>
                  <h3>{{ $card['title'] }}</h3>
                  <p>{{ $card['subtitle'] }}</p>
                </div>
              </div>
              <div class="trk-toggle-wrap">
                <span class="trk-state-pill {{ $isOn ? 'is-on' : 'is-off' }}" data-trk-pill>
                  {{ $isOn ? 'Active' : 'Inactive' }}
                </span>
                <label class="trk-switch" aria-label="Toggle {{ $card['title'] }}">
                  <input type="checkbox" name="{{ $card['toggle'] }}" value="1" data-trk-toggle {{ $isOn ? 'checked' : '' }} />
                  <span class="trk-switch-slider"></span>
                </label>
              </div>
            </div>
            <div class="trk-card-body">
              <textarea
                name="{{ $card['field'] }}"
                rows="{{ $card['rows'] }}"
                placeholder="{{ $card['placeholder'] }}"
                class="trk-textarea"
              >{{ $val }}</textarea>
            </div>
          </div>
        @endforeach
      </div>
    </div>

    <div class="trk-footer-actions">
      <button type="submit" class="btn btn-gold">Save All Changes</button>
    </div>
  </form>

  <script>
    document.addEventListener('DOMContentLoaded', function () {
      const masterToggle = document.getElementById('trkMasterToggle');
      const masterState = document.getElementById('trkMasterState');
      if (masterToggle && masterState) {
        masterToggle.addEventListener('change', function () {
          const on = masterToggle.checked;
          masterState.textContent = on ? 'Active' : 'Inactive';
          masterState.classList.toggle('is-on', on);
          masterState.classList.toggle('is-off', !on);
        });
      }

      document.querySelectorAll('[data-trk-card]').forEach(function (card) {
        const toggle = card.querySelector('[data-trk-toggle]');
        const pill = card.querySelector('[data-trk-pill]');
        if (!toggle || !pill) return;

        toggle.addEventListener('change', function () {
          const on = toggle.checked;
          card.classList.toggle('is-inactive', !on);
          pill.textContent = on ? 'Active' : 'Inactive';
          pill.classList.toggle('is-on', on);
          pill.classList.toggle('is-off', !on);
        });
      });
    });
  </script>
@endsection
