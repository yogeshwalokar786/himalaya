@extends('layouts.app')

@include('partials.page-seo', ['seoKey' => 'media'])

@section('content')
@php
  $clippingsList = ($clippings ?? collect());
  $pubCounts = $clippingsList
    ->filter(fn ($c) => ! empty(trim((string) $c->publication)))
    ->groupBy('publication')
    ->map(fn ($group) => $group->count());
  $years = $clippingsList
    ->map(function ($c) {
      if (preg_match('/\b(19|20)\d{2}\b/', (string) $c->published_date, $m)) {
        return (int) $m[0];
      }
      return null;
    })
    ->filter();
  $yearRange = $years->isNotEmpty()
    ? ($years->min() === $years->max() ? (string) $years->min() : $years->min() . '–' . $years->max())
    : 'Archive';
@endphp

<!-- MEDIA HERO BANNER -->
    @include('partials.page-header', ['pageKey' => 'media'])

    <!-- PRESS STATS COUNTER STRIP (Pure White) -->
    <section class="section media-stats-section">
      <div class="container">
        <div class="media-stats-strip reveal">
          <div class="media-stat-item">
            <span class="media-stat-num">{{ $clippingsList->count() }}</span>
            <span class="media-stat-label">Archival Print Cutouts</span>
          </div>
          <div class="media-stat-item">
            <span class="media-stat-num">{{ $pubCounts->count() }}</span>
            <span class="media-stat-label">Leading Newspapers</span>
          </div>
          <div class="media-stat-item">
            <span class="media-stat-num">{{ $yearRange }}</span>
            <span class="media-stat-label">Coverage Archive</span>
          </div>
          <div class="media-stat-item">
            <span class="media-stat-num">Nagpur</span>
            <span class="media-stat-label">CREDAI &amp; Urban Policy</span>
          </div>
        </div>
      </div>
    </section>

    <!-- FEATURED INTERVIEW VIDEO (Minimal Horizontal Layout) -->
    @if ($featuredVideo && $featuredVideo->embed_url)
      <section class="section media-video-section">
        <div class="container">
          <div class="media-video-minimal reveal">
            <div class="media-video-frame">
              <iframe
                src="{{ $featuredVideo->embed_url }}"
                title="{{ $featuredVideo->title ?: 'Featured Interview' }}"
                loading="lazy"
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                referrerpolicy="strict-origin-when-cross-origin"
                allowfullscreen
              ></iframe>
            </div>

            <div class="media-video-summary">
              <span class="section-tag tag-gold">FEATURED INTERVIEW{{ $featuredVideo->publication ? ' · ' . strtoupper($featuredVideo->publication) : '' }}</span>
              <h2>{{ $featuredVideo->title ?: 'Featured Media Interview' }}</h2>
              @if ($featuredVideo->description)
                <p>{{ $featuredVideo->description }}</p>
              @endif
            </div>
          </div>
        </div>
      </section>
    @endif

    <!-- PRINT & NEWSPAPER CLIPPINGS ARCHIVE -->
    <section class="section media-archive-section">
      <div class="container">
        <div class="section-header-split">
          <div>
            <span class="section-tag tag-gold">PRINT ARCHIVE</span>
            <h2 class="section-title">Newspaper Clippings</h2>
          </div>
          <p class="section-lead">
            Original print newspaper cutouts from Himalaya Infra&rsquo;s official press archive. Click any cutout to read in full resolution.
          </p>
        </div>

        @if ($clippingsList->isNotEmpty())
          <div class="media-toolbar">
            <div class="media-filter-bar" role="tablist" aria-label="Filter newspaper clippings by publication">
              <button type="button" class="media-filter-btn active" data-pub="all">All ({{ $clippingsList->count() }})</button>
              @foreach ($pubCounts as $pubName => $pubTotal)
                <button type="button" class="media-filter-btn" data-pub="{{ $pubName }}">{{ $pubName }} ({{ $pubTotal }})</button>
              @endforeach
            </div>
            <span class="media-count-label" id="mediaCountLabel">Showing {{ $clippingsList->count() }} of {{ $clippingsList->count() }} clippings</span>
          </div>

          <div class="media-clippings-grid" id="mediaClippingsGrid">
            @foreach ($clippingsList as $clip)
              @php
                $pubLabel = $clip->publication ?: 'Press Coverage';
                $modalTitle = $clip->title ?: ($pubLabel . ($clip->published_date ? ' — ' . $clip->published_date : ''));
                $imgSrc = asset($clip->image_path ?: 'assets/no-image.svg');
              @endphp
              <article class="media-clipping-card reveal" data-pub="{{ $pubLabel }}">
                <button
                  type="button"
                  class="clipping-thumb-btn"
                  data-src="{{ $imgSrc }}"
                  data-title="{{ $modalTitle }}"
                  @if ($clip->external_url) data-url="{{ $clip->external_url }}" @endif
                  aria-label="View {{ $modalTitle }} clipping"
                >
                  <img src="{{ $imgSrc }}" alt="{{ $modalTitle }}" loading="lazy" />
                  <span class="clipping-zoom-pill">View Clipping</span>
                </button>
                <div class="clipping-meta">
                  @if ($clip->published_date)
                    <span class="clipping-date">{{ $clip->published_date }}</span>
                  @endif
                  <h3>{{ $pubLabel }}</h3>
                  <span class="clipping-source-link">
                    @if ($clip->external_url)
                      Read online feature &amp; full cutout &rarr;
                    @else
                      Click cutout to read full article &rarr;
                    @endif
                  </span>
                </div>
              </article>
            @endforeach
          </div>
        @else
          <p style="color: #6b7280; padding: 1.5rem 0;">No press clippings published yet.</p>
        @endif
      </div>
    </section>
@endsection

@push('modals')
<!-- NEWSPAPER CLIPPING LIGHTBOX -->
  <div class="media-lightbox" id="mediaLightbox" aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="mediaLightboxTitle">
    <div class="media-lightbox-backdrop" id="mediaLightboxBackdrop"></div>
    <div class="media-lightbox-dialog">
      <div class="media-lightbox-header">
        <span id="mediaLightboxTitle" class="media-lightbox-title">Newspaper Clipping</span>
        <div class="media-lightbox-actions">
          <a id="mediaLightboxExternalLink" href="#" target="_blank" rel="noopener noreferrer" class="btn btn-gold btn-sm">Open Full Image &nearr;</a>
          <button type="button" class="media-lightbox-close" id="mediaLightboxClose" aria-label="Close clipping">&times;</button>
        </div>
      </div>
      <div class="media-lightbox-body">
        <button type="button" class="media-lightbox-nav prev" id="mediaLightboxPrev" aria-label="Previous clipping">&#8592;</button>
        <img id="mediaLightboxImg" src="" alt="" />
        <button type="button" class="media-lightbox-nav next" id="mediaLightboxNext" aria-label="Next clipping">&#8594;</button>
      </div>
    </div>
  </div>

  <!-- LUXURY FOOTER -->
@endpush
