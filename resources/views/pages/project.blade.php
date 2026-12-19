@extends('layouts.app')

@php
  $projSeoTitle = $project->meta_title ?: ($project->name . ' — Himalaya Infra Projects | ' . ($project->location ?: 'Nagpur'));
  $projSeoDesc = $project->meta_description ?: ($project->subtitle ?: $project->short_description);
  $projSeoKeywords = $project->meta_keywords ?: ($project->name . ', ' . ($project->location ?: 'Nagpur') . ', Himalaya Infra Projects, Nagpur real estate, ' . ($project->config ?: 'residential project'));
  $projRobots = $project->robots ?: 'index, follow';
  $projCanonical = $project->canonical_url ?: route('project.show', ['slug' => $project->slug]);
  $projOgTitle = $project->og_title ?: $projSeoTitle;
  $projOgDesc = $project->og_description ?: $projSeoDesc;
  $projOgImage = $project->og_image ?: $project->hero_image;
@endphp

@section('title', $projSeoTitle)
@section('meta_description', $projSeoDesc)

@push('head')
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="" />
  <meta name="keywords" content="{{ $projSeoKeywords }}" />
  <meta name="robots" content="{{ $projRobots }}" />
  <link rel="canonical" href="{{ $projCanonical }}" />
  <meta property="og:type" content="website" />
  <meta property="og:url" content="{{ $projCanonical }}" />
  <meta property="og:title" content="{{ $projOgTitle }}" />
  @if ($projOgDesc)
    <meta property="og:description" content="{{ $projOgDesc }}" />
  @endif
  @if ($projOgImage)
    <meta property="og:image" content="{{ asset($projOgImage) }}" />
  @endif
  <meta name="twitter:card" content="summary_large_image" />
  <meta name="twitter:title" content="{{ $projOgTitle }}" />
  @if ($projOgDesc)
    <meta name="twitter:description" content="{{ $projOgDesc }}" />
  @endif
  @if ($projOgImage)
    <meta name="twitter:image" content="{{ asset($projOgImage) }}" />
  @endif
@endpush

@push('scripts')
  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin="" defer></script>
@endpush

