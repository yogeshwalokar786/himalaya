@extends('layouts.app')

@include('partials.page-seo', ['seoKey' => 'about'])

@section('content')
  @php
    $about = $about ?? \App\Http\Controllers\Admin\AboutPageController::content();
    $overviewParagraphs = preg_split('/\r?\n\s*\r?\n/', trim((string) ($about['overview_body'] ?? '')), -1, PREG_SPLIT_NO_EMPTY);
    $promoterParagraphs = preg_split('/\r?\n\s*\r?\n/', trim((string) ($about['promoter_body'] ?? '')), -1, PREG_SPLIT_NO_EMPTY);
    $milestonesGrouped = collect($about['milestones'] ?? [])->groupBy(fn ($m) => ($m['decade'] ?? '') !== '' ? $m['decade'] : 'Milestones');
  @endphp

  <!-- ABOUT HERO BANNER -->
  @include('partials.page-header', ['pageKey' => 'about'])

  @if (! empty($about['overview_title']) || ! empty($overviewParagraphs) || ! empty($about['overview_metrics']))
    <!-- COMPANY OVERVIEW & LEGACY -->
    <section class="section about-overview">
      <div class="container overview-grid">
        @if (! empty($about['overview_image']) || ! empty($about['overview_badge_year']))
          <div class="overview-visual reveal">
            @if (! empty($about['overview_image']))
              <div class="overview-frame">
                <img src="{{ asset($about['overview_image']) }}" alt="{{ $about['overview_title'] ?: 'Himalaya Infra Projects' }}" />
              </div>
            @endif
            @if (! empty($about['overview_badge_year']) || ! empty($about['overview_badge_caption']))
              <div class="overview-badge">
                @if (! empty($about['overview_badge_year']))
                  <span class="badge-year">{{ $about['overview_badge_year'] }}</span>
                @endif
                @if (! empty($about['overview_badge_caption']))
                  <span class="badge-caption">{{ $about['overview_badge_caption'] }}</span>
                @endif
              </div>
            @endif
          </div>
        @endif

        <div class="overview-copy reveal">
          @if (! empty($about['overview_tag']))
            <span class="section-tag tag-gold">{{ $about['overview_tag'] }}</span>
          @endif
          @if (! empty($about['overview_title']))
            <h2 class="section-title">{{ $about['overview_title'] }}</h2>
          @endif
          @foreach ($overviewParagraphs as $para)
            <p>{{ $para }}</p>
          @endforeach
          @if (! empty($about['overview_quote']))
            <blockquote class="about-profile-quote">
              &ldquo;{{ $about['overview_quote'] }}&rdquo;
            </blockquote>
          @endif
          @if (! empty($about['overview_metrics']))
            <div class="overview-metrics">
              @foreach ($about['overview_metrics'] as $metric)
                <div>
                  <strong>{{ $metric['value'] ?? '' }}</strong>
                  <span>{{ $metric['label'] ?? '' }}</span>
                </div>
              @endforeach
            </div>
          @endif
        </div>
      </div>
    </section>
  @endif

  @if (! empty($about['vision_pillars']) || ! empty($about['vision_title']))
    <!-- VISION, MISSION & PHILOSOPHY (Dark Section) -->
    <section class="section about-vision-section">
      @if (! empty($about['vision_bg_image']))
        <img src="{{ asset($about['vision_bg_image']) }}" alt="" class="dark-bg-building" aria-hidden="true" loading="lazy" />
      @endif
      <div class="container">
        <div class="section-header-split">
          <div>
            @if (! empty($about['vision_pill']))
              <span class="section-pill">
                <span class="pill-dot" aria-hidden="true"></span>
                {{ $about['vision_pill'] }}
              </span>
            @endif
            @if (! empty($about['vision_title']))
              <h2 class="section-title text-light">{{ $about['vision_title'] }}</h2>
            @endif
          </div>
          @if (! empty($about['vision_lead']))
            <p class="section-lead text-muted-light">{{ $about['vision_lead'] }}</p>
          @endif
        </div>

        @if (! empty($about['vision_pillars']))
          <div class="pillars-grid">
            @foreach ($about['vision_pillars'] as $idx => $pillar)
              <div class="pillar-card reveal">
                <span class="pillar-num">{{ ($pillar['number'] ?? '') !== '' ? $pillar['number'] : str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}</span>
                <h3>{{ $pillar['title'] ?? '' }}</h3>
                @if (! empty($pillar['description']))
                  <p>{{ $pillar['description'] }}</p>
                @endif
              </div>
            @endforeach
          </div>
        @endif
      </div>
    </section>
  @endif

  @if ($milestonesGrouped->isNotEmpty())
    <!-- MILESTONES TIMELINE -->
    <section class="section about-milestones">
      <div class="container">
        <div class="section-header-split">
          <div>
            @if (! empty($about['milestones_tag']))
              <span class="section-tag tag-gold">{{ $about['milestones_tag'] }}</span>
            @endif
            @if (! empty($about['milestones_title']))
              <h2 class="section-title">{{ $about['milestones_title'] }}</h2>
            @endif
          </div>
          <div class="decade-tabs" role="tablist" aria-label="Filter Milestones by Decade">
            @foreach ($milestonesGrouped as $decadeKey => $items)
              <button type="button" class="pill {{ $loop->first ? 'active' : '' }}" data-decade="{{ $decadeKey }}">{{ $decadeKey }}</button>
            @endforeach
            <button type="button" class="pill" data-decade="all">All</button>
          </div>
        </div>

        <div class="decades-timeline" id="decadesTimeline">
          @foreach ($milestonesGrouped as $decadeKey => $items)
            @php
              $decadeLabel = $items->pluck('decade_title')->filter()->first() ?: $decadeKey;
            @endphp
            <div class="decade-group {{ $loop->first ? 'active' : '' }}" data-decade-group="{{ $decadeKey }}">
              <div class="decade-label-col">
                <span class="decade-num">{{ $decadeKey }}</span>
                <span class="decade-title">{{ $decadeLabel }}</span>
              </div>
              <div class="decade-years-col">
                @foreach ($items as $entry)
                  <div class="year-entry">
                    @if (! empty($entry['year']))
                      <span class="year-badge">{{ $entry['year'] }}</span>
                    @endif
                    <div>
                      <h3>{{ $entry['title'] ?? '' }}</h3>
                      @if (! empty($entry['description']))
                        <p>{{ $entry['description'] }}</p>
                      @endif
                    </div>
                  </div>
                @endforeach
              </div>
            </div>
          @endforeach
        </div>
      </div>
    </section>
  @endif

  @if (($directors ?? collect())->isNotEmpty())
    <!-- BOARD OF DIRECTORS -->
    <section class="section directors-section directors-dark" id="leadership">
      <div class="container">
        <div class="section-header-split">
          <div>
            <span class="section-tag tag-gold">{{ $about['directors_tag'] ?: 'BOARD OF DIRECTORS' }}</span>
            <h2 class="section-title text-light">{{ $about['directors_title'] ?: 'Leadership & Stewardship' }}</h2>
          </div>
          @if (! empty($about['directors_lead']))
            <p class="section-lead text-muted-light">{{ $about['directors_lead'] }}</p>
          @endif
        </div>

        @include('partials.directors-cards', ['directors' => $directors])
      </div>
    </section>
  @endif

  @if (! empty($about['promoter_title']) || ! empty($promoterParagraphs) || ! empty($about['promoter_credentials']))
    <!-- PROMOTER'S PROFILE -->
    <section class="section about-promoter-section">
      <div class="container">
        <div class="section-header-split">
          <div>
            @if (! empty($about['promoter_tag']))
              <span class="section-tag tag-gold">{{ $about['promoter_tag'] }}</span>
            @endif
            @if (! empty($about['promoter_title']))
              <h2 class="section-title">{{ $about['promoter_title'] }}</h2>
            @endif
          </div>
          @if (! empty($about['promoter_lead']))
            <p class="section-lead">{{ $about['promoter_lead'] }}</p>
          @endif
        </div>

        <div class="about-promoter-grid">
          <div class="about-promoter-copy reveal">
            @foreach ($promoterParagraphs as $idx => $para)
              <p class="{{ $idx === 0 ? 'about-promoter-lead' : '' }}">{{ $para }}</p>
            @endforeach
          </div>

          @if (! empty($about['promoter_credentials']))
            <aside class="about-promoter-highlights reveal">
              <div class="about-promoter-card">
                @if (! empty($about['promoter_credentials_label']))
                  <span class="about-promoter-label">{{ $about['promoter_credentials_label'] }}</span>
                @endif
                <ul>
                  @foreach ($about['promoter_credentials'] as $cred)
                    <li>
                      @if (! empty($cred['badge']))
                        <span class="cred-badge">{{ $cred['badge'] }}</span>
                      @endif
                      <span>{{ $cred['text'] ?? '' }}</span>
                    </li>
                  @endforeach
                </ul>
              </div>
            </aside>
          @endif
        </div>
      </div>
    </section>
  @endif

  @if (! empty($about['tete_qa']) || ! empty($about['tete_title']))
    <!-- TETE-A-TETE (FOUNDER INTERVIEW) -->
    <section class="section about-tete-section">
      <div class="container">
        <div class="section-header-split">
          <div>
            @if (! empty($about['tete_pill']))
              <span class="section-pill">
                <span class="pill-dot" aria-hidden="true"></span>
                {{ $about['tete_pill'] }}
              </span>
            @endif
            @if (! empty($about['tete_title']))
              <h2 class="section-title text-light">{{ $about['tete_title'] }}</h2>
            @endif
          </div>
          @if (! empty($about['tete_lead']))
            <p class="section-lead text-muted-light">{{ $about['tete_lead'] }}</p>
          @endif
        </div>

        <div class="about-tete-layout">
          @if (! empty($about['tete_image']) || ! empty($about['tete_quote']))
            <aside class="about-tete-aside reveal">
              <div class="about-tete-portrait-card">
                @if (! empty($about['tete_image']))
                  <img src="{{ asset($about['tete_image']) }}" alt="{{ $about['tete_quote_author'] ?: 'Himalaya Infra Projects' }}" loading="lazy" />
                @endif
                @if (! empty($about['tete_quote']))
                  <div class="about-tete-quote-block">
                    @if (! empty($about['tete_quote_tag']))
                      <span class="about-tete-quote-tag">{{ $about['tete_quote_tag'] }}</span>
                    @endif
                    <blockquote>&ldquo;{{ $about['tete_quote'] }}&rdquo;</blockquote>
                    @if (! empty($about['tete_quote_author']))
                      <p>{{ $about['tete_quote_author'] }}</p>
                    @endif
                  </div>
                @endif
              </div>
            </aside>
          @endif

          @if (! empty($about['tete_qa']))
            <div class="about-tete-accordion reveal">
              @foreach ($about['tete_qa'] as $qIdx => $qa)
                @php
                  $ansParagraphs = preg_split('/\r?\n\s*\r?\n/', trim((string) ($qa['answer'] ?? '')), -1, PREG_SPLIT_NO_EMPTY);
                @endphp
                <details class="about-tete-item" {{ $qIdx === 0 ? 'open' : '' }}>
                  <summary>
                    <span class="about-tete-num">{{ ($qa['number'] ?? '') !== '' ? $qa['number'] : str_pad((string) ($qIdx + 1), 2, '0', STR_PAD_LEFT) }}</span>
                    <span class="about-tete-q">{{ $qa['question'] ?? '' }}</span>
                    <span class="about-tete-icon" aria-hidden="true"></span>
                  </summary>
                  <div class="about-tete-answer">
                    @foreach ($ansParagraphs as $aPara)
                      <p>{{ $aPara }}</p>
                    @endforeach
                  </div>
                </details>
              @endforeach
            </div>
          @endif
        </div>
      </div>
    </section>
  @endif

  @if (! empty($about['showcase_title']) || ! empty($about['showcase_description']))
    <!-- SHOWCASE PROJECTS -->
    <section class="section about-showcase-section">
      <div class="container">
        <div class="about-showcase-box reveal">
          <div class="about-showcase-copy">
            @if (! empty($about['showcase_tag']))
              <span class="section-tag tag-gold">{{ $about['showcase_tag'] }}</span>
            @endif
            @if (! empty($about['showcase_title']))
              <h2>{{ $about['showcase_title'] }}</h2>
            @endif
            @if (! empty($about['showcase_subtitle']))
              <p class="about-showcase-sub">{{ $about['showcase_subtitle'] }}</p>
            @endif
            @if (! empty($about['showcase_description']))
              <p>{{ $about['showcase_description'] }}</p>
            @endif
            @if (! empty($about['showcase_cta_text']))
              <a href="{{ route('projects') }}" class="btn btn-gold btn-sm">{{ $about['showcase_cta_text'] }} &rarr;</a>
            @endif
          </div>
          @if (! empty($about['showcase_image']))
            <div class="about-showcase-media">
              <img src="{{ asset($about['showcase_image']) }}" alt="{{ $about['showcase_title'] ?: 'Himalaya Infra Projects' }}" loading="lazy" />
            </div>
          @endif
        </div>
      </div>
    </section>
  @endif

  @if (! empty($about['accreditations']))
    <!-- ACCREDITATIONS & GREEN COMMITMENT -->
    <section class="section about-accreditations">
      <div class="container">
        <div class="accreditations-grid">
          @foreach ($about['accreditations'] as $acc)
            <div class="accred-item reveal">
              @if (! empty($acc['tag']))
                <span class="accred-tag">{{ $acc['tag'] }}</span>
              @endif
              <h3>{{ $acc['title'] ?? '' }}</h3>
              @if (! empty($acc['description']))
                <p>{{ $acc['description'] }}</p>
              @endif
            </div>
          @endforeach
        </div>
      </div>
    </section>
  @endif
@endsection
