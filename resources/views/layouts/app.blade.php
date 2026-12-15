@php
  $cfg = $siteSettings ?? \App\Models\SiteSetting::allCached();
  $siteName = $cfg['site_name'] ?? 'Himalaya Infra Projects';
  $siteLegal = $cfg['site_legal_name'] ?? '';
  $siteTagline = $cfg['site_tagline'] ?? '';
  $logoPath = $cfg['logo_path'] ?? '';
  $footerLogoPath = ! empty($cfg['footer_logo_path']) ? $cfg['footer_logo_path'] : $logoPath;
  $faviconPath = $cfg['favicon_path'] ?? '';
  $phoneDisplay = $cfg['phone'] ?? '';
  $phoneHref = $phoneDisplay !== '' ? 'tel:' . preg_replace('/[^0-9+]/', '', $phoneDisplay) : '';
  $waDigits = preg_replace('/\D+/', '', (string) ($cfg['whatsapp_number'] ?? ''));
  $waUrl = $waDigits !== '' ? 'https://wa.me/' . $waDigits . '?text=' . rawurlencode("Hello {$siteName}, I would like to enquire about your projects.") : '';
  $watermark = $cfg['footer_watermark'] ?? '';

  $trackingEnabled = ($cfg['tracking_enabled'] ?? '1') === '1';
  $gtmId = ($cfg['gtm_enabled'] ?? '1') === '1' ? trim((string) ($cfg['gtm_container_id'] ?? '')) : '';
  $ga4Id = ($cfg['ga4_enabled'] ?? '1') === '1' ? trim((string) ($cfg['ga4_measurement_id'] ?? '')) : '';
  $gadsId = ($cfg['google_ads_enabled'] ?? '1') === '1' ? trim((string) ($cfg['google_ads_id'] ?? '')) : '';
  $metaPixelId = ($cfg['meta_pixel_enabled'] ?? '1') === '1' ? trim((string) ($cfg['meta_pixel_id'] ?? '')) : '';
  $clarityId = ($cfg['clarity_enabled'] ?? '1') === '1' ? trim((string) ($cfg['clarity_project_id'] ?? '')) : '';
  $gscVerify = ($cfg['google_verify_enabled'] ?? '1') === '1' ? trim((string) ($cfg['google_site_verification'] ?? '')) : '';
  $bingVerify = ($cfg['bing_verify_enabled'] ?? '1') === '1' ? trim((string) ($cfg['bing_site_verification'] ?? '')) : '';
  $metaDomainVerify = ($cfg['meta_verify_enabled'] ?? '1') === '1' ? trim((string) ($cfg['meta_domain_verification'] ?? '')) : '';
  $customHeadScripts = ($cfg['custom_head_enabled'] ?? '1') === '1' ? (string) ($cfg['custom_head_scripts'] ?? '') : '';
  $customBodyStartScripts = ($cfg['custom_body_start_enabled'] ?? '1') === '1' ? (string) ($cfg['custom_body_start_scripts'] ?? '') : '';
  $customBodyEndScripts = ($cfg['custom_body_end_enabled'] ?? '1') === '1' ? (string) ($cfg['custom_body_end_scripts'] ?? '') : '';
  $primaryGtagId = $ga4Id !== '' ? $ga4Id : $gadsId;
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  <title>@yield('title', $siteTagline !== '' ? $siteName . ' | ' . $siteTagline : $siteName)</title>
  <meta name="description" content="@yield('meta_description', $siteLegal !== '' ? $siteLegal : $siteName)" />
  @if ($faviconPath)
    <link rel="icon" href="{{ asset($faviconPath) }}" />
  @endif
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
  @stack('head')
  <link rel="stylesheet" href="{{ asset('css/styles.css') }}?v={{ filemtime(public_path('css/styles.css')) }}" />
  @if ($gscVerify !== '')
    <meta name="google-site-verification" content="{{ $gscVerify }}" />
  @endif
  @if ($bingVerify !== '')
    <meta name="msvalidate.01" content="{{ $bingVerify }}" />
  @endif
  @if ($metaDomainVerify !== '')
    <meta name="facebook-domain-verification" content="{{ $metaDomainVerify }}" />
  @endif
  @if ($trackingEnabled)
    @if ($gtmId !== '')
      <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer',@json($gtmId));</script>
    @endif
    @if ($primaryGtagId !== '')
      <script async src="https://www.googletagmanager.com/gtag/js?id={{ urlencode($primaryGtagId) }}"></script>
      <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        @if ($ga4Id !== '')
          gtag('config', @json($ga4Id));
        @endif
        @if ($gadsId !== '')
          gtag('config', @json($gadsId));
        @endif
      </script>
    @endif
    @if ($metaPixelId !== '')
      <script>
        !function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,document,'script','https://connect.facebook.net/en_US/fbevents.js');
        fbq('init', @json($metaPixelId));
        fbq('track', 'PageView');
      </script>
    @endif
    @if ($clarityId !== '')
      <script>(function(c,l,a,r,i,t,y){c[a]=c[a]||function(){(c[a].q=c[a].q||[]).push(arguments)};t=l.createElement(r);t.async=1;t.src="https://www.clarity.ms/tag/"+i;y=l.getElementsByTagName(r)[0];y.parentNode.insertBefore(t,y);})(window,document,"clarity","script",@json($clarityId));</script>
    @endif
    @if (trim($customHeadScripts) !== '')
      {!! $customHeadScripts !!}
    @endif
  @endif