@section('content')
<!-- SINGLE PROJECT HERO BANNER -->
    <section class="about-hero single-project-hero">
      <div class="about-hero-media" aria-hidden="true">
        <img src="{{ asset($project->hero_image ?: 'assets/no-image.svg') }}" alt="{{ $project->name }}" class="about-hero-img" />
        <div class="about-hero-scrim"></div>
      </div>
      <div class="container about-hero-inner">
        <div class="sp-breadcrumb">
          <a href="{{ route('projects') }}">Projects</a>
          <span>/</span>
          <span style="text-transform: capitalize;">{{ $project->stage }}</span>
        </div>
        <span class="section-pill">
          <span class="pill-dot" aria-hidden="true"></span>
          <span>{{ $project->status_pill ?: strtoupper($project->stage . ' · ' . $project->location) }}</span>
        </span>
        <h1 class="about-hero-title">{{ $project->name }}</h1>
        @if ($project->subtitle)
          <p class="about-hero-sub">{{ $project->subtitle }}</p>
        @endif
        <div class="sp-hero-actions">
          <button type="button" class="btn btn-gold" data-open-inquiry="{{ $project->name }}">Book Site Visit</button>
          <a href="#sp-floorplan" class="btn btn-outline-light">View Floor Plan &amp; Specs</a>
        </div>
      </div>
    </section>

    <!-- KEY SPECIFICATIONS & BUILDING NUMBERS STRIP (White) -->
    <section class="section sp-specs-section">
      <div class="container">
        <div class="sp-specs-grid sp-specs-6">
          <div class="sp-spec-item">
            <span class="sp-spec-label">Location</span>
            <strong>{{ $project->location }}</strong>
          </div>
          <div class="sp-spec-item">
            <span class="sp-spec-label">Configuration</span>
            <strong>{{ $project->config ?: '—' }}</strong>
          </div>
          <div class="sp-spec-item">
            <span class="sp-spec-label">Total Floors</span>
            <strong>{{ $project->floors ?: '—' }}</strong>
          </div>
          <div class="sp-spec-item">
            <span class="sp-spec-label">Flats / Floor</span>
            <strong>{{ $project->flats_per_floor ?: '—' }}</strong>
          </div>
          <div class="sp-spec-item">
            <span class="sp-spec-label">Car Parking / Flat</span>
            <strong>{{ $project->parking ?: '—' }}</strong>
          </div>
          <div class="sp-spec-item">
            <span class="sp-spec-label">Status / Year</span>
            <strong>{{ $project->status_year ?: ucfirst($project->stage) }}</strong>
          </div>
        </div>
      </div>
    </section>

    <!-- PROJECT OVERVIEW & PILLARS (Black) -->
    <section class="section about-vision-section">
      <img src="{{ asset('assets/bg-colony-elevation.png') }}" alt="" class="dark-bg-building" aria-hidden="true" loading="lazy" />
      <div class="container">
        <div class="section-header-split">
          <div>
            <span class="section-pill">
              <span class="pill-dot" aria-hidden="true"></span>
              ARCHITECTURAL OVERVIEW
            </span>
            <h2 class="section-title text-light">Designed for <span class="text-gold">Modern</span> Living</h2>
          </div>
          <p class="section-lead text-muted-light">
            {{ $project->overview_text ?: 'Engineered for natural daylight, privacy, and zero-waste spatial circulation—bringing together structural precision and timeless aesthetics.' }}
          </p>
        </div>

        @if (! empty($project->pillars))
          <div class="pillars-grid">
            @foreach ($project->pillars as $idx => $pillar)
              <div class="pillar-card reveal">
                <span class="pillar-num">{{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}</span>
                <h3>{{ $pillar['title'] ?? '' }}</h3>
                <p>{{ $pillar['description'] ?? '' }}</p>
              </div>
            @endforeach
          </div>
        @endif
      </div>
    </section>

    @if (! empty($project->amenities))
      <!-- DEDICATED AMENITIES SECTION (White) -->
      <section class="section sp-amenities-section" id="sp-amenities">
        <div class="container">
          <div class="section-header-split">
            <div>
              <span class="section-tag tag-gold">LIFESTYLE &amp; INFRASTRUCTURE</span>
              <h2 class="section-title">Curated Amenities</h2>
            </div>
            <p class="section-lead">
              Thoughtfully planned community, safety, and sustainability amenities built into every floor and common zone.
            </p>
          </div>

          <div class="sp-amenities-grid">
            @foreach ($project->amenities as $amenity)
              <div class="amenity-card reveal">
                <span class="amenity-icon" aria-hidden="true">
                  @if (($amenity['icon'] ?? '') === 'custom' && ! empty($amenity['custom_icon']))
                    <img src="{{ asset($amenity['custom_icon']) }}" alt="{{ $amenity['title'] ?? '' }}" style="width: 26px; height: 26px; object-fit: contain;" />
                  @else
                    {!! \App\Support\ProjectIcons::svg($amenity['icon'] ?? 'shield') !!}
                  @endif
                </span>
                <h3>{{ $amenity['title'] ?? '' }}</h3>
                <p>{{ $amenity['description'] ?? '' }}</p>
              </div>
            @endforeach
          </div>
        </div>
      </section>
    @endif

    @if (! empty($project->spatial_layouts))
      @php
        $spatialCount = count($project->spatial_layouts);
      @endphp
      <!-- SPATIAL LAYOUTS (SLIDER WITH PREV / NEXT ARROWS) -->
      <section class="section sp-floorplan-section" id="sp-floorplan">
        <div class="container sp-floorplan-slider {{ $spatialCount > 1 ? 'has-multiple' : '' }}" data-spatial-slider>
          @if ($spatialCount > 1)
            <div class="sp-floorplan-topbar">
              <div class="sp-floorplan-meta">
                <div class="sp-floorplan-counter" id="spatialCounter" aria-live="polite">
                  01 / {{ str_pad((string) $spatialCount, 2, '0', STR_PAD_LEFT) }}
                </div>
                <div class="sp-floorplan-dots" role="tablist" aria-label="Spatial layouts">
                  @foreach ($project->spatial_layouts as $idx => $layout)
                    <button
                      type="button"
                      class="sp-floorplan-dot {{ $idx === 0 ? 'is-active' : '' }}"
                      data-spatial-dot="{{ $idx }}"
                      aria-label="View spatial layout {{ $idx + 1 }}"
                      aria-selected="{{ $idx === 0 ? 'true' : 'false' }}"
                    ></button>
                  @endforeach
                </div>
                <span class="sp-floorplan-more-badge">{{ $spatialCount }} Layouts &bull; Slide to explore</span>
              </div>
              <div class="sp-floorplan-arrows">
                <button type="button" class="sp-floorplan-arrow" id="spatialPrevBtn" aria-label="Previous spatial layout">&larr;</button>
                <button type="button" class="sp-floorplan-arrow sp-floorplan-arrow-next" id="spatialNextBtn" aria-label="Next spatial layout">&rarr;</button>
              </div>
            </div>
          @endif

          <div class="sp-floorplan-slides">
            @foreach ($project->spatial_layouts as $idx => $layout)
              <div class="sp-floorplan-slide {{ $idx === 0 ? 'is-active' : '' }}" data-spatial-slide>
                <div class="sp-floorplan-grid">
                  <div class="sp-floorplan-copy reveal">
                    <span class="section-tag tag-gold">SPATIAL LAYOUT {{ $spatialCount > 1 ? str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) : '' }}</span>
                    <h2 class="section-title">{{ $layout['heading'] ?? 'Floor Plan' }}</h2>
                    @if (! empty($layout['description']))
                      <p class="sp-plan-desc">{{ $layout['description'] }}</p>
                    @endif
                    @if (! empty($layout['bullets']))
                      <ul class="sp-plan-bullets">
                        @foreach ($layout['bullets'] as $bullet)
                          <li>{{ $bullet }}</li>
                        @endforeach
                      </ul>
                    @endif
                    @php
                      $brochureFiles = $project->brochureList();
                    @endphp
                    @if (! empty($brochureFiles))
                      <a href="{{ route('project.brochure', ['slug' => $project->slug]) }}" class="btn btn-dark">
                        {{ count($brochureFiles) > 1 ? 'Download All Brochures (' . count($brochureFiles) . ')' : 'Download Brochure' }} &darr;
                      </a>
                    @endif
                  </div>
                  @if (! empty($layout['image']))
                    <div class="sp-floorplan-visual reveal">
                      <img src="{{ asset($layout['image']) }}" alt="{{ $layout['heading'] ?? $project->name }}" loading="lazy" />
                    </div>
                  @endif
                </div>
              </div>
            @endforeach
          </div>
        </div>
      </section>
    @endif

    @if (! empty($project->gallery))
      <!-- PROJECT GALLERIES SECTION (White) -->
      <section class="section sp-gallery-section" id="sp-gallery">
        <div class="container">
          <div class="section-header-split">
            <div>
              <span class="section-tag tag-gold">VISUAL TOUR</span>
              <h2 class="section-title">Project Gallery</h2>
            </div>
            <p class="section-lead">
              Click any architectural render or site view to inspect full-screen details.
            </p>
          </div>

          <div class="sp-gallery-grid">
            @foreach ($project->gallery as $photo)
              <button type="button" class="gallery-item reveal" data-gallery-src="{{ asset($photo['image']) }}" data-gallery-caption="{{ $photo['caption'] ?? $project->name }}">
                <img src="{{ asset($photo['image']) }}" alt="{{ $photo['caption'] ?? $project->name }}" loading="lazy" />
                @if (! empty($photo['caption']))
                  <span class="gallery-caption">{{ $photo['caption'] }}</span>
                @endif
              </button>
            @endforeach
          </div>
        </div>
      </section>
    @endif

    <!-- PROJECT LOCATION IN NAGPUR & MAHARERA (Black) -->
    <section class="section map-section" id="sp-location">
      <div class="container">
        <div class="section-header-split">
          <div>
            <span class="section-pill">
              <span class="pill-dot" aria-hidden="true"></span>
              LOCATION &amp; CONNECTIVITY
            </span>
            <h2 class="section-title text-light">Situated in <span class="text-gold">{{ $project->location }}</span></h2>
          </div>
          <a href="{{ route('projects') }}" class="btn btn-outline-light">&larr; Back to All Projects</a>
        </div>

        <div class="sp-single-map-wrap">
          <div
            id="spNagpurMap"
            class="nagpur-google-map"
            data-lat="{{ $project->map_lat ?: 21.1458 }}"
            data-lng="{{ $project->map_lng ?: 79.0882 }}"
            data-name="{{ $project->name }}"
            data-location="{{ $project->location }}"
            data-year="{{ $project->status_year ?: ucfirst($project->stage) }}"
          ></div>
        </div>

        @if ($project->rera_number)
          <!-- MAHARERA REGISTRATION & QR COMPLIANCE CARD -->
          <div class="sp-rera-card reveal">
            <div class="rera-qr-box" aria-label="MahaRERA Verification QR Code">
              <svg viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <rect width="100" height="100" rx="4" fill="#ffffff"/>
                <rect x="8" y="8" width="26" height="26" stroke="#000000" stroke-width="5"/>
                <rect x="16" y="16" width="10" height="10" fill="#000000"/>
                <rect x="66" y="8" width="26" height="26" stroke="#000000" stroke-width="5"/>
                <rect x="74" y="16" width="10" height="10" fill="#000000"/>
                <rect x="8" y="66" width="26" height="26" stroke="#000000" stroke-width="5"/>
                <rect x="16" y="74" width="10" height="10" fill="#000000"/>
                <path d="M42 10h6v6h-6zm12 0h6v12h-6zm-12 14h6v12h-6zm12 6h6v6h-6zM10 42h12v6H10zm18 0h12v6H28zm18 0h12v12H46zm18 0h12v6H64zm18 0h10v6H82zM42 58h12v6H42zm18 0h6v12h-6zm12 6h12v6H72zm-30 10h12v6H42zm18 6h12v12H60zm18 0h14v6H78zM42 84h12v8H42z" fill="#000000"/>
              </svg>
            </div>
            <div class="rera-info">
              <span class="rera-tag">MAHARERA REGISTERED</span>
              <h3>MahaRERA Registration: <span>{{ $project->rera_number }}</span></h3>
              <p>
                This development is registered under the Maharashtra Real Estate Regulatory Authority (MahaRERA). Verify official project approvals, floor plans, and completion timelines at <a href="{{ $project->rera_url ?: 'https://maharera.maharashtra.gov.in/' }}" target="_blank" rel="noopener noreferrer" class="rera-link">maharera.maharashtra.gov.in</a>.
              </p>
            </div>
          </div>
        @endif
      </div>
    </section>
