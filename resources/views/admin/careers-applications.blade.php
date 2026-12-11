@extends('admin.layout')

@section('title', 'Career Applications — Himalaya Infra Admin')
@section('kicker', 'CAREERS')
@section('heading', 'Received Applications')

@section('content')
  @if ($migrationMissing)
    <div class="admin-auth-alert" role="alert">
      Database table <code>job_applications</code> is not created yet. Run <code>php artisan migrate</code> or import the updated <code>database.sql</code>.
    </div>
  @endif

  <section class="admin-panel">
    <div class="admin-panel-head">
      <div>
        <h2>Applications ({{ $applications->total() }})</h2>
      </div>
      <a href="{{ route('admin.careers.jobs.index') }}" class="btn btn-outline-dark btn-sm">Manage Job Postings &rarr;</a>
    </div>

    <form method="GET" action="{{ route('admin.careers.applications.index') }}" class="admin-filter-bar">
      <input type="search" name="q" value="{{ $search }}" placeholder="Search candidate, email, or role..." aria-label="Search applications" />
      <select name="status" aria-label="Filter by status">
        <option value="">All Statuses</option>
        <option value="new" @selected($status === 'new')>New</option>
        <option value="shortlisted" @selected($status === 'shortlisted')>Shortlisted</option>
        <option value="interviewed" @selected($status === 'interviewed')>Interviewed</option>
        <option value="hired" @selected($status === 'hired')>Hired</option>
        <option value="rejected" @selected($status === 'rejected')>Rejected</option>
      </select>
      <button type="submit" class="btn btn-outline-dark btn-sm">Filter</button>
      @if ($search !== '' || $status !== '')
        <a href="{{ route('admin.careers.applications.index') }}" class="btn btn-outline-dark btn-sm">Reset</a>
      @endif
    </form>

    <div class="admin-table-wrap">
      <table class="admin-table">
        <thead>
          <tr>
            <th>Candidate</th>
            <th>Position</th>
            <th>Contact</th>
            <th>Resume</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($applications as $app)
            <tr>
              <td>
                <strong>{{ $app->applicant_name }}</strong>
                <div class="admin-cell-sub">{{ $app->created_at?->format('d M Y, h:i A') }}</div>
                @if ($app->note)
                  <div class="admin-cell-sub" title="{{ $app->note }}">{{ \Illuminate\Support\Str::limit($app->note, 70) }}</div>
                @endif
              </td>
              <td>{{ $app->position_title }}</td>
              <td>
                <div><a href="mailto:{{ $app->email }}">{{ $app->email }}</a></div>
                <div class="admin-cell-sub"><a href="tel:{{ $app->phone }}">{{ $app->phone }}</a></div>
              </td>
              <td>
                @if ($app->resume_path)
                  <a href="{{ asset($app->resume_path) }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline-dark btn-sm">Download CV</a>
                @else
                  <span style="color: #9ca3af;">None</span>
                @endif
              </td>
              <td>
                <form method="POST" action="{{ route('admin.careers.applications.update', $app) }}" id="appStatusForm{{ $app->id }}">
                  @csrf
                  @method('PATCH')
                  <select name="status" class="admin-inline-select" onchange="this.form.submit()">
                    <option value="new" @selected($app->status === 'new')>New</option>
                    <option value="shortlisted" @selected($app->status === 'shortlisted')>Shortlisted</option>
                    <option value="interviewed" @selected($app->status === 'interviewed')>Interviewed</option>
                    <option value="hired" @selected($app->status === 'hired')>Hired</option>
                    <option value="rejected" @selected($app->status === 'rejected')>Rejected</option>
                  </select>
                </form>
              </td>
              <td>
                <div class="admin-row-actions">
                  <form method="POST" action="{{ route('admin.careers.applications.destroy', $app) }}" onsubmit="return confirm('Delete application from {{ addslashes($app->applicant_name) }}?');">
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
                No career applications received yet.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    {{ $applications->links('partials.pagination') }}
  </section>
@endsection
