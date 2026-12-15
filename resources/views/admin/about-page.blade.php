@extends('admin.layout')

@section('title', 'About Page — Himalaya Infra Admin')
@section('kicker', 'PAGE CONTENT')
@section('heading', 'About Page Manager')

@section('content')
  <form method="POST" action="{{ route('admin.about-page.update') }}" style="display: grid; gap: 1.25rem;">
    @csrf
    @method('PUT')

    <div class="admin-panel" style="padding: 1rem 1.25rem; display: flex; align-items: center; justify-content: space-between; gap: 1rem; flex-wrap: wrap;">
      <div>
        <strong style="display: block;">Manage All About Page Sections</strong>
        <span class="admin-hint">Edit company profile, vision/mission, milestones, promoter profile, Tete-a-Tete Q&amp;A, showcase, and accreditations.</span>
      </div>
      <div style="display: flex; gap: 0.6rem;">
        <a href="{{ route('about') }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline-dark btn-sm">Preview Page &nearr;</a>
        <button type="submit" class="btn btn-gold btn-sm">Save About Page</button>
      </div>
    </div>

    <!-- 1. COMPANY OVERVIEW -->
    <section class="admin-panel">
      <div class="admin-panel-head">
        <div>
          <h2>1. Company Overview &amp; Legacy</h2>
          <p class="admin-hint">Main introduction, quote, featured image, and key metrics.</p>
        </div>
        <button type="button" class="btn btn-gold btn-sm" data-about-add="metrics">+ Add Metric</button>
      </div>

      <div class="admin-form-grid">
        <div class="admin-field">
          <label>Section Tag</label>
          <input type="text" name="overview_tag" value="{{ $data['overview_tag'] ?? '' }}" placeholder="COMPANY PROFILE" />
        </div>
        <div class="admin-field">
          <label>Heading</label>
          <input type="text" name="overview_title" value="{{ $data['overview_title'] ?? '' }}" />
        </div>
        <div class="admin-field">
          <label>Badge Year</label>
          <input type="text" name="overview_badge_year" value="{{ $data['overview_badge_year'] ?? '' }}" placeholder="1987" />
        </div>
        <div class="admin-field">
          <label>Badge Caption</label>
          <input type="text" name="overview_badge_caption" value="{{ $data['overview_badge_caption'] ?? '' }}" placeholder="Year Founded · Nagpur, Maharashtra" />
        </div>

        <div class="admin-field admin-field-span-full">
          <label>Overview Image</label>
          @php
            $ovImg = $data['overview_image'] ?? '';
          @endphp
          <img id="aboutOverviewPreview" src="{{ $ovImg !== '' ? asset($ovImg) : '' }}" alt="Overview preview" class="admin-inline-thumb-preview" @if ($ovImg === '') hidden @endif />
          <input type="hidden" id="aboutOverviewInput" name="overview_image" value="{{ $ovImg }}" />
          <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
            <button type="button" class="btn btn-outline-dark btn-sm" data-fm-target="aboutOverviewInput" data-fm-preview="aboutOverviewPreview">Select / Upload Image</button>
            <button type="button" class="btn btn-outline-dark btn-sm" data-clear-img="aboutOverviewInput" data-clear-preview="aboutOverviewPreview">Remove</button>
          </div>
        </div>

        <div class="admin-field admin-field-span-full">
          <label>Company Description (Separate paragraphs with blank lines)</label>
          <textarea name="overview_body" rows="5">{{ $data['overview_body'] ?? '' }}</textarea>
        </div>

        <div class="admin-field admin-field-span-full">
          <label>Highlighted Quote</label>
          <input type="text" name="overview_quote" value="{{ $data['overview_quote'] ?? '' }}" />
        </div>
      </div>

      <div id="aboutMetricsList" style="display: grid; gap: 0.75rem; margin-top: 1rem;">
        @foreach ($data['overview_metrics'] ?? [] as $i => $m)
          <div class="admin-repeater-row" data-about-row>
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.55rem;">
              <strong>Metric #{{ $loop->iteration }}</strong>
              <button type="button" class="btn btn-outline-dark btn-sm" data-about-remove>Remove</button>
            </div>
            <div class="admin-form-grid">
              <div class="admin-field"><label>Value</label><input type="text" name="overview_metrics[{{ $i }}][value]" value="{{ $m['value'] ?? '' }}" placeholder="37+" /></div>
              <div class="admin-field"><label>Label</label><input type="text" name="overview_metrics[{{ $i }}][label]" value="{{ $m['label'] ?? '' }}" placeholder="Years of Experience" /></div>
            </div>
          </div>
        @endforeach
      </div>
    </section>

    <!-- 2. VISION, MISSION & CORE VALUES -->
    <section class="admin-panel">
      <div class="admin-panel-head">
        <div>
          <h2>2. Vision, Mission &amp; Core Values</h2>
          <p class="admin-hint">Dark showcase section with numbered pillars.</p>
        </div>
        <button type="button" class="btn btn-gold btn-sm" data-about-add="pillars">+ Add Pillar</button>
      </div>

      <div class="admin-form-grid" style="margin-bottom: 1rem;">
        <div class="admin-field"><label>Pill Label</label><input type="text" name="vision_pill" value="{{ $data['vision_pill'] ?? '' }}" placeholder="PURPOSE & VALUES" /></div>
        <div class="admin-field"><label>Heading</label><input type="text" name="vision_title" value="{{ $data['vision_title'] ?? '' }}" /></div>
        <div class="admin-field admin-field-span-full"><label>Lead Text</label><textarea name="vision_lead" rows="2">{{ $data['vision_lead'] ?? '' }}</textarea></div>
        <div class="admin-field admin-field-span-full">
          <label>Background Line-Art Image (Optional)</label>
          @php
            $vBg = $data['vision_bg_image'] ?? '';
          @endphp
          <img id="aboutVisionBgPreview" src="{{ $vBg !== '' ? asset($vBg) : '' }}" alt="Vision background preview" class="admin-inline-thumb-preview" @if ($vBg === '') hidden @endif />
          <input type="hidden" id="aboutVisionBgInput" name="vision_bg_image" value="{{ $vBg }}" />
          <div style="display: flex; gap: 0.5rem;">
            <button type="button" class="btn btn-outline-dark btn-sm" data-fm-target="aboutVisionBgInput" data-fm-preview="aboutVisionBgPreview">Select Image</button>
            <button type="button" class="btn btn-outline-dark btn-sm" data-clear-img="aboutVisionBgInput" data-clear-preview="aboutVisionBgPreview">Remove</button>
          </div>
        </div>
      </div>

      <div id="aboutPillarsList" style="display: grid; gap: 0.85rem;">
        @foreach ($data['vision_pillars'] ?? [] as $i => $p)
          <div class="admin-repeater-row" data-about-row>
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.55rem;">
              <strong>Pillar #{{ $loop->iteration }}</strong>
              <button type="button" class="btn btn-outline-dark btn-sm" data-about-remove>Remove</button>
            </div>
            <div class="admin-form-grid">
              <div class="admin-field"><label>Number</label><input type="text" name="vision_pillars[{{ $i }}][number]" value="{{ $p['number'] ?? '' }}" placeholder="01" /></div>
              <div class="admin-field"><label>Title</label><input type="text" name="vision_pillars[{{ $i }}][title]" value="{{ $p['title'] ?? '' }}" required /></div>
              <div class="admin-field admin-field-span-full"><label>Description</label><textarea name="vision_pillars[{{ $i }}][description]" rows="2">{{ $p['description'] ?? '' }}</textarea></div>
            </div>
          </div>
        @endforeach
      </div>
    </section>

    <!-- 3. MILESTONES BY DECADE -->
    <section class="admin-panel">
      <div class="admin-panel-head">
        <div>
          <h2>3. Milestones Timeline</h2>
          <p class="admin-hint">Entries are grouped automatically by decade (1980s, 1990s, 2000s, 2010s, 2020s).</p>
        </div>
        <button type="button" class="btn btn-gold btn-sm" data-about-add="milestones">+ Add Milestone</button>
      </div>

      <div class="admin-form-grid" style="margin-bottom: 1rem;">
        <div class="admin-field"><label>Section Tag</label><input type="text" name="milestones_tag" value="{{ $data['milestones_tag'] ?? '' }}" placeholder="JOURNEY OF EXCELLENCE" /></div>
        <div class="admin-field"><label>Section Heading</label><input type="text" name="milestones_title" value="{{ $data['milestones_title'] ?? '' }}" placeholder="Milestones by Decade" /></div>
      </div>

      <div id="aboutMilestonesList" style="display: grid; gap: 0.85rem;">
        @foreach ($data['milestones'] ?? [] as $i => $ms)
          <div class="admin-repeater-row" data-about-row>
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.55rem;">
              <strong>Milestone #{{ $loop->iteration }}</strong>
              <button type="button" class="btn btn-outline-dark btn-sm" data-about-remove>Remove</button>
            </div>
            <div class="admin-form-grid">
              <div class="admin-field"><label>Decade</label><input type="text" name="milestones[{{ $i }}][decade]" value="{{ $ms['decade'] ?? '2020s' }}" placeholder="1980s" /></div>
              <div class="admin-field"><label>Decade Label</label><input type="text" name="milestones[{{ $i }}][decade_title]" value="{{ $ms['decade_title'] ?? '' }}" placeholder="The Foundation" /></div>
              <div class="admin-field"><label>Year</label><input type="text" name="milestones[{{ $i }}][year]" value="{{ $ms['year'] ?? '' }}" placeholder="1987" /></div>
              <div class="admin-field"><label>Milestone Title</label><input type="text" name="milestones[{{ $i }}][title]" value="{{ $ms['title'] ?? '' }}" required /></div>
              <div class="admin-field admin-field-span-full"><label>Description</label><textarea name="milestones[{{ $i }}][description]" rows="2">{{ $ms['description'] ?? '' }}</textarea></div>
            </div>
          </div>
        @endforeach
      </div>
    </section>

    <!-- 4. DIRECTORS SECTION HEADER & PROMOTER'S PROFILE -->
    <section class="admin-panel">
      <div class="admin-panel-head">
        <div>
          <h2>4. Leadership &amp; Promoter's Profile</h2>
          <p class="admin-hint">Directors cards are managed in the Directors module; edit the section heading &amp; promoter bio here.</p>
        </div>
        <button type="button" class="btn btn-gold btn-sm" data-about-add="credentials">+ Add Credential</button>
      </div>

      <div class="admin-form-grid" style="margin-bottom: 1rem;">
        <div class="admin-field"><label>Directors Tag</label><input type="text" name="directors_tag" value="{{ $data['directors_tag'] ?? '' }}" placeholder="BOARD OF DIRECTORS" /></div>
        <div class="admin-field"><label>Directors Heading</label><input type="text" name="directors_title" value="{{ $data['directors_title'] ?? '' }}" placeholder="Leadership & Stewardship" /></div>
        <div class="admin-field admin-field-span-full"><label>Directors Lead</label><input type="text" name="directors_lead" value="{{ $data['directors_lead'] ?? '' }}" /></div>

        <div class="admin-field"><label>Promoter Tag</label><input type="text" name="promoter_tag" value="{{ $data['promoter_tag'] ?? '' }}" placeholder="PROMOTER'S PROFILE" /></div>
        <div class="admin-field"><label>Promoter Heading</label><input type="text" name="promoter_title" value="{{ $data['promoter_title'] ?? '' }}" /></div>
        <div class="admin-field admin-field-span-full"><label>Promoter Lead</label><input type="text" name="promoter_lead" value="{{ $data['promoter_lead'] ?? '' }}" /></div>
        <div class="admin-field admin-field-span-full"><label>Promoter Bio (Separate paragraphs with blank lines)</label><textarea name="promoter_body" rows="6">{{ $data['promoter_body'] ?? '' }}</textarea></div>
        <div class="admin-field admin-field-span-full"><label>Credentials Box Label</label><input type="text" name="promoter_credentials_label" value="{{ $data['promoter_credentials_label'] ?? '' }}" placeholder="KEY CREDENTIALS" /></div>
      </div>

      <div id="aboutCredentialsList" style="display: grid; gap: 0.75rem;">
        @foreach ($data['promoter_credentials'] ?? [] as $i => $cred)
          <div class="admin-repeater-row" data-about-row>
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.55rem;">
              <strong>Credential #{{ $loop->iteration }}</strong>
              <button type="button" class="btn btn-outline-dark btn-sm" data-about-remove>Remove</button>
            </div>
            <div class="admin-form-grid">
              <div class="admin-field"><label>Badge</label><input type="text" name="promoter_credentials[{{ $i }}][badge]" value="{{ $cred['badge'] ?? '' }}" placeholder="1986" /></div>
              <div class="admin-field"><label>Credential Text</label><input type="text" name="promoter_credentials[{{ $i }}][text]" value="{{ $cred['text'] ?? '' }}" required /></div>
            </div>
          </div>
        @endforeach
      </div>
    </section>

    <!-- 5. TETE-A-TETE (FOUNDER INTERVIEW) -->
    <section class="admin-panel">
      <div class="admin-panel-head">
        <div>
          <h2>5. Tete-a-Tete (Founder Interview)</h2>
          <p class="admin-hint">Portrait card, mantra quote, and Q&amp;A accordion.</p>
        </div>
        <button type="button" class="btn btn-gold btn-sm" data-about-add="qa">+ Add Q&amp;A</button>
      </div>

      <div class="admin-form-grid" style="margin-bottom: 1rem;">
        <div class="admin-field"><label>Pill Label</label><input type="text" name="tete_pill" value="{{ $data['tete_pill'] ?? '' }}" placeholder="TETE-A-TETE" /></div>
        <div class="admin-field"><label>Heading</label><input type="text" name="tete_title" value="{{ $data['tete_title'] ?? '' }}" /></div>
        <div class="admin-field admin-field-span-full"><label>Lead Description</label><input type="text" name="tete_lead" value="{{ $data['tete_lead'] ?? '' }}" /></div>
        <div class="admin-field admin-field-span-full">
          <label>Portrait / Feature Image</label>
          @php
            $tImg = $data['tete_image'] ?? '';
          @endphp
          <img id="aboutTetePreview" src="{{ $tImg !== '' ? asset($tImg) : '' }}" alt="Tete-a-Tete preview" class="admin-inline-thumb-preview" @if ($tImg === '') hidden @endif />
          <input type="hidden" id="aboutTeteInput" name="tete_image" value="{{ $tImg }}" />
          <div style="display: flex; gap: 0.5rem;">
            <button type="button" class="btn btn-outline-dark btn-sm" data-fm-target="aboutTeteInput" data-fm-preview="aboutTetePreview">Select / Upload Image</button>
            <button type="button" class="btn btn-outline-dark btn-sm" data-clear-img="aboutTeteInput" data-clear-preview="aboutTetePreview">Remove</button>
          </div>
        </div>
        <div class="admin-field"><label>Quote Tag</label><input type="text" name="tete_quote_tag" value="{{ $data['tete_quote_tag'] ?? '' }}" placeholder="SUCCESS MANTRA" /></div>
        <div class="admin-field"><label>Quote Author</label><input type="text" name="tete_quote_author" value="{{ $data['tete_quote_author'] ?? '' }}" /></div>
        <div class="admin-field admin-field-span-full"><label>Quote Text</label><input type="text" name="tete_quote" value="{{ $data['tete_quote'] ?? '' }}" /></div>
      </div>

      <div id="aboutQaList" style="display: grid; gap: 0.85rem;">
        @foreach ($data['tete_qa'] ?? [] as $i => $qa)
          <div class="admin-repeater-row" data-about-row>
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.55rem;">
              <strong>Q&amp;A #{{ $loop->iteration }}</strong>
              <button type="button" class="btn btn-outline-dark btn-sm" data-about-remove>Remove</button>
            </div>
            <div class="admin-form-grid">
              <div class="admin-field"><label>Number</label><input type="text" name="tete_qa[{{ $i }}][number]" value="{{ $qa['number'] ?? '' }}" placeholder="01" /></div>
              <div class="admin-field"><label>Question</label><input type="text" name="tete_qa[{{ $i }}][question]" value="{{ $qa['question'] ?? '' }}" required /></div>
              <div class="admin-field admin-field-span-full"><label>Answer</label><textarea name="tete_qa[{{ $i }}][answer]" rows="3" required>{{ $qa['answer'] ?? '' }}</textarea></div>
            </div>
          </div>
        @endforeach
      </div>
    </section>

    <!-- 6. SHOWCASE & ACCREDITATIONS -->
    <section class="admin-panel">
      <div class="admin-panel-head">
        <div>
          <h2>6. Showcase Banner &amp; Accreditations</h2>
          <p class="admin-hint">Bottom showcase callout and 4-column accreditation strip.</p>
        </div>
        <button type="button" class="btn btn-gold btn-sm" data-about-add="accreditations">+ Add Accreditation</button>
      </div>

      <div class="admin-form-grid" style="margin-bottom: 1rem;">
        <div class="admin-field"><label>Showcase Tag</label><input type="text" name="showcase_tag" value="{{ $data['showcase_tag'] ?? '' }}" placeholder="SHOWCASE PROJECTS" /></div>
        <div class="admin-field"><label>Showcase Heading</label><input type="text" name="showcase_title" value="{{ $data['showcase_title'] ?? '' }}" /></div>
        <div class="admin-field"><label>Showcase Subtitle</label><input type="text" name="showcase_subtitle" value="{{ $data['showcase_subtitle'] ?? '' }}" /></div>
        <div class="admin-field"><label>CTA Button Text</label><input type="text" name="showcase_cta_text" value="{{ $data['showcase_cta_text'] ?? '' }}" placeholder="Explore Our Projects" /></div>
        <div class="admin-field admin-field-span-full"><label>Showcase Description</label><textarea name="showcase_description" rows="3">{{ $data['showcase_description'] ?? '' }}</textarea></div>
        <div class="admin-field admin-field-span-full">
          <label>Showcase Image</label>
          @php
            $sImg = $data['showcase_image'] ?? '';
          @endphp
          <img id="aboutShowcasePreview" src="{{ $sImg !== '' ? asset($sImg) : '' }}" alt="Showcase preview" class="admin-inline-thumb-preview" @if ($sImg === '') hidden @endif />
          <input type="hidden" id="aboutShowcaseInput" name="showcase_image" value="{{ $sImg }}" />
          <div style="display: flex; gap: 0.5rem;">
            <button type="button" class="btn btn-outline-dark btn-sm" data-fm-target="aboutShowcaseInput" data-fm-preview="aboutShowcasePreview">Select / Upload Image</button>
            <button type="button" class="btn btn-outline-dark btn-sm" data-clear-img="aboutShowcaseInput" data-clear-preview="aboutShowcasePreview">Remove</button>
          </div>
        </div>
      </div>

      <div id="aboutAccredList" style="display: grid; gap: 0.85rem;">
        @foreach ($data['accreditations'] ?? [] as $i => $acc)
          <div class="admin-repeater-row" data-about-row>
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.55rem;">
              <strong>Accreditation #{{ $loop->iteration }}</strong>
              <button type="button" class="btn btn-outline-dark btn-sm" data-about-remove>Remove</button>
            </div>
            <div class="admin-form-grid">
              <div class="admin-field"><label>Tag</label><input type="text" name="accreditations[{{ $i }}][tag]" value="{{ $acc['tag'] ?? '' }}" placeholder="INDUSTRY BODY" /></div>
              <div class="admin-field"><label>Title</label><input type="text" name="accreditations[{{ $i }}][title]" value="{{ $acc['title'] ?? '' }}" required /></div>
              <div class="admin-field admin-field-span-full"><label>Description</label><textarea name="accreditations[{{ $i }}][description]" rows="2">{{ $acc['description'] ?? '' }}</textarea></div>
            </div>
          </div>
        @endforeach
      </div>
    </section>

    <div style="display: flex; justify-content: flex-end;">
      <button type="submit" class="btn btn-gold">Save About Page</button>
    </div>
  </form>

  <script>
    document.addEventListener('DOMContentLoaded', function () {
      let uid = 2000;

      document.addEventListener('click', function (e) {
        const clearBtn = e.target.closest('[data-clear-img]');
        if (clearBtn) {
          const inp = document.getElementById(clearBtn.dataset.clearImg);
          const prev = document.getElementById(clearBtn.dataset.clearPreview);
          if (inp) inp.value = '';
          if (prev) { prev.src = ''; prev.hidden = true; }
          return;
        }

        const rm = e.target.closest('[data-about-remove]');
        if (rm) {
          const row = rm.closest('[data-about-row]');
          if (row) row.remove();
          return;
        }

        const addBtn = e.target.closest('[data-about-add]');
        if (!addBtn) return;
        const type = addBtn.dataset.aboutAdd;
        const idx = ++uid;

        const templates = {
          metrics: {
            list: 'aboutMetricsList',
            html: '<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:0.55rem;"><strong>New Metric</strong><button type="button" class="btn btn-outline-dark btn-sm" data-about-remove>Remove</button></div><div class="admin-form-grid"><div class="admin-field"><label>Value</label><input type="text" name="overview_metrics[' + idx + '][value]" placeholder="37+" /></div><div class="admin-field"><label>Label</label><input type="text" name="overview_metrics[' + idx + '][label]" placeholder="Years of Experience" /></div></div>'
          },
          pillars: {
            list: 'aboutPillarsList',
            html: '<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:0.55rem;"><strong>New Pillar</strong><button type="button" class="btn btn-outline-dark btn-sm" data-about-remove>Remove</button></div><div class="admin-form-grid"><div class="admin-field"><label>Number</label><input type="text" name="vision_pillars[' + idx + '][number]" placeholder="04" /></div><div class="admin-field"><label>Title</label><input type="text" name="vision_pillars[' + idx + '][title]" required /></div><div class="admin-field admin-field-span-full"><label>Description</label><textarea name="vision_pillars[' + idx + '][description]" rows="2"></textarea></div></div>'
          },
          milestones: {
            list: 'aboutMilestonesList',
            html: '<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:0.55rem;"><strong>New Milestone</strong><button type="button" class="btn btn-outline-dark btn-sm" data-about-remove>Remove</button></div><div class="admin-form-grid"><div class="admin-field"><label>Decade</label><input type="text" name="milestones[' + idx + '][decade]" value="2020s" /></div><div class="admin-field"><label>Decade Label</label><input type="text" name="milestones[' + idx + '][decade_title]" placeholder="Flagship Era" /></div><div class="admin-field"><label>Year</label><input type="text" name="milestones[' + idx + '][year]" placeholder="2026" /></div><div class="admin-field"><label>Milestone Title</label><input type="text" name="milestones[' + idx + '][title]" required /></div><div class="admin-field admin-field-span-full"><label>Description</label><textarea name="milestones[' + idx + '][description]" rows="2"></textarea></div></div>'
          },
          credentials: {
            list: 'aboutCredentialsList',
            html: '<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:0.55rem;"><strong>New Credential</strong><button type="button" class="btn btn-outline-dark btn-sm" data-about-remove>Remove</button></div><div class="admin-form-grid"><div class="admin-field"><label>Badge</label><input type="text" name="promoter_credentials[' + idx + '][badge]" placeholder="Award" /></div><div class="admin-field"><label>Credential Text</label><input type="text" name="promoter_credentials[' + idx + '][text]" required /></div></div>'
          },
          qa: {
            list: 'aboutQaList',
            html: '<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:0.55rem;"><strong>New Q&amp;A</strong><button type="button" class="btn btn-outline-dark btn-sm" data-about-remove>Remove</button></div><div class="admin-form-grid"><div class="admin-field"><label>Number</label><input type="text" name="tete_qa[' + idx + '][number]" placeholder="07" /></div><div class="admin-field"><label>Question</label><input type="text" name="tete_qa[' + idx + '][question]" required /></div><div class="admin-field admin-field-span-full"><label>Answer</label><textarea name="tete_qa[' + idx + '][answer]" rows="3" required></textarea></div></div>'
          },
          accreditations: {
            list: 'aboutAccredList',
            html: '<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:0.55rem;"><strong>New Accreditation</strong><button type="button" class="btn btn-outline-dark btn-sm" data-about-remove>Remove</button></div><div class="admin-form-grid"><div class="admin-field"><label>Tag</label><input type="text" name="accreditations[' + idx + '][tag]" placeholder="QUALITY" /></div><div class="admin-field"><label>Title</label><input type="text" name="accreditations[' + idx + '][title]" required /></div><div class="admin-field admin-field-span-full"><label>Description</label><textarea name="accreditations[' + idx + '][description]" rows="2"></textarea></div></div>'
          }
        };

        const tpl = templates[type];
        if (!tpl) return;
        const wrap = document.getElementById(tpl.list);
        if (!wrap) return;
        const el = document.createElement('div');
        el.className = 'admin-repeater-row';
        el.setAttribute('data-about-row', '');
        el.innerHTML = tpl.html;
        wrap.appendChild(el);
      });
    });
  </script>
@endsection
