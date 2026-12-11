@php
  $ph = \App\Models\PageHeader::forPage($pageKey);
  $phImage = ! empty($ph['image_path']) ? $ph['image_path'] : 'assets/hero-architecture.jpg';
@endphp
<section class="about-hero {{ $sectionClass ?? '' }}">
  <div class="about-hero-media" aria-hidden="true">
    <img src="{{ asset($phImage) }}" alt="{{ strip_tags($ph['title'] ?: ($ph['page_label'] ?? 'Himalaya Infra Projects')) }}" class="about-hero-img" />
    <div class="about-hero-scrim"></div>
  </div>
  <div class="container about-hero-inner">
    @if (! empty($ph['pill']))
      <span class="section-pill">
        <span class="pill-dot" aria-hidden="true"></span>
        {!! $ph['pill'] !!}
      </span>
    @endif
    <h1 class="about-hero-title">{!! $ph['title'] !!}</h1>
    @if (! empty($ph['subtitle']))
      <p class="about-hero-sub">{!! $ph['subtitle'] !!}</p>
    @endif
    @if (! empty($extraHtml))
      {!! $extraHtml !!}
    @endif
  </div>
</section>
