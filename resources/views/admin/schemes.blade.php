@extends('admin.layout')

@section('title', 'Schemes — Himalaya Infra Admin')
@section('kicker', 'HOMEPAGE')
@section('heading', 'All Schemes')

@section('content')
  <section class="admin-panel">
    <div class="admin-panel-head">
      <div>
        <h2>All Schemes ({{ $schemes->total() }})</h2>
      </div>
      <button type="button" class="btn btn-gold btn-sm" id="openAddSchemeBtn">+ Add Scheme</button>
    </div>

    <div class="admin-table-wrap">
      <table class="admin-table">
        <thead>
          <tr>
            <th>Scheme Name</th>
            <th>Design Style</th>
            <th>Order</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($schemes as $scheme)
            <tr>
              <td>
                <div class="admin-post-cell">
                  <span style="width: 36px; height: 36px; border-radius: 8px; background: #111318; color: #c59b4f; display: inline-flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.78rem; flex-shrink: 0;">
                    {{ $scheme->monogram }}
                  </span>
                  <div>
                    <strong>{{ $scheme->name }}</strong>
                    @if ($scheme->subtitle)
                      <div class="admin-cell-sub">{{ $scheme->subtitle }}</div>
                    @endif
                  </div>
                </div>
              </td>
              <td>{{ \App\Models\Scheme::STYLES[$scheme->design_style ?? 'auto'] ?? 'Auto (Generated)' }}</td>
              <td>{{ $scheme->sort_order }}</td>
              <td>
                <span class="admin-status-pill {{ $scheme->is_active ? 'is-live' : 'is-draft' }}">
                  {{ $scheme->is_active ? 'Active' : 'Hidden' }}
                </span>
              </td>
              <td>
                @php
                  $editPayload = [
                    'update_url' => route('admin.schemes.update', $scheme),
                    'name' => $scheme->name,
                    'design_style' => $scheme->design_style ?: 'auto',
                    'subtitle' => $scheme->subtitle,
                    'sort_order' => $scheme->sort_order,
                    'is_active' => $scheme->is_active,
                  ];
                @endphp
                <div class="admin-row-actions">
                  <button
                    type="button"
                    class="btn btn-outline-dark btn-sm"
                    data-edit-scheme="{{ json_encode($editPayload) }}"
                  >
                    Edit
                  </button>
                  <form method="POST" action="{{ route('admin.schemes.destroy', $scheme) }}" onsubmit="return confirm('Delete scheme {{ addslashes($scheme->name) }}?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger-outline btn-sm">Delete</button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="5" style="text-align: center; color: #6b7280; padding: 2rem;">
                No schemes added yet. Click <strong>+ Add Scheme</strong> to add one.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
    {{ $schemes->links('partials.pagination') }}
  </section>

  <!-- ADD / EDIT SCHEME MODAL -->
  <div class="admin-fm-modal" id="schemeModal" hidden aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="schemeModalTitle">
    <div class="admin-fm-modal-backdrop" id="schemeModalBackdrop"></div>
    <div class="admin-fm-modal-dialog" style="max-width: 480px;">
      <div class="admin-fm-modal-head">
        <div>
          <h3 id="schemeModalTitle">Add Scheme</h3>
        </div>
        <button type="button" class="admin-fm-modal-close" id="schemeModalClose" aria-label="Close">&times;</button>
      </div>

      <form method="POST" action="{{ route('admin.schemes.store') }}" id="schemeForm" class="admin-form-grid" style="margin-top: 0.75rem;">
        @csrf
        <input type="hidden" name="_method" id="schemeFormMethod" value="POST" disabled />

        <div class="admin-field admin-field-span-full">
          <label for="modalSchemeName">Scheme Name *</label>
          <input type="text" id="modalSchemeName" name="name" value="{{ old('name') }}" placeholder="e.g. Himalaya Sunshine" required />
        </div>

        <div class="admin-field">
          <label for="modalSchemeStyle">Design Style</label>
          <select id="modalSchemeStyle" name="design_style">
            @foreach (\App\Models\Scheme::STYLES as $styleKey => $styleLabel)
              <option value="{{ $styleKey }}" {{ old('design_style', 'auto') === $styleKey ? 'selected' : '' }}>{{ $styleLabel }}</option>
            @endforeach
          </select>
        </div>

        <div class="admin-field">
          <label for="modalSchemeSubtitle">Subtitle (optional)</label>
          <input type="text" id="modalSchemeSubtitle" name="subtitle" value="{{ old('subtitle') }}" maxlength="120" placeholder="Auto if left blank" />
        </div>

        <div class="admin-field">
          <label for="modalSchemeOrder">Sort Order</label>
          <input type="number" id="modalSchemeOrder" name="sort_order" value="{{ old('sort_order', 0) }}" min="0" />
        </div>

        <div class="admin-field" style="justify-content: flex-end;">
          <label class="admin-switch" style="margin-top: 1.35rem;">
            <input type="checkbox" id="modalSchemeActive" name="is_active" value="1" checked />
            <span id="modalSchemeActiveLabel">Active</span>
          </label>
        </div>

        <div class="admin-field admin-field-span-full" style="display: flex; justify-content: flex-end; gap: 0.6rem; margin-top: 0.25rem;">
          <button type="button" class="btn btn-outline-dark btn-sm" id="schemeModalCancel">Cancel</button>
          <button type="submit" class="btn btn-gold btn-sm" id="schemeSubmitBtn">Add Scheme</button>
        </div>
      </form>
    </div>
  </div>
