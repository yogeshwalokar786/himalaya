@extends('admin.layout')

@php
  $isEdit = $category->exists;
@endphp

@section('title', ($isEdit ? 'Edit Category' : 'Add Blog Category') . ' — Himalaya Infra Admin')
@section('kicker', 'ARTICLES & POSTS')
@section('heading', $isEdit ? 'Edit Blog Category' : 'Add Blog Category')

@push('head')
  <link href="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote-lite.min.css" rel="stylesheet" />
@endpush

@section('content')
  <div class="admin-form-topbar">
    <a href="{{ route('admin.blog-categories.index') }}" class="btn btn-outline-dark btn-sm">&larr; Back to Categories</a>
  </div>

  <form
    method="POST"
    action="{{ $isEdit ? route('admin.blog-categories.update', $category) : route('admin.blog-categories.store') }}"
    id="categoryEditorForm"
    class="admin-editor-layout"
  >
    @csrf
    @if ($isEdit)
      @method('PUT')
    @endif

    <!-- LEFT MAIN COLUMN -->
    <div class="admin-editor-main">
      <section class="admin-panel">
        <div class="admin-panel-head">
          <div>
            <h2>Category Details</h2>
          </div>
        </div>

        <div class="admin-form-grid two-col">
          <div class="admin-field">
            <label for="catNameInput">Category Name</label>
            <input type="text" id="catNameInput" name="name" value="{{ old('name', $category->name) }}" required placeholder="e.g., Nagpur Real Estate" />
          </div>

          <div class="admin-field">
            <label for="catSlugInput">URL Slug</label>
            <input type="text" id="catSlugInput" name="slug" value="{{ old('slug', $category->slug) }}" placeholder="auto-generated-from-name" />
          </div>

          <div class="admin-field admin-field-span-full">
            <label for="catDescEditor">Category Description</label>
            <textarea id="catDescEditor" name="description" rows="6">{!! old('description', $category->description) !!}</textarea>
          </div>
        </div>
      </section>

      @include('admin.partials.seo-fields', [
        'model' => $category,
        'urlPrefix' => 'himalayainfra.com/blogs/category/',
        'showOgImage' => false,
      ])
    </div>

    <!-- RIGHT SIDEBAR COLUMN -->
    <aside class="admin-editor-aside">
      <section class="admin-panel">
        <div class="admin-panel-head">
          <div>
            <h2>Visibility</h2>
          </div>
        </div>

        <div class="admin-aside-stack">
          <div class="admin-field">
            <label for="catStatusSelect">Category Status</label>
            @php $isActive = old('is_active', $category->is_active ? '1' : '0'); @endphp
            <select id="catStatusSelect" name="is_active">
              <option value="1" @selected($isActive == '1')>Active (Visible)</option>
              <option value="0" @selected($isActive == '0')>Hidden</option>
            </select>
          </div>

          <button type="submit" class="btn btn-gold btn-full">
            {{ $isEdit ? 'Update Category' : 'Create Category' }}
          </button>
        </div>
      </section>
    </aside>
  </form>
@endsection

@push('scripts')
  <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote-lite.min.js"></script>
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const catEditorEl = document.getElementById('catDescEditor');
      if (window.jQuery && jQuery.fn.summernote && catEditorEl) {
        const FmButton = function (context) {
          const ui = jQuery.summernote.ui;
          return ui.button({
            contents: '<span style="font-weight:600;font-size:12px;">&#128247; Media</span>',
            tooltip: 'Insert Image from File Manager',
            click: function () {
              if (typeof window.openFileManagerPicker === 'function') {
                window.openFileManagerPicker((file) => {
                  context.invoke('editor.insertImage', file.url, file.name);
                });
              }
            }
          }).render();
        };

        jQuery(catEditorEl).summernote({
          height: 200,
          placeholder: 'Write a detailed category description...',
          styleTags: ['p', 'blockquote', 'h2', 'h3', 'h4'],
          toolbar: [
            ['style', ['style']],
            ['font', ['bold', 'italic', 'underline', 'clear']],
            ['color', ['color']],
            ['para', ['ul', 'ol', 'paragraph']],
            ['insert', ['link', 'fmImage']],
            ['view', ['codeview', 'undo', 'redo']]
          ],
          buttons: {
            fmImage: FmButton
          }
        });
      }

      const nameInput = document.getElementById('catNameInput');
      const slugInput = document.getElementById('catSlugInput');
      const metaTitleInput = document.getElementById('metaTitle');
      const metaDescInput = document.getElementById('metaDescription');
      const serpUrl = document.getElementById('serpPreviewUrl');
      const serpTitle = document.getElementById('serpPreviewTitle');
      const serpDesc = document.getElementById('serpPreviewDesc');

      let slugTouched = Boolean(slugInput?.value.trim());
      const toSlug = (v) => v.toLowerCase().trim().replace(/[^a-z0-9\s-]/g, '').replace(/\s+/g, '-').replace(/-+/g, '-');

      if (slugInput) {
        slugInput.addEventListener('input', () => {
          slugTouched = slugInput.value.trim().length > 0;
          if (serpUrl) serpUrl.textContent = 'himalayainfra.com/blogs/category/' + (slugInput.value.trim() || 'your-slug');
        });
      }

      if (nameInput) {
        nameInput.addEventListener('input', () => {
          if (!slugTouched && slugInput) {
            slugInput.value = toSlug(nameInput.value);
            if (serpUrl) serpUrl.textContent = 'himalayainfra.com/blogs/category/' + (slugInput.value || 'your-slug');
          }
          if (serpTitle && (!metaTitleInput || !metaTitleInput.value.trim())) {
            serpTitle.textContent = nameInput.value.trim() || 'Category Title — Himalaya Infra Projects';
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
            serpTitle.textContent = el.value.trim() || nameInput?.value.trim() || 'Category Title — Himalaya Infra Projects';
          }
          if (el === metaDescInput && serpDesc) {
            serpDesc.textContent = el.value.trim() || 'Add a concise meta description (140–160 characters) to improve click-through rate in search results.';
          }
        });
      });
    });
  </script>
@endpush
