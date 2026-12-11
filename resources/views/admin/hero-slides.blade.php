@extends('admin.layout')

@section('title', 'Hero Video & Banner Slider — Himalaya Infra Admin')
@section('kicker', 'HOMEPAGE HERO')
@section('heading', 'Video & Banner Slider')

@section('content')
  @if ($migrationMissing)
    <div class="admin-auth-alert" role="alert">
      Database table <code>hero_slides</code> is not created yet. Run <code>php artisan migrate</code> or import the updated <code>database.sql</code>.
    </div>
  @endif

  <!-- ADD NEW SLIDE (VIDEO OR BANNER) -->
  <section class="admin-panel">
    <div class="admin-panel-head">
      <div>
        <h2>Add Slide</h2>
        <p>Single active Video, or multiple Banner slides when Video is off.</p>
      </div>
      <span class="admin-seo-pill is-ready">
        {{ $activeVideoCount > 0 ? 'Active Mode: Single Video' : "Active Mode: Banner Slider ({$activeBannerCount} slides)" }}
      </span>
    </div>

    @if ($activeVideoCount > 0)
      <div class="admin-auth-alert" style="margin-bottom: 1rem; background: rgba(197, 155, 79, 0.12); border-color: rgba(197, 155, 79, 0.45); color: #7c5c20;">
        A Video slide is currently running. Banner Image slides cannot be added until the active Video is turned off.
      </div>
    @endif

    <form method="POST" action="{{ route('admin.hero-slides.store') }}" enctype="multipart/form-data" class="admin-form-grid">
      @csrf
      <div class="admin-field">
        <label for="slideType">Slide Mode</label>
        <select id="slideType" name="media_type" required>
          <option value="video" @selected($activeVideoCount > 0)>Video Slide (MP4 / WebM)</option>
          <option value="banner" @disabled($activeVideoCount > 0)>Banner Image Slide {{ $activeVideoCount > 0 ? '(Disabled while Video active)' : '' }}</option>
        </select>
      </div>
      <div class="admin-field">
        <label for="slideEyebrow">Eyebrow Tag</label>
        <input type="text" id="slideEyebrow" name="eyebrow" value="{{ old('eyebrow', "NAGPUR'S TRUSTED REAL ESTATE GROUP") }}" placeholder="NAGPUR'S TRUSTED REAL ESTATE GROUP" />
      </div>
      <div class="admin-field" data-banner-only>
        <label for="slideOrder">Sort Order</label>
        <input type="number" id="slideOrder" name="sort_order" value="{{ old('sort_order', 1) }}" min="0" />
      </div>

      <div class="admin-field admin-field-span-2">
        <label for="slideTitle">Hero Heading (HTML &lt;em&gt; supported)</label>
        <input type="text" id="slideTitle" name="title" value="{{ old('title') }}" required placeholder="Crafting <em>Timeless</em> Spaces, Built on Trust." />
      </div>
      <div class="admin-field" data-banner-only>
        <label for="slideBannerImage">Banner Image</label>
        @php $bannerImgVal = old('image_path', 'assets/hero-architecture.jpg'); @endphp
        <img
          @if ($bannerImgVal) src="{{ asset($bannerImgVal) }}" @endif
          alt="Banner Preview"
          id="slideBannerPreview"
          class="admin-inline-thumb-preview"
          @if (! $bannerImgVal) hidden @endif
        />
        <input type="hidden" id="slideBannerImage" name="image_path" value="{{ $bannerImgVal }}" />
        <div>
          <button type="button" class="btn btn-outline-dark btn-sm" data-fm-target="slideBannerImage" data-fm-preview="slideBannerPreview" data-fm-type="image">Select / Upload via File Manager</button>
        </div>
      </div>

      <div class="admin-field admin-field-span-2" data-video-only hidden>
        <label for="slideVideoFile">Upload Video File (MP4 / WebM)</label>
        <input type="file" id="slideVideoFile" name="video_file" accept="video/mp4,video/webm" />
      </div>
      <div class="admin-field" data-video-only hidden>
        <label for="slideVideoPath">Or Select Video via File Manager</label>
        @php $videoPathVal = old('video_path', 'assets/himalaya-signature-optimized.mp4'); @endphp
        <video
          @if ($videoPathVal) src="{{ asset($videoPathVal) }}" @endif
          id="slideVideoPreview"
          class="admin-inline-thumb-preview"
          muted
          playsinline
          controls
          preload="metadata"
          @if (! $videoPathVal) hidden @endif
        ></video>
        <input type="hidden" id="slideVideoPath" name="video_path" value="{{ $videoPathVal }}" />
        <div>
          <button type="button" class="btn btn-outline-dark btn-sm" data-fm-target="slideVideoPath" data-fm-preview="slideVideoPreview" data-fm-type="video">Select / Upload via File Manager</button>
        </div>
      </div>

      <div class="admin-field admin-field-span-full">
        <label for="slideSubtitle">Subtitle</label>
        <input type="text" id="slideSubtitle" name="subtitle" value="{{ old('subtitle') }}" placeholder="Over four decades of sustainable residences and commercial landmarks across Nagpur." />
      </div>

      <div class="admin-field">
        <label for="slideBtn1Text">Primary Button Text</label>
        <input type="text" id="slideBtn1Text" name="primary_btn_text" value="{{ old('primary_btn_text', 'Explore Developments') }}" />
      </div>
      <div class="admin-field">
        <label for="slideBtn1Url">Primary Button URL</label>
        <input type="text" id="slideBtn1Url" name="primary_btn_url" value="{{ old('primary_btn_url', '#projects') }}" />
      </div>
      <div class="admin-field">
        <label for="slideBtn2Text">Secondary Button Text</label>
        <input type="text" id="slideBtn2Text" name="secondary_btn_text" value="{{ old('secondary_btn_text', '37+ Years of Legacy') }}" />
      </div>
      <div class="admin-field">
        <label for="slideBtn2Url">Secondary Button URL</label>
        <input type="text" id="slideBtn2Url" name="secondary_btn_url" value="{{ old('secondary_btn_url', '#legacy') }}" />
      </div>

      <div class="admin-field admin-field-submit">
        <input type="hidden" name="is_active" value="1" />
        <button type="submit" class="btn btn-gold btn-full" @disabled($migrationMissing)>Save Slide +</button>
      </div>
    </form>
  </section>

  <!-- EXISTING SLIDES -->
  <section class="admin-panel">
    <div class="admin-panel-head">
      <div>
        <h2>Hero Slides ({{ $slides->count() }})</h2>
      </div>
    </div>

    <div class="admin-table-wrap">
      <table class="admin-table">
        <thead>
          <tr>
            <th>Preview</th>
            <th>Mode</th>
            <th>Title</th>
            <th>Order</th>
            <th>Active</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($slides as $slide)
            <tr>
              <td>
                @if ($slide->media_type === 'video' && $slide->video_path)
                  <video src="{{ asset($slide->video_path) }}" muted playsinline preload="metadata" class="admin-post-thumb" style="background: #111318;"></video>
                @elseif ($slide->image_path)
                  <img src="{{ asset($slide->image_path) }}" alt="{{ strip_tags($slide->title) }}" class="admin-post-thumb" />
                @else
                  <span style="color: #9ca3af;">No media</span>
                @endif
              </td>
              <td>
                <form method="POST" action="{{ route('admin.hero-slides.update', $slide) }}" id="slideForm{{ $slide->id }}">
                  @csrf
                  @method('PATCH')
                  <select name="media_type" class="admin-inline-select">
                    <option value="video" @selected($slide->media_type === 'video')>Video</option>
                    <option value="banner" @selected($slide->media_type === 'banner')>Banner</option>
                  </select>
                  <input type="hidden" name="eyebrow" value="{{ $slide->eyebrow }}" />
                  <input type="hidden" name="subtitle" value="{{ $slide->subtitle }}" />
                  <input type="hidden" name="video_path" value="{{ $slide->video_path }}" />
                  <input type="hidden" name="image_path" value="{{ $slide->image_path }}" />
                  <input type="hidden" name="primary_btn_text" value="{{ $slide->primary_btn_text }}" />
                  <input type="hidden" name="primary_btn_url" value="{{ $slide->primary_btn_url }}" />
                  <input type="hidden" name="secondary_btn_text" value="{{ $slide->secondary_btn_text }}" />
                  <input type="hidden" name="secondary_btn_url" value="{{ $slide->secondary_btn_url }}" />
                </form>
              </td>
              <td>
                <input type="text" name="title" form="slideForm{{ $slide->id }}" value="{{ $slide->title }}" class="admin-inline-input" required />
              </td>
              <td style="width: 80px;">
                @if ($slide->media_type === 'banner')
                  <input type="number" name="sort_order" form="slideForm{{ $slide->id }}" value="{{ $slide->sort_order }}" class="admin-inline-input" min="0" style="min-width: 60px;" />
                @else
                  <span style="color: #9ca3af;">&mdash;</span>
                @endif
              </td>
              <td>
                @php
                  $bannerBlocked = $slide->media_type === 'banner' && $activeVideoCount > 0;
                @endphp
                <label class="admin-switch" @if($bannerBlocked) title="Turn off the active Video slide first to enable Banner slides" style="opacity: 0.55; cursor: not-allowed;" @endif>
                  <input type="checkbox" name="is_active" value="1" form="slideForm{{ $slide->id }}" {{ $slide->is_active ? 'checked' : '' }} @disabled($bannerBlocked) onchange="this.form.submit()" />
                  <span>{{ $slide->is_active ? 'Active' : 'Hidden' }}</span>
                </label>
              </td>
              <td>
                <div class="admin-row-actions">
                  <button type="submit" form="slideForm{{ $slide->id }}" class="btn btn-gold btn-sm">Save</button>
                  <form method="POST" action="{{ route('admin.hero-slides.destroy', $slide) }}" onsubmit="return confirm('Delete this hero slide?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger-outline btn-sm">Delete</button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" style="text-align: center; padding: 2rem; color: #6b7280;">
                No hero slides configured yet. Add a Video or Banner slide above.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </section>
@endsection

@push('scripts')
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const typeSelect = document.getElementById('slideType');
      const videoFields = document.querySelectorAll('[data-video-only]');
      const bannerFields = document.querySelectorAll('[data-banner-only]');
      const toggleModeFields = () => {
        const isVideo = typeSelect?.value === 'video';
        videoFields.forEach((el) => {
          el.hidden = !isVideo;
        });
        bannerFields.forEach((el) => {
          el.hidden = isVideo;
        });
      };
      if (typeSelect) {
        toggleModeFields();
        typeSelect.addEventListener('change', toggleModeFields);
      }
    });
  </script>
@endpush
