@extends('layouts.app')

@include('partials.page-seo', [
  'seoKey' => 'blogs',
  'fallbackTitle' => $activeCategory?->meta_title ?: ($activeCategory ? $activeCategory->name . ' — Blogs — Himalaya Infra Projects' : null),
  'fallbackDesc' => $activeCategory?->meta_description,
])

@section('content')
<!-- BLOGS HERO BANNER -->
    @include('partials.page-header', ['pageKey' => 'blogs'])

    <!-- BLOG ARTICLES GRID (Pure White Section) -->
    <section class="section blogs-section">
      <div class="container">
        <div class="section-header-split">
          <div>
            <span class="section-tag tag-gold">EDITORIAL JOURNAL</span>
            <h2 class="section-title">Latest Articles &amp; Guides</h2>
          </div>
          <p class="section-lead">
            Practical perspectives for homebuyers, NRI investors, and architecture enthusiasts across central India.
          </p>
        </div>

        <div id="blogsSectionContainer">
        <div class="media-toolbar blog-toolbar-wrap">
          <div class="media-filter-bar" role="navigation" aria-label="Filter blog articles by category">
            <a href="{{ route('blogs', $searchQuery !== '' ? ['q' => $searchQuery] : []) }}" class="media-filter-btn {{ $activeCategorySlug === '' ? 'active' : '' }}">
              All ({{ $totalPublished }})
            </a>
            @foreach ($categories as $category)
              <a
                href="{{ route('blogs.category', array_filter(['slug' => $category->slug, 'q' => $searchQuery ?: null])) }}"
                class="media-filter-btn {{ $activeCategorySlug === $category->slug ? 'active' : '' }}"
              >
                {{ $category->name }} ({{ $category->blogs_count }})
              </a>
            @endforeach
          </div>

          <form method="GET" action="{{ $activeCategorySlug !== '' ? route('blogs.category', ['slug' => $activeCategorySlug]) : route('blogs') }}" class="blog-search-form">
            <input type="search" name="q" value="{{ $searchQuery }}" placeholder="Search articles..." aria-label="Search articles" />
            <button type="submit" class="btn btn-gold btn-sm">Search</button>
            @if ($searchQuery !== '' || $activeCategorySlug !== '')
              <a href="{{ route('blogs') }}" class="btn btn-outline-dark btn-sm">Reset</a>
            @endif
          </form>
        </div>

        @if ($blogs->isEmpty())
          <div class="blog-empty-state" style="padding: 3.5rem 1.5rem; text-align: center; border: 1px solid rgba(17, 19, 24, 0.1); border-radius: 16px; background: #f8f9fa;">
            <span class="section-tag tag-gold">{{ $searchQuery !== '' || $activeCategorySlug !== '' ? 'NO MATCHES' : 'COMING SOON' }}</span>
            <h3 style="margin: 0.65rem 0 0.4rem; color: #111318;">
              {{ $searchQuery !== '' || $activeCategorySlug !== '' ? 'No Matching Articles Found' : 'No Articles Published Yet' }}
            </h3>
            <p style="margin: 0 0 1rem; color: rgba(17, 19, 24, 0.68);">
              {{ $searchQuery !== '' || $activeCategorySlug !== '' ? 'Try clearing your search or selecting another category.' : 'Our editorial team is preparing new articles and insights. Check back soon.' }}
            </p>
            @if ($searchQuery !== '' || $activeCategorySlug !== '')
              <a href="{{ route('blogs') }}" class="btn btn-outline-dark btn-sm">View All Articles</a>
            @endif
          </div>
        @else
          <div class="blog-grid" id="blogGrid">
            @foreach ($blogs as $blog)
              @php
                $categoryName = $blog->category?->name ?? 'Insights';
              @endphp
              <article class="blog-card reveal" data-blog-cat="{{ $categoryName }}">
                @if ($blog->image)
                  <a href="{{ route('blog.show', ['slug' => $blog->slug]) }}" class="blog-thumb-btn" aria-label="Read {{ $blog->title }}">
                    <img src="{{ asset($blog->image) }}" alt="{{ $blog->image_alt ?: $blog->title }}" loading="lazy" />
                  </a>
                @endif
                <div class="blog-card-body">
                  <div class="blog-card-meta">
                    <span class="blog-cat-badge">{{ $categoryName }}</span>
                    @if ($blog->reading_time)
                      <span class="blog-read-time">{{ $blog->reading_time }}</span>
                    @endif
                  </div>
                  <h3>{{ $blog->title }}</h3>
                  @if ($blog->excerpt)
                    <p>{{ $blog->excerpt }}</p>
                  @endif
                  <a href="{{ route('blog.show', ['slug' => $blog->slug]) }}" class="blog-read-btn">Read Full Article &rarr;</a>
                </div>
              </article>
            @endforeach
          </div>

          {{ $blogs->links('partials.pagination') }}
        @endif
        </div>
      </div>
    </section>
@endsection

@push('modals')
<!-- LUXURY FOOTER -->
@endpush
