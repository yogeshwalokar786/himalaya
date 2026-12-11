@extends('admin.layout')

@section('title', 'Media & Press — Himalaya Infra Admin')
@section('kicker', 'MEDIA')
@section('heading', 'Media & Press Archive')

@section('content')
  <section class="admin-panel">
    <div class="admin-panel-head">
      <div>
        <h2>All Media Items ({{ $mediaItems->total() }})</h2>
      </div>
      <button type="button" class="btn btn-gold btn-sm" id="openAddMediaBtn">+ Add Media Item</button>
    </div>

    <div class="admin-table-wrap">
      <table class="admin-table">
        <thead>
          <tr>
            <th>Item</th>
            <th>Type</th>
            <th>Publication</th>
            <th>Date</th>
            <th>Order</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($mediaItems as $item)
            <tr>
              <td>
                <div class="admin-post-cell">
                  @if ($item->type === 'clipping')
                    <img src="{{ asset($item->image_path ?: 'assets/no-image.svg') }}" alt="{{ $item->title ?: $item->publication }}" class="admin-post-thumb" />
                  @else
                    <span style="width: 48px; height: 48px; border-radius: 8px; background: #111318; color: #c59b4f; display: inline-flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.72rem; flex-shrink: 0;">
                      VIDEO
                    </span>
                  @endif
                  <div>
                    <strong>{{ $item->title ?: ($item->publication ?: 'Press Clipping') }}</strong>
                    @if ($item->external_url)
                      <div class="admin-cell-sub">{{ \Illuminate\Support\Str::limit($item->external_url, 48) }}</div>
                    @elseif ($item->video_url)
                      <div class="admin-cell-sub">{{ \Illuminate\Support\Str::limit($item->video_url, 48) }}</div>
                    @endif
                  </div>
                </div>
              </td>
              <td style="text-transform: capitalize;">{{ $item->type }}</td>
              <td>{{ $item->publication ?: '—' }}</td>
              <td>{{ $item->published_date ?: '—' }}</td>
              <td>{{ $item->sort_order }}</td>
              <td>
                <span class="admin-status-pill {{ $item->is_active ? 'is-live' : 'is-draft' }}">
                  {{ $item->is_active ? 'Active' : 'Hidden' }}
                </span>
              </td>
              <td>
                @php
                  $editPayload = [
                    'update_url' => route('admin.media.update', $item),
                    'type' => $item->type,
                    'publication' => $item->publication,
                    'title' => $item->title,
                    'published_date' => $item->published_date,
                    'image_path' => $item->image_path,
                    'image_url' => $item->image_path ? asset($item->image_path) : '',
                    'video_url' => $item->video_url,
                    'external_url' => $item->external_url,
                    'description' => $item->description,
                    'sort_order' => $item->sort_order,
                    'is_active' => $item->is_active,
                  ];
                @endphp
                <div class="admin-row-actions">
                  <button
                    type="button"
                    class="btn btn-outline-dark btn-sm"
                    data-edit-media="{{ json_encode($editPayload) }}"
                  >
                    Edit
                  </button>
                  <form method="POST" action="{{ route('admin.media.destroy', $item) }}" onsubmit="return confirm('Delete this media item?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger-outline btn-sm">Delete</button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="7" style="text-align: center; color: #6b7280; padding: 2rem;">
                No media items added yet. Click <strong>+ Add Media Item</strong> to create one.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
    {{ $mediaItems->links('partials.pagination') }}
  </section>

  <!-- ADD / EDIT MEDIA MODAL -->
  <div class="admin-fm-modal" id="mediaModal" hidden aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="mediaModalTitle">
    <div class="admin-fm-modal-backdrop" id="mediaModalBackdrop"></div>
    <div class="admin-fm-modal-dialog" style="max-width: 660px;">
      <div class="admin-fm-modal-head">
        <div>
          <h3 id="mediaModalTitle">Add Media Item</h3>
        </div>
        <button type="button" class="admin-fm-modal-close" id="mediaModalClose" aria-label="Close">&times;</button>
      </div>

      <form method="POST" action="{{ route('admin.media.store') }}" id="mediaForm" class="admin-form-grid" style="margin-top: 0.75rem;">
        @csrf
        <input type="hidden" name="_method" id="mediaFormMethod" value="POST" disabled />

        <div class="admin-field">
          <label for="modalMediaType">Type *</label>
          <select id="modalMediaType" name="type">
            <option value="clipping">Newspaper Clipping</option>
            <option value="video">Featured Video (YouTube)</option>
          </select>
        </div>

        <div class="admin-field">
          <label for="modalMediaPub">Publication / Source</label>
          <input type="text" id="modalMediaPub" name="publication" value="{{ old('publication') }}" placeholder="e.g. The Hitavada, Navbharat" />
        </div>

        <div class="admin-field">
          <label for="modalMediaTitle">Title / Headline</label>
          <input type="text" id="modalMediaTitle" name="title" value="{{ old('title') }}" placeholder="e.g. The Hitavada — 28 October 2017" />
        </div>

        <div class="admin-field">
          <label for="modalMediaDate">Published Date</label>
          <input type="text" id="modalMediaDate" name="published_date" value="{{ old('published_date') }}" placeholder="e.g. 28 October 2017" />
        </div>

        <div class="admin-field admin-field-span-full" id="mediaImageGroup">
          <label>Newspaper Cutout Image</label>
          <div style="display: flex; align-items: center; gap: 0.75rem; flex-wrap: wrap;">
            <img id="modalMediaPreview" alt="Clipping preview" style="width: 96px; height: 64px; object-fit: cover; border-radius: 8px; border: 1px solid #e5e7eb;" hidden />
            <button type="button" class="btn btn-outline-dark btn-sm" data-fm-target="modalMediaImagePath" data-fm-preview="modalMediaPreview" data-fm-type="image">
              Select / Upload via File Manager
            </button>
            <button type="button" class="btn btn-danger-outline btn-sm" id="modalMediaRemoveImg" hidden>Remove</button>
          </div>
          <input type="hidden" id="modalMediaImagePath" name="image_path" value="{{ old('image_path') }}" />
        </div>

        <div class="admin-field admin-field-span-full" id="mediaVideoGroup" hidden>
          <label for="modalMediaVideoUrl">YouTube Video URL</label>
          <input type="url" id="modalMediaVideoUrl" name="video_url" value="{{ old('video_url') }}" placeholder="https://www.youtube.com/watch?v=..." />
        </div>

        <div class="admin-field admin-field-span-full" id="mediaExternalGroup">
          <label for="modalMediaExtUrl">External Article URL (optional)</label>
          <input type="url" id="modalMediaExtUrl" name="external_url" value="{{ old('external_url') }}" placeholder="https://..." />
        </div>

        <div class="admin-field admin-field-span-full" id="mediaDescGroup" hidden>
          <label for="modalMediaDesc">Video Summary / Description</label>
          <textarea id="modalMediaDesc" name="description" rows="3" placeholder="Brief description shown next to the featured video...">{{ old('description') }}</textarea>
        </div>

        <div class="admin-field">
          <label for="modalMediaOrder">Sort Order</label>
          <input type="number" id="modalMediaOrder" name="sort_order" value="{{ old('sort_order', 0) }}" min="0" />
        </div>

        <div class="admin-field" style="justify-content: flex-end;">
          <label class="admin-switch" style="margin-top: 1.35rem;">
            <input type="checkbox" id="modalMediaActive" name="is_active" value="1" checked />
            <span id="modalMediaActiveLabel">Active</span>
          </label>
        </div>

        <div class="admin-field admin-field-span-full" style="display: flex; justify-content: flex-end; gap: 0.6rem; margin-top: 0.25rem;">
          <button type="button" class="btn btn-outline-dark btn-sm" id="mediaModalCancel">Cancel</button>
          <button type="submit" class="btn btn-gold btn-sm" id="mediaSubmitBtn">Add Media Item</button>
        </div>
      </form>
    </div>
  </div>
