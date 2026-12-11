@extends('admin.layout')

@section('title', 'Testimonials — Himalaya Infra Admin')
@section('kicker', 'HOMEPAGE')
@section('heading', 'All Testimonials')

@section('content')
  <section class="admin-panel">
    <div class="admin-panel-head">
      <div>
        <h2>All Testimonials ({{ $testimonials->total() }})</h2>
      </div>
      <button type="button" class="btn btn-gold btn-sm" id="openAddTestimonialBtn">+ Add Testimonial</button>
    </div>

    <div class="admin-table-wrap">
      <table class="admin-table">
        <thead>
          <tr>
            <th>Client</th>
            <th>Quote</th>
            <th>Rating</th>
            <th>Order</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($testimonials as $item)
            <tr>
              <td>
                <div class="admin-post-cell">
                  <span style="width: 38px; height: 38px; border-radius: 50%; background: #111318; color: #c59b4f; display: inline-flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.78rem; flex-shrink: 0;">
                    {{ $item->display_initials }}
                  </span>
                  <div>
                    <strong>{{ $item->author_name }}</strong>
                    @if ($item->role_project)
                      <div class="admin-cell-sub">{{ $item->role_project }}</div>
                    @endif
                  </div>
                </div>
              </td>
              <td style="max-width: 360px;">
                <span style="color: #4b5563; font-size: 0.86rem;">
                  {{ \Illuminate\Support\Str::limit($item->quote, 110) }}
                </span>
              </td>
              <td style="color: #c59b4f; white-space: nowrap; font-size: 0.92rem;" title="{{ $item->rating }} out of 5 stars">
                {!! str_repeat('&#9733;', max(1, min(5, (int) $item->rating))) !!}
              </td>
              <td>{{ $item->sort_order }}</td>
              <td>
                <span class="admin-status-pill {{ $item->is_active ? 'is-live' : 'is-draft' }}">
                  {{ $item->is_active ? 'Active' : 'Hidden' }}
                </span>
              </td>
              <td>
                @php
                  $editPayload = [
                    'update_url' => route('admin.testimonials.update', $item),
                    'author_name' => $item->author_name,
                    'role_project' => $item->role_project,
                    'author_initials' => $item->author_initials,
                    'rating' => $item->rating,
                    'sort_order' => $item->sort_order,
                    'is_active' => $item->is_active,
                    'quote' => $item->quote,
                  ];
                @endphp
                <div class="admin-row-actions">
                  <button
                    type="button"
                    class="btn btn-outline-dark btn-sm"
                    data-edit-testimonial="{{ json_encode($editPayload) }}"
                  >
                    Edit
                  </button>
                  <form method="POST" action="{{ route('admin.testimonials.destroy', $item) }}" onsubmit="return confirm('Delete testimonial from {{ addslashes($item->author_name) }}?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger-outline btn-sm">Delete</button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" style="text-align: center; color: #6b7280; padding: 2rem;">
                No testimonials added yet. Click <strong>+ Add Testimonial</strong> to create one.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
    {{ $testimonials->links('partials.pagination') }}
  </section>

  <!-- ADD / EDIT TESTIMONIAL MODAL -->
  <div class="admin-fm-modal" id="testimonialModal" hidden aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="testimonialModalTitle">
    <div class="admin-fm-modal-backdrop" id="testimonialModalBackdrop"></div>
    <div class="admin-fm-modal-dialog" style="max-width: 640px;">
      <div class="admin-fm-modal-head">
        <div>
          <h3 id="testimonialModalTitle">Add Testimonial</h3>
        </div>
        <button type="button" class="admin-fm-modal-close" id="testimonialModalClose" aria-label="Close">&times;</button>
      </div>

      <form method="POST" action="{{ route('admin.testimonials.store') }}" id="testimonialForm" class="admin-form-grid" style="margin-top: 0.75rem;">
        @csrf
        <input type="hidden" name="_method" id="testimonialFormMethod" value="POST" disabled />

        <div class="admin-field">
          <label for="modalAuthorName">Client / Homeowner Name *</label>
          <input type="text" id="modalAuthorName" name="author_name" value="{{ old('author_name') }}" placeholder="e.g. Rajesh &amp; Sneha Deshmukh" required />
        </div>

        <div class="admin-field">
          <label for="modalRoleProject">Role &amp; Project</label>
          <input type="text" id="modalRoleProject" name="role_project" value="{{ old('role_project') }}" placeholder="e.g. Homeowners · Himalaya Empire" />
        </div>

        <div class="admin-field">
          <label for="modalInitials">Initials (optional)</label>
          <input type="text" id="modalInitials" name="author_initials" value="{{ old('author_initials') }}" maxlength="8" placeholder="Auto from name (e.g. RD)" />
        </div>

        <div class="admin-field">
          <label for="modalRating">Rating (Stars)</label>
          <select id="modalRating" name="rating">
            @for ($r = 5; $r >= 1; $r--)
              <option value="{{ $r }}" {{ (int) old('rating', 5) === $r ? 'selected' : '' }}>{{ $r }} {{ $r === 1 ? 'Star' : 'Stars' }}</option>
            @endfor
          </select>
        </div>

        <div class="admin-field">
          <label for="modalSortOrder">Sort Order</label>
          <input type="number" id="modalSortOrder" name="sort_order" value="{{ old('sort_order', 0) }}" min="0" />
        </div>

        <div class="admin-field" style="justify-content: flex-end;">
          <label class="admin-switch" style="margin-top: 1.35rem;">
            <input type="checkbox" id="modalIsActive" name="is_active" value="1" checked />
            <span id="modalIsActiveLabel">Active</span>
          </label>
        </div>

        <div class="admin-field admin-field-span-full">
          <label for="modalQuote">Testimonial Quote *</label>
          <textarea id="modalQuote" name="quote" rows="4" placeholder="Write the homeowner or investor testimonial..." required>{{ old('quote') }}</textarea>
        </div>

        <div class="admin-field admin-field-span-full" style="display: flex; justify-content: flex-end; gap: 0.6rem; margin-top: 0.25rem;">
          <button type="button" class="btn btn-outline-dark btn-sm" id="testimonialModalCancel">Cancel</button>
          <button type="submit" class="btn btn-gold btn-sm" id="testimonialSubmitBtn">Save Testimonial</button>
        </div>
      </form>
    </div>
  </div>
