@extends('layouts.app')

@include('partials.page-seo', ['seoKey' => 'projects'])

@section('content')
<!-- PROJECTS HERO BANNER -->
    @php
      $ph = \App\Models\PageHeader::forPage('projects');
      $phImage = ! empty($ph['image_path']) ? $ph['image_path'] : 'assets/project-sunshine.jpg';
    @endphp
    <section class="about-hero projects-hero">
      <div class="about-hero-media" aria-hidden="true">
        <img src="{{ asset($phImage) }}" alt="{{ strip_tags($ph['title'] ?: 'Projects') }}" class="about-hero-img" />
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

        <div class="projects-tab-bar" role="tablist" aria-label="Filter Projects by Stage">
          <button type="button" class="map-pill active" data-proj-tab="all">All Projects</button>
          <button type="button" class="map-pill" data-proj-tab="current">Current ({{ $currentProjects->count() }})</button>
          <button type="button" class="map-pill" data-proj-tab="upcoming">Upcoming ({{ $upcomingProjects->count() }})</button>
          <button type="button" class="map-pill" data-proj-tab="past">Past ({{ $pastProjects->count() }})</button>
        </div>
      </div>
    </section>

    <!-- 01. CURRENT PROJECTS (White Section) -->
    <section class="section projects-stage-white" id="current-projects" data-proj-section="current">
      <div class="container">
        <div class="section-header-split">
          <div>
            <span class="section-tag tag-gold">01 &middot; CURRENT PROJECTS</span>
            <h2 class="section-title">Ongoing &amp; Ready Developments</h2>
          </div>
          <p class="section-lead">
            Active residential enclaves, luxury apartments, and Grade-A commercial spaces open for booking and site visits.
          </p>
        </div>

        <div class="projects-grid">
          @forelse ($currentProjects as $project)
            <article class="project-card reveal">
              <div class="project-media">
                <img src="{{ asset($project->hero_image ?: 'assets/no-image.svg') }}" alt="{{ $project->name }} in {{ $project->location }}" loading="lazy" />
                <span class="status-badge status-ongoing">{{ $project->badge_label ?: 'Current' }}</span>
              </div>
              <div class="project-body">
                <div class="project-meta">
                  <span>{{ $project->location }}</span>
                  @if ($project->config)
                    <span>&bull;</span>
                    <span>{{ $project->config }}</span>
                  @endif
                </div>
                <h3 class="project-title">{{ $project->name }}</h3>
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
            <p style="color: #6b7280;">No current projects listed yet.</p>
          @endforelse
        </div>
      </div>
    </section>

    <!-- 02. UPCOMING PROJECTS (Black Section) -->
    <section class="section projects-stage-dark" id="upcoming-projects" data-proj-section="upcoming">
      <img src="{{ asset('assets/bg-colony-elevation.png') }}" alt="" class="dark-bg-building" aria-hidden="true" loading="lazy" />
      <div class="container">
        <div class="section-header-split">
          <div>
            <span class="section-pill">
              <span class="pill-dot" aria-hidden="true"></span>
              02 &middot; UPCOMING PROJECTS
            </span>
            <h2 class="section-title text-light">New Launches &amp; <span class="text-gold">Future</span> Horizons</h2>
          </div>
          <p class="section-lead text-muted-light">
            Register early for priority previews, floor plans, and pre-launch updates across Nagpur's high-growth corridors.
          </p>
        </div>

        <div class="projects-grid">
          @forelse ($upcomingProjects as $project)
            <article class="project-card project-card-dark reveal">
              <div class="project-media">
                <img src="{{ asset($project->hero_image ?: 'assets/no-image.svg') }}" alt="{{ $project->name }}" loading="lazy" />
                <span class="status-badge status-upcoming">{{ $project->badge_label ?: 'Upcoming' }}</span>
              </div>
              <div class="project-body">
                <div class="project-meta">
                  <span>{{ $project->location }}</span>
                  @if ($project->config)
                    <span>&bull;</span>
                    <span>{{ $project->config }}</span>
                  @endif
                </div>
                <h3 class="project-title">{{ $project->name }}</h3>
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
            <p style="color: rgba(255, 255, 255, 0.65);">Upcoming launches will be announced soon.</p>
          @endforelse
        </div>
      </div>
    </section>

    <!-- 03. PAST DELIVERED PROJECTS (White Section) -->
    <section class="section projects-stage-white" id="past-projects" data-proj-section="past">
      <div class="container">
        <div class="section-header-split">
          <div>
            <span class="section-tag tag-gold">03 &middot; PAST PROJECTS</span>
            <h2 class="section-title">Delivered Landmarks Since 1987</h2>
          </div>
          <p class="section-lead">
            A legacy of completed residential communities and apartments trusted by thousands of families across Nagpur.
          </p>
        </div>

        <div class="projects-grid">
          @forelse ($pastProjects as $project)
            <article class="project-card reveal">
              <div class="project-media">
                <img src="{{ asset($project->hero_image ?: 'assets/no-image.svg') }}" alt="{{ $project->name }}" loading="lazy" />
                <span class="status-badge status-completed">{{ $project->badge_label ?: 'Completed' }}</span>
              </div>
              <div class="project-body">
                <div class="project-meta">
                  <span>{{ $project->location }}</span>
                  @if ($project->config)
                    <span>&bull;</span>
                    <span>{{ $project->config }}</span>
                  @endif
                </div>
                <h3 class="project-title">{{ $project->name }}</h3>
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
            <p style="color: #6b7280;">Completed landmark archive coming soon.</p>
          @endforelse
        </div>
      </div>
    </section>
@endsection

@push('modals')
<!-- PRESTIGE-STYLE CORPORATE FOOTER -->
@endpush
