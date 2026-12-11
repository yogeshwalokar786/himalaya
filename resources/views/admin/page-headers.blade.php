@extends('admin.layout')

@section('title', 'Page Headers — Himalaya Infra Admin')
@section('kicker', 'APPEARANCE')
@section('heading', 'Page Headers')

@section('content')
  <section class="admin-panel">
    <div class="admin-panel-head">
      <div>
        <h2>All Page Headers ({{ $headers->count() }})</h2>
      </div>
    </div>

    <div class="admin-table-wrap">
      <table class="admin-table">
        <thead>
          <tr>
            <th>Page</th>
            <th>Header Image</th>
            <th>Pill / Eyebrow</th>
            <th>Title</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($headers as $item)
            <tr>
              <td>
                <strong>{{ $item->page_label }}</strong>
                <div class="admin-cell-sub">/{{ $item->page_key }}</div>
              </td>
              <td>
                <img
                  src="{{ asset($item->image_path ?: 'assets/no-image.svg') }}"
                  alt="{{ $item->page_label }}"
                  class="admin-post-thumb"
                  style="width: 72px; height: 46px;"
                />
              </td>
              <td>{{ $item->pill ?: '—' }}</td>
              <td style="max-width: 340px;">{{ strip_tags($item->title) }}</td>
              <td>
                @php
                  $editPayload = [
                    'update_url' => route('admin.page-headers.update', $item),
                    'page_label' => $item->page_label,
                    'pill' => $item->pill,
                    'title' => $item->title,
                    'subtitle' => $item->subtitle,
                    'image_path' => $item->image_path,
                    'image_url' => $item->image_path ? asset($item->image_path) : '',
                  ];
                @endphp
                <div class="admin-row-actions">
                  <button
                    type="button"
                    class="btn btn-outline-dark btn-sm"
                    data-edit-header="{{ json_encode($editPayload) }}"
                  >
                    Edit
                  </button>
                </div>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </section>

  <!-- EDIT PAGE HEADER MODAL -->
  <div class="admin-fm-modal" id="pageHeaderModal" hidden aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="phModalTitle">
    <div class="admin-fm-modal-backdrop" id="phModalBackdrop"></div>
    <div class="admin-fm-modal-dialog" style="max-width: 660px;">
      <div class="admin-fm-modal-head">
        <div>
          <h3 id="phModalTitle">Edit Page Header</h3>
        </div>
        <button type="button" class="admin-fm-modal-close" id="phModalClose" aria-label="Close">&times;</button>
      </div>

      <form method="POST" action="" id="phForm" class="admin-form-grid" style="margin-top: 0.75rem;">
        @csrf
        @method('PATCH')

        <div class="admin-field admin-field-span-full">
          <label for="phPill">Pill / Eyebrow Text</label>
          <input type="text" id="phPill" name="pill" value="{{ old('pill') }}" placeholder="e.g. ABOUT HIMALAYA INFRA PROJECTS" />
        </div>

        <div class="admin-field admin-field-span-full">
          <label for="phTitle">Header Title * <small style="font-weight: 400; color: #6b7280;">(Use &lt;span class="text-gold"&gt;word&lt;/span&gt; for gold highlight)</small></label>
          <input type="text" id="phTitle" name="title" value="{{ old('title') }}" required />
        </div>

        <div class="admin-field admin-field-span-full">
          <label for="phSubtitle">Subtitle</label>
          <textarea id="phSubtitle" name="subtitle" rows="3">{{ old('subtitle') }}</textarea>
        </div>

        <div class="admin-field admin-field-span-full">
          <label>Header Background Image</label>
          <div style="display: flex; align-items: center; gap: 0.75rem; flex-wrap: wrap;">
            <img id="phImgPreview" alt="Header preview" style="width: 120px; height: 68px; object-fit: cover; border-radius: 8px; border: 1px solid #e5e7eb;" hidden />
            <button type="button" class="btn btn-outline-dark btn-sm" data-fm-target="phImgPath" data-fm-preview="phImgPreview" data-fm-type="image">
              Select / Upload via File Manager
            </button>
            <button type="button" class="btn btn-danger-outline btn-sm" id="phRemoveImg" hidden>Remove</button>
          </div>
          <input type="hidden" id="phImgPath" name="image_path" value="{{ old('image_path') }}" />
        </div>

        <div class="admin-field admin-field-span-full" style="display: flex; justify-content: flex-end; gap: 0.6rem; margin-top: 0.25rem;">
          <button type="button" class="btn btn-outline-dark btn-sm" id="phModalCancel">Cancel</button>
          <button type="submit" class="btn btn-gold btn-sm">Save Header</button>
        </div>
      </form>
    </div>
  </div>
@endsection

@push('scripts')
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const modal = document.getElementById('pageHeaderModal');
      const backdrop = document.getElementById('phModalBackdrop');
      const closeBtn = document.getElementById('phModalClose');
      const cancelBtn = document.getElementById('phModalCancel');
      const titleEl = document.getElementById('phModalTitle');
      const form = document.getElementById('phForm');

      const pillInput = document.getElementById('phPill');
      const headingInput = document.getElementById('phTitle');
      const subInput = document.getElementById('phSubtitle');
      const imgPathInput = document.getElementById('phImgPath');
      const imgPreview = document.getElementById('phImgPreview');
      const removeImgBtn = document.getElementById('phRemoveImg');

      if (!modal || !form) return;

      const openModal = () => {
        modal.hidden = false;
        modal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
      };

      const closeModal = () => {
        modal.hidden = true;
        modal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
      };

      imgPathInput?.addEventListener('input', () => {
        if (removeImgBtn) removeImgBtn.hidden = !imgPathInput.value.trim();
      });

      removeImgBtn?.addEventListener('click', () => {
        imgPathInput.value = '';
        if (imgPreview) {
          imgPreview.removeAttribute('src');
          imgPreview.hidden = true;
        }
        removeImgBtn.hidden = true;
      });

      document.querySelectorAll('[data-edit-header]').forEach((btn) => {
        btn.addEventListener('click', () => {
          const data = JSON.parse(btn.dataset.editHeader || '{}');
          titleEl.textContent = 'Edit Header: ' + (data.page_label || '');
          form.action = data.update_url || '';
          pillInput.value = data.pill || '';
          headingInput.value = data.title || '';
          subInput.value = data.subtitle || '';
          imgPathInput.value = data.image_path || '';
          if (imgPreview) {
            if (data.image_url) {
              imgPreview.src = data.image_url;
              imgPreview.hidden = false;
            } else {
              imgPreview.removeAttribute('src');
              imgPreview.hidden = true;
            }
          }
          if (removeImgBtn) removeImgBtn.hidden = !data.image_path;
          openModal();
        });
      });

      closeBtn?.addEventListener('click', closeModal);
      cancelBtn?.addEventListener('click', closeModal);
      backdrop?.addEventListener('click', closeModal);
      document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !modal.hidden) closeModal();
      });
    });
  </script>
@endpush
