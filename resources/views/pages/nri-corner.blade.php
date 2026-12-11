@extends('layouts.app')

@include('partials.page-seo', ['seoKey' => 'nri-corner'])

@section('content')
  <!-- NRI HERO BANNER -->
  @include('partials.page-header', ['pageKey' => 'nri-corner'])

  <!-- MINIMAL 4-PILLAR STRIP (Pure White) -->
  <section class="section nri-section">
    <div class="container">
      <div class="nri-minimal-strip reveal">
        <div class="nri-strip-item">
          <span class="nri-num">01</span>
          <h3>MahaRERA Verified</h3>
          <p>QR-coded disclosures &amp; clear titles.</p>
        </div>
        <div class="nri-strip-item">
          <span class="nri-num">02</span>
          <h3>Nagpur Growth</h3>
          <p>Samruddhi, Metro &amp; MIHAN momentum.</p>
        </div>
        <div class="nri-strip-item">
          <span class="nri-num">03</span>
          <h3>Virtual Walkthroughs</h3>
          <p>Live 1-on-1 video tours from abroad.</p>
        </div>
        <div class="nri-strip-item">
          <span class="nri-num">04</span>
          <h3>PoA &amp; NRE Support</h3>
          <p>Seamless remote registration &amp; banking.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- DETAILED TABBED NRI GUIDE (Black Minimal Section) -->
  <section class="section nri-guide-section">
    <div class="container">
      <div class="section-header-split">
        <div>
          <span class="section-tag tag-gold">NRI INVESTMENT GUIDE</span>
          <h2 class="section-title text-light">Everything You Need to Know</h2>
        </div>
        <div class="nri-tabs-bar" role="tablist" aria-label="NRI Investment Guide Sections">
          <button type="button" class="nri-tab-btn active" data-nri-tab="fema">Eligibility &amp; FEMA</button>
          <button type="button" class="nri-tab-btn" data-nri-tab="docs">Documents &amp; PoA</button>
          <button type="button" class="nri-tab-btn" data-nri-tab="tax">Loans &amp; Repatriation</button>
        </div>
      </div>

      <!-- TAB 1: ELIGIBILITY & FEMA -->
      <div class="nri-tab-panel" data-nri-panel="fema">
        <div class="nri-detail-list">
          <div class="nri-detail-row">
            <span class="nri-detail-key">Who Can Invest</span>
            <p>Non-Resident Indians (NRIs), Overseas Citizens of India (OCIs), and Persons of Indian Origin (PIOs) enjoy general permission under FEMA without prior RBI approval.</p>
          </div>
          <div class="nri-detail-row">
            <span class="nri-detail-key">Permitted Assets</span>
            <p>Residential apartments, villas, twin bungalows, and Grade-A commercial offices or retail spaces. (Agricultural land, plantation property, and farmhouses are excluded.)</p>
          </div>
          <div class="nri-detail-row">
            <span class="nri-detail-key">Funding Channels</span>
            <p>All payments must be routed via normal banking channels through NRE, NRO, or FCNR(B) accounts, or inward remittance from abroad.</p>
          </div>
          <div class="nri-detail-row">
            <span class="nri-detail-key">Joint Ownership</span>
            <p>Properties may be held individually or jointly with another NRI/OCI, or with a resident Indian relative on a &ldquo;former or survivor&rdquo; basis.</p>
          </div>
        </div>
      </div>

      <!-- TAB 2: DOCUMENTS & POA -->
      <div class="nri-tab-panel" data-nri-panel="docs" hidden>
        <div class="nri-detail-list">
          <div class="nri-detail-row">
            <span class="nri-detail-key">Identity Proof</span>
            <p>Valid Indian Passport (for NRIs) or OCI / PIO Card along with foreign passport (for OCIs).</p>
          </div>
          <div class="nri-detail-row">
            <span class="nri-detail-key">Tax &amp; Address</span>
            <p>Indian PAN Card (mandatory for property registration and TDS filings) and verified overseas residential address proof.</p>
          </div>
          <div class="nri-detail-row">
            <span class="nri-detail-key">Banking Records</span>
            <p>Cancelled cheque or recent statement from your NRE / NRO bank account used for booking and milestone payments.</p>
          </div>
          <div class="nri-detail-row">
            <span class="nri-detail-key">Power of Attorney</span>
            <p>If executing registration remotely, a specific PoA attested by the Indian Consulate/Embassy and adjudicated in Nagpur lets a trusted representative sign on your behalf.</p>
          </div>
        </div>
      </div>

      <!-- TAB 3: LOANS & REPATRIATION -->
      <div class="nri-tab-panel" data-nri-panel="tax" hidden>
        <div class="nri-detail-list">
          <div class="nri-detail-row">
            <span class="nri-detail-key">Home Loans</span>
            <p>Up to 80% financing available from RBI-approved Indian banks and housing finance institutions, repayable via NRE/NRO accounts or rental income.</p>
          </div>
          <div class="nri-detail-row">
            <span class="nri-detail-key">Rental Income</span>
            <p>Rental proceeds from Nagpur residential or commercial properties can be credited to your NRO account and repatriated after applicable taxes.</p>
          </div>
          <div class="nri-detail-row">
            <span class="nri-detail-key">Sale Repatriation</span>
            <p>Sale proceeds of up to two residential properties (purchased via NRE/FCNR funds) are freely repatriable up to the original foreign-exchange amount remitted; NRO balances allow up to USD 1 million per financial year.</p>
          </div>
          <div class="nri-detail-row">
            <span class="nri-detail-key">TDS &amp; Tax Relief</span>
            <p>Standard Stamp Duty &amp; Registration apply, and Double Taxation Avoidance Agreements (DTAA) help avoid double taxation in your country of residence.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- 4-STEP REMOTE BOOKING PROCESS (Pure White) -->
  <section class="section nri-steps-section">
    <div class="container">
      <div class="section-header-split">
        <div>
          <span class="section-tag tag-gold">REMOTE PROCESS</span>
          <h2 class="section-title">How NRIs Book With Us</h2>
        </div>
        <p class="section-lead">
          A transparent four-step journey designed so you can evaluate, reserve, and register your property without leaving your city.
        </p>
      </div>

      <div class="nri-steps-grid">
        <div class="nri-step-card reveal">
          <span class="nri-step-badge">STEP 01</span>
          <h3>Live Video Consultation</h3>
          <p>Review floor plans, orientation, pricing sheets, and a live site walkthrough with our Nagpur advisory desk.</p>
        </div>
        <div class="nri-step-card reveal">
          <span class="nri-step-badge">STEP 02</span>
          <h3>Unit Reservation</h3>
          <p>Lock in your preferred unit via NRE/NRO transfer and receive digital MahaRERA allotment documentation.</p>
        </div>
        <div class="nri-step-card reveal">
          <span class="nri-step-badge">STEP 03</span>
          <h3>PoA &amp; Bank Sanction</h3>
          <p>Coordinate Power of Attorney attestation at your local Indian Consulate and home loan sanction if required.</p>
        </div>
        <div class="nri-step-card reveal">
          <span class="nri-step-badge">STEP 04</span>
          <h3>Registration &amp; Handover</h3>
          <p>Receive milestone photo/video updates through completion, followed by seamless registration and key handover.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- NRI FREQUENTLY ASKED QUESTIONS (Black Minimal Accordion) -->
  <section class="section nri-faq-section">
    <div class="container">
      <div class="section-header-split">
        <div>
          <span class="section-tag tag-gold">NRI FAQS</span>
          <h2 class="section-title text-light">Frequently Asked Questions</h2>
        </div>
        <p class="section-lead text-light-muted">
          Quick answers on FEMA regulations, taxation, Power of Attorney, and remote property management.
        </p>
      </div>

      <div class="nri-faq-list" id="nriFaqList">
        <div class="nri-faq-item is-open">
          <button type="button" class="nri-faq-question" aria-expanded="true">
            <span>Can NRIs and OCIs buy both residential and commercial properties in Nagpur?</span>
            <span class="nri-faq-icon" aria-hidden="true">&minus;</span>
          </button>
          <div class="nri-faq-answer">
            <p>Yes. Under FEMA general permission, NRIs and OCIs can freely purchase residential apartments, twin bungalows, villas, and commercial offices or retail spaces in India without prior RBI approval. Only agricultural land, plantation property, and farmhouses are restricted.</p>
          </div>
        </div>

        <div class="nri-faq-item">
          <button type="button" class="nri-faq-question" aria-expanded="false">
            <span>How can I complete property registration without travelling to India?</span>
            <span class="nri-faq-icon" aria-hidden="true">+</span>
          </button>
          <div class="nri-faq-answer" hidden>
            <p>You can execute a specific Power of Attorney (PoA) in favour of a trusted family member or representative in Nagpur. The PoA is notarized and attested at the Indian Embassy or Consulate in your country of residence, then adjudicated in Nagpur for sub-registrar execution.</p>
          </div>
        </div>

        <div class="nri-faq-item">
          <button type="button" class="nri-faq-question" aria-expanded="false">
            <span>What is the home loan eligibility and tenure for NRI buyers?</span>
            <span class="nri-faq-icon" aria-hidden="true">+</span>
          </button>
          <div class="nri-faq-answer" hidden>
            <p>Leading Indian banks and housing finance companies offer NRIs up to 75%–80% of the property value with tenures typically ranging up to 15–20 years, subject to overseas income proof, employment contract, and NRE/NRO account statements.</p>
          </div>
        </div>

        <div class="nri-faq-item">
          <button type="button" class="nri-faq-question" aria-expanded="false">
            <span>Are rental income and sale proceeds repatriable abroad?</span>
            <span class="nri-faq-icon" aria-hidden="true">+</span>
          </button>
          <div class="nri-faq-answer" hidden>
            <p>Yes. Rental income credited to your NRO account is repatriable after paying applicable Indian taxes. Sale proceeds of up to two residential properties funded via NRE/FCNR remittances are freely repatriable up to the original foreign exchange remitted, and NRO balances allow up to USD 1 million per financial year.</p>
          </div>
        </div>

        <div class="nri-faq-item">
          <button type="button" class="nri-faq-question" aria-expanded="false">
            <span>What TDS rules apply when buying property in India?</span>
            <span class="nri-faq-icon" aria-hidden="true">+</span>
          </button>
          <div class="nri-faq-answer" hidden>
            <p>When purchasing from a resident developer like Himalaya Infra Projects on properties valued at ₹50 lakhs or above, standard 1% TDS under Section 194-IA applies on each installment. We guide you through challan filing and Form 16B issuance.</p>
          </div>
        </div>

        <div class="nri-faq-item">
          <button type="button" class="nri-faq-question" aria-expanded="false">
            <span>How does Himalaya Infra keep NRI buyers updated during construction?</span>
            <span class="nri-faq-icon" aria-hidden="true">+</span>
          </button>
          <div class="nri-faq-answer" hidden>
            <p>Our dedicated Nagpur relationship desk shares periodic site photographs, MahaRERA-aligned stage updates, and live WhatsApp/Zoom video walkthroughs so you always have complete visibility into your investment.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- MINIMAL NRI DESK CTA & 3 CONTACTS (Pure White) -->
  <section class="section nri-cta-section">
    <div class="container">
      <div class="nri-cta-minimal reveal">
        <div>
          <span class="section-tag tag-gold">NRI ADVISORY DESK</span>
          <h2>Ready for a Live Virtual Walkthrough?</h2>
        </div>
        <div class="nri-cta-actions">
          @php
            $nriWa = preg_replace('/\D+/', '', (string) (($siteSettings['whatsapp_number'] ?? '') ?: '919823000000')) ?: '919823000000';
          @endphp
          <a
            href="https://wa.me/{{ $nriWa }}?text=Hello%20Himalaya%20Infra%20Projects%2C%20I%20am%20an%20NRI%20investor%20and%20would%20like%20to%20schedule%20a%20virtual%20consultation."
            target="_blank"
            rel="noopener noreferrer"
            class="btn btn-gold"
          >
            WhatsApp NRI Desk &nearr;
          </a>
          <a href="{{ route('projects') }}" class="btn btn-ghost blog-contact-btn">Explore Projects &rarr;</a>
        </div>
      </div>

      <div class="nri-contacts-grid reveal">
        <div class="nri-contact-card">
          <span class="nri-contact-role">NRI Advisory Lead</span>
          <h3>Rajesh Deshmukh</h3>
          <a href="tel:+919823000001" class="nri-contact-phone">+91 98230 00001</a>
        </div>
        <div class="nri-contact-card">
          <span class="nri-contact-role">Senior Sales Advisor</span>
          <h3>Priya Kulkarni</h3>
          <a href="tel:+919823000002" class="nri-contact-phone">+91 98230 00002</a>
        </div>
        <div class="nri-contact-card">
          <span class="nri-contact-role">Legal &amp; PoA Coordinator</span>
          <h3>Amit Joshi</h3>
          <a href="tel:+919823000003" class="nri-contact-phone">+91 98230 00003</a>
        </div>
      </div>
    </div>
  </section>
@endsection
