@extends('admin.layout')

@php
  $isEdit = $project->exists;
  $pillarsList = old('pillars', $project->pillars ?: []);
  $amenitiesList = old('amenities', $project->amenities ?: []);
  $layoutsList = old('spatial_layouts', $project->spatial_layouts ?: []);
  $galleryList = old('gallery', $project->gallery ?: []);
@endphp

@section('title', ($isEdit ? 'Edit Project' : 'Add Project') . ' — Himalaya Infra Admin')
@section('kicker', 'PORTFOLIO')
@section('heading', $isEdit ? 'Edit Project: ' . $project->name : 'Add New Project')

@push('head')
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="" />
@endpush

@section('content')
  <div class="admin-form-topbar">
    <a href="{{ route('admin.projects.index') }}" class="btn btn-outline-dark btn-sm">&larr; Back to All Projects</a>
  </div>

  <form
    method="POST"
    action="{{ $isEdit ? route('admin.projects.update', $project) : route('admin.projects.store') }}"
    enctype="multipart/form-data"
    class="admin-editor-layout"
  >
    @csrf
    @if ($isEdit)
      @method('PUT')
    @endif

    <div class="admin-editor-main">
      <!-- 1. BASIC & HERO DETAILS -->
      <section class="admin-panel">
        <div class="admin-panel-head">
          <div><h2>Project Overview</h2></div>
        </div>
        <div class="admin-form-grid two-col">
          <div class="admin-field">
            <label for="projName">Project Name</label>
            <input type="text" id="projName" name="name" value="{{ old('name', $project->name) }}" required placeholder="e.g., Himalaya Signature" />
          </div>
          <div class="admin-field">
            <label for="projSlug">URL Slug</label>
            <input type="text" id="projSlug" name="slug" value="{{ old('slug', $project->slug) }}" placeholder="auto-generated" />
          </div>
          <div class="admin-field">
            <label for="projStatusPill">Hero Status Pill</label>
            <input type="text" id="projStatusPill" name="status_pill" value="{{ old('status_pill', $project->status_pill) }}" placeholder="CURRENT · ONGOING · NAGPUR" />
          </div>
          <div class="admin-field">
            <label for="projBadge">Listing Card Badge</label>
            <input type="text" id="projBadge" name="badge_label" value="{{ old('badge_label', $project->badge_label) }}" placeholder="Current · Ongoing" />
          </div>
          <div class="admin-field admin-field-span-full">
            <label for="projShortDesc">Listing Card Summary</label>
            <textarea id="projShortDesc" name="short_description" rows="2">{{ old('short_description', $project->short_description) }}</textarea>
          </div>
          <div class="admin-field admin-field-span-full">
            <label for="projSubtitle">Hero Subtitle</label>
            <textarea id="projSubtitle" name="subtitle" rows="2">{{ old('subtitle', $project->subtitle) }}</textarea>
          </div>
          <div class="admin-field admin-field-span-full">
            <label for="projOverview">Architectural Overview Text</label>
            <textarea id="projOverview" name="overview_text" rows="2">{{ old('overview_text', $project->overview_text) }}</textarea>
          </div>
        </div>
      </section>

      <!-- 2. KEY SPECIFICATIONS -->
      <section class="admin-panel">
        <div class="admin-panel-head">
          <div><h2>Key Specifications</h2></div>
        </div>
        <div class="admin-form-grid two-col">
          <div class="admin-field">
            <label for="projLocation">Location</label>
            <input type="text" id="projLocation" name="location" value="{{ old('location', $project->location) }}" required placeholder="West Nagpur" />
          </div>
          <div class="admin-field">
            <label for="projConfig">Configuration</label>
            <input type="text" id="projConfig" name="config" value="{{ old('config', $project->config) }}" placeholder="Flat No. 101 – 601" />
          </div>
          <div class="admin-field">
            <label for="projFloors">Total Floors</label>
            <input type="text" id="projFloors" name="floors" value="{{ old('floors', $project->floors) }}" placeholder="G + 6 Floors" />
          </div>
          <div class="admin-field">
            <label for="projFlats">Apartments / Floor</label>
            <input type="text" id="projFlats" name="flats_per_floor" value="{{ old('flats_per_floor', $project->flats_per_floor) }}" placeholder="1 Exclusive Apartment" />
          </div>
          <div class="admin-field">
            <label for="projParking">Car Parking / Apartment</label>
            <input type="text" id="projParking" name="parking" value="{{ old('parking', $project->parking) }}" placeholder="2 Covered Car Parks" />
          </div>
          <div class="admin-field">
            <label for="projStatusYear">Status / Year</label>
            <input type="text" id="projStatusYear" name="status_year" value="{{ old('status_year', $project->status_year) }}" placeholder="Ongoing · 2025" />
          </div>
        </div>
      </section>

      <!-- 3. RERA & MAP COORDINATES -->
      <section class="admin-panel">
        <div class="admin-panel-head">
          <div><h2>MahaRERA &amp; Map Location</h2></div>
        </div>
        <div class="admin-form-grid two-col">
          <div class="admin-field">
            <label for="projRera">MahaRERA Number</label>
            <input type="text" id="projRera" name="rera_number" value="{{ old('rera_number', $project->rera_number) }}" placeholder="P50500054321" />
          </div>
          <div class="admin-field">
            <label for="projReraUrl">MahaRERA Verification URL</label>
            <input type="url" id="projReraUrl" name="rera_url" value="{{ old('rera_url', $project->rera_url ?: 'https://maharera.maharashtra.gov.in/') }}" />
          </div>
          <div class="admin-field">
            <label for="projLat">Map Latitude</label>
            <input type="number" step="0.0000001" id="projLat" name="map_lat" value="{{ old('map_lat', $project->map_lat) }}" placeholder="21.1498" />
          </div>
          <div class="admin-field">
            <label for="projLng">Map Longitude</label>
            <input type="number" step="0.0000001" id="projLng" name="map_lng" value="{{ old('map_lng', $project->map_lng) }}" placeholder="79.0485" />
          </div>
          <div class="admin-field admin-field-span-full">
            <div class="admin-field-label-row">
              <label>Click Map or Drag Pin to Set Location</label>
              <button type="button" class="btn btn-outline-dark btn-sm" id="resetNagpurPinBtn">Center on Nagpur</button>
            </div>
            <div id="adminProjectMapPicker" class="admin-map-picker"></div>
          </div>
        </div>
      </section>

      <!-- 4. ARCHITECTURAL PILLARS (+ / -) -->
      <section class="admin-panel">
        <div class="admin-panel-head">
          <div><h2>Architectural Pillars</h2></div>
          <button type="button" class="btn btn-outline-dark btn-sm" data-repeater-add="pillarsRepeater">+ Add Pillar</button>
        </div>
        <div class="admin-repeater-list" id="pillarsRepeater">
          @foreach ($pillarsList as $i => $pillar)
            <div class="admin-repeater-item">
              <div class="admin-repeater-head">
                <strong>Pillar #{{ $loop->iteration }}</strong>
                <button type="button" class="btn btn-danger-outline btn-sm" data-repeater-remove>&minus; Remove</button>
              </div>
              <div class="admin-form-grid two-col">
                <div class="admin-field">
                  <label>Title</label>
                  <input type="text" name="pillars[{{ $i }}][title]" value="{{ $pillar['title'] ?? '' }}" placeholder="Cross-Ventilated Design" />
                </div>
                <div class="admin-field">
                  <label>Description</label>
                  <input type="text" name="pillars[{{ $i }}][description]" value="{{ $pillar['description'] ?? '' }}" />
                </div>
              </div>
            </div>
          @endforeach
        </div>
      </section>

      <!-- 5. CURATED AMENITIES WITH ICON SELECTOR (+ / -) -->
      <section class="admin-panel">
        <div class="admin-panel-head">
          <div><h2>Curated Amenities &amp; Icon Selector</h2></div>
          <button type="button" class="btn btn-outline-dark btn-sm" data-repeater-add="amenitiesRepeater">+ Add Amenity</button>
        </div>
        <div class="admin-repeater-list" id="amenitiesRepeater">
          @foreach ($amenitiesList as $i => $amenity)
            @php
              $selectedIcon = $amenity['icon'] ?? 'shield';
              $customIconPath = $amenity['custom_icon'] ?? '';
            @endphp
            <div class="admin-repeater-item">
              <div class="admin-repeater-head">
                <strong>Amenity #{{ $loop->iteration }}</strong>
                <button type="button" class="btn btn-danger-outline btn-sm" data-repeater-remove>&minus; Remove</button>
              </div>
              <div class="admin-form-grid two-col">
                <div class="admin-field">
                  <label>Icon</label>
                  <div class="admin-icon-select-wrap">
                    <span class="admin-icon-preview" data-icon-preview>
                      @if ($selectedIcon === 'custom' && $customIconPath)
                        <img src="{{ asset($customIconPath) }}" alt="" style="width: 20px; height: 20px; object-fit: contain;" />
                      @else
                        {!! $icons[$selectedIcon]['svg'] ?? $icons['shield']['svg'] !!}
                      @endif
                    </span>
                    <select name="amenities[{{ $i }}][icon]" data-icon-select>
                      @foreach ($icons as $iconKey => $iconData)
                        <option value="{{ $iconKey }}" @selected($selectedIcon === $iconKey)>{{ $iconData['label'] }}</option>
                      @endforeach
                      <option value="custom" @selected($selectedIcon === 'custom')>Custom Icon (File Manager)</option>
                    </select>
                  </div>
                </div>
                <div class="admin-field">
                  <label>Amenity Title</label>
                  <input type="text" name="amenities[{{ $i }}][title]" value="{{ $amenity['title'] ?? '' }}" placeholder="24/7 Security & CCTV" />
                </div>
                <div class="admin-field admin-field-span-full" data-custom-icon-row @if($selectedIcon !== 'custom') hidden @endif>
                  <label>Custom Amenity Icon (Image / SVG)</label>
                  <input type="hidden" id="amenityCustomIcon{{ $i }}" name="amenities[{{ $i }}][custom_icon]" value="{{ $customIconPath }}" />
                  <div>
                    <button type="button" class="btn btn-outline-dark btn-sm" data-fm-target="amenityCustomIcon{{ $i }}" data-fm-type="image">Select / Upload Custom Icon</button>
                  </div>
                </div>
                <div class="admin-field admin-field-span-full">
                  <label>Description</label>
                  <input type="text" name="amenities[{{ $i }}][description]" value="{{ $amenity['description'] ?? '' }}" />
                </div>
              </div>
            </div>
          @endforeach
        </div>
      </section>

      <!-- 6. SPATIAL LAYOUTS (MULTIPLE WITH + / -) -->
      <section class="admin-panel">
        <div class="admin-panel-head">
          <div><h2>Spatial Layouts</h2></div>
          <button type="button" class="btn btn-gold btn-sm" data-repeater-add="layoutsRepeater">+ Add Spatial Layout</button>
        </div>
        <div class="admin-repeater-list" id="layoutsRepeater">
          @foreach ($layoutsList as $i => $layout)
            @php
              $bulletsText = is_array($layout['bullets'] ?? null)
                  ? implode("\n", $layout['bullets'])
                  : ($layout['bullets_text'] ?? '');
            @endphp
            <div class="admin-repeater-item">
              <div class="admin-repeater-head">
                <strong>Spatial Layout #{{ $loop->iteration }}</strong>
                <button type="button" class="btn btn-danger-outline btn-sm" data-repeater-remove>&minus; Remove</button>
              </div>
              <div class="admin-form-grid two-col">
                <div class="admin-field">
                  <label>Heading</label>
                  <input type="text" name="spatial_layouts[{{ $i }}][heading]" value="{{ $layout['heading'] ?? '' }}" placeholder="3D Isometric Floor Plan (101 – 601)" />
                </div>
                <div class="admin-field">
                  <label>Floor Plan Image</label>
                  @php $layoutImgVal = $layout['image'] ?? ''; @endphp
                  <img
                    @if ($layoutImgVal) src="{{ asset($layoutImgVal) }}" @endif
                    alt="Floor Plan Preview"
                    id="layoutImgPreview{{ $i }}"
                    class="admin-inline-thumb-preview"
                    @if (! $layoutImgVal) hidden @endif
                  />
                  <input type="hidden" id="layoutImg{{ $i }}" name="spatial_layouts[{{ $i }}][image]" value="{{ $layoutImgVal }}" />
                  <div>
                    <button type="button" class="btn btn-outline-dark btn-sm" data-fm-target="layoutImg{{ $i }}" data-fm-preview="layoutImgPreview{{ $i }}" data-fm-type="image">Select / Upload via File Manager</button>
                  </div>
                </div>
                <div class="admin-field admin-field-span-full">
                  <label>Description</label>
                  <textarea name="spatial_layouts[{{ $i }}][description]" rows="2">{{ $layout['description'] ?? '' }}</textarea>
                </div>
                <div class="admin-field admin-field-span-full">
                  <label>Highlight Bullets (One per line)</label>
                  <textarea name="spatial_layouts[{{ $i }}][bullets_text]" rows="3" placeholder="Spacious living & dining hall&#10;En-suite bedrooms">{{ $bulletsText }}</textarea>
                </div>
              </div>
            </div>
          @endforeach
        </div>
      </section>

      <!-- 7. PROJECT GALLERY (+ / -) -->
      <section class="admin-panel">
        <div class="admin-panel-head">
          <div><h2>Project Gallery</h2></div>
          <button type="button" class="btn btn-outline-dark btn-sm" data-repeater-add="galleryRepeater">+ Add Photo</button>
        </div>
        <div class="admin-repeater-list" id="galleryRepeater">
          @foreach ($galleryList as $i => $photo)
            <div class="admin-repeater-item">
              <div class="admin-repeater-head">
                <strong>Photo #{{ $loop->iteration }}</strong>
                <button type="button" class="btn btn-danger-outline btn-sm" data-repeater-remove>&minus; Remove</button>
              </div>
              <div class="admin-form-grid two-col">
                <div class="admin-field">
                  <label>Image</label>
                  @php $galImgVal = $photo['image'] ?? ''; @endphp
                  <img
                    @if ($galImgVal) src="{{ asset($galImgVal) }}" @endif
                    alt="Gallery Preview"
                    id="galImgPreview{{ $i }}"
                    class="admin-inline-thumb-preview"
                    @if (! $galImgVal) hidden @endif
                  />
                  <input type="hidden" id="galImg{{ $i }}" name="gallery[{{ $i }}][image]" value="{{ $galImgVal }}" />
                  <div>
                    <button type="button" class="btn btn-outline-dark btn-sm" data-fm-target="galImg{{ $i }}" data-fm-preview="galImgPreview{{ $i }}" data-fm-type="image">Select / Upload via File Manager</button>
                  </div>
                </div>
                <div class="admin-field">
                  <label>Caption</label>
                  <input type="text" name="gallery[{{ $i }}][caption]" value="{{ $photo['caption'] ?? '' }}" placeholder="Infinity Swimming Pool & Deck" />
                </div>
              </div>
            </div>
          @endforeach
        </div>
      </section>

      @include('admin.partials.seo-fields', [
        'model' => $project,
        'urlPrefix' => 'himalayainfra.com/projects/',
        'showOgImage' => true,
      ])
    </div>

    <!-- RIGHT SIDEBAR -->
    <aside class="admin-editor-aside">
      <section class="admin-panel">
        <div class="admin-panel-head"><div><h2>Publishing</h2></div></div>
        <div class="admin-aside-stack">
          <div class="admin-field">
            <label for="projStage">Stage</label>
            @php $stageVal = old('stage', $project->stage ?: 'current'); @endphp
            <select id="projStage" name="stage" required>
              <option value="current" @selected($stageVal === 'current')>Current</option>
              <option value="upcoming" @selected($stageVal === 'upcoming')>Upcoming</option>
              <option value="past" @selected($stageVal === 'past')>Past</option>
            </select>
          </div>
          <div class="admin-field">
            <label for="projOrder">Sort Order</label>
            <input type="number" id="projOrder" name="sort_order" value="{{ old('sort_order', $project->sort_order ?? 0) }}" min="0" />
          </div>
          <label class="admin-switch">
            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $project->is_active) ? 'checked' : '' }} />
            <span>{{ old('is_active', $project->is_active) ? 'Active' : 'Hidden' }}</span>
          </label>
          <label class="admin-switch">
            <input type="checkbox" name="show_view_btn" value="1" {{ old('show_view_btn', $project->show_view_btn ?? true) ? 'checked' : '' }} />
            <span>Show "View Project" Button</span>
          </label>
          <button type="submit" class="btn btn-gold btn-full">{{ $isEdit ? 'Update Project' : 'Save Project' }}</button>
        </div>
      </section>

      <section class="admin-panel">
        <div class="admin-panel-head"><div><h2>Hero Image</h2></div></div>
        <div class="admin-aside-stack">
          <img
            @if ($project->hero_image) src="{{ asset($project->hero_image) }}" @endif
            alt="{{ $project->name ?: 'Hero preview' }}"
            id="projHeroPreview"
            class="admin-cover-preview"
            @if (! $project->hero_image) hidden @endif
          />
          <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
            <button type="button" class="btn btn-outline-dark btn-sm" style="flex: 1;" data-fm-target="projHeroPath" data-fm-preview="projHeroPreview" data-fm-type="image">
              Select / Upload via File Manager
            </button>
            <button
              type="button"
              id="projHeroRemoveBtn"
              class="btn btn-danger-outline btn-sm"
              @if (! old('hero_image', $project->hero_image)) hidden @endif
            >
              Remove Image
            </button>
          </div>
          <input type="hidden" id="projHeroPath" name="hero_image" value="{{ old('hero_image', $project->hero_image) }}" />
        </div>
      </section>

      <section class="admin-panel">
        <div class="admin-panel-head"><div><h2>Project Brochures</h2></div></div>
        <div class="admin-aside-stack">
          @php
            $existingBrochures = $project->brochureList();
          @endphp
          @if (! empty($existingBrochures))
            <div style="display: grid; gap: 0.5rem;">
              @foreach ($existingBrochures as $bPath)
                <div style="display: flex; align-items: center; justify-content: space-between; gap: 0.5rem; padding: 0.45rem 0.6rem; border: 1px solid rgba(17,19,24,0.1); border-radius: 8px; background: #fafafa;">
                  <a href="{{ asset($bPath) }}" target="_blank" rel="noopener noreferrer" style="font-size: 0.8rem; font-weight: 600; word-break: break-all;">{{ basename($bPath) }} &nearr;</a>
                  <label style="display: inline-flex; align-items: center; gap: 0.3rem; font-size: 0.78rem; color: #b91c1c; cursor: pointer; flex-shrink: 0;">
                    <input type="checkbox" name="remove_brochures[]" value="{{ $bPath }}" />
                    <span>Remove</span>
                  </label>
                </div>
              @endforeach
            </div>
          @endif
          <div class="admin-field">
            <label for="projBrochureFile">Upload Brochures (Multiple PDF / DOC allowed)</label>
            <input type="file" id="projBrochureFile" name="brochure_files[]" accept=".pdf,.doc,.docx" multiple />
            @error('brochure_files.*')
              <small style="color: #b91c1c; display: block; margin-top: 0.35rem;">{{ $message }}</small>
            @enderror
          </div>
        </div>
      </section>
    </aside>
  </form>
