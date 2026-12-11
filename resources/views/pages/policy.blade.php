@extends('layouts.app')

@section('title', $page->meta_title ?: ($page->title . ' — ' . ($siteSettings['site_name'] ?? 'Himalaya Infra Projects')))
@section('meta_description', $page->meta_description ?: ($page->subtitle ?: $page->title))

@push('head')
  @if ($page->meta_keywords)
    <meta name="keywords" content="{{ $page->meta_keywords }}" />
  @endif
  @if ($page->robots)
    <meta name="robots" content="{{ $page->robots }}" />
  @endif
  <link rel="canonical" href="{{ $page->canonical_url ?: route('policy.show', ['slug' => $page->slug]) }}" />
  <meta property="og:title" content="{{ $page->og_title ?: ($page->meta_title ?: $page->title) }}" />
  <meta property="og:description" content="{{ $page->og_description ?: ($page->meta_description ?: ($page->subtitle ?: $page->title)) }}" />
  @if ($page->og_image)
    <meta property="og:image" content="{{ asset($page->og_image) }}" />
  @endif
@endpush

@section('content')
  <section class="about-hero">
    <div class="about-hero-media" aria-hidden="true">
      <img src="{{ asset('assets/hero-architecture.jpg') }}" alt="{{ $page->title }}" class="about-hero-img" />
      <div class="about-hero-scrim"></div>
    </div>
    <div class="container about-hero-inner">
      <span class="section-pill">
        <span class="pill-dot" aria-hidden="true"></span>
        LEGAL &amp; COMPLIANCE
      </span>
      <h1 class="about-hero-title">{{ $page->title }}</h1>
      @if ($page->subtitle)
        <p class="about-hero-sub">{{ $page->subtitle }}</p>
      @endif
    </div>
  </section>

  <section class="section" style="background: #ffffff; color: #111318;">
    <div class="container" style="max-width: 880px;">
      <div class="single-blog-body">
        {!! $page->content !!}
      </div>
    </div>
  </section>
@endsection
