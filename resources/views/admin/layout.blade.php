<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  <title>@yield('title', 'Admin Dashboard — Himalaya Infra Projects')</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="{{ asset('css/styles.css') }}?v={{ filemtime(public_path('css/styles.css')) }}" />
  @stack('head')
</head>
<body class="admin-dash-body">
  <div class="admin-shell">
    <div class="admin-sidebar-backdrop" id="adminSidebarBackdrop" aria-hidden="true"></div>

    <!-- SIDEBAR -->
    <aside class="admin-sidebar" id="adminSidebar" aria-label="Admin Sidebar">
      <div class="admin-sidebar-top">
        <div class="admin-sidebar-top-row">
          <a href="{{ route('admin.dashboard') }}" class="admin-sidebar-brand">
            <img src="{{ asset('assets/logo (1).png') }}" alt="Himalaya Infraprojects" />
          </a>
          <button type="button" class="admin-sidebar-close" id="adminSidebarClose" aria-label="Close sidebar">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <line x1="18" y1="6" x2="6" y2="18"></line>
              <line x1="6" y1="6" x2="18" y2="18"></line>
            </svg>
          </button>
        </div>
        <span class="admin-sidebar-kicker">ADMIN WORKSPACE</span>
      </div>

      <nav class="admin-sidebar-nav" aria-label="Admin Navigation">
        <span class="admin-nav-section-title">Overview</span>
        <a href="{{ route('admin.dashboard') }}" class="admin-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
          <span class="admin-nav-label">
            <svg class="admin-nav-icon" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <rect x="3" y="3" width="7" height="7" rx="1.5"></rect>
              <rect x="14" y="3" width="7" height="7" rx="1.5"></rect>
              <rect x="14" y="14" width="7" height="7" rx="1.5"></rect>
              <rect x="3" y="14" width="7" height="7" rx="1.5"></rect>
            </svg>
            <span>Dashboard</span>
          </span>
        </a>

        <span class="admin-nav-section-title">Portfolio &amp; Content</span>
        @if (auth('admin')->user()->hasPermission('projects.manage'))
          <details class="admin-nav-group" {{ request()->routeIs('admin.projects.*') ? 'open' : '' }}>
            <summary class="admin-nav-link admin-nav-group-summary {{ request()->routeIs('admin.projects.*') ? 'active' : '' }}">
              <span class="admin-nav-label">
                <svg class="admin-nav-icon" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <path d="M3 21h18"></path>
                  <path d="M5 21V7l7-4 7 4v14"></path>
                  <path d="M9 21v-6h6v6"></path>
                </svg>
                <span>Projects</span>
              </span>
              <svg class="admin-nav-chevron" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <polyline points="6 9 12 15 18 9"></polyline>
              </svg>
            </summary>
            <div class="admin-nav-submenu">
              <a href="{{ route('admin.projects.index') }}" class="admin-nav-sublink {{ request()->routeIs('admin.projects.index', 'admin.projects.edit') ? 'active' : '' }}">
                <span>All Projects</span>
              </a>
              <a href="{{ route('admin.projects.create') }}" class="admin-nav-sublink {{ request()->routeIs('admin.projects.create') ? 'active' : '' }}">
                <span>Add Project</span>
              </a>
            </div>
          </details>
        @endif

        @if (auth('admin')->user()->hasPermission('blogs.manage'))
          <details class="admin-nav-group" {{ request()->routeIs('admin.blogs.*', 'admin.blog-categories.*') ? 'open' : '' }}>
            <summary class="admin-nav-link admin-nav-group-summary {{ request()->routeIs('admin.blogs.*', 'admin.blog-categories.*') ? 'active' : '' }}">
              <span class="admin-nav-label">
                <svg class="admin-nav-icon" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                  <polyline points="14 2 14 8 20 8"></polyline>
                  <line x1="16" y1="13" x2="8" y2="13"></line>
                  <line x1="16" y1="17" x2="8" y2="17"></line>
                  <line x1="10" y1="9" x2="8" y2="9"></line>
                </svg>
                <span>Articles &amp; Posts</span>
              </span>
              <svg class="admin-nav-chevron" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <polyline points="6 9 12 15 18 9"></polyline>
              </svg>
            </summary>
            <div class="admin-nav-submenu">
              <a href="{{ route('admin.blogs.index') }}" class="admin-nav-sublink {{ request()->routeIs('admin.blogs.index', 'admin.blogs.edit') ? 'active' : '' }}">
                <svg class="admin-nav-subicon" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <line x1="8" y1="6" x2="21" y2="6"></line>
                  <line x1="8" y1="12" x2="21" y2="12"></line>
                  <line x1="8" y1="18" x2="21" y2="18"></line>
                  <line x1="3" y1="6" x2="3.01" y2="6"></line>
                  <line x1="3" y1="12" x2="3.01" y2="12"></line>
                  <line x1="3" y1="18" x2="3.01" y2="18"></line>
                </svg>
                <span>All Blogs</span>
              </a>
              <a href="{{ route('admin.blogs.create') }}" class="admin-nav-sublink {{ request()->routeIs('admin.blogs.create') ? 'active' : '' }}">
                <svg class="admin-nav-subicon" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <path d="M12 20h9"></path>
                  <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"></path>
                </svg>
                <span>Add New Blog</span>
              </a>
              <a href="{{ route('admin.blog-categories.index') }}" class="admin-nav-sublink {{ request()->routeIs('admin.blog-categories.*') ? 'active' : '' }}">
                <svg class="admin-nav-subicon" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"></path>
                  <line x1="7" y1="7" x2="7.01" y2="7"></line>
                </svg>
                <span>Blog Categories</span>
              </a>
            </div>
          </details>
        @endif

        <a href="{{ route('admin.media.index') }}" class="admin-nav-link {{ request()->routeIs('admin.media.*') ? 'active' : '' }}">
          <span class="admin-nav-label">
            <svg class="admin-nav-icon" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="M4 22h16a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2H8a2 2 0 0 0-2 2v16a2 2 0 0 1-2 2Zm0 0a2 2 0 0 1-2-2v-9c0-1.1.9-2 2-2h2"></path>
              <path d="M18 14h-8"></path>
              <path d="M15 18h-5"></path>
              <path d="M10 6h8v4h-8V6Z"></path>
            </svg>
            <span>Media &amp; Press</span>
          </span>
        </a>

        @if (auth('admin')->user()->hasPermission('careers.manage'))
          <details class="admin-nav-group" {{ request()->routeIs('admin.careers.*') ? 'open' : '' }}>
            <summary class="admin-nav-link admin-nav-group-summary {{ request()->routeIs('admin.careers.*') ? 'active' : '' }}">
              <span class="admin-nav-label">
                <svg class="admin-nav-icon" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <rect x="2" y="7" width="20" height="14" rx="2" ry="2"></rect>
                  <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path>
                </svg>
                <span>Careers</span>
              </span>
              <svg class="admin-nav-chevron" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <polyline points="6 9 12 15 18 9"></polyline>
              </svg>
            </summary>
            <div class="admin-nav-submenu">
              <a href="{{ route('admin.careers.jobs.index') }}" class="admin-nav-sublink {{ request()->routeIs('admin.careers.jobs.*') ? 'active' : '' }}">
                <svg class="admin-nav-subicon" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <line x1="8" y1="6" x2="21" y2="6"></line>
                  <line x1="8" y1="12" x2="21" y2="12"></line>
                  <line x1="8" y1="18" x2="21" y2="18"></line>
                  <line x1="3" y1="6" x2="3.01" y2="6"></line>
                  <line x1="3" y1="12" x2="3.01" y2="12"></line>
                  <line x1="3" y1="18" x2="3.01" y2="18"></line>
                </svg>
                <span>Job Postings</span>
              </a>
              <a href="{{ route('admin.careers.applications.index') }}" class="admin-nav-sublink {{ request()->routeIs('admin.careers.applications.*') ? 'active' : '' }}">
                <svg class="admin-nav-subicon" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                  <circle cx="8.5" cy="7" r="4"></circle>
                  <polyline points="17 11 19 13 23 9"></polyline>
                </svg>
                <span>Applications</span>
              </a>
            </div>
          </details>
        @endif

        <span class="admin-nav-section-title">Homepage &amp; Pages</span>
        <a href="{{ route('admin.hero-slides.index') }}" class="admin-nav-link {{ request()->routeIs('admin.hero-slides.*') ? 'active' : '' }}">
          <span class="admin-nav-label">
            <svg class="admin-nav-icon" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <polygon points="23 7 16 12 23 17 23 7"></polygon>
              <rect x="1" y="5" width="15" height="14" rx="2" ry="2"></rect>
            </svg>
            <span>Hero Slider</span>
          </span>
        </a>

        <a href="{{ route('admin.page-headers.index') }}" class="admin-nav-link {{ request()->routeIs('admin.page-headers.*') ? 'active' : '' }}">
          <span class="admin-nav-label">
            <svg class="admin-nav-icon" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
              <line x1="3" y1="9" x2="21" y2="9"></line>
            </svg>
            <span>Page Headers</span>
          </span>
        </a>

        <a href="{{ route('admin.schemes.index') }}" class="admin-nav-link {{ request()->routeIs('admin.schemes.*') ? 'active' : '' }}">
          <span class="admin-nav-label">
            <svg class="admin-nav-icon" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon>
            </svg>
            <span>Schemes</span>
          </span>
        </a>

        <a href="{{ route('admin.testimonials.index') }}" class="admin-nav-link {{ request()->routeIs('admin.testimonials.*') ? 'active' : '' }}">
          <span class="admin-nav-label">
            <svg class="admin-nav-icon" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
            </svg>
            <span>Testimonials</span>
          </span>
        </a>

        <a href="{{ route('admin.directors.index') }}" class="admin-nav-link {{ request()->routeIs('admin.directors.*') ? 'active' : '' }}">
          <span class="admin-nav-label">
            <svg class="admin-nav-icon" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
              <circle cx="9" cy="7" r="4"></circle>
              <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
              <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
            </svg>
            <span>Directors</span>
          </span>
        </a>

        <a href="{{ route('admin.faqs.index') }}" class="admin-nav-link {{ request()->routeIs('admin.faqs.*') ? 'active' : '' }}">
          <span class="admin-nav-label">
            <svg class="admin-nav-icon" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <circle cx="12" cy="12" r="10"></circle>
              <path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"></path>
              <line x1="12" y1="17" x2="12.01" y2="17"></line>
            </svg>
            <span>FAQs</span>
          </span>
        </a>

        <a href="{{ route('admin.policy-pages.index') }}" class="admin-nav-link {{ request()->routeIs('admin.policy-pages.*') ? 'active' : '' }}">
          <span class="admin-nav-label">
            <svg class="admin-nav-icon" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
            </svg>
            <span>Policy Pages</span>
          </span>
        </a>

        <span class="admin-nav-section-title">System &amp; Media</span>
        <a href="{{ route('admin.filemanager.index') }}" class="admin-nav-link {{ request()->routeIs('admin.filemanager.*') ? 'active' : '' }}">
          <span class="admin-nav-label">
            <svg class="admin-nav-icon" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
              <circle cx="8.5" cy="8.5" r="1.5"></circle>
              <polyline points="21 15 16 10 5 21"></polyline>
            </svg>
            <span>File Manager</span>
          </span>
        </a>

        <a href="{{ route('admin.tracking.index') }}" class="admin-nav-link {{ request()->routeIs('admin.tracking.*') ? 'active' : '' }}">
          <span class="admin-nav-label">
            <svg class="admin-nav-icon" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline>
            </svg>
            <span>Analytics &amp; Pixels</span>
          </span>
        </a>

        <a href="{{ route('admin.sitemap.index') }}" class="admin-nav-link {{ request()->routeIs('admin.sitemap.*') ? 'active' : '' }}">
          <span class="admin-nav-label">
            <svg class="admin-nav-icon" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <circle cx="12" cy="5" r="2.5"></circle>
              <circle cx="5" cy="19" r="2.5"></circle>
              <circle cx="19" cy="19" r="2.5"></circle>
              <path d="M12 7.5V12M12 12H5v4.5M12 12h7v4.5"></path>
            </svg>
            <span>Sitemap Generator</span>
          </span>
        </a>

        <a href="{{ route('admin.settings.index') }}" class="admin-nav-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
          <span class="admin-nav-label">
            <svg class="admin-nav-icon" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <circle cx="12" cy="12" r="3"></circle>
              <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path>
            </svg>
            <span>Settings</span>
          </span>
        </a>
      </nav>

      <div class="admin-sidebar-footer">
        <div class="admin-user-chip">
          <strong>{{ auth('admin')->user()->name }}</strong>
          <span>{{ auth('admin')->user()->role?->name ?? 'Administrator' }}</span>
        </div>
        <form method="POST" action="{{ route('admin.logout') }}">
          @csrf
          <button type="submit" class="btn btn-outline-light btn-full btn-sm">Sign Out</button>
        </form>
      </div>
    </aside>

    <!-- MAIN WORKSPACE -->
    <div class="admin-main">
      @php
        $adminUser = auth('admin')->user();
        $adminInitials = collect(explode(' ', trim($adminUser->name)))
          ->filter()
          ->take(2)
          ->map(fn ($part) => strtoupper(substr($part, 0, 1)))
          ->implode('');
      @endphp
      <header class="admin-topbar">
        <div class="admin-topbar-left">
          <button type="button" class="admin-mobile-toggle" id="adminSidebarToggle" aria-label="Open sidebar" aria-controls="adminSidebar" aria-expanded="false">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <line x1="3" y1="6" x2="21" y2="6"></line>
              <line x1="3" y1="12" x2="21" y2="12"></line>
              <line x1="3" y1="18" x2="21" y2="18"></line>
            </svg>
          </button>

          <div class="admin-nova-search" id="adminNovaSearch">
            <svg class="admin-nova-search-icon" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <circle cx="11" cy="11" r="8"></circle>
              <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
            </svg>
            <input type="search" id="adminSearchInput" class="admin-nova-search-input" placeholder="Search admin..." autocomplete="off" aria-label="Search admin" />
            <kbd class="admin-nova-kbd">/</kbd>
            <div class="admin-nova-search-results" id="adminSearchResults" hidden>
              <a href="{{ route('admin.dashboard') }}" class="admin-nova-result" data-keywords="dashboard home">
                <span>Dashboard</span>
                <small>Admin</small>
              </a>
              @if ($adminUser->hasPermission('blogs.manage'))
                <a href="{{ route('admin.blogs.index') }}" class="admin-nova-result" data-keywords="blogs posts articles write">
                  <span>All Blogs</span>
                  <small>Articles</small>
                </a>
                <a href="{{ route('admin.blogs.create') }}" class="admin-nova-result" data-keywords="add new blog post article">
                  <span>Add New Blog</span>
                  <small>Articles</small>
                </a>
                <a href="{{ route('admin.blog-categories.index') }}" class="admin-nova-result" data-keywords="blog categories topics posts">
                  <span>Blog Categories</span>
                  <small>Articles</small>
                </a>
              @endif
              <a href="{{ route('admin.hero-slides.index') }}" class="admin-nova-result" data-keywords="hero video banner slider homepage">
                <span>Hero Slider</span>
                <small>Media</small>
              </a>
              <a href="{{ route('admin.page-headers.index') }}" class="admin-nova-result" data-keywords="page headers banner title image about projects">
                <span>Page Headers</span>
                <small>Appearance</small>
              </a>
              <a href="{{ route('admin.testimonials.index') }}" class="admin-nova-result" data-keywords="testimonials reviews quotes homeowner stories">
                <span>Testimonials</span>
                <small>Homepage</small>
              </a>
              <a href="{{ route('admin.schemes.index') }}" class="admin-nova-result" data-keywords="schemes brands marquee homepage">
                <span>Schemes</span>
                <small>Homepage</small>
              </a>
              <a href="{{ route('admin.directors.index') }}" class="admin-nova-result" data-keywords="directors leadership sunil kunal board">
                <span>Directors</span>
                <small>Leadership</small>
              </a>
              <a href="{{ route('admin.media.index') }}" class="admin-nova-result" data-keywords="media press news clippings video hitavada">
                <span>Media &amp; Press</span>
                <small>Archive</small>
              </a>
              <a href="{{ route('admin.faqs.index') }}" class="admin-nova-result" data-keywords="faqs questions answers help rera booking">
                <span>FAQs</span>
                <small>Help Center</small>
              </a>
              <a href="{{ route('admin.policy-pages.index') }}" class="admin-nova-result" data-keywords="privacy policy terms conditions rera legal">
                <span>Policy Pages</span>
                <small>Legal</small>
              </a>
              <a href="{{ route('admin.tracking.index') }}" class="admin-nova-result" data-keywords="analytics pixels gtm ga4 meta facebook clarity tags scripts">
                <span>Analytics &amp; Pixels</span>
                <small>Tracking</small>
              </a>
              <a href="{{ route('admin.sitemap.index') }}" class="admin-nova-result" data-keywords="sitemap xml seo google search console robots">
                <span>Sitemap Generator</span>
                <small>SEO</small>
              </a>
              <a href="{{ route('admin.settings.index') }}" class="admin-nova-result" data-keywords="settings logo favicon site name contact address phone">
                <span>Site Settings</span>
                <small>Configuration</small>
              </a>
              @if ($adminUser->hasPermission('projects.manage'))
                <a href="{{ route('admin.projects.index') }}" class="admin-nova-result" data-keywords="projects rera floorplan amenities">
                  <span>All Projects</span>
                  <small>Portfolio</small>
                </a>
                <a href="{{ route('admin.projects.create') }}" class="admin-nova-result" data-keywords="add new project">
                  <span>Add Project</span>
                  <small>Portfolio</small>
                </a>
              @endif
              <a href="{{ route('admin.filemanager.index') }}" class="admin-nova-result" data-keywords="file manager media images uploads">
                <span>File Manager</span>
                <small>Media</small>
              </a>
              @if ($adminUser->hasPermission('careers.manage'))
                <a href="{{ route('admin.careers.jobs.index') }}" class="admin-nova-result" data-keywords="jobs careers openings hiring">
                  <span>Job Postings</span>
                  <small>Careers</small>
                </a>
                <a href="{{ route('admin.careers.applications.index') }}" class="admin-nova-result" data-keywords="applications resumes candidates cv">
                  <span>Career Applications</span>
                  <small>Careers</small>
                </a>
              @endif
            </div>
          </div>
        </div>

        <div class="admin-topbar-right">
          <a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer" class="admin-nova-site-link" title="View Live Site">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path>
              <polyline points="15 3 21 3 21 9"></polyline>
              <line x1="10" y1="14" x2="21" y2="3"></line>
            </svg>
            <span>View Site</span>
          </a>

          <div class="admin-user-menu" id="adminUserMenu">
            <button type="button" class="admin-user-trigger" id="adminUserTrigger" aria-expanded="false" aria-haspopup="menu">
              <span class="admin-user-avatar">{{ $adminInitials ?: 'AD' }}</span>
              <span class="admin-user-name">{{ $adminUser->name }}</span>
              <svg class="admin-user-chevron" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <polyline points="6 9 12 15 18 9"></polyline>
              </svg>
            </button>
            <div class="admin-user-dropdown" id="adminUserDropdown" role="menu" hidden>
              <div class="admin-user-dropdown-meta">
                <strong>{{ $adminUser->name }}</strong>
                <span>{{ $adminUser->role?->name ?? 'Administrator' }}</span>
              </div>
              <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" class="admin-user-dropdown-item" role="menuitem">
                  Sign Out
                </button>
              </form>
            </div>
          </div>
        </div>
      </header>

      <div class="admin-content">
        <div class="admin-page-header">
          <span class="admin-page-kicker">@yield('kicker', 'HIMALAYA INFRA')</span>
          <h1>@yield('heading', 'Dashboard')</h1>
        </div>
        @if (session('success'))
          <div class="admin-alert-success" role="status">
            {{ session('success') }}
          </div>
        @endif

        @if ($errors->any())
          <div class="admin-auth-alert" role="alert">
            {{ $errors->first() }}
          </div>
        @endif

        @yield('content')
      </div>
    </div>
  </div>

  @include('admin.partials.filemanager-modal')
  <script src="{{ asset('js/app.js') }}?v=20261210toggle1" defer></script>
  @stack('scripts')
</body>
</html>