@endsection

@push('modals')
<!-- INQUIRY MODAL -->
  <div class="modal-backdrop" id="inquiryModal" aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
    <div class="modal-card">
      <button type="button" class="modal-close" id="modalClose" aria-label="Close modal">&times;</button>
      <span class="section-tag">PROJECT ENQUIRY</span>
      <h3 id="modalTitle">Book a Site Visit</h3>
      <p class="modal-sub" id="modalProjectSubtitle">{{ $project->name }} — Nagpur</p>
      <form id="modalForm">
        <input type="hidden" id="modalProjectInput" value="{{ $project->name }}" />
        <div class="form-group">
          <label for="modalName">Full Name</label>
          <input type="text" id="modalName" required placeholder="Enter your name" />
        </div>
        <div class="form-group">
          <label for="modalPhone">Phone / WhatsApp</label>
          <input type="tel" id="modalPhone" required placeholder="+91 98XXX XXXXX" />
        </div>
        <div class="form-group">
          <label for="modalEmail">Email Address</label>
          <input type="email" id="modalEmail" placeholder="you@example.com" />
        </div>
        <button type="submit" class="btn btn-gold btn-full">Confirm Request</button>
        <p class="form-feedback" id="modalFeedback" role="status" aria-live="polite"></p>
      </form>
    </div>
  </div>

<!-- PROJECT GALLERY LIGHTBOX -->
  <div class="modal-backdrop" id="galleryLightbox" aria-hidden="true" role="dialog" aria-modal="true" aria-label="Project Gallery Preview">
    <div class="lightbox-inner">
      <button type="button" class="lightbox-close" id="lightboxClose" aria-label="Close image preview">&times;</button>
      <img id="lightboxImg" src="" alt="Project Gallery" />
      <p id="lightboxCaption"></p>
    </div>
  </div>
@endpush
