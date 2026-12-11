@extends('layouts.app')

@include('partials.page-seo', ['seoKey' => 'career'])

@section('content')
<!-- CAREERS HERO BANNER -->
    @include('partials.page-header', ['pageKey' => 'career'])

    <!-- OPENINGS & INTERNSHIPS (Warm Ivory Editorial Section) -->
    <section class="section career-section">
      <div class="container">
        <div class="media-stats-strip reveal">
          <div class="media-stat-item">
            <span class="media-stat-num">38+ Yrs</span>
            <span class="media-stat-label">Engineering Legacy</span>
          </div>
          <div class="media-stat-item">
            <span class="media-stat-num">{{ $jobs->count() + $internships->count() }}</span>
            <span class="media-stat-label">Active Openings</span>
          </div>
          <div class="media-stat-item">
            <span class="media-stat-num">IGBC</span>
            <span class="media-stat-label">Green Building Focus</span>
          </div>
          <div class="media-stat-item">
            <span class="media-stat-num">Nagpur</span>
            <span class="media-stat-label">On-Site &amp; Studio Roles</span>
          </div>
        </div>

        <div class="section-header-split">
          <div>
            <span class="section-tag tag-gold">OPPORTUNITIES</span>
            <h2 class="section-title">Open Positions</h2>
          </div>
          <p class="section-lead">
            Explore full-time engineering, architectural, and project leadership roles, as well as structured internships for emerging talent.
          </p>
        </div>

        <div class="media-toolbar">
          <div class="media-filter-bar" role="tablist" aria-label="Filter career opportunities">
            <button type="button" class="media-filter-btn active" data-career-tab="jobs">Jobs ({{ $jobs->count() }})</button>
            <button type="button" class="media-filter-btn" data-career-tab="internships">Internships ({{ $internships->count() }})</button>
          </div>
          <span class="media-count-label">Location: Nagpur, Maharashtra</span>
        </div>

        <!-- JOBS PANEL -->
        <div class="career-grid" id="careerJobsPanel">
          @forelse ($jobs as $job)
            <article class="career-card reveal">
              <div class="career-card-top">
                <span class="career-badge">{{ $job->badge }}</span>
                @if ($job->experience)
                  <span class="career-exp">{{ $job->experience }}</span>
                @endif
              </div>
              <h3>{{ $job->title }}</h3>
              <p>{{ $job->description }}</p>
              <div class="career-card-footer">
                <span class="career-req">{{ $job->requirements ?: $job->location }}</span>
                <button type="button" class="btn btn-gold btn-sm career-apply-btn" data-role="{{ $job->title }}">Apply Now &rarr;</button>
              </div>
            </article>
          @empty
            <div style="grid-column: 1 / -1; text-align: center; padding: 2.5rem; border: 1px solid rgba(17, 19, 24, 0.1); border-radius: 16px; background: #ffffff;">
              <h3 style="margin: 0 0 0.4rem;">No Full-Time Openings Currently Listed</h3>
              <p style="margin: 0; color: rgba(17, 19, 24, 0.68);">You can still submit a General Application below for upcoming roles.</p>
            </div>
          @endforelse
        </div>

        <!-- INTERNSHIPS PANEL -->
        <div class="career-grid" id="careerInternshipsPanel" hidden>
          @forelse ($internships as $intern)
            <article class="career-card reveal">
              <div class="career-card-top">
                <span class="career-badge">{{ $intern->badge }}</span>
                @if ($intern->experience)
                  <span class="career-exp">{{ $intern->experience }}</span>
                @endif
              </div>
              <h3>{{ $intern->title }}</h3>
              <p>{{ $intern->description }}</p>
              <div class="career-card-footer">
                <span class="career-req">{{ $intern->requirements ?: $intern->location }}</span>
                <button type="button" class="btn btn-gold btn-sm career-apply-btn" data-role="{{ $intern->title }}">Apply Now &rarr;</button>
              </div>
            </article>
          @empty
            <div style="grid-column: 1 / -1; text-align: center; padding: 2.5rem; border: 1px solid rgba(17, 19, 24, 0.1); border-radius: 16px; background: #ffffff;">
              <h3 style="margin: 0 0 0.4rem;">No Internships Currently Listed</h3>
              <p style="margin: 0; color: rgba(17, 19, 24, 0.68);">Submit your resume below to be considered for upcoming studio or site internships.</p>
            </div>
          @endforelse
        </div>
      </div>
    </section>

    <!-- DIRECT RESUME SUBMISSION BAND (Black Architectural Section) -->
    <section class="section career-cta-section">
      <div class="container">
        <div class="career-cta-card reveal">
          <div class="career-cta-copy">
            <span class="section-tag tag-gold">SUBMIT YOUR RESUME</span>
            <h2>Don&rsquo;t See Your Exact Role Listed?</h2>
            <p>
              We are always keen to meet driven civil engineers, architects, quantity surveyors, and real estate professionals who share our commitment to quality in Nagpur.
            </p>
            <ul class="career-cta-list">
              <li>Quick online application with instant CV / PDF upload</li>
              <li>Include portfolio PDFs for architectural &amp; design roles</li>
              <li>Direct review by our Nagpur leadership &amp; HR team</li>
            </ul>
          </div>

          <div class="career-cta-panel">
            <span class="career-cta-kicker">HR &amp; RECRUITMENT DESK</span>
            <h3>careers@himalayainfra.com</h3>
            <p>Mon &ndash; Sun &middot; 10:00 AM &ndash; 7:00 PM &middot; Nagpur</p>
            <div class="career-cta-actions">
              <button type="button" class="btn btn-gold btn-full career-apply-btn" data-role="General Application">
                Submit Application Form
              </button>
              <a href="https://wa.me/919823000000?text=Hello%20Himalaya%20Infra%20Projects%2C%20I%20would%20like%20to%20enquire%20about%20career%20openings." target="_blank" rel="noopener noreferrer" class="btn btn-outline-light btn-full">
                WhatsApp HR Desk
              </a>
            </div>
          </div>
        </div>
      </div>
    </section>
