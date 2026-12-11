@extends('layouts.app')

@section('title', $blog->meta_title ?: ($blog->title . ' — Himalaya Infra Projects'))
@section('meta_description', $blog->meta_description ?: ($blog->excerpt ?: 'Read insights from Himalaya Infra Projects.'))

@push('head')
  @if ($blog->meta_keywords)
    <meta name="keywords" content="{{ $blog->meta_keywords }}" />
  @endif
  @if ($blog->robots)
    <meta name="robots" content="{{ $blog->robots }}" />
  @endif
  <link rel="canonical" href="{{ $blog->canonical_url ?: route('blog.show', ['slug' => $blog->slug]) }}" />
  <meta property="og:title" content="{{ $blog->og_title ?: ($blog->meta_title ?: $blog->title) }}" />
  <meta property="og:description" content="{{ $blog->og_description ?: ($blog->meta_description ?: $blog->excerpt) }}" />
  @if ($blog->og_image || $blog->image)
    <meta property="og:image" content="{{ asset($blog->og_image ?: $blog->image) }}" />
  @endif
@endpush

@section('content')
<!-- SINGLE BLOG EDITORIAL HERO (Clean Typographic Black Hero) -->
    <section class="single-blog-hero">
      <div class="container single-blog-hero-inner">
        <div class="single-blog-breadcrumb">
          <a href="{{ route('blogs') }}">&larr; Back to Blogs</a>
          <span>/</span>
          @if ($blog->category)
            <a href="{{ route('blogs.category', ['slug' => $blog->category->slug]) }}">{{ strtoupper($blog->category->name) }}</a>
          @else
            <span>INSIGHTS</span>
          @endif
        </div>
        <h1 class="single-blog-hero-title">
          {{ $blog->title }}
        </h1>
        <div class="single-blog-byline">
          <span>By <strong>{{ $blog->author_name ?: 'Himalaya Editorial Desk' }}</strong></span>
          @if ($blog->published_at)
            <span>&bull;</span>
            <span>{{ $blog->published_at->format('d M Y') }}</span>
          @endif
          @if ($blog->reading_time)
            <span>&bull;</span>
            <span>{{ strtoupper($blog->reading_time) }}</span>
          @endif
        </div>
      </div>
    </section>

    <!-- ARTICLE 2-COLUMN EDITORIAL LAYOUT (Pure White Section) -->
    <section class="section single-blog-section">
      <div class="container">
        <div class="single-blog-layout">
          <article class="single-blog-main">
            @if ($blog->image)
              <figure class="single-blog-cover">
                <img src="{{ asset($blog->image) }}" alt="{{ $blog->image_alt ?: $blog->title }}" />
              </figure>
            @endif

            <div class="single-blog-body">
              {!! $blog->content !!}
            </div>
          </article>

          <aside class="single-blog-sidebar">
            <div class="single-blog-info-card">
              <span class="single-blog-side-kicker">ARTICLE BRIEF</span>
              <dl class="single-blog-meta-list">
                <div>
                  <dt>Topic</dt>
                  <dd>{{ $blog->category?->name ?? 'Insights' }}</dd>
                </div>
                @if ($blog->reading_time)
                  <div>
                    <dt>Reading Time</dt>
                    <dd>{{ $blog->reading_time }}</dd>
                  </div>
                @endif
                <div>
                  <dt>Published By</dt>
                  <dd>{{ $blog->author_name ?: 'Himalaya Editorial Desk' }}</dd>
                </div>
                <div>
                  <dt>Region</dt>
                  <dd>Nagpur, Maharashtra</dd>
                </div>
              </dl>
            </div>

            <div class="single-blog-cta-card">
              <span class="single-blog-side-kicker">HIMALAYA INFRA PROJECTS</span>
              <h3>Explore Nagpur&rsquo;s Trusted Landmarks</h3>
              <p>Discover residential &amp; commercial developments built with four decades of engineering trust.</p>
              <div class="single-blog-cta-btns">
                <a href="{{ route('projects') }}" class="btn btn-gold btn-full">View All Projects &rarr;</a>
                <a href="{{ route('contact') }}" class="btn btn-outline-light btn-full">Speak to an Advisor</a>
              </div>
            </div>
          </aside>
        </div>
      </div>
    </section>

    @if ($relatedBlogs->isNotEmpty())
      <!-- MORE ARTICLES (Black Section) -->
      <section class="section single-blog-related-section">
        <div class="container">
          <div class="section-header-split">
            <div>
              <span class="section-tag tag-gold">KEEP READING</span>
              <h2 class="section-title text-light">More Insights from Himalaya Infra</h2>
            </div>
            <a href="{{ route('blogs') }}" class="btn btn-outline-light">View All Blogs &rarr;</a>
          </div>

          <div class="blog-grid">
            @foreach ($relatedBlogs as $related)
              <article class="blog-card reveal">
                @if ($related->image)
                  <a href="{{ route('blog.show', ['slug' => $related->slug]) }}" class="blog-thumb-btn" aria-label="Read {{ $related->title }}">
                    <img src="{{ asset($related->image) }}" alt="{{ $related->image_alt ?: $related->title }}" loading="lazy" />
                  </a>
                @endif
                <div class="blog-card-body">
                  <div class="blog-card-meta">
                    <span class="blog-cat-badge">{{ $related->category?->name ?? 'Insights' }}</span>
                    @if ($related->reading_time)
                      <span class="blog-read-time">{{ $related->reading_time }}</span>
                    @endif
                  </div>
                  <h3>{{ $related->title }}</h3>
                  @if ($related->excerpt)
                    <p>{{ $related->excerpt }}</p>
                  @endif
                  <a href="{{ route('blog.show', ['slug' => $related->slug]) }}" class="blog-read-btn">Read Full Article &rarr;</a>
                </div>
              </article>
            @endforeach
          </div>
        </div>
      </section>
    @endif
@endsection

@push('modals')
<!-- LUXURY FOOTER -->
@endpush
