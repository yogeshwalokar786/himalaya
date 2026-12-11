@extends('admin.layout')

@section('title', 'Policy Pages — Himalaya Infra Admin')
@section('kicker', 'LEGAL')
@section('heading', 'Policy & Legal Pages')

@section('content')
  <section class="admin-panel">
    <div class="admin-panel-head">
      <div>
        <h2>All Policy Pages ({{ $pages->total() }})</h2>
      </div>
      <a href="{{ route('admin.policy-pages.create') }}" class="btn btn-gold btn-sm">+ Add Policy Page</a>
    </div>

    <div class="admin-table-wrap">
      <table class="admin-table">
        <thead>
          <tr>
            <th>Title</th>
            <th>URL</th>
            <th>Footer</th>
            <th>Order</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($pages as $page)
            <tr>
              <td><strong>{{ $page->title }}</strong></td>
              <td><code>/policy/{{ $page->slug }}</code></td>
              <td>{{ $page->show_in_footer ? 'Shown' : 'Hidden' }}</td>
              <td>{{ $page->sort_order }}</td>
              <td>
                <span class="admin-status-pill {{ $page->is_active ? 'is-live' : 'is-draft' }}">
                  {{ $page->is_active ? 'Active' : 'Hidden' }}
                </span>
              </td>
              <td>
                <div class="admin-row-actions">
                  <a href="{{ route('policy.show', ['slug' => $page->slug]) }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline-dark btn-sm">View</a>
                  <a href="{{ route('admin.policy-pages.edit', $page) }}" class="btn btn-outline-dark btn-sm">Edit</a>
                  <form method="POST" action="{{ route('admin.policy-pages.destroy', $page) }}" onsubmit="return confirm('Delete {{ addslashes($page->title) }}?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger-outline btn-sm">Delete</button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" style="text-align: center; color: #6b7280; padding: 2rem;">
                No policy pages created yet. Click <strong>+ Add Policy Page</strong> to create one.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
    {{ $pages->links('partials.pagination') }}
  </section>
@endsection
