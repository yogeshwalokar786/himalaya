@extends('layouts.app')

@include('partials.page-seo', ['seoKey' => 'directors'])

@section('content')
<!-- DIRECTORS HERO BANNER -->
    @include('partials.page-header', ['pageKey' => 'directors'])

    <!-- TABBED DIRECTOR PROFILES (Pure White Section) -->
    <section class="section directors-page-section">
      <div class="container">
        @php
          $dirList = ($directors ?? collect());
          $activeSlug = $activeDirector->slug ?? ($dirList->first()->slug ?? '');
        @endphp

        @if ($dirList->isNotEmpty())
          <div class="director-tabs-bar" role="tablist" aria-label="Select Director Profile">
            @foreach ($dirList as $dir)
              @php $isActive = $dir->slug === $activeSlug; @endphp
              <button
                type="button"
                class="director-tab-btn {{ $isActive ? 'active' : '' }}"
                role="tab"
                aria-selected="{{ $isActive ? 'true' : 'false' }}"
                data-director-tab="{{ $dir->slug }}"
              >
                <span class="director-tab-role">{{ $dir->role }}</span>
                <span class="director-tab-name">{{ $dir->name }}</span>
              </button>
            @endforeach
          </div>

          @foreach ($dirList as $dir)
            @php
              $isActive = $dir->slug === $activeSlug;
              $facts = is_array($dir->facts) ? $dir->facts : [];
              $highlights = is_array($dir->highlights) ? $dir->highlights : [];
              $paragraphs = preg_split('/\r?\n\s*\r?\n/', trim((string) $dir->full_bio)) ?: [];
            @endphp
            <div class="director-detail-panel" data-director-panel="{{ $dir->slug }}" @if (! $isActive) hidden @endif>
              <div class="director-detail-grid">
                <div class="director-detail-left">
                  <figure class="director-detail-portrait">
                    <img src="{{ asset($dir->image ?: 'assets/no-image.svg') }}" alt="{{ $dir->name }} — {{ $dir->role }}, Himalaya Infra Projects" />
                  </figure>

                  @if (count($facts) > 0)
                    <div class="director-facts-card">
                      <span class="single-blog-side-kicker">PROFILE SNAPSHOT</span>
                      <dl class="single-blog-meta-list">
                        @foreach ($facts as $fact)
                          @if (! empty($fact['label']) || ! empty($fact['value']))
                            <div>
                              <dt>{{ $fact['label'] ?? '' }}</dt>
                              <dd>{{ $fact['value'] ?? '' }}</dd>
                            </div>
                          @endif
                        @endforeach
                      </dl>
                    </div>
                  @endif
                </div>

                <div class="director-detail-right">
                  @if ($dir->kicker)
                    <span class="section-tag tag-gold">{{ $dir->kicker }}</span>
                  @endif
                  <h2>{{ $dir->name }}</h2>
                  @if ($dir->subtitle)
                    <p class="director-detail-subtitle">{{ $dir->subtitle }}</p>
                  @endif

                  @if (count($paragraphs) > 0 && $paragraphs[0] !== '')
                    <div class="director-detail-bio">
                      @foreach ($paragraphs as $para)
                        <p>{!! nl2br(e(trim($para))) !!}</p>
                      @endforeach
                    </div>
                  @elseif ($dir->short_bio)
                    <div class="director-detail-bio">
                      <p>{{ $dir->short_bio }}</p>
                    </div>
                  @endif

                  @if (count($highlights) > 0)
                    <div class="director-highlights-box">
                      <h3>{{ $dir->highlights_title ?: 'Key Milestones & Recognition' }}</h3>
                      <ul class="director-highlights-list">
                        @foreach ($highlights as $point)
                          <li>{{ $point }}</li>
                        @endforeach
                      </ul>
                    </div>
                  @endif

                  @if ($dir->quote)
                    <blockquote class="director-quote-box">
                      &ldquo;{{ $dir->quote }}&rdquo;
                    </blockquote>
                  @endif
                </div>
              </div>
            </div>
          @endforeach
        @else
          <p style="color: #6b7280; text-align: center; padding: 2rem 0;">No director profiles published yet.</p>
        @endif
      </div>
    </section>
@endsection

@push('modals')
<!-- LUXURY FOOTER -->
@endpush
