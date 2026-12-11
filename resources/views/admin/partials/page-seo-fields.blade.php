@php
  $prefix = "seo_{$pageKey}_";
  $mTitle = old("seo.{$pageKey}.meta_title", $settings[$prefix . 'meta_title'] ?? '');
  $mDesc = old("seo.{$pageKey}.meta_description", $settings[$prefix . 'meta_description'] ?? '');
  $mKeys = old("seo.{$pageKey}.meta_keywords", $settings[$prefix . 'meta_keywords'] ?? '');
  $mCanon = old("seo.{$pageKey}.canonical_url", $settings[$prefix . 'canonical_url'] ?? '');
  $mRobots = old("seo.{$pageKey}.robots", ($settings[$prefix . 'robots'] ?? '') ?: 'index, follow');
  $ogTitle = old("seo.{$pageKey}.og_title", $settings[$prefix . 'og_title'] ?? '');
  $ogDesc = old("seo.{$pageKey}.og_description", $settings[$prefix . 'og_description'] ?? '');
  $ogImg = old("seo.{$pageKey}.og_image", $settings[$prefix . 'og_image'] ?? '');
  $safeId = str_replace('-', '_', $pageKey);
@endphp

<div class="admin-form-grid two-col">
  <div class="admin-field">
    <label for="seo_{{ $safeId }}_title">Meta Title</label>
    <input type="text" id="seo_{{ $safeId }}_title" name="seo[{{ $pageKey }}][meta_title]" value="{{ $mTitle }}" placeholder="{{ $pageMeta['default_title'] }}" />
  </div>

  <div class="admin-field">
    <label for="seo_{{ $safeId }}_robots">Robots</label>
    <select id="seo_{{ $safeId }}_robots" name="seo[{{ $pageKey }}][robots]">
      <option value="index, follow" @selected($mRobots === 'index, follow')>index, follow (Recommended)</option>
      <option value="noindex, follow" @selected($mRobots === 'noindex, follow')>noindex, follow</option>
      <option value="index, nofollow" @selected($mRobots === 'index, nofollow')>index, nofollow</option>
      <option value="noindex, nofollow" @selected($mRobots === 'noindex, nofollow')>noindex, nofollow</option>
    </select>
  </div>

  <div class="admin-field admin-field-span-full">
    <label for="seo_{{ $safeId }}_desc">Meta Description</label>
    <textarea id="seo_{{ $safeId }}_desc" name="seo[{{ $pageKey }}][meta_description]" rows="2" placeholder="{{ $pageMeta['default_desc'] }}">{{ $mDesc }}</textarea>
  </div>

  <div class="admin-field">
    <label for="seo_{{ $safeId }}_keys">Meta Keywords</label>
    <input type="text" id="seo_{{ $safeId }}_keys" name="seo[{{ $pageKey }}][meta_keywords]" value="{{ $mKeys }}" placeholder="nagpur real estate, himalaya infra..." />
  </div>

  <div class="admin-field">
    <label for="seo_{{ $safeId }}_canon">Canonical URL (optional)</label>
    <input type="url" id="seo_{{ $safeId }}_canon" name="seo[{{ $pageKey }}][canonical_url]" value="{{ $mCanon }}" placeholder="{{ url($pageMeta['url']) }}" />
  </div>

  <div class="admin-field">
    <label for="seo_{{ $safeId }}_og_title">Open Graph Title (optional)</label>
    <input type="text" id="seo_{{ $safeId }}_og_title" name="seo[{{ $pageKey }}][og_title]" value="{{ $ogTitle }}" placeholder="Defaults to Meta Title" />
  </div>

  <div class="admin-field">
    <label for="seo_{{ $safeId }}_og_desc">Open Graph Description (optional)</label>
    <input type="text" id="seo_{{ $safeId }}_og_desc" name="seo[{{ $pageKey }}][og_description]" value="{{ $ogDesc }}" placeholder="Defaults to Meta Description" />
  </div>

  @php
    $ogImgExists = $ogImg && \Illuminate\Support\Facades\File::exists(public_path($ogImg));
  @endphp
  <div class="admin-field admin-field-span-full">
    <label>Open Graph Share Image (optional)</label>
    <div style="display: flex; align-items: center; gap: 0.75rem; flex-wrap: wrap;">
      <img
        @if ($ogImgExists) src="{{ asset($ogImg) }}" @endif
        alt="OG preview"
        id="seo_{{ $safeId }}_og_preview"
        style="width: 96px; height: 54px; object-fit: cover; border-radius: 6px; border: 1px solid #e5e7eb;"
        onerror="this.hidden=true;"
        @if (! $ogImgExists) hidden @endif
      />
      <button type="button" class="btn btn-outline-dark btn-sm" data-fm-target="seo_{{ $safeId }}_og_path" data-fm-preview="seo_{{ $safeId }}_og_preview" data-fm-type="image">
        Select / Upload via File Manager
      </button>
      <button type="button" class="btn btn-danger-outline btn-sm" data-clear-setting="seo_{{ $safeId }}_og_path" data-clear-preview="seo_{{ $safeId }}_og_preview" @if (! $ogImgExists) hidden @endif>
        Remove
      </button>
    </div>
    <input type="hidden" id="seo_{{ $safeId }}_og_path" name="seo[{{ $pageKey }}][og_image]" value="{{ $ogImg }}" />
  </div>
</div>
