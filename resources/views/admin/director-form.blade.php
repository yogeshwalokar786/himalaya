@extends('admin.layout')

@php
  $isEdit = $director->exists;
  $factsList = old('facts', $director->facts ?: []);
  $highlightsList = old('highlights', $director->highlights ?: []);
@endphp

@section('title', ($isEdit ? 'Edit Director' : 'Add Director') . ' — Himalaya Infra Admin')
@section('kicker', 'LEADERSHIP')
@section('heading', $isEdit ? 'Edit Director: ' . $director->name : 'Add New Director')

@section('content')
  <div class="admin-form-topbar">
    <a href="{{ route('admin.directors.index') }}" class="btn btn-outline-dark btn-sm">&larr; Back to Directors</a>
  </div>

  <form
    method="POST"
    action="{{ $isEdit ? route('admin.directors.update', $director) : route('admin.directors.store') }}"
    class="admin-editor-layout"
  >
    @csrf
    @if ($isEdit)
      @method('PUT')
    @endif

    <div class="admin-editor-main">
      <section class="admin-panel">
        <div class="admin-panel-head"><div><h2>Basic Profile</h2></div></div>

        <div class="admin-form-grid">
          <div class="admin-field">
            <label for="dirName">Director Name *</label>
            <input type="text" id="dirName" name="name" value="{{ old('name', $director->name) }}" required />
          </div>

          <div class="admin-field">
            <label for="dirSlug">URL Key (Slug)</label>
            <input type="text" id="dirSlug" name="slug" value="{{ old('slug', $director->slug) }}" placeholder="auto-generated" />
          </div>

          <div class="admin-field">
            <label for="dirRole">Role / Designation *</label>
            <input type="text" id="dirRole" name="role" value="{{ old('role', $director->role) }}" placeholder="e.g. Group Chairman & CEO" required />
          </div>

          <div class="admin-field">
            <label for="dirBadge">Card Badge</label>
            <input type="text" id="dirBadge" name="badge" value="{{ old('badge', $director->badge) }}" placeholder="e.g. Founder · Est. 1987" />
          </div>

          <div class="admin-field">
            <label for="dirKicker">Profile Tag (Kicker)</label>
            <input type="text" id="dirKicker" name="kicker" value="{{ old('kicker', $director->kicker) }}" placeholder="e.g. FOUNDER · EST. 1987" />
          </div>

          <div class="admin-field">
            <label for="dirCredentials">Short Credentials</label>
            <input type="text" id="dirCredentials" name="credentials" value="{{ old('credentials', $director->credentials) }}" placeholder="e.g. B.E. Civil (Mysore) • Former President, CREDAI Nagpur" />
          </div>

          <div class="admin-field admin-field-span-full">
            <label for="dirSubtitle">Full Title / Company Subtitle</label>
            <input type="text" id="dirSubtitle" name="subtitle" value="{{ old('subtitle', $director->subtitle) }}" placeholder="e.g. Group Chairman & Chief Executive Officer, Himalaya Infra Projects (India) Pvt. Ltd." />
          </div>

          <div class="admin-field admin-field-span-full">
            <label for="dirShortBio">Card Summary (shown on Home &amp; About pages)</label>
            <textarea id="dirShortBio" name="short_bio" rows="2">{{ old('short_bio', $director->short_bio) }}</textarea>
          </div>

          <div class="admin-field admin-field-span-full">
            <label for="dirFullBio">Full Biography (Directors Page — separate paragraphs with blank lines)</label>
            <textarea id="dirFullBio" name="full_bio" rows="6">{{ old('full_bio', $director->full_bio) }}</textarea>
          </div>

          <div class="admin-field admin-field-span-full">
            <label for="dirQuote">Leadership Quote</label>
            <textarea id="dirQuote" name="quote" rows="2">{{ old('quote', $director->quote) }}</textarea>
          </div>
        </div>
      </section>

      <section class="admin-panel">
        <div class="admin-panel-head">
          <div><h2>Profile Snapshot Facts</h2></div>
          <button type="button" class="btn btn-outline-dark btn-sm" id="addFactBtn">+ Add Fact</button>
        </div>

        <div id="factsContainer" style="display: grid; gap: 0.65rem;">
          @forelse ($factsList as $i => $fact)
            <div class="admin-repeater-row" style="display: grid; grid-template-columns: 1fr 1.6fr auto; gap: 0.6rem; align-items: center;">
              <input type="text" name="facts[{{ $i }}][label]" value="{{ $fact['label'] ?? '' }}" placeholder="Label (e.g. Education)" />
              <input type="text" name="facts[{{ $i }}][value]" value="{{ $fact['value'] ?? '' }}" placeholder="Value (e.g. B.E. Civil Engineering)" />
              <button type="button" class="btn btn-danger-outline btn-sm" data-remove-row>&minus;</button>
            </div>
          @empty
            <div class="admin-repeater-row" style="display: grid; grid-template-columns: 1fr 1.6fr auto; gap: 0.6rem; align-items: center;">
              <input type="text" name="facts[0][label]" placeholder="Label (e.g. Education)" />
              <input type="text" name="facts[0][value]" placeholder="Value" />
              <button type="button" class="btn btn-danger-outline btn-sm" data-remove-row>&minus;</button>
            </div>
          @endforelse
        </div>
      </section>

      <section class="admin-panel">
        <div class="admin-panel-head">
          <div><h2>Key Milestones &amp; Highlights</h2></div>
          <button type="button" class="btn btn-outline-dark btn-sm" id="addHighlightBtn">+ Add Point</button>
        </div>

        <div class="admin-field" style="margin-bottom: 0.75rem;">
          <label for="dirHighlightsTitle">Section Heading</label>
          <input type="text" id="dirHighlightsTitle" name="highlights_title" value="{{ old('highlights_title', $director->highlights_title ?: 'Key Milestones & Recognition') }}" />
        </div>

        <div id="highlightsContainer" style="display: grid; gap: 0.6rem;">
          @forelse ($highlightsList as $point)
            <div class="admin-repeater-row" style="display: grid; grid-template-columns: 1fr auto; gap: 0.6rem; align-items: center;">
              <input type="text" name="highlights[]" value="{{ $point }}" placeholder="Milestone or key achievement..." />
              <button type="button" class="btn btn-danger-outline btn-sm" data-remove-row>&minus;</button>
            </div>
          @empty
            <div class="admin-repeater-row" style="display: grid; grid-template-columns: 1fr auto; gap: 0.6rem; align-items: center;">
              <input type="text" name="highlights[]" placeholder="Milestone or key achievement..." />
              <button type="button" class="btn btn-danger-outline btn-sm" data-remove-row>&minus;</button>
            </div>
          @endforelse
        </div>
      </section>
    </div>

    <aside class="admin-editor-aside">
      <section class="admin-panel">
        <div class="admin-panel-head"><div><h2>Publish</h2></div></div>
        <div class="admin-aside-stack">
          <div class="admin-field">
            <label for="dirOrder">Sort Order</label>
            <input type="number" id="dirOrder" name="sort_order" value="{{ old('sort_order', $director->sort_order ?? 0) }}" min="0" />
          </div>
          <label class="admin-switch">
            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $director->is_active) ? 'checked' : '' }} />
            <span>{{ old('is_active', $director->is_active) ? 'Active' : 'Hidden' }}</span>
          </label>
          <button type="submit" class="btn btn-gold btn-full">{{ $isEdit ? 'Update Director' : 'Save Director' }}</button>
        </div>
      </section>

      <section class="admin-panel">
        <div class="admin-panel-head"><div><h2>Portrait Photo</h2></div></div>
        <div class="admin-aside-stack">
          <img
            @if ($director->image) src="{{ asset($director->image) }}" @endif
            alt="{{ $director->name ?: 'Director portrait' }}"
            id="dirImagePreview"
            class="admin-cover-preview"
            @if (! $director->image) hidden @endif
          />
          <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
            <button type="button" class="btn btn-outline-dark btn-sm" style="flex: 1;" data-fm-target="dirImagePath" data-fm-preview="dirImagePreview" data-fm-type="image">
              Select / Upload via File Manager
            </button>
            <button
              type="button"
              id="dirImageRemoveBtn"
              class="btn btn-danger-outline btn-sm"
              @if (! old('image', $director->image)) hidden @endif
            >
              Remove
            </button>
          </div>
          <input type="hidden" id="dirImagePath" name="image" value="{{ old('image', $director->image) }}" />
        </div>
      </section>
    </aside>
  </form>
