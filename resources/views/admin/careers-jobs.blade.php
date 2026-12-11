@extends('admin.layout')

@section('title', 'Job Postings — Himalaya Infra Admin')
@section('kicker', 'CAREERS')
@section('heading', 'Job Postings')

@section('content')
  @if ($migrationMissing)
    <div class="admin-auth-alert" role="alert">
      Database table <code>job_postings</code> is not created yet. Run <code>php artisan migrate</code> or import the updated <code>database.sql</code>.
    </div>
  @endif

  <!-- ADD NEW JOB / INTERNSHIP -->
  <section class="admin-panel">
    <div class="admin-panel-head">
      <div>
        <h2>Add Opening</h2>
      </div>
      <a href="{{ route('admin.careers.applications.index') }}" class="btn btn-outline-dark btn-sm">View Applications &rarr;</a>
    </div>

    <form method="POST" action="{{ route('admin.careers.jobs.store') }}" class="admin-form-grid">
      @csrf
      <div class="admin-field">
        <label for="jobTitle">Position Title</label>
        <input type="text" id="jobTitle" name="title" value="{{ old('title') }}" required placeholder="e.g., Senior Site Engineer" />
      </div>
      <div class="admin-field">
        <label for="jobType">Category</label>
        <select id="jobType" name="type" required>
          <option value="job" @selected(old('type') === 'job')>Full-Time Job</option>
          <option value="internship" @selected(old('type') === 'internship')>Internship</option>
        </select>
      </div>
      <div class="admin-field">
        <label for="jobBadge">Badge Label</label>
        <input type="text" id="jobBadge" name="badge" value="{{ old('badge', 'Full-Time · Nagpur') }}" required placeholder="Full-Time · Nagpur" />
      </div>
      <div class="admin-field">
        <label for="jobExperience">Experience / Duration</label>
        <input type="text" id="jobExperience" name="experience" value="{{ old('experience') }}" placeholder="e.g., 4+ Years Exp." />
      </div>
      <div class="admin-field admin-field-span-2">
        <label for="jobReq">Qualification Summary</label>
        <input type="text" id="jobReq" name="requirements" value="{{ old('requirements') }}" placeholder="e.g., B.E. / B.Tech Civil • M.Tech Preferred" />
      </div>
      <div class="admin-field admin-field-span-full">
        <label for="jobDesc">Role Description</label>
        <textarea id="jobDesc" name="description" rows="3" required placeholder="Describe responsibilities, project scope, and requirements...">{{ old('description') }}</textarea>
      </div>
      <div class="admin-field admin-field-submit">
        <input type="hidden" name="is_active" value="1" />
        <button type="submit" class="btn btn-gold btn-full" @disabled($migrationMissing)>Publish Opening +</button>
      </div>
    </form>
  </section>

  <!-- ALL JOB POSTINGS -->
  <section class="admin-panel">
    <div class="admin-panel-head">
      <div>
        <h2>All Openings ({{ $jobs->total() }})</h2>
      </div>
    </div>

    <form method="GET" action="{{ route('admin.careers.jobs.index') }}" class="admin-filter-bar">
      <input type="search" name="q" value="{{ $search }}" placeholder="Search positions..." aria-label="Search job postings" />
      <select name="type" aria-label="Filter by type">
        <option value="">All Types</option>
        <option value="job" @selected($type === 'job')>Jobs</option>
        <option value="internship" @selected($type === 'internship')>Internships</option>
      </select>
      <button type="submit" class="btn btn-outline-dark btn-sm">Filter</button>
      @if ($search !== '' || $type !== '')
        <a href="{{ route('admin.careers.jobs.index') }}" class="btn btn-outline-dark btn-sm">Reset</a>
      @endif
    </form>

    <div class="admin-table-wrap">
      <table class="admin-table">
        <thead>
          <tr>
            <th>Title &amp; Badge</th>
            <th>Type</th>
            <th>Experience</th>
            <th>Applicants</th>
            <th>Active</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($jobs as $job)
            <tr>
              <td>
                <form method="POST" action="{{ route('admin.careers.jobs.update', $job) }}" id="jobForm{{ $job->id }}">
                  @csrf
                  @method('PATCH')
                  <input type="text" name="title" value="{{ $job->title }}" class="admin-inline-input" required />
                  <input type="hidden" name="badge" value="{{ $job->badge }}" />
                  <input type="hidden" name="requirements" value="{{ $job->requirements }}" />
                  <input type="hidden" name="description" value="{{ $job->description }}" />
                </form>
              </td>
              <td>
                <select name="type" form="jobForm{{ $job->id }}" class="admin-inline-select">
                  <option value="job" @selected($job->type === 'job')>Job</option>
                  <option value="internship" @selected($job->type === 'internship')>Internship</option>
                </select>
              </td>
              <td>
                <input type="text" name="experience" form="jobForm{{ $job->id }}" value="{{ $job->experience }}" class="admin-inline-input" placeholder="—" />
              </td>
              <td>{{ $job->applications_count }}</td>
              <td>
                <label class="admin-switch">
                  <input type="checkbox" name="is_active" value="1" form="jobForm{{ $job->id }}" {{ $job->is_active ? 'checked' : '' }} />
                  <span>{{ $job->is_active ? 'Active' : 'Hidden' }}</span>
                </label>
              </td>
              <td>
                <div class="admin-row-actions">
                  <button type="submit" form="jobForm{{ $job->id }}" class="btn btn-gold btn-sm">Save</button>
                  <form method="POST" action="{{ route('admin.careers.jobs.destroy', $job) }}" onsubmit="return confirm('Delete {{ addslashes($job->title) }}?');">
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
                No job postings found yet. Add your first opening above.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    {{ $jobs->links('partials.pagination') }}
  </section>
@endsection
