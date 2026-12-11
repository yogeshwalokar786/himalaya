@extends('layouts.app')

@include('partials.page-seo', ['seoKey' => 'faqs'])

@section('content')
@php
  $faqList = ($faqs ?? collect());
  $catCounts = $faqList
    ->filter(fn ($f) => ! empty(trim((string) $f->category)))
    ->groupBy('category')
    ->map(fn ($group) => $group->count());
@endphp

  <!-- FAQS HERO BANNER -->
  @include('partials.page-header', ['pageKey' => 'faqs'])

  <!-- INTERACTIVE FAQ ACCORDION (Pure White Section) -->
  <section class="section faqs-section">
    <div class="container">
      @if ($faqList->isNotEmpty())
        <div class="media-toolbar">
          <div class="media-filter-bar" role="tablist" aria-label="Filter FAQs by topic">
            <button type="button" class="media-filter-btn active" data-faq-cat="all">All ({{ $faqList->count() }})</button>
            @foreach ($catCounts as $catName => $catTotal)
              <button type="button" class="media-filter-btn" data-faq-cat="{{ $catName }}">{{ $catName }} ({{ $catTotal }})</button>
            @endforeach
          </div>
          <span class="media-count-label" id="faqCountLabel">Showing {{ $faqList->count() }} of {{ $faqList->count() }} questions</span>
        </div>

        <div class="faqs-accordion-list" id="faqAccordionList">
          @foreach ($faqList as $idx => $faq)
            @php $isOpen = $idx === 0; @endphp
            <div class="faq-item {{ $isOpen ? 'is-open' : '' }}" data-faq-cat="{{ $faq->category }}">
              <button type="button" class="faq-question" aria-expanded="{{ $isOpen ? 'true' : 'false' }}">
                <div>
                  <span class="faq-cat-tag">{{ $faq->category }}</span>
                  <span>{{ $faq->question }}</span>
                </div>
                <span class="faq-icon" aria-hidden="true">{!! $isOpen ? '&minus;' : '+' !!}</span>
              </button>
              <div class="faq-answer" @if (! $isOpen) hidden @endif>
                <p>{!! nl2br(e($faq->answer)) !!}</p>
              </div>
            </div>
          @endforeach
        </div>
      @else
        <p style="color: #6b7280; text-align: center; padding: 2rem 0;">No FAQs published yet.</p>
      @endif
    </div>
  </section>

  <!-- STILL HAVE QUESTIONS CTA (Black Section) -->
  <section class="section faqs-cta-section">
    <div class="container">
      <div class="nri-cta-minimal reveal">
        <div>
          <span class="section-tag tag-gold">STILL HAVE QUESTIONS?</span>
          <h2 class="text-light">Speak Directly With Our Nagpur Team</h2>
        </div>
        <div class="nri-cta-actions">
          <a href="{{ route('contact') }}" class="btn btn-gold">Contact Us &rarr;</a>
          @php
            $waDigits = preg_replace('/\D+/', '', (string) (($siteSettings['whatsapp_number'] ?? '') ?: '919823000000')) ?: '919823000000';
          @endphp
          <a
            href="https://wa.me/{{ $waDigits }}?text=Hello%20Himalaya%20Infra%20Projects%2C%20I%20have%20a%20question%20about%20your%20projects."
            target="_blank"
            rel="noopener noreferrer"
            class="btn btn-outline-light"
          >
            WhatsApp Advisory &nearr;
          </a>
        </div>
      </div>
    </div>
  </section>
@endsection
