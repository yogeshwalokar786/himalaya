@extends('layouts.app')

@include('partials.page-seo', ['seoKey' => 'home'])

@push('head')
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="" />
@endpush

@push('scripts')
  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin="" defer></script>
@endpush

@section('content')
<!-- HERO VIDEO / BANNER SLIDER SECTION -->
    @php
      $slidesToRender = ($heroSlides ?? collect());
      if ($slidesToRender->isEmpty()) {
          $slidesToRender = collect([(object) [
              'media_type' => 'banner',
              'eyebrow' => "NAGPUR'S TRUSTED REAL ESTATE GROUP",
              'title' => 'Crafting <em>Timeless</em> Spaces,<br />Built on Trust.',
              'subtitle' => 'Over four decades of sustainable residences and commercial landmarks across Nagpur.',
              'video_path' => null,
              'image_path' => 'assets/hero-architecture.jpg',
              'primary_btn_text' => 'Explore Developments',
              'primary_btn_url' => '#projects',
              'secondary_btn_text' => '37+ Years of Legacy',
              'secondary_btn_url' => '#legacy',
          ]]);
      }
      $hasMultipleSlides = $slidesToRender->count() > 1;
    @endphp
    <section class="hero {{ $hasMultipleSlides ? 'hero-has-slider' : '' }}" id="hero">
      <div class="hero-slides-track" id="heroSlidesTrack">
        @foreach ($slidesToRender as $idx => $slide)
          <div class="hero-slide {{ $idx === 0 ? 'is-active' : '' }}" data-hero-slide="{{ $idx }}">
            <div class="hero-media">
              @if ($slide->media_type === 'video' && ! empty($slide->video_path))
                @php
                  $videoPoster = $slide->image_path ?: 'assets/hero-video-fallback.jpg';
                @endphp
                <img src="{{ asset($videoPoster) }}" alt="{{ strip_tags($slide->title) }}" class="hero-img hero-fallback" />
                <video class="hero-video" @if($idx === 0) id="heroVideo" @endif autoplay muted loop playsinline preload="metadata" poster="{{ asset($videoPoster) }}">
                  <source src="{{ asset($slide->video_path) }}" type="video/mp4" />
                </video>
              @else
                <img src="{{ asset($slide->image_path ?: 'assets/hero-architecture.jpg') }}" alt="{{ strip_tags($slide->title) }}" class="hero-img hero-banner-img" />
              @endif
              <div class="hero-scrim"></div>
            </div>

            <div class="container hero-content">
              <div class="hero-top-copy">
                @if (! empty($slide->eyebrow))
                  <div class="hero-eyebrow reveal">
                    <span class="eyebrow-line"></span>
                    <span>{{ $slide->eyebrow }}</span>
                  </div>
                @endif

                <h1 class="hero-title reveal">{!! $slide->title !!}</h1>

                @if (! empty($slide->subtitle))
                  <p class="hero-subtitle reveal">{{ $slide->subtitle }}</p>
                @endif
              </div>

              @if (! empty($slide->primary_btn_text) || ! empty($slide->secondary_btn_text))
                <div class="hero-cta-row reveal">
                  @if (! empty($slide->primary_btn_text))
                    <a href="{{ $slide->primary_btn_url ?: '#projects' }}" class="btn btn-gold">{{ $slide->primary_btn_text }}</a>
                  @endif
                  @if (! empty($slide->secondary_btn_text))
                    <a href="{{ $slide->secondary_btn_url ?: '#legacy' }}" class="btn btn-outline-light">{{ $slide->secondary_btn_text }}</a>
                  @endif
                </div>
              @endif
            </div>
          </div>
        @endforeach
      </div>

      @if ($hasMultipleSlides)
        <button type="button" class="hero-slider-arrow hero-slider-prev" id="heroSliderPrev" aria-label="Previous Slide">&lsaquo;</button>
        <button type="button" class="hero-slider-arrow hero-slider-next" id="heroSliderNext" aria-label="Next Slide">&rsaquo;</button>
        <div class="hero-slider-dots" id="heroSliderDots" role="tablist" aria-label="Hero Slide Navigation">
          @foreach ($slidesToRender as $idx => $slide)
            <button type="button" class="hero-slider-dot {{ $idx === 0 ? 'active' : '' }}" data-hero-dot="{{ $idx }}" aria-label="Slide {{ $idx + 1 }}"></button>
          @endforeach
        </div>
      @endif
    </section>

    <!-- ANTRA-STYLE COUNTER SECTION (4 Counters First + Scrolling 3D Floor Plan Below) -->
    @php
      $homeCounters = json_decode((string) (($siteSettings['home_counters'] ?? '') ?: '[]'), true);
      if (! is_array($homeCounters) || count($homeCounters) === 0) {
          $homeCounters = \App\Models\SiteSetting::defaultCounters();
      }
      $counterWatermark = ! empty($siteSettings['footer_watermark']) ? $siteSettings['footer_watermark'] : 'himalaya';
    @endphp
    <section class="counter-section counter-1" id="counters">
      <div class="counter-text" aria-hidden="true"><span>{{ $counterWatermark }}</span></div>
      <div class="container">
        <div class="counter-grid">
          @foreach ($homeCounters as $counter)
            @if (! empty($counter['title']) || ! empty($counter['value']))
              <div class="counter-item reveal">
                <h3 class="title"><span class="counter-value" data-count="{{ $counter['value'] ?? 0 }}">{{ $counter['value'] ?? 0 }}</span>@if (! empty($counter['suffix']))<span class="icon">{{ $counter['suffix'] }}</span>@endif</h3>
                @if (! empty($counter['title']))
                  <h4 class="sub-title">{{ $counter['title'] }}</h4>
                @endif
                @if (! empty($counter['desc']))
                  <p>{!! nl2br(e($counter['desc'])) !!}</p>
                @endif
              </div>
            @endif
          @endforeach
        </div>
      </div>
    </section>

    <!-- HIMALAYA INFRA EXPERTISE -->
    <section class="section dark-section" id="architecture">
      <div class="container">
        <div class="expertise-header-wrap">
          <div class="expertise-title-col">
            <span class="section-pill">
              <span class="pill-dot" aria-hidden="true"></span>
              OUR EXPERTISE
            </span>
            <h2 class="section-title expertise-title text-light">
              Four Decades of <span class="text-gold">Real Estate &amp; Construction</span> Excellence.
            </h2>
          </div>
          <p class="section-lead text-muted-light expertise-lead">
            Our process is rooted in precision—adapting, engineering, and crafting spaces that endure. From architectural planning to final handover, we transform vision into living landmarks.
          </p>
        </div>

        <div class="pillars-grid">
          <div class="pillar-card reveal">
            <span class="pillar-num">01</span>
            <h3>Quality</h3>
            <p>Uncompromising structural standards, superior materials, and precision civil engineering built to endure across generations.</p>
          </div>
          <div class="pillar-card reveal">
            <span class="pillar-num">02</span>
            <h3>Integrity</h3>
            <p>Transparent RERA-compliant processes, honest delivery timelines, and customer-first stewardship trusted since 1987.</p>
          </div>
          <div class="pillar-card reveal">
            <span class="pillar-num">03</span>
            <h3>Sustainability</h3>
            <p>Aligned with CII-IGBC green building principles—maximizing natural daylight, cross-ventilation, and resource conservation.</p>
          </div>
        </div>
      </div>
    </section>

    <!-- FEATURED DEVELOPMENTS: Prestige Portfolio Grid + Antra Editorial Cards -->
    <section class="section projects-section" id="projects">
      <div class="container">
        <div class="section-header-split">
          <div>
            <span class="section-tag">HIMALAYA PORTFOLIO</span>
            <h2 class="section-title">Curated Developments</h2>
          </div>
          @php
            $homeList = ($homeProjects ?? collect());
            $homeStageLabels = ['current' => 'Current', 'upcoming' => 'Upcoming', 'past' => 'Past'];
            $homeStageCounts = collect($homeStageLabels)
              ->mapWithKeys(fn ($label, $key) => [$key => $homeList->where('stage', $key)->count()])
              ->filter(fn ($count) => $count > 0);
          @endphp
          <div class="filter-pills" role="tablist" aria-label="Quick Project Category Filter">
            <button type="button" class="pill active" data-quick-filter="all">All ({{ $homeList->count() }})</button>
            @foreach ($homeStageCounts as $stageKey => $stageCount)
              <button type="button" class="pill" data-quick-filter="{{ $stageKey }}">
                {{ $homeStageLabels[$stageKey] }} ({{ $stageCount }})
              </button>
            @endforeach
          </div>
        </div>

        <div class="projects-grid" id="projectsGrid">
          @forelse ($homeList as $project)
            @php
              $badgeClass = match ($project->stage) {
                'upcoming' => 'status-upcoming',
                'past' => 'status-completed',
                default => 'status-ongoing',
              };
              $badgeText = $project->badge_label ?: match ($project->stage) {
                'upcoming' => 'Upcoming',
                'past' => 'Completed',
                default => 'Current',
              };
            @endphp
            <article class="project-card reveal" data-location="{{ $project->location }}" data-status="{{ $project->stage }}">
              <div class="project-media">
                <img src="{{ asset($project->hero_image ?: 'assets/no-image.svg') }}" alt="{{ $project->name }} in {{ $project->location }}" loading="lazy" />
                <span class="status-badge {{ $badgeClass }}">{{ $badgeText }}</span>
              </div>
              <div class="project-body">
                <div class="project-meta">
                  <span>{{ $project->location }}</span>
                  @if ($project->config || $project->status_year)
                    <span>&bull;</span>
                    <span>{{ $project->config ?: $project->status_year }}</span>
                  @endif
                </div>
                <h3 class="project-title"><a href="{{ route('project.show', ['slug' => $project->slug]) }}">{{ $project->name }}</a></h3>
                @if ($project->short_description)
                  <p class="project-desc">{{ $project->short_description }}</p>
                @endif
                @if ($project->show_view_btn ?? true)
                  <div class="project-actions">
                    <a href="{{ route('project.show', ['slug' => $project->slug]) }}" class="text-link">View Project &rarr;</a>
                  </div>
                @endif
              </div>
            </article>
          @empty
            <p style="color: #6b7280;">No projects available yet.</p>
          @endforelse
        </div>

        <div style="margin-top: 2rem; text-align: center;">
          <a href="{{ route('projects') }}" class="btn btn-outline-dark">Explore All Projects &rarr;</a>
        </div>

        <div class="empty-state" id="emptyState" hidden>
          <p>No developments match your current filter selection.</p>
          <button type="button" class="btn btn-outline-dark" id="resetFiltersBtn">Reset All Filters</button>
        </div>
      </div>
    </section>

    <!-- NAGPUR PROJECTS INTERACTIVE MAP SECTION (Dark Luxury Google Maps) -->
    @php
      $mapList = ($mapProjects ?? collect());
      $mapProjectsJson = $mapList->map(function ($proj) {
          preg_match('/\b(19|20)\d{2}\b/', (string) ($proj->status_year ?? ''), $yrMatch);
          $yearLabel = $yrMatch[0] ?? ucfirst($proj->stage);
          return [
              'id' => $proj->slug,
              'cat' => $proj->stage,
              'name' => $proj->name,
              'year' => $proj->status_year ?: ucfirst($proj->stage),
              'shortYear' => $yearLabel,
              'loc' => $proj->location,
              'sub' => $proj->config ?: ucfirst($proj->stage),
              'coords' => [(float) $proj->map_lat, (float) $proj->map_lng],
              'url' => route('project.show', ['slug' => $proj->slug]),
          ];
      })->values();
    @endphp
    <section class="section map-section" id="nagpur-map">
      <img src="{{ asset('assets/bg-building-towers.png') }}" alt="" class="dark-bg-building bg-building-right" aria-hidden="true" loading="lazy" />
      <div class="container">
        <div class="section-header-split">
          <div>
            <span class="section-pill">
              <span class="pill-dot" aria-hidden="true"></span>
              NAGPUR FOOTPRINT
            </span>
            <h2 class="section-title text-light">Our Landmarks Across <span class="text-gold">Nagpur</span></h2>
          </div>
          @php
            $mapStageLabels = ['current' => 'Current', 'upcoming' => 'Upcoming', 'past' => 'Completed'];
            $mapStageCounts = collect($mapStageLabels)
              ->mapWithKeys(fn ($label, $key) => [$key => $mapList->where('stage', $key)->count()])
              ->filter(fn ($count) => $count > 0);
          @endphp
          <div class="map-filter-pills" role="tablist" aria-label="Filter Map Projects">
            <button type="button" class="map-pill active" data-map-filter="all">All ({{ $mapList->count() }})</button>
            @foreach ($mapStageCounts as $stageKey => $stageCount)
              <button type="button" class="map-pill" data-map-filter="{{ $stageKey }}">
                {{ $mapStageLabels[$stageKey] }} ({{ $stageCount }})
              </button>
            @endforeach
          </div>
        </div>

        <div class="nagpur-map-layout">
          <div class="nagpur-map-canvas reveal" id="nagpurMapCanvas" aria-label="Dark Google Maps of Himalaya Infra Projects in Nagpur">
            <div id="nagpurGoogleMap" class="nagpur-google-map" data-projects='@json($mapProjectsJson)'></div>
            <button type="button" class="map-reset-btn" id="mapResetView" title="Reset Nagpur Map View">
              <span>&#x2922;</span> Fit All Pins
            </button>
          </div>

          <!-- Side Project Directory List -->
          <div class="map-directory reveal">
            <div class="map-dir-head">
              <h3>Project Timeline</h3>
              <span class="map-count-badge" id="mapCountBadge">{{ $mapList->count() }} {{ $mapList->count() === 1 ? 'Site' : 'Sites' }}</span>
            </div>
            <ul class="map-project-list" id="mapProjectList">
              @forelse ($mapProjectsJson as $proj)
                <li class="map-list-item" data-pin-target="{{ $proj['id'] }}" data-map-cat="{{ $proj['cat'] }}">
                  <span class="list-year">{{ $proj['shortYear'] }}</span>
                  <div>
                    <strong>{{ $proj['name'] }}</strong>
                    <span>{{ $proj['loc'] }} &middot; {{ $proj['sub'] }}</span>
                  </div>
                </li>
              @empty
                <li class="map-list-item" style="grid-template-columns: 1fr;">
                  <div>
                    <strong>No map pins configured yet</strong>
                    <span>Add project coordinates in Admin &rarr; Projects.</span>
                  </div>
                </li>
              @endforelse
            </ul>
            <div class="map-scroll-hint" id="mapScrollHint">
              <span>Scroll down for more</span>
              <span class="blink-arrow" aria-hidden="true">&darr;</span>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- PRESTIGE-STYLE DIRECTORS & LEADERSHIP SECTION -->
    <section class="section directors-section" id="legacy">
      <div class="container" id="leadership">
        <div class="section-header-split">
          <div>
            <span class="section-tag">BOARD OF DIRECTORS &amp; HERITAGE</span>
            <h2 class="section-title">Guided by Engineering<br />Visionaries Since 1987</h2>
          </div>
          <p class="section-lead">
            Rooted in civil engineering excellence and transparent governance, our leadership has shaped Nagpur's urban skyline for over four decades.
          </p>
        </div>

        @include('partials.directors-cards', ['directors' => $directors ?? collect()])
      </div>
    </section>

    <!-- CLIENT TESTIMONIALS SECTION (Scrollable) -->
    <section class="section testimonials-section" id="testimonials">
      <img src="{{ asset('assets/bg-building-wireframe.png') }}" alt="" class="dark-bg-building bg-building-left" aria-hidden="true" loading="lazy" />
      <div class="container">
        <div class="section-header-split">
          <div>
            <span class="section-pill">
              <span class="pill-dot" aria-hidden="true"></span>
              HOMEOWNER STORIES
            </span>
            <h2 class="section-title text-light">Trusted by <span class="text-gold">3,500+</span> Nagpur Families</h2>
          </div>
          <div class="testimonials-controls">
            <button type="button" class="slider-btn" id="testimonialPrev" aria-label="Previous testimonials">&larr;</button>
            <button type="button" class="slider-btn" id="testimonialNext" aria-label="Next testimonials">&rarr;</button>
          </div>
        </div>

        <div class="testimonials-track" id="testimonialsTrack" aria-label="Scrollable Client Testimonials">
          @forelse (($testimonials ?? collect()) as $testimonial)
            <article class="testimonial-card reveal">
              <div class="testimonial-stars" aria-label="{{ $testimonial->rating }} out of 5 stars">{!! str_repeat('&#9733;', max(1, min(5, (int) $testimonial->rating))) !!}</div>
              <p class="testimonial-text">
                &ldquo;{{ $testimonial->quote }}&rdquo;
              </p>
              <div class="testimonial-author">
                <span class="author-initials">{{ $testimonial->display_initials }}</span>
                <div>
                  <strong>{{ $testimonial->author_name }}</strong>
                  @if ($testimonial->role_project)
                    <span>{{ $testimonial->role_project }}</span>
                  @endif
                </div>
              </div>
            </article>
          @empty
            <p style="color: rgba(255, 255, 255, 0.7);">No homeowner testimonials published yet.</p>
          @endforelse
        </div>
      </div>
    </section>

    <!-- PRESTIGE-STYLE DUAL OPPOSITE MARQUEE: OUR SCHEMES -->
    @php
      $schemeList = ($schemes ?? collect());
    @endphp
    @if ($schemeList->isNotEmpty())
    @php
      $row1Base = $schemeList->filter(fn ($s, $i) => $i % 2 === 0)->values();
      $row2Base = $schemeList->filter(fn ($s, $i) => $i % 2 === 1)->values();
      if ($row2Base->isEmpty()) {
        $row2Base = $row1Base->reverse()->values();
      }

      $padMarquee = function ($items) {
        $base = $items->toBase()->values();
        $result = $base;
        for ($i = 0; $i < 6 && $result->isNotEmpty() && $result->count() < 6; $i++) {
          $result = $result->concat($base);
        }
        return $result->values();
      };

      $row1Items = $padMarquee($row1Base);
      $row2Items = $padMarquee($row2Base);
    @endphp
    <section class="section brands-section" id="brands">
      <div class="container">
        <div class="brands-header">
          <span class="section-tag tag-gold">LANDMARK SCHEMES</span>
          <h2 class="section-title">Our Schemes</h2>
        </div>
      </div>

      <div class="brands-marquee-wrap" aria-label="Himalaya Infra Schemes Marquee">
        <!-- Row 1: Scrolls Left -->
        <div class="marquee-row marquee-left">
          <div class="marquee-track">
            @php
              $autoCycle = ['monogram', 'serif', 'bold_box', 'serif_italic', 'outline_badge', 'tracked'];
            @endphp
            @foreach ([false, true] as $isDup)
              @foreach ($row1Items as $idx => $scheme)
                @php
                  $chosenStyle = ($scheme->design_style && $scheme->design_style !== 'auto')
                    ? $scheme->design_style
                    : $autoCycle[$idx % 6];
                  $customSub = trim((string) ($scheme->subtitle ?? ''));
                @endphp
                <div class="brand-logo-tile" @if ($isDup) aria-hidden="true" @endif>
                  @if ($chosenStyle === 'monogram')
                    <span class="tile-mark">{{ $scheme->monogram }}</span>
                    <span class="tile-name">{{ strtoupper($scheme->name) }}</span>
                    <span class="tile-sub">{{ $customSub !== '' ? strtoupper($customSub) : 'HIMALAYA INFRA' }}</span>
                  @elseif ($chosenStyle === 'serif')
                    <span class="tile-serif">{{ $scheme->name }}</span>
                    <span class="tile-sub">{{ $customSub !== '' ? strtoupper($customSub) : 'NAGPUR LANDMARK' }}</span>
                  @elseif ($chosenStyle === 'bold_box')
                    <span class="tile-bold-box">{{ strtoupper($scheme->name) }}</span>
                    <span class="tile-sub">{{ $customSub !== '' ? strtoupper($customSub) : 'SIGNATURE SCHEME' }}</span>
                  @elseif ($chosenStyle === 'serif_italic')
                    <span class="tile-serif-italic">{{ $scheme->name }}</span>
                    <span class="tile-sub">{{ $customSub !== '' ? strtoupper($customSub) : 'CRAFTED RESIDENCES' }}</span>
                  @elseif ($chosenStyle === 'outline_badge')
                    <span class="tile-mark-outline">{{ $scheme->monogram }}</span>
                    <span class="tile-name">{{ strtoupper($scheme->name) }}</span>
                    <span class="tile-sub">{{ $customSub !== '' ? strtoupper($customSub) : 'QUALITY LIVING' }}</span>
                  @else
                    <span class="tile-name">{{ strtoupper($scheme->name) }}</span>
                    <span class="tile-sub">{{ $customSub !== '' ? strtoupper($customSub) : 'EST. 1987' }}</span>
                  @endif
                </div>
              @endforeach
            @endforeach
          </div>
        </div>

        <!-- Row 2: Scrolls Right (Opposite Direction) -->
        <div class="marquee-row marquee-right">
          <div class="marquee-track">
            @foreach ([false, true] as $isDup)
              @foreach ($row2Items as $idx => $scheme)
                @php
                  $chosenStyle = ($scheme->design_style && $scheme->design_style !== 'auto')
                    ? $scheme->design_style
                    : $autoCycle[($idx + 2) % 6];
                  $customSub = trim((string) ($scheme->subtitle ?? ''));
                @endphp
                <div class="brand-logo-tile" @if ($isDup) aria-hidden="true" @endif>
                  @if ($chosenStyle === 'monogram')
                    <span class="tile-mark">{{ $scheme->monogram }}</span>
                    <span class="tile-name">{{ strtoupper($scheme->name) }}</span>
                    <span class="tile-sub">{{ $customSub !== '' ? strtoupper($customSub) : 'HIMALAYA INFRA' }}</span>
                  @elseif ($chosenStyle === 'serif')
                    <span class="tile-serif">{{ $scheme->name }}</span>
                    <span class="tile-sub">{{ $customSub !== '' ? strtoupper($customSub) : 'NAGPUR LANDMARK' }}</span>
                  @elseif ($chosenStyle === 'bold_box')
                    <span class="tile-bold-box">{{ strtoupper($scheme->name) }}</span>
                    <span class="tile-sub">{{ $customSub !== '' ? strtoupper($customSub) : 'SIGNATURE SCHEME' }}</span>
                  @elseif ($chosenStyle === 'serif_italic')
                    <span class="tile-serif-italic">{{ $scheme->name }}</span>
                    <span class="tile-sub">{{ $customSub !== '' ? strtoupper($customSub) : 'CRAFTED RESIDENCES' }}</span>
                  @elseif ($chosenStyle === 'outline_badge')
                    <span class="tile-mark-outline">{{ $scheme->monogram }}</span>
                    <span class="tile-name">{{ strtoupper($scheme->name) }}</span>
                    <span class="tile-sub">{{ $customSub !== '' ? strtoupper($customSub) : 'QUALITY LIVING' }}</span>
                  @else
                    <span class="tile-name">{{ strtoupper($scheme->name) }}</span>
                    <span class="tile-sub">{{ $customSub !== '' ? strtoupper($customSub) : 'EST. 1987' }}</span>
                  @endif
                </div>
              @endforeach
            @endforeach
          </div>
        </div>
      </div>
    </section>
    @endif
@endsection

@push('modals')
<!-- PRESTIGE-STYLE CORPORATE FOOTER -->
@endpush
