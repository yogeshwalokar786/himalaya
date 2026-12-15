@extends('admin.layout')

@section('title', 'NRI Corner — Himalaya Infra Admin')
@section('kicker', 'PAGE CONTENT')
@section('heading', 'NRI Corner Manager')

@section('content')
  <form method="POST" action="{{ route('admin.nri-corner.update') }}" style="display: grid; gap: 1.25rem;">
    @csrf
    @method('PUT')

    <div class="admin-panel" style="padding: 1rem 1.25rem; display: flex; align-items: center; justify-content: space-between; gap: 1rem; flex-wrap: wrap;">
      <div>
        <strong style="display: block;">Manage All NRI Corner Sections</strong>
        <span class="admin-hint">Edit pillars, FEMA/PoA/Loan guide tabs, booking steps, FAQs, CTA, and NRI desk contacts.</span>
      </div>
      <div style="display: flex; gap: 0.6rem;">
        <a href="{{ route('nri-corner') }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline-dark btn-sm">Preview Page &nearr;</a>
        <button type="submit" class="btn btn-gold btn-sm">Save NRI Corner</button>
      </div>
    </div>

    <!-- 1. 4-PILLAR STRIP -->
    <section class="admin-panel">
      <div class="admin-panel-head">
        <div>
          <h2>1. Highlight Pillars</h2>
          <p class="admin-hint">Top feature strip on the NRI Corner page.</p>
        </div>
        <button type="button" class="btn btn-gold btn-sm" data-nri-add="pillars">+ Add Pillar</button>
      </div>
      <div id="nriPillarsList" style="display: grid; gap: 0.85rem;">
        @foreach ($data['pillars'] as $i => $pillar)
          <div class="admin-repeater-row" data-nri-row>
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.65rem;">
              <strong>Pillar #{{ $loop->iteration }}</strong>
              <button type="button" class="btn btn-outline-dark btn-sm" data-nri-remove>Remove</button>
            </div>
            <div class="admin-form-grid">
              <div class="admin-field">
                <label>Number</label>
                <input type="text" name="pillars[{{ $i }}][number]" value="{{ $pillar['number'] ?? '' }}" placeholder="01" />
              </div>
              <div class="admin-field">
                <label>Title</label>
                <input type="text" name="pillars[{{ $i }}][title]" value="{{ $pillar['title'] ?? '' }}" required />
              </div>
              <div class="admin-field admin-field-span-full">
                <label>Short Description</label>
                <input type="text" name="pillars[{{ $i }}][description]" value="{{ $pillar['description'] ?? '' }}" />
              </div>
            </div>
          </div>
        @endforeach
      </div>
    </section>

    <!-- 2. NRI INVESTMENT GUIDE TABS -->
    <section class="admin-panel">
      <div class="admin-panel-head">
        <div>
          <h2>2. NRI Investment Guide (Tabs)</h2>
          <p class="admin-hint">Configure the section heading and each guide tab's rows.</p>
        </div>
        <button type="button" class="btn btn-gold btn-sm" data-nri-add="guide_tab">+ Add Guide Tab</button>
      </div>

      <div class="admin-form-grid" style="margin-bottom: 1.25rem;">
        <div class="admin-field">
          <label>Section Tag</label>
          <input type="text" name="guide_tag" value="{{ $data['guide_tag'] ?? 'NRI INVESTMENT GUIDE' }}" />
        </div>
        <div class="admin-field">
          <label>Section Heading</label>
          <input type="text" name="guide_title" value="{{ $data['guide_title'] ?? 'Everything You Need to Know' }}" />
        </div>
      </div>

      <div id="nriGuideTabsList" style="display: grid; gap: 1.15rem;">
        @foreach ($data['guide_tabs'] as $tIdx => $tab)
          <div class="admin-repeater-row" style="padding: 1rem 1.15rem;" data-nri-row>
            <div style="display: flex; justify-content: space-between; align-items: flex-end; gap: 1rem; margin-bottom: 0.85rem; flex-wrap: wrap;">
              <div class="admin-field" style="flex: 1; min-width: 220px; max-width: 340px;">
                <label>Tab Label</label>
                <input type="hidden" name="guide_tabs[{{ $tIdx }}][key]" value="{{ $tab['key'] ?? 'tab-' . $tIdx }}" />
                <input type="text" name="guide_tabs[{{ $tIdx }}][label]" value="{{ $tab['label'] ?? '' }}" placeholder="Tab Label" style="font-weight: 700;" />
              </div>
              <div style="display: flex; gap: 0.5rem;">
                <button type="button" class="btn btn-outline-dark btn-sm" data-nri-add-tab-row="{{ $tIdx }}">+ Add Row</button>
                <button type="button" class="btn btn-outline-dark btn-sm" data-nri-remove>Remove Tab</button>
              </div>
            </div>
            <div id="nriTabRows{{ $tIdx }}" style="display: grid; gap: 0.75rem;">
              @foreach ($tab['rows'] ?? [] as $rIdx => $row)
                <div class="admin-form-grid" style="grid-template-columns: minmax(180px, 240px) 1fr auto; align-items: start; gap: 0.65rem;" data-nri-row>
                  <div class="admin-field">
                    <input type="text" name="guide_tabs[{{ $tIdx }}][rows][{{ $rIdx }}][key]" value="{{ $row['key'] ?? '' }}" placeholder="Topic Key" />
                  </div>
                  <div class="admin-field">
                    <textarea name="guide_tabs[{{ $tIdx }}][rows][{{ $rIdx }}][text]" rows="2" placeholder="Explanation text">{{ $row['text'] ?? '' }}</textarea>
                  </div>
                  <button type="button" class="btn btn-outline-dark btn-sm" data-nri-remove style="margin-top: 0.15rem;">&times;</button>
                </div>
              @endforeach
            </div>
          </div>
        @endforeach
      </div>
    </section>

    <!-- 3. REMOTE BOOKING STEPS -->
    <section class="admin-panel">
      <div class="admin-panel-head">
        <div>
          <h2>3. Remote Booking Process (Steps)</h2>
          <p class="admin-hint">Step-by-step guide on how NRIs book with Himalaya Infra.</p>
        </div>
        <button type="button" class="btn btn-gold btn-sm" data-nri-add="steps">+ Add Step</button>
      </div>

      <div class="admin-form-grid" style="margin-bottom: 1.15rem;">
        <div class="admin-field">
          <label>Section Tag</label>
          <input type="text" name="steps_tag" value="{{ $data['steps_tag'] ?? 'REMOTE PROCESS' }}" />
        </div>
        <div class="admin-field">
          <label>Section Heading</label>
          <input type="text" name="steps_title" value="{{ $data['steps_title'] ?? 'How NRIs Book With Us' }}" />
        </div>
        <div class="admin-field admin-field-span-full">
          <label>Lead Description</label>
          <textarea name="steps_lead" rows="2">{{ $data['steps_lead'] ?? '' }}</textarea>
        </div>
      </div>

      <div id="nriStepsList" style="display: grid; gap: 0.85rem;">
        @foreach ($data['steps'] as $i => $step)
          <div class="admin-repeater-row" data-nri-row>
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.65rem;">
              <strong>Step #{{ $loop->iteration }}</strong>
              <button type="button" class="btn btn-outline-dark btn-sm" data-nri-remove>Remove</button>
            </div>
            <div class="admin-form-grid">
              <div class="admin-field">
                <label>Badge</label>
                <input type="text" name="steps[{{ $i }}][badge]" value="{{ $step['badge'] ?? '' }}" placeholder="STEP 01" />
              </div>
              <div class="admin-field">
                <label>Title</label>
                <input type="text" name="steps[{{ $i }}][title]" value="{{ $step['title'] ?? '' }}" required />
              </div>
              <div class="admin-field admin-field-span-full">
                <label>Description</label>
                <textarea name="steps[{{ $i }}][description]" rows="2">{{ $step['description'] ?? '' }}</textarea>
              </div>
            </div>
          </div>
        @endforeach
      </div>
    </section>

    <!-- 4. NRI FAQS -->
    <section class="admin-panel">
      <div class="admin-panel-head">
        <div>
          <h2>4. NRI Frequently Asked Questions</h2>
          <p class="admin-hint">Accordion Q&amp;A shown on the NRI Corner page.</p>
        </div>
        <button type="button" class="btn btn-gold btn-sm" data-nri-add="faqs">+ Add FAQ</button>
      </div>

      <div class="admin-form-grid" style="margin-bottom: 1.15rem;">
        <div class="admin-field">
          <label>Section Tag</label>
          <input type="text" name="faqs_tag" value="{{ $data['faqs_tag'] ?? 'NRI FAQS' }}" />
        </div>
        <div class="admin-field">
          <label>Section Heading</label>
          <input type="text" name="faqs_title" value="{{ $data['faqs_title'] ?? 'Frequently Asked Questions' }}" />
        </div>
        <div class="admin-field admin-field-span-full">
          <label>Lead Description</label>
          <textarea name="faqs_lead" rows="2">{{ $data['faqs_lead'] ?? '' }}</textarea>
        </div>
      </div>

      <div id="nriFaqsList" style="display: grid; gap: 0.85rem;">
        @foreach ($data['faqs'] as $i => $faq)
          <div class="admin-repeater-row" data-nri-row>
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.65rem;">
              <strong>FAQ #{{ $loop->iteration }}</strong>
              <button type="button" class="btn btn-outline-dark btn-sm" data-nri-remove>Remove</button>
            </div>
            <div class="admin-form-grid">
              <div class="admin-field admin-field-span-full">
                <label>Question</label>
                <input type="text" name="faqs[{{ $i }}][question]" value="{{ $faq['question'] ?? '' }}" required />
              </div>
              <div class="admin-field admin-field-span-full">
                <label>Answer</label>
                <textarea name="faqs[{{ $i }}][answer]" rows="3" required>{{ $faq['answer'] ?? '' }}</textarea>
              </div>
            </div>
          </div>
        @endforeach
      </div>
    </section>

    <!-- 5. NRI ADVISORY DESK CTA & CONTACTS -->
    <section class="admin-panel">
      <div class="admin-panel-head">
        <div>
          <h2>5. NRI Advisory Desk CTA &amp; Contacts</h2>
          <p class="admin-hint">Call-to-action banner and dedicated NRI advisor contact cards.</p>
        </div>
        <button type="button" class="btn btn-gold btn-sm" data-nri-add="contacts">+ Add Contact</button>
      </div>

      <div class="admin-form-grid" style="margin-bottom: 1.15rem;">
        <div class="admin-field">
          <label>CTA Tag</label>
          <input type="text" name="cta_tag" value="{{ $data['cta_tag'] ?? 'NRI ADVISORY DESK' }}" />
        </div>
        <div class="admin-field">
          <label>CTA Heading</label>
          <input type="text" name="cta_title" value="{{ $data['cta_title'] ?? 'Ready for a Live Virtual Walkthrough?' }}" />
        </div>
        <div class="admin-field">
          <label>WhatsApp Button Text</label>
          <input type="text" name="cta_wa_text" value="{{ $data['cta_wa_text'] ?? 'WhatsApp NRI Desk' }}" />
        </div>
        <div class="admin-field">
          <label>Secondary Button Text</label>
          <input type="text" name="cta_secondary_text" value="{{ $data['cta_secondary_text'] ?? 'Explore Projects' }}" />
        </div>
        <div class="admin-field admin-field-span-full">
          <label>Pre-filled WhatsApp Message</label>
          <input type="text" name="cta_wa_message" value="{{ $data['cta_wa_message'] ?? '' }}" />
        </div>
      </div>

      <div id="nriContactsList" style="display: grid; gap: 0.85rem;">
        @foreach ($data['contacts'] as $i => $contact)
          <div class="admin-repeater-row" data-nri-row>
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.65rem;">
              <strong>Advisor #{{ $loop->iteration }}</strong>
              <button type="button" class="btn btn-outline-dark btn-sm" data-nri-remove>Remove</button>
            </div>
            <div class="admin-form-grid">
              <div class="admin-field">
                <label>Role / Designation</label>
                <input type="text" name="contacts[{{ $i }}][role]" value="{{ $contact['role'] ?? '' }}" placeholder="NRI Advisory Lead" />
              </div>
              <div class="admin-field">
                <label>Advisor Name</label>
                <input type="text" name="contacts[{{ $i }}][name]" value="{{ $contact['name'] ?? '' }}" required />
              </div>
              <div class="admin-field">
                <label>Phone Number</label>
                <input type="text" name="contacts[{{ $i }}][phone]" value="{{ $contact['phone'] ?? '' }}" placeholder="+91 98230 00001" />
              </div>
            </div>
          </div>
        @endforeach
      </div>
    </section>

    <div style="display: flex; justify-content: flex-end;">
      <button type="submit" class="btn btn-gold">Save NRI Corner</button>
    </div>
  </form>

  <script>
    document.addEventListener('DOMContentLoaded', function () {
      let uid = 1000;

      document.addEventListener('click', function (e) {
        const rm = e.target.closest('[data-nri-remove]');
        if (rm) {
          const row = rm.closest('[data-nri-row]');
          if (row) row.remove();
          return;
        }

        const addTabRow = e.target.closest('[data-nri-add-tab-row]');
        if (addTabRow) {
          const tIdx = addTabRow.dataset.nriAddTabRow;
          const wrap = document.getElementById('nriTabRows' + tIdx);
          if (!wrap) return;
          const rIdx = ++uid;
          const div = document.createElement('div');
          div.className = 'admin-form-grid';
          div.style.cssText = 'grid-template-columns: minmax(180px, 240px) 1fr auto; gap: 0.65rem; align-items: start;';
          div.setAttribute('data-nri-row', '');
          div.innerHTML =
            '<div class="admin-field"><input type="text" name="guide_tabs[' + tIdx + '][rows][' + rIdx + '][key]" placeholder="Topic Key" /></div>' +
            '<div class="admin-field"><textarea name="guide_tabs[' + tIdx + '][rows][' + rIdx + '][text]" rows="2" placeholder="Explanation text"></textarea></div>' +
            '<button type="button" class="btn btn-outline-dark btn-sm" data-nri-remove style="margin-top: 0.15rem;">&times;</button>';
          wrap.appendChild(div);
          return;
        }

        const addBtn = e.target.closest('[data-nri-add]');
        if (!addBtn) return;
        const type = addBtn.dataset.nriAdd;
        const idx = ++uid;

        if (type === 'guide_tab') {
          const wrap = document.getElementById('nriGuideTabsList');
          const el = document.createElement('div');
          el.className = 'admin-repeater-row';
          el.style.padding = '1rem 1.15rem';
          el.setAttribute('data-nri-row', '');
          el.innerHTML =
            '<div style="display:flex;justify-content:space-between;align-items:flex-end;gap:1rem;margin-bottom:0.85rem;flex-wrap:wrap;">' +
            '<div class="admin-field" style="flex:1;min-width:220px;max-width:340px;">' +
            '<label>Tab Label</label>' +
            '<input type="hidden" name="guide_tabs[' + idx + '][key]" value="tab-' + idx + '" />' +
            '<input type="text" name="guide_tabs[' + idx + '][label]" placeholder="Tab Label (e.g. Eligibility & FEMA)" style="font-weight:700;" required />' +
            '</div>' +
            '<div style="display:flex;gap:0.5rem;">' +
            '<button type="button" class="btn btn-outline-dark btn-sm" data-nri-add-tab-row="' + idx + '">+ Add Row</button>' +
            '<button type="button" class="btn btn-outline-dark btn-sm" data-nri-remove>Remove Tab</button>' +
            '</div>' +
            '</div>' +
            '<div id="nriTabRows' + idx + '" style="display:grid;gap:0.75rem;"></div>';
          wrap.appendChild(el);
        } else if (type === 'pillars') {
          const wrap = document.getElementById('nriPillarsList');
          const el = document.createElement('div');
          el.className = 'admin-repeater-row';
          el.setAttribute('data-nri-row', '');
          el.innerHTML =
            '<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:0.65rem;"><strong>New Pillar</strong><button type="button" class="btn btn-outline-dark btn-sm" data-nri-remove>Remove</button></div>' +
            '<div class="admin-form-grid">' +
            '<div class="admin-field"><label>Number</label><input type="text" name="pillars[' + idx + '][number]" placeholder="05" /></div>' +
            '<div class="admin-field"><label>Title</label><input type="text" name="pillars[' + idx + '][title]" required /></div>' +
            '<div class="admin-field admin-field-span-full"><label>Short Description</label><input type="text" name="pillars[' + idx + '][description]" /></div>' +
            '</div>';
          wrap.appendChild(el);
        } else if (type === 'steps') {
          const wrap = document.getElementById('nriStepsList');
          const el = document.createElement('div');
          el.className = 'admin-repeater-row';
          el.setAttribute('data-nri-row', '');
          el.innerHTML =
            '<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:0.65rem;"><strong>New Step</strong><button type="button" class="btn btn-outline-dark btn-sm" data-nri-remove>Remove</button></div>' +
            '<div class="admin-form-grid">' +
            '<div class="admin-field"><label>Badge</label><input type="text" name="steps[' + idx + '][badge]" placeholder="STEP 05" /></div>' +
            '<div class="admin-field"><label>Title</label><input type="text" name="steps[' + idx + '][title]" required /></div>' +
            '<div class="admin-field admin-field-span-full"><label>Description</label><textarea name="steps[' + idx + '][description]" rows="2"></textarea></div>' +
            '</div>';
          wrap.appendChild(el);
        } else if (type === 'faqs') {
          const wrap = document.getElementById('nriFaqsList');
          const el = document.createElement('div');
          el.className = 'admin-repeater-row';
          el.setAttribute('data-nri-row', '');
          el.innerHTML =
            '<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:0.65rem;"><strong>New FAQ</strong><button type="button" class="btn btn-outline-dark btn-sm" data-nri-remove>Remove</button></div>' +
            '<div class="admin-form-grid">' +
            '<div class="admin-field admin-field-span-full"><label>Question</label><input type="text" name="faqs[' + idx + '][question]" required /></div>' +
            '<div class="admin-field admin-field-span-full"><label>Answer</label><textarea name="faqs[' + idx + '][answer]" rows="3" required></textarea></div>' +
            '</div>';
          wrap.appendChild(el);
        } else if (type === 'contacts') {
          const wrap = document.getElementById('nriContactsList');
          const el = document.createElement('div');
          el.className = 'admin-repeater-row';
          el.setAttribute('data-nri-row', '');
          el.innerHTML =
            '<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:0.65rem;"><strong>New Advisor</strong><button type="button" class="btn btn-outline-dark btn-sm" data-nri-remove>Remove</button></div>' +
            '<div class="admin-form-grid">' +
            '<div class="admin-field"><label>Role / Designation</label><input type="text" name="contacts[' + idx + '][role]" placeholder="NRI Advisory Lead" /></div>' +
            '<div class="admin-field"><label>Advisor Name</label><input type="text" name="contacts[' + idx + '][name]" required /></div>' +
            '<div class="admin-field"><label>Phone Number</label><input type="text" name="contacts[' + idx + '][phone]" placeholder="+91 98230 00001" /></div>' +
            '</div>';
          wrap.appendChild(el);
        }
      });
    });
  </script>
@endsection