@endsection

@push('scripts')
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const modal = document.getElementById('testimonialModal');
      const backdrop = document.getElementById('testimonialModalBackdrop');
      const closeBtn = document.getElementById('testimonialModalClose');
      const cancelBtn = document.getElementById('testimonialModalCancel');
      const addBtn = document.getElementById('openAddTestimonialBtn');
      const titleEl = document.getElementById('testimonialModalTitle');
      const form = document.getElementById('testimonialForm');
      const methodInput = document.getElementById('testimonialFormMethod');
      const submitBtn = document.getElementById('testimonialSubmitBtn');

      const authorInput = document.getElementById('modalAuthorName');
      const roleInput = document.getElementById('modalRoleProject');
      const initialsInput = document.getElementById('modalInitials');
      const ratingInput = document.getElementById('modalRating');
      const sortInput = document.getElementById('modalSortOrder');
      const activeInput = document.getElementById('modalIsActive');
      const activeLabel = document.getElementById('modalIsActiveLabel');
      const quoteInput = document.getElementById('modalQuote');

      const storeUrl = @json(route('admin.testimonials.store'));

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
        titleEl.textContent = 'Add Testimonial';
        submitBtn.textContent = 'Add Testimonial';
        form.action = storeUrl;
        methodInput.disabled = true;
        methodInput.value = 'POST';
        authorInput.value = '';
        roleInput.value = '';
        initialsInput.value = '';
        ratingInput.value = '5';
        sortInput.value = '0';
        activeInput.checked = true;
        syncActiveLabel();
        quoteInput.value = '';
        openModal();
      });

      document.querySelectorAll('[data-edit-testimonial]').forEach((btn) => {
        btn.addEventListener('click', () => {
          const data = JSON.parse(btn.dataset.editTestimonial || '{}');
          titleEl.textContent = 'Edit Testimonial';
          submitBtn.textContent = 'Save Changes';
          form.action = data.update_url || storeUrl;
          methodInput.disabled = false;
          methodInput.value = 'PATCH';
          authorInput.value = data.author_name || '';
          roleInput.value = data.role_project || '';
          initialsInput.value = data.author_initials || '';
          ratingInput.value = String(data.rating || 5);
          sortInput.value = String(data.sort_order ?? 0);
          activeInput.checked = Boolean(data.is_active);
          syncActiveLabel();
          quoteInput.value = data.quote || '';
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
