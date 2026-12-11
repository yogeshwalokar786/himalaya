<section class="admin-panel">
  <div class="admin-panel-head">
    <div>
      <h2>SEO &amp; Open Graph</h2>
    </div>
    <span class="admin-seo-pill is-ready">SERP Preview</span>
  </div>

  <!-- Live Google Search Preview -->
  <div class="admin-serp-preview" aria-label="Search Engine Result Preview">
    <span class="admin-serp-label">GOOGLE SEARCH PREVIEW</span>
    <div class="admin-serp-url" id="serpPreviewUrl">{{ $urlPrefix }}{{ old('slug', $model->slug ?: 'your-slug') }}</div>
    <div class="admin-serp-title" id="serpPreviewTitle">{{ old('meta_title', $model->meta_title ?: ($model->title ?? $model->name ?? 'Page Title — Himalaya Infra Projects')) }}</div>
    <div class="admin-serp-desc" id="serpPreviewDesc">{{ old('meta_description', $model->meta_description ?: 'Add a concise meta description (140–160 characters) to improve click-through rate in search results.') }}</div>
  </div>

  <div class="admin-form-grid two-col" style="margin-top: 1.25rem;">
    <div class="admin-field">
      <div class="admin-field-label-row">
        <label for="metaTitle">Meta Title</label>
        <span class="admin-seo-counter" data-counter-for="metaTitle" data-max="60">0 / 60</span>
      </div>
      <input type="text" id="metaTitle" name="meta_title" value="{{ old('meta_title', $model->meta_title) }}" placeholder="Recommended 50–60 characters" />
    </div>

    <div class="admin-field">
      <label for="robotsDirective">Search Engine Indexing (Robots)</label>
      @php $currentRobots = old('robots', $model->robots ?: 'index, follow'); @endphp
      <select id="robotsDirective" name="robots">
        <option value="index, follow" @selected($currentRobots === 'index, follow')>index, follow (Recommended)</option>
        <option value="noindex, follow" @selected($currentRobots === 'noindex, follow')>noindex, follow</option>
        <option value="index, nofollow" @selected($currentRobots === 'index, nofollow')>index, nofollow</option>
        <option value="noindex, nofollow" @selected($currentRobots === 'noindex, nofollow')>noindex, nofollow</option>
      </select>
    </div>

    <div class="admin-field admin-field-span-full">
      <div class="admin-field-label-row">
        <label for="metaDescription">Meta Description</label>
        <span class="admin-seo-counter" data-counter-for="metaDescription" data-max="160">0 / 160</span>
      </div>
      <textarea id="metaDescription" name="meta_description" rows="3" placeholder="Recommended 140–160 characters summarizing this page for search engines">{{ old('meta_description', $model->meta_description) }}</textarea>
    </div>

    <div class="admin-field">
      <label for="metaKeywords">Focus &amp; Meta Keywords</label>
      <input type="text" id="metaKeywords" name="meta_keywords" value="{{ old('meta_keywords', $model->meta_keywords) }}" placeholder="nagpur real estate, himalaya infra, luxury apartments" />
    </div>

    <div class="admin-field">
      <label for="canonicalUrl">Canonical URL</label>
      <input type="url" id="canonicalUrl" name="canonical_url" value="{{ old('canonical_url', $model->canonical_url) }}" placeholder="https://himalayainfra.com/..." />
    </div>

    <div class="admin-field">
      <label for="ogTitle">Open Graph (Social) Title</label>
      <input type="text" id="ogTitle" name="og_title" value="{{ old('og_title', $model->og_title) }}" placeholder="Defaults to Meta Title if blank" />
    </div>

    <div class="admin-field">
      <label for="ogDescription">Open Graph (Social) Description</label>
      <input type="text" id="ogDescription" name="og_description" value="{{ old('og_description', $model->og_description) }}" placeholder="Defaults to Meta Description if blank" />
    </div>

    @if (! empty($showOgImage))
      <div class="admin-field admin-field-span-full">
        <label for="ogImagePath">Open Graph Image</label>
        @php $ogImgVal = old('og_image', $model->og_image); @endphp
        <img
          @if ($ogImgVal) src="{{ asset($ogImgVal) }}" @endif
          alt="Open Graph Preview"
          id="ogImagePreview"
          class="admin-cover-preview admin-og-preview"
          @if (! $ogImgVal) hidden @endif
        />
        <input type="hidden" id="ogImagePath" name="og_image" value="{{ $ogImgVal }}" />
        <div>
          <button type="button" class="btn btn-outline-dark btn-sm" data-fm-target="ogImagePath" data-fm-preview="ogImagePreview" data-fm-type="image">Select / Upload via File Manager</button>
        </div>
      </div>
    @endif
  </div>
</section>
