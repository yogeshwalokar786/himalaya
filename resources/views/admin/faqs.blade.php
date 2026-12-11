@extends('admin.layout')

@section('title', 'FAQs — Himalaya Infra Admin')
@section('kicker', 'HELP CENTER')
@section('heading', 'Frequently Asked Questions')

@section('content')
  <section class="admin-panel">
    <div class="admin-panel-head">
      <div>
        <h2>All FAQs ({{ $faqs->total() }})</h2>
      </div>
      <button type="button" class="btn btn-gold btn-sm" id="openAddFaqBtn">+ Add FAQ</button>
    </div>

    <div class="admin-table-wrap">
      <table class="admin-table">
        <thead>
          <tr>
            <th>Question</th>
            <th>Category</th>
            <th>Order</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($faqs as $faq)
            <tr>
              <td style="max-width: 440px;">
                <strong>{{ $faq->question }}</strong>
                <div class="admin-cell-sub">{{ \Illuminate\Support\Str::limit(strip_tags($faq->answer), 95) }}</div>
              </td>
              <td>{{ $faq->category }}</td>
              <td>{{ $faq->sort_order }}</td>
              <td>
                <span class="admin-status-pill {{ $faq->is_active ? 'is-live' : 'is-draft' }}">
                  {{ $faq->is_active ? 'Active' : 'Hidden' }}
                </span>
              </td>
              <td>
                @php
                  $editPayload = [
                    'update_url' => route('admin.faqs.update', $faq),
                    'category' => $faq->category,
                    'question' => $faq->question,
                    'answer' => $faq->answer,
                    'sort_order' => $faq->sort_order,
                    'is_active' => $faq->is_active,
                  ];
                @endphp
                <div class="admin-row-actions">
                  <button
                    type="button"
                    class="btn btn-outline-dark btn-sm"
                    data-edit-faq="{{ json_encode($editPayload) }}"
                  >
                    Edit
                  </button>
                  <form method="POST" action="{{ route('admin.faqs.destroy', $faq) }}" onsubmit="return confirm('Delete this FAQ?');">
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
                No FAQs added yet. Click <strong>+ Add FAQ</strong> to create one.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
    {{ $faqs->links('partials.pagination') }}
  </section>

  <!-- ADD / EDIT FAQ MODAL -->
  <div class="admin-fm-modal" id="faqModal" hidden aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="faqModalTitle">
    <div class="admin-fm-modal-backdrop" id="faqModalBackdrop"></div>
    <div class="admin-fm-modal-dialog" style="max-width: 640px;">
      <div class="admin-fm-modal-head">
        <div>
          <h3 id="faqModalTitle">Add FAQ</h3>
        </div>
        <button type="button" class="admin-fm-modal-close" id="faqModalClose" aria-label="Close">&times;</button>
      </div>

      <form method="POST" action="{{ route('admin.faqs.store') }}" id="faqForm" class="admin-form-grid" style="margin-top: 0.75rem;">
        @csrf
        <input type="hidden" name="_method" id="faqFormMethod" value="POST" disabled />

        <div class="admin-field">
          <label for="modalFaqCategory">Category *</label>
          <input type="text" id="modalFaqCategory" name="category" list="faqCategorySuggestions" value="{{ old('category', 'Booking') }}" placeholder="e.g. Booking, Legal & RERA, Finance" required />
          <datalist id="faqCategorySuggestions">
            <option value="Booking"></option>
            <option value="Legal & RERA"></option>
            <option value="Finance"></option>
            <option value="NRI & Resale"></option>
            <option value="General"></option>
          </datalist>
        </div>

        <div class="admin-field">
          <label for="modalFaqOrder">Sort Order</label>
          <input type="number" id="modalFaqOrder" name="sort_order" value="{{ old('sort_order', 0) }}" min="0" />
        </div>

        <div class="admin-field admin-field-span-full">
          <label for="modalFaqQuestion">Question *</label>
          <input type="text" id="modalFaqQuestion" name="question" value="{{ old('question') }}" placeholder="Enter the frequently asked question..." required />
        </div>

        <div class="admin-field admin-field-span-full">
          <label for="modalFaqAnswer">Answer *</label>
          <textarea id="modalFaqAnswer" name="answer" rows="4" placeholder="Write a clear, helpful answer..." required>{{ old('answer') }}</textarea>
        </div>

        <div class="admin-field admin-field-span-full" style="display: flex; align-items: center; justify-content: space-between; gap: 0.75rem; flex-wrap: wrap;">
          <label class="admin-switch">
            <input type="checkbox" id="modalFaqActive" name="is_active" value="1" checked />
            <span id="modalFaqActiveLabel">Active</span>
          </label>
          <div style="display: flex; gap: 0.6rem;">
            <button type="button" class="btn btn-outline-dark btn-sm" id="faqModalCancel">Cancel</button>
            <button type="submit" class="btn btn-gold btn-sm" id="faqSubmitBtn">Add FAQ</button>
          </div>
        </div>
      </form>
    </div>
  </div>
@endsection

@push('scripts')
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const modal = document.getElementById('faqModal');
      const backdrop = document.getElementById('faqModalBackdrop');
      const closeBtn = document.getElementById('faqModalClose');
      const cancelBtn = document.getElementById('faqModalCancel');
      const addBtn = document.getElementById('openAddFaqBtn');
      const titleEl = document.getElementById('faqModalTitle');
      const form = document.getElementById('faqForm');
      const methodInput = document.getElementById('faqFormMethod');
      const submitBtn = document.getElementById('faqSubmitBtn');

      const catInput = document.getElementById('modalFaqCategory');
      const sortInput = document.getElementById('modalFaqOrder');
      const questionInput = document.getElementById('modalFaqQuestion');
      const answerInput = document.getElementById('modalFaqAnswer');
      const activeInput = document.getElementById('modalFaqActive');
      const activeLabel = document.getElementById('modalFaqActiveLabel');

      const storeUrl = @json(route('admin.faqs.store'));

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
        titleEl.textContent = 'Add FAQ';
        submitBtn.textContent = 'Add FAQ';
        form.action = storeUrl;
        methodInput.disabled = true;
        methodInput.value = 'POST';
        catInput.value = 'Booking';
        sortInput.value = '0';
        questionInput.value = '';
        answerInput.value = '';
        activeInput.checked = true;
        syncActiveLabel();
        openModal();
      });

      document.querySelectorAll('[data-edit-faq]').forEach((btn) => {
        btn.addEventListener('click', () => {
          const data = JSON.parse(btn.dataset.editFaq || '{}');
          titleEl.textContent = 'Edit FAQ';
          submitBtn.textContent = 'Save Changes';
          form.action = data.update_url || storeUrl;
          methodInput.disabled = false;
          methodInput.value = 'PATCH';
          catInput.value = data.category || 'General';
          sortInput.value = String(data.sort_order ?? 0);
          questionInput.value = data.question || '';
          answerInput.value = data.answer || '';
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