@endsection

@push('scripts')
  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const mapEl = document.getElementById('adminProjectMapPicker');
      const latInput = document.getElementById('projLat');
      const lngInput = document.getElementById('projLng');
      const resetPinBtn = document.getElementById('resetNagpurPinBtn');

      if (mapEl && latInput && lngInput && typeof L !== 'undefined') {
        const defaultLat = parseFloat(latInput.value) || 21.1458;
        const defaultLng = parseFloat(lngInput.value) || 79.0882;

        const map = L.map(mapEl).setView([defaultLat, defaultLng], 13);
        L.tileLayer('https://mt1.google.com/vt/lyrs=m&x={x}&y={y}&z={z}', {
          maxZoom: 20,
          attribution: '&copy; Google Maps'
        }).addTo(map);

        const marker = L.marker([defaultLat, defaultLng], { draggable: true }).addTo(map);

        const syncInputs = (lat, lng) => {
          latInput.value = Number(lat).toFixed(6);
          lngInput.value = Number(lng).toFixed(6);
        };

        marker.on('dragend', () => {
          const pos = marker.getLatLng();
          syncInputs(pos.lat, pos.lng);
        });

        map.on('click', (e) => {
          marker.setLatLng(e.latlng);
          syncInputs(e.latlng.lat, e.latlng.lng);
        });

        const syncMapFromInputs = () => {
          const la = parseFloat(latInput.value);
          const ln = parseFloat(lngInput.value);
          if (!isNaN(la) && !isNaN(ln)) {
            marker.setLatLng([la, ln]);
            map.panTo([la, ln]);
          }
        };

        latInput.addEventListener('change', syncMapFromInputs);
        lngInput.addEventListener('change', syncMapFromInputs);

        resetPinBtn?.addEventListener('click', () => {
          marker.setLatLng([21.1458, 79.0882]);
          map.setView([21.1458, 79.0882], 13);
          syncInputs(21.1458, 79.0882);
        });
      }

      const iconMap = @json($icons);
      let uid = 1000;

      const syncIconPreview = (selectEl) => {
        const item = selectEl.closest('.admin-repeater-item');
        const wrap = selectEl.closest('.admin-icon-select-wrap');
        const preview = wrap?.querySelector('[data-icon-preview]');
        const customRow = item?.querySelector('[data-custom-icon-row]');
        const isCustom = selectEl.value === 'custom';
        if (customRow) {
          customRow.hidden = !isCustom;
        }
        if (preview) {
          if (isCustom) {
            const customInput = customRow?.querySelector('input');
            const val = customInput?.value.trim();
            preview.innerHTML = val
              ? `<img src="/${val.replace(/^\/+/, '')}" alt="" style="width:20px;height:20px;object-fit:contain;" />`
              : iconMap.shield.svg;
          } else if (iconMap[selectEl.value]) {
            preview.innerHTML = iconMap[selectEl.value].svg;
          }
        }
      };

      document.addEventListener('change', (e) => {
        if (e.target.matches('[data-icon-select]')) {
          syncIconPreview(e.target);
        }
      });

      document.addEventListener('input', (e) => {
        if (e.target.closest('[data-custom-icon-row]')) {
          const select = e.target.closest('.admin-repeater-item')?.querySelector('[data-icon-select]');
          if (select) syncIconPreview(select);
        }
      });

      document.addEventListener('click', (e) => {
        const removeBtn = e.target.closest('[data-repeater-remove]');
        if (removeBtn) {
          removeBtn.closest('.admin-repeater-item')?.remove();
          return;
        }

        const addBtn = e.target.closest('[data-repeater-add]');
        if (!addBtn) return;

        const targetId = addBtn.dataset.repeaterAdd;
        const container = document.getElementById(targetId);
        if (!container) return;

        uid += 1;
        const idx = uid;
        const item = document.createElement('div');
        item.className = 'admin-repeater-item';

        if (targetId === 'pillarsRepeater') {
          item.innerHTML = `
            <div class="admin-repeater-head">
              <strong>Pillar</strong>
              <button type="button" class="btn btn-danger-outline btn-sm" data-repeater-remove>&minus; Remove</button>
            </div>
            <div class="admin-form-grid two-col">
              <div class="admin-field"><label>Title</label><input type="text" name="pillars[${idx}][title]" /></div>
              <div class="admin-field"><label>Description</label><input type="text" name="pillars[${idx}][description]" /></div>
            </div>`;
        } else if (targetId === 'amenitiesRepeater') {
          const options = Object.entries(iconMap).map(([k, v]) => `<option value="${k}">${v.label}</option>`).join('')
            + '<option value="custom">Custom Icon (File Manager)</option>';
          item.innerHTML = `
            <div class="admin-repeater-head">
              <strong>Amenity</strong>
              <button type="button" class="btn btn-danger-outline btn-sm" data-repeater-remove>&minus; Remove</button>
            </div>
            <div class="admin-form-grid two-col">
              <div class="admin-field">
                <label>Icon</label>
                <div class="admin-icon-select-wrap">
                  <span class="admin-icon-preview" data-icon-preview>${iconMap.shield.svg}</span>
                  <select name="amenities[${idx}][icon]" data-icon-select>${options}</select>
                </div>
              </div>
              <div class="admin-field"><label>Amenity Title</label><input type="text" name="amenities[${idx}][title]" /></div>
              <div class="admin-field admin-field-span-full" data-custom-icon-row hidden>
                <label>Custom Amenity Icon (Image / SVG)</label>
                <input type="hidden" id="amenityCustomIcon${idx}" name="amenities[${idx}][custom_icon]" />
                <div>
                  <button type="button" class="btn btn-outline-dark btn-sm" data-fm-target="amenityCustomIcon${idx}" data-fm-type="image">Select / Upload Custom Icon</button>
                </div>
              </div>
              <div class="admin-field admin-field-span-full"><label>Description</label><input type="text" name="amenities[${idx}][description]" /></div>
            </div>`;
        } else if (targetId === 'layoutsRepeater') {
          item.innerHTML = `
            <div class="admin-repeater-head">
              <strong>Spatial Layout</strong>
              <button type="button" class="btn btn-danger-outline btn-sm" data-repeater-remove>&minus; Remove</button>
            </div>
            <div class="admin-form-grid two-col">
              <div class="admin-field"><label>Heading</label><input type="text" name="spatial_layouts[${idx}][heading]" placeholder="Floor Plan Title" /></div>
              <div class="admin-field">
                <label>Floor Plan Image</label>
                <img alt="Floor Plan Preview" id="layoutImgPreview${idx}" class="admin-inline-thumb-preview" hidden />
                <input type="hidden" id="layoutImg${idx}" name="spatial_layouts[${idx}][image]" />
                <div>
                  <button type="button" class="btn btn-outline-dark btn-sm" data-fm-target="layoutImg${idx}" data-fm-preview="layoutImgPreview${idx}" data-fm-type="image">Select / Upload via File Manager</button>
                </div>
              </div>
              <div class="admin-field admin-field-span-full"><label>Description</label><textarea name="spatial_layouts[${idx}][description]" rows="2"></textarea></div>
              <div class="admin-field admin-field-span-full"><label>Highlight Bullets (One per line)</label><textarea name="spatial_layouts[${idx}][bullets_text]" rows="3"></textarea></div>
            </div>`;
        } else if (targetId === 'galleryRepeater') {
          item.innerHTML = `
            <div class="admin-repeater-head">
              <strong>Photo</strong>
              <button type="button" class="btn btn-danger-outline btn-sm" data-repeater-remove>&minus; Remove</button>
            </div>
            <div class="admin-form-grid two-col">
              <div class="admin-field">
                <label>Image</label>
                <img alt="Gallery Preview" id="galImgPreview${idx}" class="admin-inline-thumb-preview" hidden />
                <input type="hidden" id="galImg${idx}" name="gallery[${idx}][image]" />
                <div>
                  <button type="button" class="btn btn-outline-dark btn-sm" data-fm-target="galImg${idx}" data-fm-preview="galImgPreview${idx}" data-fm-type="image">Select / Upload via File Manager</button>
                </div>
              </div>
              <div class="admin-field"><label>Caption</label><input type="text" name="gallery[${idx}][caption]" /></div>
            </div>`;
        }

        container.appendChild(item);
      });

      const nameInput = document.getElementById('projName');
      const slugInput = document.getElementById('projSlug');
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
          if (serpUrl) serpUrl.textContent = 'himalayainfra.com/projects/' + (slugInput.value.trim() || 'your-slug');
        });
      }

      if (nameInput) {
        nameInput.addEventListener('input', () => {
          if (!slugTouched && slugInput) {
            slugInput.value = toSlug(nameInput.value);
            if (serpUrl) serpUrl.textContent = 'himalayainfra.com/projects/' + (slugInput.value || 'your-slug');
          }
          if (serpTitle && (!metaTitleInput || !metaTitleInput.value.trim())) {
            serpTitle.textContent = nameInput.value.trim() || 'Project Title — Himalaya Infra Projects';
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
            serpTitle.textContent = el.value.trim() || nameInput?.value.trim() || 'Project Title — Himalaya Infra Projects';
          }
          if (el === metaDescInput && serpDesc) {
            serpDesc.textContent = el.value.trim() || 'Add a concise meta description (140–160 characters) to improve click-through rate in search results.';
          }
        });
      });
      const heroPathInput = document.getElementById('projHeroPath');
      const heroPreviewImg = document.getElementById('projHeroPreview');
      const heroRemoveBtn = document.getElementById('projHeroRemoveBtn');
      if (heroPathInput && heroRemoveBtn) {
        heroPathInput.addEventListener('input', () => {
          heroRemoveBtn.hidden = !heroPathInput.value.trim();
        });
        heroRemoveBtn.addEventListener('click', () => {
          heroPathInput.value = '';
          if (heroPreviewImg) {
            heroPreviewImg.removeAttribute('src');
            heroPreviewImg.hidden = true;
          }
          heroRemoveBtn.hidden = true;
        });
      }
    });
  </script>
@endpush
