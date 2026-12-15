@extends('admin.layout')

@section('title', 'Sitemap Generator — Himalaya Infra Admin')
@section('kicker', 'SEO & INDEXING')
@section('heading', 'XML Sitemap Generator')

@section('content')
  @php
    $sitemapUrl = url('/sitemap.xml');
    $includeGroups = [
      ['key' => 'sitemap_include_static', 'label' => 'Core Pages', 'desc' => 'Home, About, Projects, Media, Career, Blogs, Directors, NRI, FAQs, Contact'],
      ['key' => 'sitemap_include_projects', 'label' => 'Active Projects', 'desc' => 'All published project detail pages (/projects/{slug})'],
      ['key' => 'sitemap_include_blogs', 'label' => 'Published Blogs', 'desc' => 'All published blog articles (/blogs/{slug})'],
      ['key' => 'sitemap_include_categories', 'label' => 'Blog Categories', 'desc' => 'Active blog category archive pages'],
      ['key' => 'sitemap_include_policies', 'label' => 'Policy Pages', 'desc' => 'Privacy Policy, Terms & Conditions, RERA Compliance'],
    ];
  @endphp

  <form method="POST" action="{{ route('admin.sitemap.generate') }}" class="trk-form">
    @csrf

    <!-- TOP STATUS & ACTION BAR -->
    <div class="trk-master-bar">
      <div class="trk-master-info">
        <span class="trk-icon trk-tone-emerald" style="width: 44px; height: 44px; font-size: 0.78rem;">XML</span>
        <div>
          <div class="trk-master-title">
            {{ count($entries) }} URLs Ready
            <span class="trk-state-pill {{ $fileExists ? 'is-on' : 'is-off' }}">
              {{ $fileExists ? 'Saved (' . number_format($fileSize / 1024, 1) . ' KB)' : 'Dynamic Route Active' }}
            </span>
          </div>
          <p class="trk-master-sub">
            Live Sitemap URL:
            <a href="{{ $sitemapUrl }}" target="_blank" rel="noopener noreferrer" style="color: #1d4ed8; font-weight: 600;">{{ $sitemapUrl }}</a>
            @if ($fileUpdatedAt)
              &bull; Last saved {{ $fileUpdatedAt }}
            @endif
          </p>
        </div>
      </div>

      <div style="display: flex; align-items: center; gap: 0.6rem; flex-wrap: wrap;">
        <button type="button" class="btn btn-outline-dark btn-sm" id="copySitemapUrlBtn" data-url="{{ $sitemapUrl }}">Copy URL</button>
        <a href="{{ route('admin.sitemap.download') }}" class="btn btn-outline-dark btn-sm">Download XML</a>
        <a href="{{ $sitemapUrl }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline-dark btn-sm">Open /sitemap.xml</a>
        <button type="submit" class="btn btn-gold btn-sm">Generate &amp; Save Sitemap</button>
      </div>
    </div>

    <div class="admin-editor-layout">
      <div class="admin-editor-main" style="display: grid; gap: 1.25rem;">
        <!-- INCLUDE SECTIONS -->
        <section class="admin-panel">
          <div class="admin-panel-head">
            <div>
              <h2>Content Sections to Include</h2>
              <p class="admin-hint">Toggle which sections appear in your XML sitemap, then click Generate &amp; Save.</p>
            </div>
          </div>

          <div style="display: grid; gap: 0.75rem;">
            @foreach ($includeGroups as $grp)
              @php
                $checked = ($settings[$grp['key']] ?? '1') === '1';
              @endphp
              <div style="display: flex; align-items: center; justify-content: space-between; gap: 1rem; padding: 0.8rem 1rem; border: 1px solid rgba(17,19,24,0.1); border-radius: 10px; background: #fff;">
                <div>
                  <strong style="display: block; font-size: 0.92rem; color: #111318;">{{ $grp['label'] }}</strong>
                  <span class="trk-hint">{{ $grp['desc'] }}</span>
                </div>
                <label class="trk-switch" aria-label="Toggle {{ $grp['label'] }}">
                  <input type="checkbox" name="{{ $grp['key'] }}" value="1" {{ $checked ? 'checked' : '' }} />
                  <span class="trk-switch-slider"></span>
                </label>
              </div>
            @endforeach
          </div>

          <div class="admin-form-grid" style="margin-top: 1.15rem;">
            <div class="admin-field">
              <label for="sitemapFreq">Default Change Frequency</label>
              <select id="sitemapFreq" name="sitemap_default_changefreq">
                @php
                  $freq = $settings['sitemap_default_changefreq'] ?? 'weekly';
                @endphp
                <option value="daily" {{ $freq === 'daily' ? 'selected' : '' }}>Daily</option>
                <option value="weekly" {{ $freq === 'weekly' ? 'selected' : '' }}>Weekly (Recommended)</option>
                <option value="monthly" {{ $freq === 'monthly' ? 'selected' : '' }}>Monthly</option>
              </select>
            </div>

            <div class="admin-field admin-field-span-full">
              <label for="sitemapCustomUrls">Custom Extra URLs (Optional — one per line)</label>
              <textarea id="sitemapCustomUrls" name="sitemap_custom_urls" rows="3" class="trk-textarea" placeholder="/special-offer&#10;https://himalayainfra.com/brochure">{{ old('sitemap_custom_urls', $settings['sitemap_custom_urls'] ?? '') }}</textarea>
            </div>
          </div>
        </section>

        <!-- URL LIST TABLE -->
        <section class="admin-panel">
          <div class="admin-panel-head">
            <div>
              <h2>Included URLs ({{ count($entries) }})</h2>
              <p class="admin-hint">Preview of every URL that will be indexed by Google &amp; Bing.</p>
            </div>
          </div>

          <div class="admin-table-wrap" style="max-height: 440px; overflow-y: auto;">
            <table class="admin-table">
              <thead>
                <tr>
                  <th>#</th>
                  <th>Type</th>
                  <th>URL</th>
                  <th>Priority</th>
                  <th>Freq</th>
                </tr>
              </thead>
              <tbody>
                @foreach ($entries as $idx => $entry)
                  <tr>
                    <td>{{ $idx + 1 }}</td>
                    <td><span class="admin-badge badge-muted">{{ $entry['type'] }}</span></td>
                    <td style="font-family: monospace; font-size: 0.8rem; word-break: break-all;">
                      <a href="{{ $entry['loc'] }}" target="_blank" rel="noopener noreferrer">{{ $entry['loc'] }}</a>
                    </td>
                    <td>{{ $entry['priority'] }}</td>
                    <td>{{ $entry['changefreq'] }}</td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        </section>
      </div>

      <!-- SIDEBAR XML PREVIEW -->
      <aside class="admin-editor-side" style="display: grid; gap: 1.25rem; align-content: start;">
        <section class="admin-panel">
          <div class="admin-panel-head"><div><h2>XML Source Preview</h2></div></div>
          <textarea readonly rows="16" class="trk-textarea" style="font-size: 0.76rem; line-height: 1.45; background: #0f172a; color: #e2e8f0; border-color: #1e293b;">{{ $xmlPreview }}</textarea>
          <p class="trk-hint" style="margin-top: 0.65rem;">
            Clicking <strong>Generate &amp; Save Sitemap</strong> writes <code>public/sitemap.xml</code> and automatically adds <code>Sitemap: {{ $sitemapUrl }}</code> to <code>public/robots.txt</code>.
          </p>
        </section>
      </aside>
    </div>
  </form>

  <script>
    document.addEventListener('DOMContentLoaded', function () {
      const copyBtn = document.getElementById('copySitemapUrlBtn');
      if (copyBtn) {
        copyBtn.addEventListener('click', function () {
          const url = copyBtn.dataset.url || '';
          if (navigator.clipboard && url) {
            navigator.clipboard.writeText(url).then(function () {
              copyBtn.textContent = 'Copied!';
              setTimeout(function () { copyBtn.textContent = 'Copy URL'; }, 1800);
            });
          }
        });
      }
    });
  </script>
@endsection
