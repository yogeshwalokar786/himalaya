@extends('admin.layout')

@section('title', 'Projects — Himalaya Infra Admin')
@section('kicker', 'PORTFOLIO')
@section('heading', 'All Projects')

@section('content')
  @if ($migrationMissing)
    <div class="admin-auth-alert" role="alert">
      Database table <code>projects</code> is not created yet. Run <code>php artisan migrate</code> or import the updated <code>database.sql</code>.
    </div>
  @endif

  <section class="admin-panel">
    <div class="admin-panel-head">
      <div>
        <h2>All Projects ({{ $projects->total() }})</h2>
      </div>
      <a href="{{ route('admin.projects.create') }}" class="btn btn-gold btn-sm">+ Add Project</a>
    </div>

    <form method="GET" action="{{ route('admin.projects.index') }}" class="admin-filter-bar">
      <input type="search" name="q" value="{{ $search }}" placeholder="Search project or location..." aria-label="Search projects" />
      <select name="stage" aria-label="Filter by stage">
        <option value="">All Stages</option>
        <option value="current" @selected($stage === 'current')>Current</option>
        <option value="upcoming" @selected($stage === 'upcoming')>Upcoming</option>
        <option value="past" @selected($stage === 'past')>Past</option>
      </select>
      <button type="submit" class="btn btn-outline-dark btn-sm">Filter</button>
      @if ($search !== '' || $stage !== '')
        <a href="{{ route('admin.projects.index') }}" class="btn btn-outline-dark btn-sm">Reset</a>
      @endif
    </form>

    <div class="admin-table-wrap">
      <table class="admin-table">
        <thead>
          <tr>
            <th>Project</th>
            <th>Stage</th>
            <th>Location</th>
            <th>RERA</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($projects as $project)
            <tr>
              <td>
                <div class="admin-post-cell">
                  <img src="{{ asset($project->hero_image ?: 'assets/no-image.svg') }}" alt="{{ $project->name }}" class="admin-post-thumb" />
                  <div>
                    <strong>{{ $project->name }}</strong>
                    <div class="admin-cell-sub">/projects/{{ $project->slug }}</div>
                  </div>
                </div>
              </td>
              <td style="text-transform: capitalize;">{{ $project->stage }}</td>
              <td>{{ $project->location }}</td>
              <td><code>{{ $project->rera_number ?: '—' }}</code></td>
              <td>
                <span class="admin-status-pill {{ $project->is_active ? 'is-live' : 'is-draft' }}">
                  {{ $project->is_active ? 'Active' : 'Hidden' }}
                </span>
              </td>
              <td>
                <div class="admin-row-actions">
                  <a href="{{ route('admin.projects.edit', $project) }}" class="btn btn-outline-dark btn-sm">Edit</a>
                  <form method="POST" action="{{ route('admin.projects.destroy', $project) }}" onsubmit="return confirm('Delete project {{ addslashes($project->name) }}?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger-outline btn-sm">Delete</button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" style="text-align: center; padding: 2rem; color: #6b7280;">
                No projects yet. Click <strong>+ Add Project</strong> to create one.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    {{ $projects->links('partials.pagination') }}
  </section>
@endsection