@endsection

@push('modals')
<!-- CAREER APPLICATION MODAL -->
<div class="modal-backdrop" id="careerModal" aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="careerModalTitle">
  <div class="modal-card career-modal-card">
    <button type="button" class="modal-close" id="careerModalClose" aria-label="Close application form">&times;</button>
    <h3 id="careerModalTitle">Apply Now</h3>
    <p class="modal-sub">Submit your details and resume for our Nagpur HR &amp; engineering team.</p>

    <form id="careerModalForm" method="POST" action="{{ route('career.apply') }}" enctype="multipart/form-data">
      @csrf
      <div class="form-group">
        <label for="careerModalRole">Position</label>
        <select id="careerModalRole" name="role" required>
          @foreach ($jobs->merge($internships) as $opening)
            <option value="{{ $opening->title }}">{{ $opening->title }}</option>
          @endforeach
          <option value="General Application">General Application</option>
        </select>
      </div>
      <div class="form-group">
        <label for="careerApplicantName">Full Name</label>
        <input type="text" id="careerApplicantName" name="name" required placeholder="Your full name" />
      </div>
      <div class="form-row">
        <div class="form-group">
          <label for="careerApplicantEmail">Email Address</label>
          <input type="email" id="careerApplicantEmail" name="email" required placeholder="you@example.com" />
        </div>
        <div class="form-group">
          <label for="careerApplicantPhone">Phone Number</label>
          <input type="tel" id="careerApplicantPhone" name="phone" required placeholder="+91 98XXX XXXXX" />
        </div>
      </div>
      <div class="form-group">
        <label for="careerApplicantResume">Resume / Portfolio (PDF or DOC)</label>
        <input type="file" id="careerApplicantResume" name="resume" accept=".pdf,.doc,.docx" />
      </div>
      <div class="form-group">
        <label for="careerApplicantNote">Experience &amp; Message (Optional)</label>
        <textarea id="careerApplicantNote" name="note" rows="3" placeholder="Brief summary of your experience or portfolio link"></textarea>
      </div>
      <button type="submit" class="btn btn-gold btn-full">Submit Application &rarr;</button>
      <p class="form-feedback" id="careerModalFeedback" role="status"></p>
    </form>
  </div>
</div>
@endpush
