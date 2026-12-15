@extends('layouts.app')

@include('partials.page-seo', ['seoKey' => 'nri-corner'])

@section('content')
  @php
    $nri = $nri ?? \App\Http\Controllers\Admin\NriCornerController::content();
  @endphp

  <!-- NRI HERO BANNER -->
  @include('partials.page-header', ['pageKey' => 'nri-corner'])

  @if (! empty($nri['pillars']))
    <!-- MINIMAL PILLAR STRIP (Pure White) -->
    <section class="section nri-section">
      <div class="container">
        <div class="nri-minimal-strip reveal">
          @foreach ($nri['pillars'] as $idx => $pillar)
            <div class="nri-strip-item">
              <span class="nri-num">{{ ($pillar['number'] ?? '') !== '' ? $pillar['number'] : str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}</span>
              <h3>{{ $pillar['title'] ?? '' }}</h3>
              @if (! empty($pillar['description']))
                <p>{{ $pillar['description'] }}</p>
              @endif
            </div>
          @endforeach
        </div>
      </div>
    </section>
  @endif

  @if (! empty($nri['guide_tabs']))
    <!-- DETAILED TABBED NRI GUIDE (Black Minimal Section) -->
    <section class="section nri-guide-section">
      <div class="container">
        <div class="section-header-split">
          <div>
            @if (! empty($nri['guide_tag']))
              <span class="section-tag tag-gold">{{ $nri['guide_tag'] }}</span>
            @endif
            <h2 class="section-title text-light">{{ $nri['guide_title'] ?? 'Everything You Need to Know' }}</h2>
          </div>
          <div class="nri-tabs-bar" role="tablist" aria-label="NRI Investment Guide Sections">
            @foreach ($nri['guide_tabs'] as $tIdx => $tab)
              <button type="button" class="nri-tab-btn {{ $tIdx === 0 ? 'active' : '' }}" data-nri-tab="{{ $tab['key'] ?? 'tab-' . $tIdx }}">
                {{ $tab['label'] ?? '' }}
              </button>
            @endforeach
          </div>
        </div>

        @foreach ($nri['guide_tabs'] as $tIdx => $tab)
          <div class="nri-tab-panel" data-nri-panel="{{ $tab['key'] ?? 'tab-' . $tIdx }}" {{ $tIdx === 0 ? '' : 'hidden' }}>
            <div class="nri-detail-list">
              @foreach ($tab['rows'] ?? [] as $row)
                <div class="nri-detail-row">
                  <span class="nri-detail-key">{{ $row['key'] ?? '' }}</span>
                  <p>{{ $row['text'] ?? '' }}</p>
                </div>
              @endforeach
            </div>
          </div>
        @endforeach
      </div>
    </section>
  @endif

  @if (! empty($nri['steps']))
    <!-- REMOTE BOOKING PROCESS (Pure White) -->
    <section class="section nri-steps-section">
      <div class="container">
        <div class="section-header-split">
          <div>
            @if (! empty($nri['steps_tag']))
              <span class="section-tag tag-gold">{{ $nri['steps_tag'] }}</span>
            @endif
            <h2 class="section-title">{{ $nri['steps_title'] ?? 'How NRIs Book With Us' }}</h2>
          </div>
          @if (! empty($nri['steps_lead']))
            <p class="section-lead">{{ $nri['steps_lead'] }}</p>
          @endif
        </div>

        <div class="nri-steps-grid">
          @foreach ($nri['steps'] as $idx => $step)
            <div class="nri-step-card reveal">
              <span class="nri-step-badge">{{ ($step['badge'] ?? '') !== '' ? $step['badge'] : 'STEP ' . str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}</span>
              <h3>{{ $step['title'] ?? '' }}</h3>
              @if (! empty($step['description']))
                <p>{{ $step['description'] }}</p>
              @endif
            </div>
          @endforeach
        </div>
      </div>
    </section>
  @endif

  @if (! empty($nri['faqs']))
    <!-- NRI FREQUENTLY ASKED QUESTIONS (Black Minimal Accordion) -->
    <section class="section nri-faq-section">
      <div class="container">
        <div class="section-header-split">
          <div>
            @if (! empty($nri['faqs_tag']))
              <span class="section-tag tag-gold">{{ $nri['faqs_tag'] }}</span>
            @endif
            <h2 class="section-title text-light">{{ $nri['faqs_title'] ?? 'Frequently Asked Questions' }}</h2>
          </div>
          @if (! empty($nri['faqs_lead']))
            <p class="section-lead text-light-muted">{{ $nri['faqs_lead'] }}</p>
          @endif
        </div>

        <div class="nri-faq-list" id="nriFaqList">
          @foreach ($nri['faqs'] as $fIdx => $faq)
            <div class="nri-faq-item {{ $fIdx === 0 ? 'is-open' : '' }}">
              <button type="button" class="nri-faq-question" aria-expanded="{{ $fIdx === 0 ? 'true' : 'false' }}">
                <span>{{ $faq['question'] ?? '' }}</span>
                <span class="nri-faq-icon" aria-hidden="true">{{ $fIdx === 0 ? '−' : '+' }}</span>
              </button>
              <div class="nri-faq-answer" {{ $fIdx === 0 ? '' : 'hidden' }}>
                <p>{{ $faq['answer'] ?? '' }}</p>
              </div>
            </div>
          @endforeach
        </div>
      </div>
    </section>
  @endif

  @if (! empty($nri['cta_title']) || ! empty($nri['cta_wa_text']) || ! empty($nri['contacts']))
    <!-- MINIMAL NRI DESK CTA & CONTACTS (Pure White) -->
    <section class="section nri-cta-section">
      <div class="container">
        @if (! empty($nri['cta_title']) || ! empty($nri['cta_wa_text']))
          <div class="nri-cta-minimal reveal">
            <div>
              @if (! empty($nri['cta_tag']))
                <span class="section-tag tag-gold">{{ $nri['cta_tag'] }}</span>
              @endif
              @if (! empty($nri['cta_title']))
                <h2>{{ $nri['cta_title'] }}</h2>
              @endif
            </div>
            <div class="nri-cta-actions">
              @php
                $nriWa = preg_replace('/\D+/', '', (string) (($siteSettings['whatsapp_number'] ?? '') ?: '')) ?: '';
                $waMsg = ! empty($nri['cta_wa_message'])
                  ? $nri['cta_wa_message']
                  : 'Hello Himalaya Infra Projects, I am an NRI investor and would like to schedule a virtual consultation.';
              @endphp
              @if ($nriWa !== '' && ! empty($nri['cta_wa_text']))
                <a
                  href="https://wa.me/{{ $nriWa }}?text={{ rawurlencode($waMsg) }}"
                  target="_blank"
                  rel="noopener noreferrer"
                  class="btn btn-gold"
                >
                  {{ $nri['cta_wa_text'] }} &nearr;
                </a>
              @endif
              @if (! empty($nri['cta_secondary_text']))
                <a href="{{ route('projects') }}" class="btn btn-ghost blog-contact-btn">{{ $nri['cta_secondary_text'] }} &rarr;</a>
              @endif
            </div>
          </div>
        @endif

        @if (! empty($nri['contacts']))
          <div class="nri-contacts-grid reveal">
            @foreach ($nri['contacts'] as $contact)
              @php
                $telHref = preg_replace('/[^0-9+]/', '', (string) ($contact['phone'] ?? ''));
              @endphp
              <div class="nri-contact-card">
                @if (! empty($contact['role']))
                  <span class="nri-contact-role">{{ $contact['role'] }}</span>
                @endif
                <h3>{{ $contact['name'] ?? '' }}</h3>
                @if (! empty($contact['phone']))
                  <a href="tel:{{ $telHref }}" class="nri-contact-phone">{{ $contact['phone'] }}</a>
                @endif
              </div>
            @endforeach
          </div>
        @endif
      </div>
    </section>
  @endif
@endsection
