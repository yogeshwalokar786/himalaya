@extends('admin.layout')

@section('title', 'Dashboard — Himalaya Infra Admin')
@section('kicker', 'OVERVIEW')
@section('heading', 'Dashboard')

@section('content')
  <div class="dash-wrap">
    <!-- WELCOME BANNER -->
    <div class="dash-hero">
      <div>
        <span class="dash-hero-badge">{{ $admin->role?->name ?? 'Administrator' }}</span>
        <h2 class="dash-hero-title">Welcome back, {{ $admin->name }}</h2>
        <p class="dash-hero-sub">Manage Himalaya Infra Projects, blogs, media, leads, SEO, and analytics from one workspace.</p>
      </div>
      <div class="dash-hero-actions">
        @if ($admin->hasPermission('projects.manage'))
          <a href="{{ route('admin.projects.create') }}" class="btn btn-gold btn-sm">+ New Project</a>
        @endif
        @if ($admin->hasPermission('blogs.manage'))
          <a href="{{ route('admin.blogs.create') }}" class="btn btn-outline-light btn-sm">+ Write Blog</a>
        @endif
        <a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline-light btn-sm">View Site &nearr;</a>
      </div>
    </div>

    <!-- PRIMARY KPI CARDS -->
    <div class="dash-kpi-grid">
      <a href="{{ route('admin.projects.index') }}" class="dash-kpi-card">
        <div class="dash-kpi-top">
          <span class="dash-kpi-label">Total Projects</span>
          <span class="dash-kpi-icon dash-tone-gold">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 21h18"/><path d="M5 21V7l8-4v18"/><path d="M19 21V11l-6-4"/></svg>
          </span>
        </div>
        <div class="dash-kpi-value">{{ $stats['projects_total'] }}</div>
        <div class="dash-kpi-meta">
          <span>{{ $stats['projects_current'] }} Current</span>
          <span>&bull; {{ $stats['projects_upcoming'] }} Upcoming</span>
          <span>&bull; {{ $stats['projects_past'] }} Past</span>
        </div>
      </a>

      <a href="{{ route('admin.blogs.index') }}" class="dash-kpi-card">
        <div class="dash-kpi-top">
          <span class="dash-kpi-label">Blogs &amp; Insights</span>
          <span class="dash-kpi-icon dash-tone-blue">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
          </span>
        </div>
        <div class="dash-kpi-value">{{ $stats['blogs_total'] }}</div>
        <div class="dash-kpi-meta">
          <span>{{ $stats['blogs_published'] }} Published</span>
          <span>&bull; {{ max(0, $stats['blogs_total'] - $stats['blogs_published']) }} Drafts</span>
        </div>
      </a>

      <a href="{{ route('admin.careers.applications.index') }}" class="dash-kpi-card">
        <div class="dash-kpi-top">
          <span class="dash-kpi-label">Career Applications</span>
          <span class="dash-kpi-icon dash-tone-emerald">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>
          </span>
        </div>
        <div class="dash-kpi-value">{{ $stats['applications_total'] }}</div>
        <div class="dash-kpi-meta">
          <span>{{ $stats['jobs_open'] }} Active Job Openings</span>
        </div>
      </a>

      <a href="{{ route('admin.media.index') }}" class="dash-kpi-card">
        <div class="dash-kpi-top">
          <span class="dash-kpi-label">Media &amp; Testimonials</span>
          <span class="dash-kpi-icon dash-tone-indigo">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
          </span>
        </div>
        <div class="dash-kpi-value">{{ $stats['media_total'] }}</div>
        <div class="dash-kpi-meta">
          <span>{{ $stats['testimonials_active'] }} Active Testimonials</span>
        </div>
      </a>
    </div>

    <!-- SECONDARY STATUS STRIP -->
    <div class="dash-mini-grid">
      <a href="{{ route('admin.hero-slides.index') }}" class="dash-mini-card">
        <span class="dash-mini-label">Hero Slides</span>
        <strong class="dash-mini-val">{{ $stats['hero_active'] }} Active</strong>
      </a>
      <a href="{{ route('admin.schemes.index') }}" class="dash-mini-card">
        <span class="dash-mini-label">Schemes &amp; FAQs</span>
        <strong class="dash-mini-val">{{ $stats['schemes_total'] }} Schemes &bull; {{ $stats['faqs_total'] }} FAQs</strong>
      </a>
      <a href="{{ route('admin.tracking.index') }}" class="dash-mini-card">
        <span class="dash-mini-label">Analytics &amp; Pixels</span>
        <strong class="dash-mini-val">{{ $activeTrackers }} Configured</strong>
      </a>
      <a href="{{ route('admin.sitemap.index') }}" class="dash-mini-card">
        <span class="dash-mini-label">XML Sitemap</span>
        <strong class="dash-mini-val">{{ $sitemapExists ? 'Generated' : 'Dynamic Ready' }}</strong>
      </a>
    </div>

    <!-- MAIN WORKSPACE GRID -->
    <div class="dash-main-grid">
      <div class="dash-col-left">
        <!-- RECENT PROJECTS -->
        <section class="admin-panel">
          <div class="admin-panel-head">
            <div>
              <h2>Recent Projects</h2>
              <p class="admin-hint">Latest updated developments across Nagpur.</p>
            </div>
            <a href="{{ route('admin.projects.index') }}" class="btn btn-outline-dark btn-sm">All Projects</a>
          </div>

          @if ($recentProjects->isEmpty())
            <p class="admin-hint">No projects found yet.</p>
          @else
            <div class="admin-table-wrap">
              <table class="admin-table">
                <thead>
                  <tr>
                    <th>Project</th>
                    <th>Stage</th>
                    <th>Location</th>
                    <th></th>
                  </tr>
                </thead>
                <tbody>
                  @foreach ($recentProjects as $proj)
                    <tr>
                      <td><strong>{{ $proj->name }}</strong></td>
                      <td>
                        <span class="admin-badge {{ $proj->stage === 'current' ? 'badge-success' : 'badge-muted' }}" style="text-transform: capitalize;">
                          {{ $proj->stage }}
                        </span>
                      </td>
                      <td>{{ $proj->location }}</td>
                      <td style="text-align: right;">
                        <a href="{{ route('admin.projects.edit', $proj) }}" class="btn btn-outline-dark btn-sm">Edit</a>
                      </td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
          @endif
        </section>

        <!-- RECENT CAREER APPLICATIONS -->
        <section class="admin-panel">
          <div class="admin-panel-head">
            <div>
              <h2>Recent Job Applications</h2>
              <p class="admin-hint">Latest candidates from the Careers page.</p>
            </div>
            <a href="{{ route('admin.careers.applications.index') }}" class="btn btn-outline-dark btn-sm">View All</a>
          </div>

          @if ($recentApplications->isEmpty())
            <p class="admin-hint">No job applications received yet.</p>
          @else
            <div class="admin-table-wrap">
              <table class="admin-table">
                <thead>
                  <tr>
                    <th>Candidate</th>
                    <th>Role</th>
                    <th>Submitted</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach ($recentApplications as $app)
                    <tr>
                      <td>
                        <strong>{{ $app->applicant_name ?: 'Candidate' }}</strong>
                        <div class="admin-hint">{{ $app->email }}</div>
                      </td>
                      <td>{{ $app->jobPosting?->title ?? ($app->position_title ?: 'General Application') }}</td>
                      <td>{{ $app->created_at?->diffForHumans() ?? '—' }}</td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
          @endif
        </section>
      </div>

      <!-- RIGHT SIDEBAR: QUICK ACTIONS & TEAM -->
      <div class="dash-col-right">
        <section class="admin-panel">
          <div class="admin-panel-head"><div><h2>Quick Actions</h2></div></div>
          <div class="dash-quick-grid">
            <a href="{{ route('admin.projects.index') }}" class="dash-quick-btn">Projects</a>
            <a href="{{ route('admin.blogs.index') }}" class="dash-quick-btn">Blogs</a>
            <a href="{{ route('admin.hero-slides.index') }}" class="dash-quick-btn">Hero Slider</a>
            <a href="{{ route('admin.page-headers.index') }}" class="dash-quick-btn">Page Headers</a>
            <a href="{{ route('admin.directors.index') }}" class="dash-quick-btn">Directors</a>
            <a href="{{ route('admin.policy-pages.index') }}" class="dash-quick-btn">Policy Pages</a>
            <a href="{{ route('admin.tracking.index') }}" class="dash-quick-btn">Analytics &amp; Pixels</a>
            <a href="{{ route('admin.sitemap.index') }}" class="dash-quick-btn">Sitemap XML</a>
            <a href="{{ route('admin.filemanager.index') }}" class="dash-quick-btn">File Manager</a>
            <a href="{{ route('admin.settings.index') }}" class="dash-quick-btn">Site Settings</a>
          </div>
        </section>

        <section class="admin-panel">
          <div class="admin-panel-head">
            <div><h2>Team &amp; Access</h2></div>
            @if ($admin->isSuperAdmin() || $admin->hasPermission('staff.manage'))
              <a href="{{ route('admin.staff') }}" class="btn btn-outline-dark btn-sm">Manage</a>
            @endif
          </div>
          <div style="display: grid; gap: 0.6rem;">
            <div class="dash-team-stat">
              <span>Active Staff / Admins</span>
              <strong>{{ $stats['active_admins'] }} / {{ $stats['total_admins'] }}</strong>
            </div>
            <div class="dash-team-stat">
              <span>Configured Roles</span>
              <strong>{{ $stats['total_roles'] }}</strong>
            </div>
            <div class="dash-team-stat">
              <span>Active Directors</span>
              <strong>{{ $stats['directors_total'] }}</strong>
            </div>
            <div class="dash-team-stat">
              <span>Policy Pages</span>
              <strong>{{ $stats['policies_total'] }}</strong>
            </div>
          </div>
        </section>
      </div>
    </div>
  </div>
@endsection
