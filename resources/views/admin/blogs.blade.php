@extends('admin.layout')

@section('title', 'Blogs & Articles — Himalaya Infra Admin')
@section('kicker', 'ARTICLES & POSTS')
@section('heading', 'All Blogs')

@section('content')
  @if ($migrationMissing)
    <div class="admin-auth-alert" role="alert">
      Database tables for blogs are not created yet. Run <code>php artisan migrate</code> on your server to enable creating and managing blog posts.
    </div>
  @endif

  <section class="admin-panel">
    <div class="admin-panel-head">
      <div>
        <h2>All Articles ({{ $blogs->total() }})</h2>
      </div>
      <div class="admin-row-actions">
        <a href="{{ route('admin.blog-categories.index') }}" class="btn btn-outline-dark btn-sm">Categories</a>
        <a href="{{ route('admin.blogs.create') }}" class="btn btn-gold btn-sm">+ Add New Blog</a>
      </div>
    </div>

    <form method="GET" action="{{ route('admin.blogs.index') }}" class="admin-filter-bar">
      <input type="search" name="q" value="{{ $search }}" placeholder="Search by title or slug..." aria-label="Search blogs" />
      <select name="status" aria-label="Filter by status">
        <option value="">All Statuses</option>
        <option value="published" @selected($status === 'published')>Published</option>
        <option value="draft" @selected($status === 'draft')>Draft</option>
      </select>
      <button type="submit" class="btn btn-outline-dark btn-sm">Filter</button>
      @if ($search !== '' || $status !== '')
        <a href="{{ route('admin.blogs.index') }}" class="btn btn-outline-dark btn-sm">Reset</a>
      @endif
    </form>

    <div class="admin-table-wrap">
      <table class="admin-table">
        <thead>
          <tr>
            <th>Article</th>
            <th>Category</th>
            <th>SEO Status</th>
            <th>Status</th>
            <th>Published</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($blogs as $blog)
            @php
              $seoComplete = ! empty($blog->meta_title) && ! empty($blog->meta_description);
            @endphp
            <tr>
              <td>
                <div class="admin-post-cell">
                  @if ($blog->image)
                    <img src="{{ asset($blog->image) }}" alt="{{ $blog->image_alt ?: $blog->title }}" class="admin-post-thumb" />
                  @endif
                  <div>
                    <strong>{{ $blog->title }}</strong>
                    <div class="admin-cell-sub">/blogs/{{ $blog->slug }}</div>
                  </div>
                </div>
              </td>
              <td>{{ $blog->category?->name ?? 'Uncategorized' }}</td>
              <td>
                <span class="admin-seo-pill {{ $seoComplete ? 'is-ready' : 'is-warn' }}">
                  {{ $seoComplete ? 'SEO Ready' : 'Incomplete SEO' }}
                </span>
              </td>
              <td>
                <span class="admin-status-pill {{ $blog->is_published ? 'is-live' : 'is-draft' }}">
                  {{ $blog->is_published ? 'Published' : 'Draft' }}
                </span>
              </td>
              <td>{{ $blog->published_at?->format('d M Y') ?? '—' }}</td>
              <td>
                <div class="admin-row-actions">
                  <a href="{{ route('admin.blogs.edit', $blog) }}" class="btn btn-outline-dark btn-sm">Edit</a>
                  <form method="POST" action="{{ route('admin.blogs.destroy', $blog) }}" onsubmit="return confirm('Delete article {{ addslashes($blog->title) }}?');">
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
                No articles yet. Click <strong>+ Add New Blog</strong> to write your first SEO-optimized post.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    {{ $blogs->links('partials.pagination') }}
  </section>
@endsection
