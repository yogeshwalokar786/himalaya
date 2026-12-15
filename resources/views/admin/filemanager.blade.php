@extends('admin.layout')

@section('title', 'File Manager — Himalaya Infra Admin')
@section('kicker', 'MEDIA LIBRARY')
@section('heading', 'File Manager')

@push('head')
  <link href="https://cdn.jsdelivr.net/npm/cropperjs@1.6.2/dist/cropper.min.css" rel="stylesheet" />
@endpush

@section('content')
  <section class="admin-panel">
    <div class="admin-panel-head">
      <div>
        <h2>Upload Media</h2>
      </div>
    </div>

    <form method="POST" action="{{ route('admin.filemanager.upload') }}" enctype="multipart/form-data" class="admin-form-grid" id="fmDirectUploadForm">
      @csrf
      <div class="admin-field admin-field-span-2">
        <label for="fmDirectFile">Select Images or Videos (Multiple allowed — JPG, PNG, WEBP, SVG, MP4, WebM, MOV)</label>
        <input type="file" id="fmDirectFile" name="files[]" accept="image/*,video/mp4,video/webm,video/quicktime" multiple required />
      </div>
      <div class="admin-field admin-field-submit">
        <button type="submit" class="btn btn-gold btn-full" id="fmDirectUploadBtn">Upload Files +</button>
      </div>
      <div class="admin-field admin-field-span-full" id="fmDirectUploadStatus" hidden style="font-size: 0.85rem; font-weight: 600; color: #8c6a1f;"></div>
    </form>
  </section>

  <section class="admin-panel">
    <div class="admin-panel-head">
      <div>
        <h2>Media Library ({{ $files->total() }})</h2>
      </div>
      <form method="GET" action="{{ route('admin.filemanager.index') }}" style="display: flex; gap: 0.45rem; align-items: center;">
        <input type="search" name="q" value="{{ $q ?? '' }}" id="fmPageSearch" class="admin-nova-search-input" style="max-width: 240px;" placeholder="Filter files..." />
        <button type="submit" class="btn btn-outline-dark btn-sm">Search</button>
        @if (! empty($q))
          <a href="{{ route('admin.filemanager.index') }}" class="btn btn-outline-dark btn-sm">Reset</a>
        @endif
      </form>
    </div>

    <div class="admin-fm-grid" id="fmPageGrid">
      @forelse ($files as $item)
        <article class="admin-fm-card" data-fm-name="{{ strtolower($item['name'] . ' ' . $item['path']) }}">
          <div class="admin-fm-thumb-wrap">
            @if ($item['kind'] === 'video')
              <video src="{{ $item['url'] }}?v={{ $item['modified'] }}" muted playsinline preload="metadata" style="width: 100%; height: 100%; object-fit: cover; display: block;"></video>
            @else
              <img src="{{ $item['url'] }}?v={{ $item['modified'] }}" alt="{{ $item['name'] }}" loading="lazy" />
            @endif
            <span class="admin-fm-folder-badge">{{ $item['kind'] === 'video' ? 'video' : $item['folder'] }}</span>
          </div>
          <div class="admin-fm-meta">
            <strong title="{{ $item['name'] }}">{{ $item['name'] }}</strong>
            <span>{{ $item['size_kb'] }} KB &middot; <code>{{ $item['path'] }}</code></span>
          </div>
          <div class="admin-fm-actions">
            <button type="button" class="btn btn-outline-dark btn-sm" data-copy-path="{{ $item['path'] }}">Copy</button>
            @if ($item['editable'])
              <button
                type="button"
                class="btn btn-outline-dark btn-sm"
                data-crop-open
                data-crop-url="{{ $item['url'] }}?v={{ $item['modified'] }}"
                data-crop-path="{{ $item['path'] }}"
                data-crop-name="{{ $item['name'] }}"
              >
                Crop / Edit
              </button>
            @endif
            @if ($item['deletable'])
              <form method="POST" action="{{ route('admin.filemanager.destroy') }}" onsubmit="return confirm('Delete {{ addslashes($item['name']) }} permanently?');">
                @csrf
                @method('DELETE')
                <input type="hidden" name="path" value="{{ $item['path'] }}" />
                <button type="submit" class="btn btn-danger-outline btn-sm">Delete</button>
              </form>
            @endif
          </div>
        </article>
      @empty
        <p style="color: #6b7280;">No images found yet.</p>
      @endforelse
    </div>
    {{ $files->links('partials.pagination') }}
  </section>

  <!-- CROP & EDIT IMAGE MODAL -->
  <div class="admin-fm-modal" id="fmCropModal" hidden aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="fmCropTitle">
    <div class="admin-fm-modal-backdrop" id="fmCropBackdrop"></div>
    <div class="admin-fm-modal-dialog admin-fm-crop-dialog">
      <div class="admin-fm-modal-head">
        <div>
          <h3 id="fmCropTitle">Crop &amp; Edit Image</h3>
          <p id="fmCropSubtitle">Adjust framing, aspect ratio, rotation, or flip.</p>
        </div>
        <button type="button" class="admin-fm-modal-close" id="fmCropClose" aria-label="Close Image Editor">&times;</button>
      </div>

      <div class="admin-fm-crop-tools">
        <div class="admin-fm-crop-group">
          <button type="button" class="btn btn-outline-dark btn-sm" data-crop-ratio="NaN">Free</button>
          <button type="button" class="btn btn-outline-dark btn-sm" data-crop-ratio="1.7777777778">16:9</button>
          <button type="button" class="btn btn-outline-dark btn-sm" data-crop-ratio="1.3333333333">4:3</button>
          <button type="button" class="btn btn-outline-dark btn-sm" data-crop-ratio="1">1:1</button>
        </div>
        <div class="admin-fm-crop-group">
          <button type="button" class="btn btn-outline-dark btn-sm" id="cropRotateLeft" title="Rotate Left 90°">&#8634; -90&deg;</button>
          <button type="button" class="btn btn-outline-dark btn-sm" id="cropRotateRight" title="Rotate Right 90°">&#8635; +90&deg;</button>
          <button type="button" class="btn btn-outline-dark btn-sm" id="cropFlipH" title="Flip Horizontal">&#8596; Flip H</button>
          <button type="button" class="btn btn-outline-dark btn-sm" id="cropFlipV" title="Flip Vertical">&#8597; Flip V</button>
          <button type="button" class="btn btn-outline-dark btn-sm" id="cropReset">Reset</button>
        </div>
      </div>

      <div class="admin-fm-crop-stage">
        <img id="fmCropImage" alt="Image crop preview" />
      </div>

      <div class="admin-fm-modal-status" id="fmCropStatus" hidden></div>

      <div class="admin-fm-crop-footer">
        <button type="button" class="btn btn-outline-dark btn-sm" id="fmCropCancel">Cancel</button>
        <div class="admin-fm-crop-group">
          <button type="button" class="btn btn-outline-dark btn-sm" id="fmCropSaveCopy">Save as New Copy</button>
          <button type="button" class="btn btn-gold btn-sm" id="fmCropSaveOverwrite">Overwrite Original</button>
        </div>
      </div>
    </div>
  </div>
