@extends('admin.layout')

@php
  $isEdit = $blog->exists;
@endphp

@section('title', ($isEdit ? 'Edit Blog' : 'Add New Blog') . ' — Himalaya Infra Admin')
@section('kicker', 'ARTICLES & POSTS')
@section('heading', $isEdit ? 'Edit Article' : 'Add New Article')

@push('head')
  <link href="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote-lite.min.css" rel="stylesheet" />
@endpush

@section('content')
  <div class="admin-form-topbar">
    <a href="{{ route('admin.blogs.index') }}" class="btn btn-outline-dark btn-sm">&larr; Back to All Blogs</a>
  </div>

  <form
    method="POST"
    action="{{ $isEdit ? route('admin.blogs.update', $blog) : route('admin.blogs.store') }}"
    enctype="multipart/form-data"
    id="blogEditorForm"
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
            <h2>Article Content</h2>
          </div>
        </div>

        <div class="admin-form-grid two-col">
          <div class="admin-field admin-field-span-full">
            <label for="blogTitleInput">Article Title</label>
            <input type="text" id="blogTitleInput" name="title" value="{{ old('title', $blog->title) }}" required placeholder="e.g., Why Wardha Road Is Nagpur's Fastest-Growing Corridor" />
          </div>

          <div class="admin-field admin-field-span-full">
            <label for="blogSlugInput">URL Slug</label>
            <input type="text" id="blogSlugInput" name="slug" value="{{ old('slug', $blog->slug) }}" placeholder="auto-generated-from-title" />
          </div>

          <div class="admin-field admin-field-span-full">
            <label for="blogExcerptInput">Short Excerpt</label>
            <textarea id="blogExcerptInput" name="excerpt" rows="2" placeholder="Brief 1–2 sentence summary shown on blog cards">{{ old('excerpt', $blog->excerpt) }}</textarea>
          </div>

          <div class="admin-field admin-field-span-full">
            <label for="blogContentEditor">Article Body</label>
            <textarea id="blogContentEditor" name="content" rows="12">{!! old('content', $blog->content) !!}</textarea>
            <div class="admin-editor-stats">
              <span id="blogWordCount">0 words</span>
              <span id="blogReadTimePreview">~1 min read</span>
            </div>
          </div>
        </div>
      </section>

      @include('admin.partials.seo-fields', [
        'model' => $blog,
        'urlPrefix' => 'himalayainfra.com/blogs/',
        'showOgImage' => true,
      ])
    </div>

    <!-- RIGHT SIDEBAR COLUMN -->
    <aside class="admin-editor-aside">
      <section class="admin-panel">
        <div class="admin-panel-head">
          <div>
            <h2>Publishing</h2>
          </div>
        </div>

        <div class="admin-aside-stack">
          <div class="admin-field">
            <label for="blogStatusSelect">Publish Status</label>
            @php $isPublished = old('is_published', $blog->is_published ? '1' : '0'); @endphp
            <select id="blogStatusSelect" name="is_published">
              <option value="1" @selected($isPublished == '1')>Published</option>
              <option value="0" @selected($isPublished == '0')>Draft</option>
            </select>
          </div>

          <div class="admin-field">
            <label for="blogCategorySelect">Category</label>
            <select id="blogCategorySelect" name="blog_category_id">
              <option value="">Uncategorized</option>
              @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected(old('blog_category_id', $blog->blog_category_id) == $category->id)>
                  {{ $category->name }}
                </option>
              @endforeach
            </select>
          </div>

          <div class="admin-field">
            <label for="blogAuthorInput">Author Name</label>
            <input type="text" id="blogAuthorInput" name="author_name" value="{{ old('author_name', $blog->author_name) }}" placeholder="Editorial Team" />
          </div>

          <button type="submit" class="btn btn-gold btn-full">
            {{ $isEdit ? 'Update Article' : 'Publish Article' }}
          </button>
        </div>
      </section>

      <section class="admin-panel">
        <div class="admin-panel-head">
          <div>
            <h2>Featured Cover Image</h2>
          </div>
        </div>

        <div class="admin-aside-stack">
          <img
            @if ($blog->image) src="{{ asset($blog->image) }}" @endif
            alt="{{ $blog->image_alt ?: ($blog->title ?: 'Cover image preview') }}"
            id="blogCoverPreview"
            class="admin-cover-preview"
            @if (! $blog->image) hidden @endif
          />

          <button type="button" class="btn btn-outline-dark btn-full btn-sm" data-fm-target="blogImagePath" data-fm-preview="blogCoverPreview">
            Select / Upload via File Manager
          </button>

          <input type="hidden" id="blogImagePath" name="image" value="{{ old('image', $blog->image) }}" />

          <div class="admin-field">
            <label for="blogImageAlt">Image Alt Text</label>
            <input type="text" id="blogImageAlt" name="image_alt" value="{{ old('image_alt', $blog->image_alt) }}" placeholder="Descriptive alt text for accessibility & SEO" />
          </div>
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
      const editorEl = document.getElementById('blogContentEditor');
      const wordCountEl = document.getElementById('blogWordCount');
      const readTimeEl = document.getElementById('blogReadTimePreview');

      const updateEditorStats = (html) => {
        const tmp = document.createElement('div');
        tmp.innerHTML = html || '';
        const text = (tmp.textContent || tmp.innerText || '').trim();
        const words = text ? text.split(/\s+/).length : 0;
        const mins = Math.max(1, Math.ceil(words / 200));
        if (wordCountEl) wordCountEl.textContent = `${words} words`;
        if (readTimeEl) readTimeEl.textContent = `~${mins} min read`;
      };

      if (window.jQuery && jQuery.fn.summernote && editorEl) {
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

        jQuery(editorEl).summernote({
          height: 360,
          placeholder: 'Write your full article content here...',
          styleTags: ['p', 'blockquote', 'pre', 'h2', 'h3', 'h4', 'h5'],
          toolbar: [
            ['style', ['style']],
            ['font', ['bold', 'italic', 'underline', 'strikethrough', 'clear']],
            ['fontsize', ['fontsize']],
            ['color', ['color']],
            ['para', ['ul', 'ol', 'paragraph', 'height']],
            ['table', ['table']],
            ['insert', ['link', 'fmImage', 'video', 'hr']],
            ['view', ['fullscreen', 'codeview', 'undo', 'redo']]
          ],
          buttons: {
            fmImage: FmButton
          },
          callbacks: {
            onInit: function () {
              updateEditorStats(jQuery(editorEl).summernote('code'));
            },
            onChange: function (contents) {
              updateEditorStats(contents);
            }
          }
        });
      }

      const titleInput = document.getElementById('blogTitleInput');
      const slugInput = document.getElementById('blogSlugInput');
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
          if (serpUrl) serpUrl.textContent = 'himalayainfra.com/blogs/' + (slugInput.value.trim() || 'your-slug');
        });
      }

      if (titleInput) {
        titleInput.addEventListener('input', () => {
          if (!slugTouched && slugInput) {
            slugInput.value = toSlug(titleInput.value);
            if (serpUrl) serpUrl.textContent = 'himalayainfra.com/blogs/' + (slugInput.value || 'your-slug');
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
