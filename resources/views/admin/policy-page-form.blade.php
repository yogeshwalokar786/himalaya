@extends('admin.layout')

@php
  $isEdit = $page->exists;
@endphp

@section('title', ($isEdit ? 'Edit Policy Page' : 'Add Policy Page') . ' — Himalaya Infra Admin')
@section('kicker', 'LEGAL')
@section('heading', $isEdit ? 'Edit: ' . $page->title : 'Add Policy Page')

@push('head')
  <link href="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote-lite.min.css" rel="stylesheet" />
@endpush

@section('content')
  <div class="admin-form-topbar">
    <a href="{{ route('admin.policy-pages.index') }}" class="btn btn-outline-dark btn-sm">&larr; Back to Policy Pages</a>
  </div>

  <form
    method="POST"
    action="{{ $isEdit ? route('admin.policy-pages.update', $page) : route('admin.policy-pages.store') }}"
    class="admin-editor-layout"
  >
    @csrf
    @if ($isEdit)
      @method('PUT')
    @endif

    <div class="admin-editor-main">
      <section class="admin-panel">
        <div class="admin-panel-head"><div><h2>Page Content</h2></div></div>

        <div class="admin-form-grid">
          <div class="admin-field">
            <label for="polTitle">Page Title *</label>
            <input type="text" id="polTitle" name="title" value="{{ old('title', $page->title) }}" placeholder="e.g. Privacy Policy" required />
          </div>

          <div class="admin-field">
            <label for="polSlug">URL Slug</label>
            <input type="text" id="polSlug" name="slug" value="{{ old('slug', $page->slug) }}" placeholder="e.g. privacy-policy" />
          </div>

          <div class="admin-field admin-field-span-full">
            <label for="polSubtitle">Subtitle (optional)</label>
            <input type="text" id="polSubtitle" name="subtitle" value="{{ old('subtitle', $page->subtitle) }}" placeholder="Short summary shown in hero banner..." />
          </div>

          <div class="admin-field admin-field-span-full">
            <label for="polContentEditor">Policy Content</label>
            <textarea id="polContentEditor" name="content" rows="14">{!! old('content', $page->content) !!}</textarea>
          </div>
        </div>
      </section>

      @include('admin.partials.seo-fields', [
        'model' => $page,
        'urlPrefix' => 'himalayainfra.com/policy/',
      ])
    </div>

    <aside class="admin-editor-aside">
      <section class="admin-panel">
        <div class="admin-panel-head"><div><h2>Publish</h2></div></div>
        <div class="admin-aside-stack">
          <div class="admin-field">
            <label for="polOrder">Sort Order</label>
            <input type="number" id="polOrder" name="sort_order" value="{{ old('sort_order', $page->sort_order ?? 0) }}" min="0" />
          </div>

          <label class="admin-switch">
            <input type="checkbox" name="show_in_footer" value="1" {{ old('show_in_footer', $page->show_in_footer) ? 'checked' : '' }} />
            <span>Show in Footer</span>
          </label>

          <label class="admin-switch">
            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $page->is_active) ? 'checked' : '' }} />
            <span>{{ old('is_active', $page->is_active) ? 'Active' : 'Hidden' }}</span>
          </label>

          <button type="submit" class="btn btn-gold btn-full">{{ $isEdit ? 'Update Policy Page' : 'Save Policy Page' }}</button>
        </div>
      </section>
    </aside>
  </form>
@endsection

@push('scripts')
  <script src="https://code.jquery.com/jquery-3.7.1.min.js" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote-lite.min.js"></script>
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const editorEl = document.getElementById('polContentEditor');
      if (window.jQuery && jQuery.fn.summernote && editorEl) {
        jQuery(editorEl).summernote({
          height: 360,
          placeholder: 'Write the policy or legal page content here...',
          styleTags: ['p', 'blockquote', 'h2', 'h3', 'h4'],
          toolbar: [
            ['style', ['style']],
            ['font', ['bold', 'italic', 'underline', 'clear']],
            ['para', ['ul', 'ol', 'paragraph']],
            ['table', ['table']],
            ['insert', ['link', 'hr']],
            ['view', ['fullscreen', 'codeview', 'undo', 'redo']]
          ]
        });
      }

      const titleInput = document.getElementById('polTitle');
      const slugInput = document.getElementById('polSlug');
      const metaTitleInput = document.getElementById('metaTitle');
      const metaDescInput = document.getElementById('metaDescription');
      const serpUrl = document.getElementById('serpPreviewUrl');
      const serpTitle = document.getElementById('serpPreviewTitle');
      const serpDesc = document.getElementById('serpPreviewDesc');

      if (titleInput && slugInput) {
        let manual = slugInput.value.trim() !== '';
        slugInput.addEventListener('input', () => {
          manual = slugInput.value.trim() !== '';
          if (serpUrl) serpUrl.textContent = 'himalayainfra.com/policy/' + (slugInput.value || 'your-slug');
        });
        titleInput.addEventListener('input', () => {
          if (!manual) {
            slugInput.value = titleInput.value.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '');
            if (serpUrl) serpUrl.textContent = 'himalayainfra.com/policy/' + (slugInput.value || 'your-slug');
          }
          if (serpTitle && (!metaTitleInput || !metaTitleInput.value.trim())) {
            serpTitle.textContent = titleInput.value.trim() || 'Page Title — Himalaya Infra Projects';
          }
        });
      }

      const updateCounter = (input) => {
        const counter = document.querySelector(`[data-counter-for="${input.id}"]`);
        if (!counter) return;
        const max = Number(counter.dataset.max || 60);
        const len = input.value.length;
        counter.textContent = `${len} / ${max}`;
        counter.classList.toggle('is-over', len > max);
      };

      [metaTitleInput, metaDescInput].forEach((el) => {
        if (!el) return;
        updateCounter(el);
        el.addEventListener('input', () => {
          updateCounter(el);
          if (el === metaTitleInput && serpTitle) {
            serpTitle.textContent = el.value.trim() || titleInput?.value.trim() || 'Page Title — Himalaya Infra Projects';
          }
          if (el === metaDescInput && serpDesc) {
            serpDesc.textContent = el.value.trim() || 'Add a concise meta description (140–160 characters) to improve click-through rate in search results.';
          }
        });
      });
    });
  </script>
@endpush
