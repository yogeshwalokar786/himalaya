@extends('admin.layout')

@section('title', 'Directors — Himalaya Infra Admin')
@section('kicker', 'LEADERSHIP')
@section('heading', 'Board of Directors')

@section('content')
  <section class="admin-panel">
    <div class="admin-panel-head">
      <div>
        <h2>All Directors ({{ $directors->total() }})</h2>
      </div>
      <a href="{{ route('admin.directors.create') }}" class="btn btn-gold btn-sm">+ Add Director</a>
    </div>

    <div class="admin-table-wrap">
      <table class="admin-table">
        <thead>
          <tr>
            <th>Director</th>
            <th>Role</th>
            <th>Badge</th>
            <th>Order</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($directors as $director)
            <tr>
              <td>
                <div class="admin-post-cell">
                  <img src="{{ asset($director->image ?: 'assets/no-image.svg') }}" alt="{{ $director->name }}" class="admin-post-thumb" />
                  <div>
                    <strong>{{ $director->name }}</strong>
                    <div class="admin-cell-sub">/directors?director={{ $director->slug }}</div>
                  </div>
                </div>
              </td>
              <td>{{ $director->role }}</td>
              <td>{{ $director->badge ?: '—' }}</td>
              <td>{{ $director->sort_order }}</td>
              <td>
                <span class="admin-status-pill {{ $director->is_active ? 'is-live' : 'is-draft' }}">
                  {{ $director->is_active ? 'Active' : 'Hidden' }}
                </span>
              </td>
              <td>
                <div class="admin-row-actions">
                  <a href="{{ route('admin.directors.edit', $director) }}" class="btn btn-outline-dark btn-sm">Edit</a>
                  <form method="POST" action="{{ route('admin.directors.destroy', $director) }}" onsubmit="return confirm('Delete director {{ addslashes($director->name) }}?');">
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
                No directors added yet. Click <strong>+ Add Director</strong> to create one.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
    {{ $directors->links('partials.pagination') }}
  </section>
@endsection
