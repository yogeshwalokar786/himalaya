@extends('layouts.app')

@include('partials.page-seo', ['seoKey' => 'contact'])

@section('content')
@php
  $cfg = $siteSettings ?? \App\Models\SiteSetting::allCached();
  $siteName = $cfg['site_name'] ?? 'Himalaya Infra Projects';
  $phoneDisplay = $cfg['phone'] ?? '';
  $phoneHref = $phoneDisplay !== '' ? 'tel:' . preg_replace('/[^0-9+]/', '', $phoneDisplay) : '';
  $waDigits = preg_replace('/\D+/', '', (string) ($cfg['whatsapp_number'] ?? ''));
  $waUrl = $waDigits !== '' ? 'https://wa.me/' . $waDigits . '?text=' . rawurlencode("Hello {$siteName}, I would like to enquire about your projects.") : '';
  $email = $cfg['email'] ?? '';
  $officeAddress = $cfg['office_address'] ?? '';
  $officeHours = $cfg['office_hours'] ?? '';
  $mapUrl = $cfg['office_map_url'] ?? '';
  $mapEmbed = $cfg['office_map_embed_url'] ?? '';
@endphp

<!-- CONTACT HERO BANNER -->
    @include('partials.page-header', ['pageKey' => 'contact'])

    <!-- DIRECT CONTACT CHANNELS (White Section, No Form) -->
    <section class="section contact-channels-section">
      <div class="container">
        <div class="section-header-split">
          <div>
            <span class="section-tag tag-gold">DIRECT CHANNELS</span>
            <h2 class="section-title">How to Reach Us</h2>
          </div>
          <p class="section-lead">
            Skip the forms—speak directly with our project advisors Monday through Sunday, 10:00 AM to 7:00 PM.
          </p>
        </div>

        <div class="contact-cards-grid">
          <article class="contact-channel-card reveal">
            <span class="amenity-icon" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>
              </svg>
            </span>
            <span class="channel-tag">PHONE ADVISORY</span>
            <h3>Call Sales &amp; Enquiries</h3>
            <p>Speak directly with our advisory desk for pricing, availability, and site visit scheduling.</p>
            <a href="{{ $phoneHref }}" class="text-link">{{ $phoneDisplay }} &rarr;</a>
          </article>

          <article class="contact-channel-card reveal">
            <span class="amenity-icon" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="currentColor">
                <path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91C21.95 6.45 17.5 2 12.04 2zm5.79 14.04c-.24.68-1.41 1.3-1.95 1.38-.5.08-1.13.11-1.82-.11-.42-.13-.96-.31-1.65-.61-2.9-1.25-4.79-4.18-4.94-4.38-.14-.2-1.18-1.57-1.18-3s.75-2.13 1.02-2.42c.27-.29.59-.36.79-.36h.57c.18 0 .43-.07.67.51.24.59.83 2.02.9 2.17.07.15.12.33.02.53-.1.2-.15.33-.3.5-.15.18-.31.4-.44.54-.15.15-.3.31-.13.61.17.3.76 1.25 1.63 2.03 1.12 1 2.06 1.31 2.36 1.46.3.15.47.13.64-.07.17-.2.74-.86.94-1.16.2-.3.4-.25.67-.15.27.1 1.73.82 2.02.97.3.15.5.22.57.34.07.12.07.7-.17 1.38z"/>
              </svg>
            </span>
            <span class="channel-tag">INSTANT CHAT</span>
            <h3>WhatsApp Desk</h3>
            <p>Receive project brochures, floor plans, and location pins directly on WhatsApp.</p>
            <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer" class="text-link">Start WhatsApp Chat &rarr;</a>
          </article>

          <article class="contact-channel-card reveal">
            <span class="amenity-icon" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                <rect x="2" y="4" width="20" height="16" rx="2"/>
                <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
              </svg>
            </span>
            <span class="channel-tag">OFFICIAL EMAIL</span>
            <h3>Corporate &amp; NRI Desk</h3>
            <p>Write to us for commercial leasing, channel partner enquiries, or NRI documentation support.</p>
            <a href="mailto:{{ $email }}" class="text-link">{{ $email }} &rarr;</a>
          </article>

          <article class="contact-channel-card reveal">
            <span class="amenity-icon" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/>
                <circle cx="12" cy="10" r="3"/>
              </svg>
            </span>
            <span class="channel-tag">CORPORATE OFFICE</span>
            <h3>Headquarters</h3>
            <p>{{ $officeAddress }}<br />{{ $officeHours }}</p>
            <a href="{{ $mapUrl }}" target="_blank" rel="noopener noreferrer" class="text-link">Open in Google Maps &rarr;</a>
          </article>
        </div>
      </div>
    </section>

    <!-- NAGPUR OFFICE LOCATION MAP (Black Section) -->
    <section class="section map-section" id="office-map">
      <img src="{{ asset('assets/bg-building-towers.png') }}" alt="" class="dark-bg-building" aria-hidden="true" loading="lazy" />
      <div class="container">
        <div class="section-header-split">
          <div>
            <span class="section-pill">
              <span class="pill-dot" aria-hidden="true"></span>
              VISIT US IN NAGPUR
            </span>
            <h2 class="section-title text-light">Corporate <span class="text-gold">Headquarters</span></h2>
          </div>
          <a href="{{ $mapUrl }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline-light">Open Google Maps &rarr;</a>
        </div>

        <div class="sp-single-map-wrap">
          <iframe
            class="contact-google-iframe"
            title="{{ $siteName }} Headquarters Google Map"
            src="{{ $mapEmbed }}"
            loading="lazy"
            referrerpolicy="no-referrer-when-downgrade"
            allowfullscreen
          ></iframe>
        </div>
      </div>
    </section>

    <!-- RESALE PROPERTIES ADVISORY SECTION (White Section, No Form) -->
    <section class="section resale-section" id="resale-properties">
      <div class="container">
        <div class="section-header-split">
          <div>
            <span class="section-tag tag-gold">RESALE &amp; PRE-OWNED HOMES</span>
            <h2 class="section-title">Contact Us for Resale Properties</h2>
          </div>
          <p class="section-lead">
            Looking to buy or sell a pre-owned Himalaya residence or commercial unit? Connect directly with our Resale Desk for verified listings and seamless transfers.
          </p>
        </div>

        <div class="resale-grid">
          <article class="resale-card reveal">
            <span class="channel-tag">VERIFIED BUYERS</span>
            <h3>Pre-Owned Himalaya Homes</h3>
            <p>Explore verified resale opportunities across Himalaya Empire, Paradise, Himsagar, Him Gauri, and Sunshine with clear title history.</p>
          </article>

          <article class="resale-card reveal">
            <span class="channel-tag">HOMEOWNER SUPPORT</span>
            <h3>Sell Your Himalaya Property</h3>
            <p>End-to-end assistance for existing owners—including market valuation, buyer coordination, and society transfer formalities.</p>
          </article>

          <article class="resale-card resale-card-cta reveal">
            <span class="channel-tag">DIRECT RESALE DESK</span>
            <h3>Speak with Resale Team</h3>
            <p>Call or message our resale specialists directly—no forms required.</p>
            <div class="resale-actions">
              @if ($phoneHref !== '')
                <a href="{{ $phoneHref }}" class="btn btn-dark">Call Resale Desk</a>
              @endif
              @if ($waDigits !== '')
                <a href="https://wa.me/{{ $waDigits }}?text={{ rawurlencode("Hello {$siteName}, I would like to enquire about Resale Properties.") }}" target="_blank" rel="noopener noreferrer" class="btn btn-gold">WhatsApp Resale</a>
              @endif
            </div>
          </article>
        </div>
      </div>
    </section>
@endsection

@push('modals')
<!-- PRESTIGE-STYLE CORPORATE FOOTER -->
@endpush