@endsection

@push('scripts')
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const modal = document.getElementById('mediaModal');
      const backdrop = document.getElementById('mediaModalBackdrop');
      const closeBtn = document.getElementById('mediaModalClose');
      const cancelBtn = document.getElementById('mediaModalCancel');
      const addBtn = document.getElementById('openAddMediaBtn');
      const titleEl = document.getElementById('mediaModalTitle');
      const form = document.getElementById('mediaForm');
      const methodInput = document.getElementById('mediaFormMethod');
      const submitBtn = document.getElementById('mediaSubmitBtn');

      const typeInput = document.getElementById('modalMediaType');
      const pubInput = document.getElementById('modalMediaPub');
      const headlineInput = document.getElementById('modalMediaTitle');
      const dateInput = document.getElementById('modalMediaDate');
      const imgPathInput = document.getElementById('modalMediaImagePath');
      const imgPreview = document.getElementById('modalMediaPreview');
      const imgRemoveBtn = document.getElementById('modalMediaRemoveImg');
      const videoUrlInput = document.getElementById('modalMediaVideoUrl');
      const extUrlInput = document.getElementById('modalMediaExtUrl');
      const descInput = document.getElementById('modalMediaDesc');
      const sortInput = document.getElementById('modalMediaOrder');
      const activeInput = document.getElementById('modalMediaActive');
      const activeLabel = document.getElementById('modalMediaActiveLabel');

      const imageGroup = document.getElementById('mediaImageGroup');
      const videoGroup = document.getElementById('mediaVideoGroup');
      const extGroup = document.getElementById('mediaExternalGroup');
      const descGroup = document.getElementById('mediaDescGroup');

      const storeUrl = @json(route('admin.media.store'));

      if (!modal || !form) return;

      const syncTypeFields = () => {
        const isVideo = typeInput.value === 'video';
        if (imageGroup) imageGroup.hidden = isVideo;
        if (extGroup) extGroup.hidden = isVideo;
        if (videoGroup) videoGroup.hidden = !isVideo;
        if (descGroup) descGroup.hidden = !isVideo;
      };

      const syncActiveLabel = () => {
        if (activeLabel && activeInput) {
          activeLabel.textContent = activeInput.checked ? 'Active' : 'Hidden';
        }
      };

      typeInput?.addEventListener('change', syncTypeFields);
      activeInput?.addEventListener('change', syncActiveLabel);

      imgPathInput?.addEventListener('input', () => {
        if (imgRemoveBtn) imgRemoveBtn.hidden = !imgPathInput.value.trim();
      });

      imgRemoveBtn?.addEventListener('click', () => {
        imgPathInput.value = '';
        if (imgPreview) {
          imgPreview.removeAttribute('src');
          imgPreview.hidden = true;
        }
        imgRemoveBtn.hidden = true;
      });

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

      addBtn?.addEventListener('click', () => {
        titleEl.textContent = 'Add Media Item';
        submitBtn.textContent = 'Add Media Item';
        form.action = storeUrl;
        methodInput.disabled = true;
        methodInput.value = 'POST';
        typeInput.value = 'clipping';
        pubInput.value = '';
        headlineInput.value = '';
        dateInput.value = '';
        imgPathInput.value = '';
        if (imgPreview) {
          imgPreview.removeAttribute('src');
          imgPreview.hidden = true;
        }
        if (imgRemoveBtn) imgRemoveBtn.hidden = true;
        videoUrlInput.value = '';
        extUrlInput.value = '';
        descInput.value = '';
        sortInput.value = '0';
        activeInput.checked = true;
        syncTypeFields();
        syncActiveLabel();
        openModal();
      });

      document.querySelectorAll('[data-edit-media]').forEach((btn) => {
        btn.addEventListener('click', () => {
          const data = JSON.parse(btn.dataset.editMedia || '{}');
          titleEl.textContent = 'Edit Media Item';
          submitBtn.textContent = 'Save Changes';
          form.action = data.update_url || storeUrl;
          methodInput.disabled = false;
          methodInput.value = 'PATCH';
          typeInput.value = data.type || 'clipping';
          pubInput.value = data.publication || '';
          headlineInput.value = data.title || '';
          dateInput.value = data.published_date || '';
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
          if (imgRemoveBtn) imgRemoveBtn.hidden = !data.image_path;
          videoUrlInput.value = data.video_url || '';
          extUrlInput.value = data.external_url || '';
          descInput.value = data.description || '';
          sortInput.value = String(data.sort_order ?? 0);
          activeInput.checked = Boolean(data.is_active);
          syncTypeFields();
          syncActiveLabel();
          openModal();
        });
      });

      closeBtn?.addEventListener('click', closeModal);
      cancelBtn?.addEventListener('click', closeModal);
      backdrop?.addEventListener('click', closeModal);
      document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !modal.hidden) closeModal();
      });

      syncTypeFields();
      @if ($errors->any())
        openModal();
      @endif
    });
  </script>
@endpush