@endsection

@push('scripts')
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const modal = document.getElementById('schemeModal');
      const backdrop = document.getElementById('schemeModalBackdrop');
      const closeBtn = document.getElementById('schemeModalClose');
      const cancelBtn = document.getElementById('schemeModalCancel');
      const addBtn = document.getElementById('openAddSchemeBtn');
      const titleEl = document.getElementById('schemeModalTitle');
      const form = document.getElementById('schemeForm');
      const methodInput = document.getElementById('schemeFormMethod');
      const submitBtn = document.getElementById('schemeSubmitBtn');

      const nameInput = document.getElementById('modalSchemeName');
      const styleInput = document.getElementById('modalSchemeStyle');
      const subtitleInput = document.getElementById('modalSchemeSubtitle');
      const sortInput = document.getElementById('modalSchemeOrder');
      const activeInput = document.getElementById('modalSchemeActive');
      const activeLabel = document.getElementById('modalSchemeActiveLabel');

      const storeUrl = @json(route('admin.schemes.store'));

      if (!modal || !form) return;

      const syncActiveLabel = () => {
        if (activeLabel && activeInput) {
          activeLabel.textContent = activeInput.checked ? 'Active' : 'Hidden';
        }
      };

      activeInput?.addEventListener('change', syncActiveLabel);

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
        titleEl.textContent = 'Add Scheme';
        submitBtn.textContent = 'Add Scheme';
        form.action = storeUrl;
        methodInput.disabled = true;
        methodInput.value = 'POST';
        nameInput.value = '';
        if (styleInput) styleInput.value = 'auto';
        if (subtitleInput) subtitleInput.value = '';
        sortInput.value = '0';
        activeInput.checked = true;
        syncActiveLabel();
        openModal();
      });

      document.querySelectorAll('[data-edit-scheme]').forEach((btn) => {
        btn.addEventListener('click', () => {
          const data = JSON.parse(btn.dataset.editScheme || '{}');
          titleEl.textContent = 'Edit Scheme';
          submitBtn.textContent = 'Save Changes';
          form.action = data.update_url || storeUrl;
          methodInput.disabled = false;
          methodInput.value = 'PATCH';
          nameInput.value = data.name || '';
          if (styleInput) styleInput.value = data.design_style || 'auto';
          if (subtitleInput) subtitleInput.value = data.subtitle || '';
          sortInput.value = String(data.sort_order ?? 0);
          activeInput.checked = Boolean(data.is_active);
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

      @if ($errors->any())
        openModal();
      @endif
    });
  </script>
@endpush
