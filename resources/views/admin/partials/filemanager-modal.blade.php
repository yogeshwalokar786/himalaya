<div class="admin-fm-modal" id="adminFileManagerModal" hidden aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="fmModalTitle">
  <div class="admin-fm-modal-backdrop" id="fmModalBackdrop"></div>
  <div class="admin-fm-modal-dialog">
    <div class="admin-fm-modal-head">
      <div>
        <h3 id="fmModalTitle">File Manager</h3>
      </div>
      <button type="button" class="admin-fm-modal-close" id="fmModalClose" aria-label="Close File Manager">&times;</button>
    </div>

    <div class="admin-fm-modal-toolbar">
      <input type="search" id="fmModalSearch" class="admin-nova-search-input" placeholder="Search media..." />
      <label class="btn btn-gold btn-sm admin-fm-upload-btn">
        <span>+ Upload Files</span>
        <input type="file" id="fmModalUploadInput" accept="image/*,video/mp4,video/webm,video/quicktime" multiple hidden />
      </label>
    </div>

    <div class="admin-fm-modal-status" id="fmModalStatus" hidden></div>

    <div class="admin-fm-modal-grid" id="fmModalGrid">
      <p class="admin-fm-loading">Loading images...</p>
    </div>
  </div>
</div>

<script>
  document.addEventListener('DOMContentLoaded', () => {
    const modal = document.getElementById('adminFileManagerModal');
    const backdrop = document.getElementById('fmModalBackdrop');
    const closeBtn = document.getElementById('fmModalClose');
    const grid = document.getElementById('fmModalGrid');
    const searchInput = document.getElementById('fmModalSearch');
    const uploadInput = document.getElementById('fmModalUploadInput');
    const statusBox = document.getElementById('fmModalStatus');

    if (!modal || !grid) return;

    let activeTargetInput = null;
    let activePreviewImg = null;
    let activeCallback = null;
    let activeMediaType = '';
    let cachedFiles = [];

    const setStatus = (msg, isError = false) => {
      if (!statusBox) return;
      if (!msg) {
        statusBox.hidden = true;
        return;
      }
      statusBox.hidden = false;
      statusBox.textContent = msg;
      statusBox.className = 'admin-fm-modal-status ' + (isError ? 'is-error' : 'is-ok');
    };

    const selectFile = (file) => {
      if (typeof activeCallback === 'function') {
        activeCallback(file);
        activeCallback = null;
        closeModal();
        return;
      }
      if (activeTargetInput) {
        activeTargetInput.value = file.path;
        activeTargetInput.dispatchEvent(new Event('input', { bubbles: true }));
      }
      if (activePreviewImg) {
        activePreviewImg.src = file.url;
        activePreviewImg.hidden = false;
      }
      closeModal();
    };

    const renderGrid = (files) => {
      const q = (searchInput?.value || '').trim().toLowerCase();
      let filtered = activeMediaType ? files.filter((f) => f.kind === activeMediaType) : files;
      filtered = q ? filtered.filter((f) => (f.name + ' ' + f.path).toLowerCase().includes(q)) : filtered;

      if (!filtered.length) {
        grid.innerHTML = '<p class="admin-fm-loading">No matching media files found.</p>';
        return;
      }

      grid.innerHTML = '';
      filtered.forEach((file) => {
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'admin-fm-pick-item';
        const thumbHtml = file.kind === 'video'
          ? `<video src="${file.url}" muted playsinline preload="metadata" style="width:100%;height:100px;object-fit:cover;border-radius:6px;display:block;margin-bottom:0.4rem;background:#111318;"></video>`
          : `<img src="${file.url}" alt="${file.name}" loading="lazy" />`;
        btn.innerHTML = `
          ${thumbHtml}
          <span>${file.name}</span>
        `;
        btn.addEventListener('click', () => selectFile(file));
        grid.appendChild(btn);
      });
    };

    const optimizeImageForUpload = async (file) => {
      const optimizableTypes = ['image/jpeg', 'image/png', 'image/webp'];
      if (!file || !optimizableTypes.includes(file.type)) {
        return file;
      }
      if (file.size <= 350 * 1024) {
        return file;
      }

      try {
        const maxDim = 2048;
        let bitmap = null;
        let width = 0;
        let height = 0;

        if (typeof createImageBitmap === 'function') {
          bitmap = await createImageBitmap(file);
          width = bitmap.width;
          height = bitmap.height;
        } else {
          const img = await new Promise((resolve, reject) => {
            const el = new Image();
            const objUrl = URL.createObjectURL(file);
            el.onload = () => { URL.revokeObjectURL(objUrl); resolve(el); };
            el.onerror = () => { URL.revokeObjectURL(objUrl); reject(new Error('decode failed')); };
            el.src = objUrl;
          });
          bitmap = img;
          width = img.naturalWidth;
          height = img.naturalHeight;
        }

        const scale = Math.min(1, maxDim / Math.max(width, height));
        const targetW = Math.max(1, Math.round(width * scale));
        const targetH = Math.max(1, Math.round(height * scale));

        const canvas = document.createElement('canvas');
        canvas.width = targetW;
        canvas.height = targetH;
        const ctx = canvas.getContext('2d');
        ctx.drawImage(bitmap, 0, 0, targetW, targetH);
        if (bitmap && typeof bitmap.close === 'function') {
          bitmap.close();
        }

        const blob = await new Promise((resolve) => canvas.toBlob(resolve, 'image/webp', 0.85));
        if (!blob || blob.size >= file.size) {
          return file;
        }

        const baseName = file.name.replace(/\.[^.]+$/, '') || 'image';
        return new File([blob], baseName + '.webp', { type: 'image/webp', lastModified: Date.now() });
      } catch (e) {
        return file;
      }
    };

    const uploadMediaWithProgress = (url, csrf, file, onProgress) => new Promise((resolve, reject) => {
      const formData = new FormData();
      formData.append('file', file);

      const xhr = new XMLHttpRequest();
      xhr.open('POST', url, true);
      xhr.setRequestHeader('X-CSRF-TOKEN', csrf);
      xhr.setRequestHeader('Accept', 'application/json');
      xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');

      xhr.upload.onprogress = (ev) => {
        if (ev.lengthComputable && typeof onProgress === 'function') {
          onProgress(Math.round((ev.loaded / ev.total) * 100));
        }
      };

      xhr.onload = () => {
        if (xhr.status >= 200 && xhr.status < 300) {
          try {
            resolve(JSON.parse(xhr.responseText));
          } catch (e) {
            reject(new Error('Invalid server response'));
          }
        } else {
          reject(new Error('Upload failed'));
        }
      };

      xhr.onerror = () => reject(new Error('Network error during upload'));
      xhr.send(formData);
    });

    window.optimizeImageForUpload = optimizeImageForUpload;
    window.uploadMediaWithProgress = uploadMediaWithProgress;

    const loadFiles = async (silent = false) => {
      if (!silent) {
        setStatus('');
        grid.innerHTML = '<p class="admin-fm-loading">Loading images...</p>';
      }
      try {
        const res = await fetch('{{ route('admin.filemanager.index', ['format' => 'json']) }}', {
          headers: { 'Accept': 'application/json' }
        });
        const data = await res.json();
        const nextFiles = data.files || [];
        const changed = nextFiles.length !== cachedFiles.length || (nextFiles[0]?.path !== cachedFiles[0]?.path);
        cachedFiles = nextFiles;
        if (!silent || changed) {
          renderGrid(cachedFiles);
        }
      } catch (e) {
        if (!silent) {
          grid.innerHTML = '<p class="admin-fm-loading">Could not load media library.</p>';
        }
      }
    };

    const openModal = (targetId, previewId, callback = null, mediaType = '') => {
      activeTargetInput = targetId ? document.getElementById(targetId) : null;
      activePreviewImg = previewId ? document.getElementById(previewId) : null;
      activeCallback = typeof callback === 'function' ? callback : null;
      activeMediaType = mediaType || '';
      if (uploadInput) {
        uploadInput.accept = activeMediaType === 'video'
          ? 'video/mp4,video/webm,video/quicktime'
          : (activeMediaType === 'image' ? 'image/*' : 'image/*,video/mp4,video/webm,video/quicktime');
      }
      modal.hidden = false;
      modal.setAttribute('aria-hidden', 'false');
      document.body.style.overflow = 'hidden';
      if (cachedFiles.length > 0) {
        setStatus('');
        renderGrid(cachedFiles);
        loadFiles(true);
      } else {
        loadFiles(false);
      }
    };

    window.openFileManagerPicker = (callback, mediaType = 'image') => openModal('', '', callback, mediaType);

    const closeModal = () => {
      modal.hidden = true;
      modal.setAttribute('aria-hidden', 'true');
      document.body.style.overflow = '';
    };

    document.addEventListener('click', (e) => {
      const trigger = e.target.closest('[data-fm-target]');
      if (trigger) {
        e.preventDefault();
        openModal(trigger.dataset.fmTarget, trigger.dataset.fmPreview || '', null, trigger.dataset.fmType || '');
      }
    });

    closeBtn?.addEventListener('click', closeModal);
    backdrop?.addEventListener('click', closeModal);
    searchInput?.addEventListener('input', () => renderGrid(cachedFiles));

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && !modal.hidden) {
        closeModal();
      }
    });

    uploadInput?.addEventListener('change', async () => {
      const rawFiles = Array.from(uploadInput.files || []);
      if (!rawFiles.length) return;

      const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
      const total = rawFiles.length;
      let lastUploaded = null;

      try {
        for (let idx = 0; idx < total; idx++) {
          const rawFile = rawFiles[idx];
          setStatus(`Optimizing ${idx + 1} of ${total}: ${rawFile.name}...`);
          const file = await optimizeImageForUpload(rawFile);
          const uploaded = await uploadMediaWithProgress(
            '{{ route('admin.filemanager.upload') }}',
            csrf,
            file,
            (pct) => setStatus(`Uploading ${idx + 1} of ${total}... ${pct}%`)
          );
          cachedFiles.unshift(uploaded);
          lastUploaded = uploaded;
        }
        renderGrid(cachedFiles);
        if (total === 1 && lastUploaded) {
          setStatus(`Uploaded ${lastUploaded.name} (${lastUploaded.size_kb} KB) — selected.`);
          selectFile(lastUploaded);
        } else {
          setStatus(`Uploaded ${total} files — click any file below to select.`);
        }
      } catch (err) {
        setStatus('Upload failed. Please check the file format and try again.', true);
      } finally {
        uploadInput.value = '';
      }
    });
  });
</script>