@endsection

@push('scripts')
  <script src="https://cdn.jsdelivr.net/npm/cropperjs@1.6.2/dist/cropper.min.js"></script>
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const search = document.getElementById('fmPageSearch');
      const cards = document.querySelectorAll('#fmPageGrid .admin-fm-card');
      if (search) {
        search.addEventListener('input', () => {
          const q = search.value.trim().toLowerCase();
          cards.forEach((card) => {
            card.style.display = !q || card.dataset.fmName.includes(q) ? '' : 'none';
          });
        });
      }

      document.querySelectorAll('[data-copy-path]').forEach((btn) => {
        btn.addEventListener('click', () => {
          navigator.clipboard?.writeText(btn.dataset.copyPath);
          const orig = btn.textContent;
          btn.textContent = 'Copied!';
          setTimeout(() => (btn.textContent = orig), 1200);
        });
      });

      const cropModal = document.getElementById('fmCropModal');
      const cropBackdrop = document.getElementById('fmCropBackdrop');
      const cropClose = document.getElementById('fmCropClose');
      const cropCancel = document.getElementById('fmCropCancel');
      const cropImg = document.getElementById('fmCropImage');
      const cropSubtitle = document.getElementById('fmCropSubtitle');
      const cropStatus = document.getElementById('fmCropStatus');

      let cropper = null;
      let activePath = '';
      let scaleX = 1;
      let scaleY = 1;

      const setCropStatus = (msg, isError = false) => {
        if (!cropStatus) return;
        if (!msg) {
          cropStatus.hidden = true;
          return;
        }
        cropStatus.hidden = false;
        cropStatus.textContent = msg;
        cropStatus.className = 'admin-fm-modal-status ' + (isError ? 'is-error' : 'is-ok');
      };

      const closeCropModal = () => {
        if (cropper) {
          cropper.destroy();
          cropper = null;
        }
        if (cropModal) {
          cropModal.hidden = true;
          cropModal.setAttribute('aria-hidden', 'true');
        }
        document.body.style.overflow = '';
      };

      document.addEventListener('click', (e) => {
        const trigger = e.target.closest('[data-crop-open]');
        if (!trigger || !cropModal || !cropImg) return;
        activePath = trigger.dataset.cropPath || '';
        scaleX = 1;
        scaleY = 1;
        if (cropSubtitle) cropSubtitle.textContent = trigger.dataset.cropName || activePath;
        setCropStatus('');
        cropModal.hidden = false;
        cropModal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';

        if (cropper) {
          cropper.destroy();
          cropper = null;
        }
        cropImg.onload = () => {
          if (typeof Cropper !== 'undefined') {
            cropper = new Cropper(cropImg, {
              viewMode: 1,
              autoCropArea: 0.9,
              responsive: true,
              background: false
            });
          }
        };
        cropImg.src = trigger.dataset.cropUrl;
      });

      [cropBackdrop, cropClose, cropCancel].forEach((el) => el?.addEventListener('click', closeCropModal));

      document.querySelectorAll('[data-crop-ratio]').forEach((btn) => {
        btn.addEventListener('click', () => {
          if (!cropper) return;
          const val = btn.dataset.cropRatio === 'NaN' ? NaN : parseFloat(btn.dataset.cropRatio);
          cropper.setAspectRatio(val);
        });
      });

      document.getElementById('cropRotateLeft')?.addEventListener('click', () => cropper?.rotate(-90));
      document.getElementById('cropRotateRight')?.addEventListener('click', () => cropper?.rotate(90));
      document.getElementById('cropFlipH')?.addEventListener('click', () => {
        scaleX = scaleX * -1;
        cropper?.scaleX(scaleX);
      });
      document.getElementById('cropFlipV')?.addEventListener('click', () => {
        scaleY = scaleY * -1;
        cropper?.scaleY(scaleY);
      });
      document.getElementById('cropReset')?.addEventListener('click', () => {
        scaleX = 1;
        scaleY = 1;
        cropper?.reset();
      });

      const saveCropped = (mode) => {
        if (!cropper || !activePath) return;
        setCropStatus('Saving edited image...');
        const ext = activePath.split('.').pop()?.toLowerCase();
        const mime = ext === 'png' ? 'image/png' : (ext === 'webp' ? 'image/webp' : 'image/jpeg');
        const canvas = cropper.getCroppedCanvas({ maxWidth: 2400, maxHeight: 2400 });
        if (!canvas) {
          setCropStatus('Could not render cropped canvas.', true);
          return;
        }

        canvas.toBlob(async (blob) => {
          if (!blob) {
            setCropStatus('Could not export image blob.', true);
            return;
          }
          const formData = new FormData();
          formData.append('file', blob, `edited.${ext || 'jpg'}`);
          formData.append('original_path', activePath);
          formData.append('mode', mode);

          try {
            const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            const res = await fetch('{{ route('admin.filemanager.save-edited') }}', {
              method: 'POST',
              headers: {
                'X-CSRF-TOKEN': csrf,
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
              },
              body: formData
            });
            if (!res.ok) throw new Error('Save failed');
            setCropStatus('Saved! Refreshing media library...');
            window.location.reload();
          } catch (err) {
            setCropStatus('Failed to save edited image.', true);
          }
        }, mime, 0.92);
      };

      document.getElementById('fmCropSaveCopy')?.addEventListener('click', () => saveCropped('copy'));
      document.getElementById('fmCropSaveOverwrite')?.addEventListener('click', () => saveCropped('overwrite'));

      const directForm = document.getElementById('fmDirectUploadForm');
      const directFile = document.getElementById('fmDirectFile');
      const directBtn = document.getElementById('fmDirectUploadBtn');
      const directStatus = document.getElementById('fmDirectUploadStatus');
      directForm?.addEventListener('submit', async (e) => {
        const rawFiles = Array.from(directFile?.files || []);
        if (!rawFiles.length || typeof window.optimizeImageForUpload !== 'function' || typeof window.uploadMediaWithProgress !== 'function') {
          return;
        }
        e.preventDefault();
        if (directBtn) directBtn.disabled = true;
        const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
        const total = rawFiles.length;
        try {
          for (let idx = 0; idx < total; idx++) {
            const rawFile = rawFiles[idx];
            if (directStatus) {
              directStatus.hidden = false;
              directStatus.style.color = '#8c6a1f';
              directStatus.textContent = `Optimizing ${idx + 1} of ${total}: ${rawFile.name}...`;
            }
            const file = await window.optimizeImageForUpload(rawFile);
            await window.uploadMediaWithProgress(
              '{{ route('admin.filemanager.upload') }}',
              csrf,
              file,
              (pct) => {
                if (directStatus) directStatus.textContent = `Uploading ${idx + 1} of ${total} (${pct}%)...`;
              }
            );
          }
          if (directStatus) directStatus.textContent = `Uploaded ${total} ${total === 1 ? 'file' : 'files'}! Refreshing library...`;
          window.location.reload();
        } catch (err) {
          if (directStatus) {
            directStatus.style.color = '#b91c1c';
            directStatus.textContent = 'Upload failed. Please check the file format and try again.';
          }
          if (directBtn) directBtn.disabled = false;
        }
      });
    });
  </script>
@endpush