@endsection

@push('scripts')
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const nameInput = document.getElementById('dirName');
      const slugInput = document.getElementById('dirSlug');
      if (nameInput && slugInput) {
        let manual = slugInput.value.trim() !== '';
        slugInput.addEventListener('input', () => (manual = slugInput.value.trim() !== ''));
        nameInput.addEventListener('input', () => {
          if (!manual) {
            slugInput.value = nameInput.value.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '');
          }
        });
      }

      const imgPathInput = document.getElementById('dirImagePath');
      const imgPreview = document.getElementById('dirImagePreview');
      const imgRemoveBtn = document.getElementById('dirImageRemoveBtn');
      if (imgPathInput && imgRemoveBtn) {
        imgPathInput.addEventListener('input', () => {
          imgRemoveBtn.hidden = !imgPathInput.value.trim();
        });
        imgRemoveBtn.addEventListener('click', () => {
          imgPathInput.value = '';
          if (imgPreview) {
            imgPreview.removeAttribute('src');
            imgPreview.hidden = true;
          }
          imgRemoveBtn.hidden = true;
        });
      }

      const factsContainer = document.getElementById('factsContainer');
      const addFactBtn = document.getElementById('addFactBtn');
      let factIdx = factsContainer ? factsContainer.querySelectorAll('.admin-repeater-row').length : 0;

      addFactBtn?.addEventListener('click', () => {
        const row = document.createElement('div');
        row.className = 'admin-repeater-row';
        row.style.cssText = 'display: grid; grid-template-columns: 1fr 1.6fr auto; gap: 0.6rem; align-items: center;';
        row.innerHTML = `
          <input type="text" name="facts[${factIdx}][label]" placeholder="Label (e.g. Education)" />
          <input type="text" name="facts[${factIdx}][value]" placeholder="Value" />
          <button type="button" class="btn btn-danger-outline btn-sm" data-remove-row>&minus;</button>
        `;
        factsContainer.appendChild(row);
        factIdx++;
      });

      const highlightsContainer = document.getElementById('highlightsContainer');
      const addHighlightBtn = document.getElementById('addHighlightBtn');
      addHighlightBtn?.addEventListener('click', () => {
        const row = document.createElement('div');
        row.className = 'admin-repeater-row';
        row.style.cssText = 'display: grid; grid-template-columns: 1fr auto; gap: 0.6rem; align-items: center;';
        row.innerHTML = `
          <input type="text" name="highlights[]" placeholder="Milestone or key achievement..." />
          <button type="button" class="btn btn-danger-outline btn-sm" data-remove-row>&minus;</button>
        `;
        highlightsContainer.appendChild(row);
      });

      document.addEventListener('click', (e) => {
        const rm = e.target.closest('[data-remove-row]');
        if (rm) {
          const row = rm.closest('.admin-repeater-row');
          const parent = row?.parentElement;
          if (row && parent && parent.querySelectorAll('.admin-repeater-row').length > 1) {
            row.remove();
          } else if (row) {
            row.querySelectorAll('input').forEach((inp) => (inp.value = ''));
          }
        }
      });
    });
  </script>
@endpush
