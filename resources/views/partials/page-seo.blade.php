@php
  $seoCfg = $siteSettings ?? \App\Models\SiteSetting::allCached();
  $seoPagesMap = \App\Models\SiteSetting::seoPages();
  $seoPageDefaults = $seoPagesMap[$seoKey] ?? ['default_title' => 'Himalaya Infra Projects', 'default_desc' => ''];
  $seoPfx = "seo_{$seoKey}_";

  $resolvedTitle = ! empty($seoCfg[$seoPfx . 'meta_title'])
    ? $seoCfg[$seoPfx . 'meta_title']
    : ($fallbackTitle ?? $seoPageDefaults['default_title']);

  $resolvedDesc = ! empty($seoCfg[$seoPfx . 'meta_description'])
    ? $seoCfg[$seoPfx . 'meta_description']
    : ($fallbackDesc ?? $seoPageDefaults['default_desc']);

  $resolvedKeywords = $seoCfg[$seoPfx . 'meta_keywords'] ?? '';
  $resolvedRobots = $seoCfg[$seoPfx . 'robots'] ?? '';
  $resolvedCanonical = $seoCfg[$seoPfx . 'canonical_url'] ?? '';
  $resolvedOgTitle = ! empty($seoCfg[$seoPfx . 'og_title']) ? $seoCfg[$seoPfx . 'og_title'] : $resolvedTitle;
  $resolvedOgDesc = ! empty($seoCfg[$seoPfx . 'og_description']) ? $seoCfg[$seoPfx . 'og_description'] : $resolvedDesc;
  $resolvedOgImage = $seoCfg[$seoPfx . 'og_image'] ?? '';
@endphp

@section('title', $resolvedTitle)
@section('meta_description', $resolvedDesc)

@push('head')
  @if ($resolvedKeywords !== '')
    <meta name="keywords" content="{{ $resolvedKeywords }}" />
  @endif
  @if ($resolvedRobots !== '')
    <meta name="robots" content="{{ $resolvedRobots }}" />
  @endif
  @if ($resolvedCanonical !== '')
    <link rel="canonical" href="{{ $resolvedCanonical }}" />
  @endif
  <meta property="og:title" content="{{ $resolvedOgTitle }}" />
  @if ($resolvedOgDesc !== '')
    <meta property="og:description" content="{{ $resolvedOgDesc }}" />
  @endif
  @if ($resolvedOgImage !== '')
    <meta property="og:image" content="{{ asset($resolvedOgImage) }}" />
  @endif
@endpush
