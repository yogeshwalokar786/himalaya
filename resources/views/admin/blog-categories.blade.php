@extends('admin.layout')

@section('title', 'Blog Categories — Himalaya Infra Admin')
@section('kicker', 'ARTICLES & POSTS')
@section('heading', 'Blog Categories')

@section('content')
  @if ($migrationMissing)
    <div class="admin-auth-alert" role="alert">
      Database tables for blog categories are not created yet. Run <code>php artisan migrate</code> on your server to enable creating and managing categories.
    </div>
  @endif

  <section class="admin-panel">
    <div class="admin-panel-head">
      <div>
        <h2>All Categories ({{ $categories->total() }})</h2>
      </div>
      <div class="admin-row-actions">
        <a href="{{ route('admin.blogs.index') }}" class="btn btn-outline-dark btn-sm">All Blogs</a>
        <a href="{{ route('admin.blog-categories.create') }}" class="btn btn-gold btn-sm">+ Add Category</a>
      </div>
    </div>

    <form method="GET" action="{{ route('admin.blog-categories.index') }}" class="admin-filter-bar">
      <input type="search" name="q" value="{{ $search }}" placeholder="Search categories..." aria-label="Search categories" />
      <button type="submit" class="btn btn-outline-dark btn-sm">Search</button>
      @if ($search !== '')
        <a href="{{ route('admin.blog-categories.index') }}" class="btn btn-outline-dark btn-sm">Reset</a>
      @endif
    </form>

    <div class="admin-table-wrap">
      <table class="admin-table">
        <thead>
          <tr>
            <th>Category</th>
            <th>Slug</th>
            <th>Posts</th>
            <th>SEO Status</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($categories as $category)
            @php
              $seoComplete = ! empty($category->meta_title) && ! empty($category->meta_description);
            @endphp
            <tr>
              <td><strong>{{ $category->name }}</strong></td>
              <td><code>{{ $category->slug }}</code></td>
              <td>{{ $category->blogs_count }}</td>
              <td>
                <span class="admin-seo-pill {{ $seoComplete ? 'is-ready' : 'is-warn' }}">
                  {{ $seoComplete ? 'SEO Ready' : 'Incomplete SEO' }}
                </span>
              </td>
              <td>
                <span class="admin-status-pill {{ $category->is_active ? 'is-live' : 'is-draft' }}">
                  {{ $category->is_active ? 'Active' : 'Hidden' }}
                </span>
              </td>
              <td>
                <div class="admin-row-actions">
                  <a href="{{ route('admin.blog-categories.edit', $category) }}" class="btn btn-outline-dark btn-sm">Edit</a>
                  <form method="POST" action="{{ route('admin.blog-categories.destroy', $category) }}" onsubmit="return confirm('Delete category {{ addslashes($category->name) }}?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger-outline btn-sm">Delete</button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" style="text-align: center; padding: 2.25rem; color: #6b7280;">
                No blog categories yet. Click <strong>+ Add Category</strong> to create your first category.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    {{ $categories->links('partials.pagination') }}
  </section>
@endsection