</head>
<body>
  @if ($trackingEnabled)
    @if ($gtmId !== '')
      <noscript><iframe src="https://www.googletagmanager.com/ns.html?id={{ urlencode($gtmId) }}" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    @endif
    @if ($metaPixelId !== '')
      <noscript><img height="1" width="1" style="display:none" src="https://www.facebook.com/tr?id={{ urlencode($metaPixelId) }}&ev=PageView&noscript=1" alt="" /></noscript>
    @endif
    @if (trim($customBodyStartScripts) !== '')
      {!! $customBodyStartScripts !!}
    @endif
  @endif
  <!-- Minimal Architectural Top Navigation -->
  <header class="site-header" id="siteHeader">
    <div class="container header-inner">
      <a href="{{ route('home') }}" class="brand" aria-label="{{ $siteName }} Home">
        @if ($logoPath !== '')
          <img src="{{ asset($logoPath) }}" alt="{{ $siteName }}" class="brand-logo" />
        @else
          <span style="font-weight: 700; letter-spacing: 0.06em; color: #fff;">{{ $siteName }}</span>
        @endif
      </a>

      <nav class="main-nav" aria-label="Primary Navigation">
        <a href="{{ route('about') }}" class="{{ request()->routeIs('about', 'directors') ? 'nav-active' : '' }}">About</a>
        <a href="{{ route('projects') }}" class="{{ request()->routeIs('projects', 'project') ? 'nav-active' : '' }}">Projects</a>
        <a href="{{ route('media') }}" class="{{ request()->routeIs('media') ? 'nav-active' : '' }}">Media</a>
        <a href="{{ route('career') }}" class="{{ request()->routeIs('career') ? 'nav-active' : '' }}">Career</a>
        <a href="{{ route('blogs') }}" class="{{ request()->routeIs('blogs', 'blog') ? 'nav-active' : '' }}">Blogs</a>
        <a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'nav-active' : '' }}">Contact Us</a>
      </nav>

      <div class="header-actions">
        @if ($waUrl !== '')
          <a
            href="{{ $waUrl }}"
            target="_blank"
            rel="noopener noreferrer"
            class="btn btn-ghost header-whatsapp-btn"
            aria-label="Chat on WhatsApp"
          >
            <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
              <path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91C21.95 6.45 17.5 2 12.04 2zm5.79 14.04c-.24.68-1.41 1.3-1.95 1.38-.5.08-1.13.11-1.82-.11-.42-.13-.96-.31-1.65-.61-2.9-1.25-4.79-4.18-4.94-4.38-.14-.2-1.18-1.57-1.18-3s.75-2.13 1.02-2.42c.27-.29.59-.36.79-.36h.57c.18 0 .43-.07.67.51.24.59.83 2.02.9 2.17.07.15.12.33.02.53-.1.2-.15.33-.3.5-.15.18-.31.4-.44.54-.15.15-.3.31-.13.61.17.3.76 1.25 1.63 2.03 1.12 1 2.06 1.31 2.36 1.46.3.15.47.13.64-.07.17-.2.74-.86.94-1.16.2-.3.4-.25.67-.15.27.1 1.73.82 2.02.97.3.15.5.22.57.34.07.12.07.7-.17 1.38z"/>
            </svg>
            <span>WhatsApp</span>
          </a>
        @endif
        <button type="button" class="menu-toggle" id="menuToggle" aria-label="Open menu" aria-expanded="false">
          <span></span><span></span>
        </button>
      </div>
    </div>
  </header>

  <!-- Mobile Navigation Drawer -->
  <div class="mobile-drawer" id="mobileDrawer" aria-hidden="true">
    <div class="mobile-drawer-inner">
      <div class="drawer-header">
        @if ($logoPath !== '')
          <img src="{{ asset($logoPath) }}" alt="{{ $siteName }}" class="drawer-logo" />
        @else
          <span style="font-weight: 700; color: #fff;">{{ $siteName }}</span>
        @endif
        <button type="button" class="drawer-close" id="drawerClose" aria-label="Close menu">&times;</button>
      </div>

      <nav class="mobile-nav" aria-label="Mobile Navigation">
        <a href="{{ route('about') }}" class="drawer-link">
          <span class="drawer-num">01</span>
          <span class="drawer-label">About</span>
          <span class="drawer-arrow">&rarr;</span>
        </a>
        <a href="{{ route('projects') }}" class="drawer-link">
          <span class="drawer-num">02</span>
          <span class="drawer-label">Projects</span>
          <span class="drawer-arrow">&rarr;</span>
        </a>
        <a href="{{ route('media') }}" class="drawer-link">
          <span class="drawer-num">03</span>
          <span class="drawer-label">Media</span>
          <span class="drawer-arrow">&rarr;</span>
        </a>
        <a href="{{ route('career') }}" class="drawer-link">
          <span class="drawer-num">04</span>
          <span class="drawer-label">Career</span>
          <span class="drawer-arrow">&rarr;</span>
        </a>
        <a href="{{ route('blogs') }}" class="drawer-link">
          <span class="drawer-num">05</span>
          <span class="drawer-label">Blogs</span>
          <span class="drawer-arrow">&rarr;</span>
        </a>
        <a href="{{ route('contact') }}" class="drawer-link">
          <span class="drawer-num">06</span>
          <span class="drawer-label">Contact Us</span>
          <span class="drawer-arrow">&rarr;</span>
        </a>
      </nav>

      <div class="drawer-footer">
        <a href="{{ route('contact') }}" class="btn btn-gold btn-full">Connect With Us</a>
        @if ($phoneHref !== '' || $waUrl !== '')
          <div class="drawer-quick-links">
            @if ($phoneHref !== '')
              <a href="{{ $phoneHref }}" class="drawer-quick-pill">Call Us</a>
            @endif
            @if ($waUrl !== '')
              <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer" class="drawer-quick-pill">WhatsApp</a>
            @endif
          </div>
        @endif
        @if (! empty($cfg['office_city']))
          <p class="drawer-meta">Est. 1987 &middot; {{ $cfg['office_city'] }}</p>
        @endif
      </div>
    </div>
  </div>

  <main>
    @yield('content')
  </main>

  <!-- LUXURY FOOTER -->
  <footer class="site-footer">
    <div class="container">
      <div class="footer-top">
        <div class="footer-brand">
          @if ($footerLogoPath !== '')
            <img src="{{ asset($footerLogoPath) }}" alt="{{ $siteName }}" class="footer-logo" />
          @else
            <strong style="color: #fff; font-size: 1.1rem;">{{ $siteName }}</strong>
          @endif
          @if ($siteTagline !== '')
            <p>{{ $siteTagline }}</p>
          @endif
        </div>

        <div class="footer-newsletter" style="display: flex; flex-direction: column; gap: 0.75rem; max-width: 440px;">
          <span style="font-size: 0.72rem; font-weight: 700; letter-spacing: 0.16em; color: #c59b4f; text-transform: uppercase;">Private Advisory &amp; Site Visits</span>
          <p style="margin: 0; font-size: 0.92rem; color: rgba(255, 255, 255, 0.78); line-height: 1.55;">
            Connect directly with our team for sanctioned floor plans, availability, and guided site tours.
          </p>
          <div style="display: flex; gap: 0.75rem; flex-wrap: wrap; margin-top: 0.2rem;">
            <a href="{{ route('projects') }}" class="btn btn-gold">Explore Projects &rarr;</a>
            @if ($waUrl !== '')
              <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline-light">WhatsApp Desk &nearr;</a>
            @else
              <a href="{{ route('contact') }}" class="btn btn-outline-light">Contact Us &rarr;</a>
            @endif
          </div>
        </div>
      </div>

      <div class="footer-directory">
        <div class="footer-col">
          <h4>About Us</h4>
          <a href="{{ route('about') }}">Legacy Since 1987</a>
          <a href="{{ route('directors') }}">Board &amp; Leadership</a>
          <a href="{{ route('media') }}">Media &amp; Press</a>
          <a href="{{ route('blogs') }}">Blogs &amp; Insights</a>
        </div>

        <div class="footer-col">
          <h4>Customer Care</h4>
          <a href="{{ route('contact') }}">Schedule Site Visit</a>
          <a href="{{ route('projects') }}">All Projects</a>
          <a href="{{ route('nri-corner') }}">NRI Corner</a>
          <a href="{{ route('faqs') }}">FAQs</a>
        </div>

        <div class="footer-col">
          <h4>Corporate Office</h4>
          @if ($siteLegal !== '' || ! empty($cfg['office_address']) || ! empty($cfg['office_city']))
            <p class="footer-address">
              @if ($siteLegal !== '')
                {{ $siteLegal }}<br />
              @endif
              @if (! empty($cfg['office_address']))
                {{ $cfg['office_address'] }}<br />
              @endif
              @if (! empty($cfg['office_city']))
                {{ $cfg['office_city'] }}
              @endif
            </p>
          @endif
          @if (! empty($cfg['office_hours']))
            <p class="footer-hours">{{ $cfg['office_hours'] }}</p>
          @endif
          @php
            $hasSocials = ! empty($cfg['social_linkedin']) || ! empty($cfg['social_instagram']) || ! empty($cfg['social_youtube']) || ! empty($cfg['social_facebook']);
          @endphp
          @if ($hasSocials)
            <div class="footer-socials" aria-label="Social Media">
              @if (! empty($cfg['social_linkedin']))
                <a href="{{ $cfg['social_linkedin'] }}" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn" title="LinkedIn">
                  <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.28 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.75M6.88 8.56a1.68 1.68 0 0 0 1.68-1.68c0-.93-.75-1.69-1.68-1.69a1.69 1.69 0 0 0-1.69 1.69c0 .93.76 1.68 1.69 1.68m1.39 9.94v-8.37H5.5v8.37h2.77z"/>
                  </svg>
                </a>
              @endif
              @if (! empty($cfg['social_instagram']))
                <a href="{{ $cfg['social_instagram'] }}" target="_blank" rel="noopener noreferrer" aria-label="Instagram" title="Instagram">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <rect x="2" y="2" width="20" height="20" rx="5" ry="5"/>
                    <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/>
                    <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/>
                  </svg>
                </a>
              @endif
              @if (! empty($cfg['social_youtube']))
                <a href="{{ $cfg['social_youtube'] }}" target="_blank" rel="noopener noreferrer" aria-label="YouTube" title="YouTube">
                  <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path d="M23.5 6.2a3 3 0 0 0-2.1-2.1C19.5 3.6 12 3.6 12 3.6s-7.5 0-9.4.5A3 3 0 0 0 .5 6.2C0 8.1 0 12 0 12s0 3.9.5 5.8a3 3 0 0 0 2.1 2.1c1.9.5 9.4.5 9.4.5s7.5 0 9.4-.5a3 3 0 0 0 2.1-2.1c.5-1.9.5-5.8.5-5.8s0-3.9-.5-5.8zM9.6 15.6V8.4l6.3 3.6-6.3 3.6z"/>
                  </svg>
                </a>
              @endif
              @if (! empty($cfg['social_facebook']))
                <a href="{{ $cfg['social_facebook'] }}" target="_blank" rel="noopener noreferrer" aria-label="Facebook" title="Facebook">
                  <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path d="M14 13.5h2.5l1-4H14v-2c0-1.03 0-2 2-2h1.5V2.14c-.326-.043-1.557-.14-2.857-.14C11.928 2 10 3.657 10 6.7v2.8H7v4h3V22h4v-8.5z"/>
                  </svg>
                </a>
              @endif
            </div>
          @endif
        </div>
      </div>

      <div class="footer-bottom">
        <span>&copy; {{ date('Y') }} {{ $siteLegal }} All rights reserved.</span>
        @php
          $footerPolicies = collect();
          try {
            if (\Illuminate\Support\Facades\Schema::hasTable('policy_pages')) {
              $footerPolicies = \App\Models\PolicyPage::where('is_active', true)
                ->where('show_in_footer', true)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get();
            }
          } catch (\Throwable $e) {
            $footerPolicies = collect();
          }
        @endphp
        @if ($footerPolicies->isNotEmpty())
          <div class="footer-legal-links">
            @foreach ($footerPolicies as $pol)
              @if (! $loop->first)<span>&bull;</span>@endif
              <a href="{{ route('policy.show', ['slug' => $pol->slug]) }}">{{ $pol->title }}</a>
            @endforeach
          </div>
        @endif
      </div>
    </div>
    @if ($watermark !== '')
      <div class="footer-brand-watermark" aria-hidden="true"><span>{{ $watermark }}</span></div>
    @endif
  </footer>

  <!-- STICKY WHATSAPP & CALL WIDGET -->
  @if ($phoneHref !== '' || $waUrl !== '')
    <div class="sticky-contact-widget" aria-label="Quick Contact Actions">
      @if ($phoneHref !== '')
        <a href="{{ $phoneHref }}" class="sticky-widget-btn sticky-call" aria-label="Call {{ $siteName }}" title="Call Now">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>
          </svg>
          <span class="widget-tooltip">Call Us</span>
        </a>
      @endif
      @if ($waUrl !== '')
        <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer" class="sticky-widget-btn sticky-whatsapp" aria-label="Chat on WhatsApp" title="Chat on WhatsApp">
          <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
            <path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91C21.95 6.45 17.5 2 12.04 2zm5.79 14.04c-.24.68-1.41 1.3-1.95 1.38-.5.08-1.13.11-1.82-.11-.42-.13-.96-.31-1.65-.61-2.9-1.25-4.79-4.18-4.94-4.38-.14-.2-1.18-1.57-1.18-3s.75-2.13 1.02-2.42c.27-.29.59-.36.79-.36h.57c.18 0 .43-.07.67.51.24.59.83 2.02.9 2.17.07.15.12.33.02.53-.1.2-.15.33-.3.5-.15.18-.31.4-.44.54-.15.15-.3.31-.13.61.17.3.76 1.25 1.63 2.03 1.12 1 2.06 1.31 2.36 1.46.3.15.47.13.64-.07.17-.2.74-.86.94-1.16.2-.3.4-.25.67-.15.27.1 1.73.82 2.02.97.3.15.5.22.57.34.07.12.07.7-.17 1.38z"/>
          </svg>
          <span class="widget-tooltip">WhatsApp</span>
        </a>
      @endif
    </div>
  @endif

  @stack('modals')

  @stack('scripts')
  <script src="{{ asset('js/app.js') }}?v={{ filemtime(public_path('js/app.js')) }}" defer></script>
  @if ($trackingEnabled && trim($customBodyEndScripts) !== '')
    {!! $customBodyEndScripts !!}
  @endif
</body>
</html>
