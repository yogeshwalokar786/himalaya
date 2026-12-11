@extends('layouts.app')

@include('partials.page-seo', ['seoKey' => 'about'])

@section('content')
<!-- ABOUT HERO BANNER -->
    @include('partials.page-header', ['pageKey' => 'about'])

    <!-- COMPANY OVERVIEW & LEGACY (Prestige + Himalaya Heritage) -->
    <section class="section about-overview">
      <div class="container overview-grid">
        <div class="overview-visual reveal">
          <div class="overview-frame">
            <img src="{{ asset('assets/project-empire.jpg') }}" alt="Himalaya Infra Projects architectural landmark in Nagpur" />
          </div>
          <div class="overview-badge">
            <span class="badge-year">1987</span>
            <span class="badge-caption">Year Founded<br />Nagpur, Maharashtra</span>
          </div>
        </div>

        <div class="overview-copy reveal">
          <span class="section-tag tag-gold">COMPANY PROFILE</span>
          <h2 class="section-title">A Legacy Built on Quality, Integrity &amp; Sustainability</h2>
          <p>
            Himalaya Infraprojects Pvt. Ltd. is one of the leading real estate developers in Central India. For nearly four decades, we persist with our responsibility to excellence by striving for quality in every project. The high quality and luxurious residential projects make us one of the most trusted brands of Nagpur. We preserve the foundation of quality, integrity and sustainability, which has made the business an ever-expanding success for our organization. Embracing a dedicated commitment to quality and customer service, we create valuable assets for our customers.
          </p>
          <p>
            Our people are essential to our success. Leveraging the creativity, entrepreneurship and innovation, we collaborate across disciplines to consistently create real estate landmarks of enduring value around our city. We pride ourselves on being accomplished and knowledgeable in all aspects of civil work and this has established us as major players in this industry.
          </p>
          <blockquote class="about-profile-quote">
            &ldquo;Our vision is to build beautiful and sustainable cities, thereby improving the quality of public life.&rdquo;
          </blockquote>
          <div class="overview-metrics">
            <div>
              <strong>37+</strong>
              <span>Years of Experience</span>
            </div>
            <div>
              <strong>30+</strong>
              <span>Delivered Landmarks</span>
            </div>
            <div>
              <strong>3,500+</strong>
              <span>Happy Families</span>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- VISION, MISSION & PHILOSOPHY (Dark Section) -->
    <section class="section about-vision-section">
      <img src="{{ asset('assets/bg-colony-elevation.png') }}" alt="" class="dark-bg-building" aria-hidden="true" loading="lazy" />
      <div class="container">
        <div class="section-header-split">
          <div>
            <span class="section-pill">
              <span class="pill-dot" aria-hidden="true"></span>
              PURPOSE &amp; VALUES
            </span>
            <h2 class="section-title text-light">Our <span class="text-gold">Vision, Mission</span> &amp; Core Values</h2>
          </div>
          <p class="section-lead text-muted-light">
            Guided by Prestige-grade corporate governance and Himalaya Infra's lifelong commitment to quality, integrity, and sustainability.
          </p>
        </div>

        <div class="pillars-grid">
          <div class="pillar-card reveal">
            <span class="pillar-num">01</span>
            <h3>Our Vision</h3>
            <p>To set the benchmark for sustainable residential and commercial real estate across Central India through timeless design and engineering excellence.</p>
          </div>
          <div class="pillar-card reveal">
            <span class="pillar-num">02</span>
            <h3>Our Mission</h3>
            <p>To craft thoughtfully ventilated homes and Grade-A workspaces delivered on schedule with complete RERA transparency and customer-first care.</p>
          </div>
          <div class="pillar-card reveal">
            <span class="pillar-num">03</span>
            <h3>Core Values</h3>
            <p><strong>Quality</strong> in every structural detail, <strong>Integrity</strong> in every commitment, and <strong>Sustainability</strong> aligned with CII-IGBC green standards.</p>
          </div>
        </div>
      </div>
    </section>

    <!-- MILESTONES TIMELINE (1987 - 2026) -->
    <section class="section about-milestones">
      <div class="container">
        <div class="section-header-split">
          <div>
            <span class="section-tag tag-gold">JOURNEY OF EXCELLENCE</span>
            <h2 class="section-title">Milestones by Decade</h2>
          </div>
          <div class="decade-tabs" role="tablist" aria-label="Filter Milestones by Decade">
            <button type="button" class="pill active" data-decade="1980s">1980s</button>
            <button type="button" class="pill" data-decade="1990s">1990s</button>
            <button type="button" class="pill" data-decade="2000s">2000s</button>
            <button type="button" class="pill" data-decade="2010s">2010s</button>
            <button type="button" class="pill" data-decade="2020s">2020s</button>
            <button type="button" class="pill" data-decade="all">All</button>
          </div>
        </div>

        <div class="decades-timeline" id="decadesTimeline">
          <!-- 1980s -->
          <div class="decade-group active" data-decade-group="1980s">
            <div class="decade-label-col">
              <span class="decade-num">1980s</span>
              <span class="decade-title">The Foundation</span>
            </div>
            <div class="decade-years-col">
              <div class="year-entry">
                <span class="year-badge">1987</span>
                <div>
                  <h3>Himalaya Infra Founded in Nagpur</h3>
                  <p>Civil engineer Sunil Duddalwar establishes the group with a focus on structural integrity and customer trust.</p>
                </div>
              </div>
            </div>
          </div>

          <!-- 1990s -->
          <div class="decade-group" data-decade-group="1990s">
            <div class="decade-label-col">
              <span class="decade-num">1990s</span>
              <span class="decade-title">Early Landmarks</span>
            </div>
            <div class="decade-years-col">
              <div class="year-entry">
                <span class="year-badge">1992</span>
                <div>
                  <h3>Himalaya Apartments</h3>
                  <p>Delivered one of Nagpur's foundational multi-unit residential communities on schedule.</p>
                </div>
              </div>
              <div class="year-entry">
                <span class="year-badge">1998</span>
                <div>
                  <h3>Him Sai &amp; Manoshanti</h3>
                  <p>Completed twin heritage residential landmarks known for enduring construction quality.</p>
                </div>
              </div>
            </div>
          </div>

          <!-- 2000s -->
          <div class="decade-group" data-decade-group="2000s">
            <div class="decade-label-col">
              <span class="decade-num">2000s</span>
              <span class="decade-title">Expanding Trust</span>
            </div>
            <div class="decade-years-col">
              <div class="year-entry">
                <span class="year-badge">2004</span>
                <div>
                  <h3>Him Gauri</h3>
                  <p>Completed classic urban residences in West Nagpur, strengthening multi-generational homeowner trust.</p>
                </div>
              </div>
              <div class="year-entry">
                <span class="year-badge">2008</span>
                <div>
                  <h3>CREDAI &amp; Quality Systems</h3>
                  <p>Expanded engineering governance and regional industry leadership across Vidarbha.</p>
                </div>
              </div>
            </div>
          </div>

          <!-- 2010s -->
          <div class="decade-group" data-decade-group="2010s">
            <div class="decade-label-col">
              <span class="decade-num">2010s</span>
              <span class="decade-title">Urban Communities</span>
            </div>
            <div class="decade-years-col">
              <div class="year-entry">
                <span class="year-badge">2010</span>
                <div>
                  <h3>Himalaya Himsagar</h3>
                  <p>Delivered modern urban apartments in Central Nagpur with spacious ventilated layouts.</p>
                </div>
              </div>
              <div class="year-entry">
                <span class="year-badge">2015</span>
                <div>
                  <h3>Himalaya Paradise</h3>
                  <p>Completed a landmark residential enclave in South-West Nagpur with community amenities.</p>
                </div>
              </div>
            </div>
          </div>

          <!-- 2020s -->
          <div class="decade-group" data-decade-group="2020s">
            <div class="decade-label-col">
              <span class="decade-num">2020s</span>
              <span class="decade-title">Flagship &amp; Commercial Era</span>
            </div>
            <div class="decade-years-col">
              <div class="year-entry">
                <span class="year-badge">2021</span>
                <div>
                  <h3>Himalaya Empire</h3>
                  <p>Delivered luxury 2 &amp; 3 BHK residences in Narendra Nagar, Nagpur.</p>
                </div>
              </div>
              <div class="year-entry">
                <span class="year-badge">2023</span>
                <div>
                  <h3>Himalaya Capital</h3>
                  <p>Launched a Grade-A commercial office and retail destination in Central Nagpur.</p>
                </div>
              </div>
              <div class="year-entry">
                <span class="year-badge">2024</span>
                <div>
                  <h3>Himalaya Sunshine</h3>
                  <p>Introduced an expansive integrated enclave of twin bungalows, row houses, and 2/3 BHK homes in Dabha.</p>
                </div>
              </div>
              <div class="year-entry">
                <span class="year-badge">2025</span>
                <div>
                  <h3>Himalaya Signature</h3>
                  <p>Unveiled flagship luxury residences featuring spacious Flat No. 101–601 layouts and CII-IGBC green design.</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- BOARD OF DIRECTORS -->
    <section class="section directors-section directors-dark" id="leadership">
      <div class="container">
        <div class="section-header-split">
          <div>
            <span class="section-tag tag-gold">BOARD OF DIRECTORS</span>
            <h2 class="section-title text-light">Leadership &amp; Stewardship</h2>
          </div>
          <p class="section-lead text-muted-light">
            Civil engineering leadership combining decades of local trust with global structural expertise.
          </p>
        </div>

        @include('partials.directors-cards', ['directors' => $directors ?? collect()])
      </div>
    </section>

    <!-- PROMOTER'S PROFILE -->
    <section class="section about-promoter-section">
      <div class="container">
        <div class="section-header-split">
          <div>
            <span class="section-tag tag-gold">PROMOTER'S PROFILE</span>
            <h2 class="section-title">Leadership Driving Central India's Growth</h2>
          </div>
          <p class="section-lead">
            Civil engineering vision, CREDAI &amp; CII-IGBC stewardship, and multi-generational excellence.
          </p>
        </div>

        <div class="about-promoter-grid">
          <div class="about-promoter-copy reveal">
            <p class="about-promoter-lead">
              Driven by the enormous experience of group chairman and CEO <strong>Mr. Sunil Duddalwar</strong>, Himalaya Group has been leading its growth since past four decades and delivering successful projects across Nagpur. Under his invaluable guidance, the Company has initiated in becoming one of the greatest rising entities in the realty sector.
            </p>
            <p>
              Mr. Sunil Duddalwar graduated as a Civil Engineer from University of Mysore, India in 1986. He had been the President of CREDAI Nagpur from 2007 to 2012 for 2 successive terms and 5 years of tenure as President is the longest for anyone serving as the President of the top local body of real estate developers in the city till this date. He is currently serving as the founding Co-Chairman of Confederation of Indian Industry: Indian Green Building Council (CII-IGBC), Vidarbha Chapter. He takes an active part in shaping the future growth of Nagpur. Out of Nagpur's population of 3 million, his name was featured in the coveted list of 50 people chosen as <em>&lsquo;Icons of Nagpur&rsquo;</em> in 2013 in recognition of his outstanding contribution to the local economy as a leader of the construction industry and his various philanthropic initiatives.
            </p>
            <p>
              Mr. Sunil at the rudder and his young son <strong>Kunal Duddalwar</strong> joining the Group as a Group Director, the company grew by leaps and bounds over the next few years. Kunal Duddalwar oversees the design and construction activities of the company. He has graduated from Visvesvaraya National Institute of Technology, Nagpur with Bachelors in Civil Engineering and earned a Masters in Civil Engineering from Columbia University, New York City.
            </p>
          </div>

          <aside class="about-promoter-highlights reveal">
            <div class="about-promoter-card">
              <span class="about-promoter-label">KEY CREDENTIALS</span>
              <ul>
                <li><span class="cred-badge">1986</span><span>B.E. Civil Engineering, University of Mysore</span></li>
                <li><span class="cred-badge">2007&ndash;2012</span><span>Longest-serving President, CREDAI Nagpur (2 terms)</span></li>
                <li><span class="cred-badge">CII-IGBC</span><span>Founding Co-Chairman, Vidarbha Chapter</span></li>
                <li><span class="cred-badge">2013</span><span>Featured among 50 &lsquo;Icons of Nagpur&rsquo;</span></li>
                <li><span class="cred-badge">Director</span><span>Kunal Duddalwar &mdash; B.Tech (VNIT Nagpur) &bull; M.S. Civil (Columbia University, NYC)</span></li>
              </ul>
            </div>
          </aside>
        </div>
      </div>
    </section>

    <!-- TETE-A-TETE (FOUNDER INTERVIEW) -->
    <section class="section about-tete-section">
      <div class="container">
        <div class="section-header-split">
          <div>
            <span class="section-pill">
              <span class="pill-dot" aria-hidden="true"></span>
              TETE-A-TETE
            </span>
            <h2 class="section-title text-light">In Conversation with <span class="text-gold">Sunil Duddalwar</span></h2>
          </div>
          <p class="section-lead text-muted-light">
            Reflections on beginning the journey, overcoming industry challenges, and building sustainable cities.
          </p>
        </div>

        <div class="about-tete-layout">
          <aside class="about-tete-aside reveal">
            <div class="about-tete-portrait-card">
              <img src="{{ asset('assets/about-tete-architecture.jpg') }}" alt="Himalaya Infra Projects — Modern Luxury Architecture at Twilight" loading="lazy" />
              <div class="about-tete-quote-block">
                <span class="about-tete-quote-tag">SUCCESS MANTRA</span>
                <blockquote>&ldquo;Live in the present moment.&rdquo;</blockquote>
                <p>Mr. Sunil Duddalwar &mdash; Group Chairman &amp; CEO</p>
              </div>
            </div>
          </aside>

          <div class="about-tete-accordion reveal">
            <details class="about-tete-item" open>
              <summary>
                <span class="about-tete-num">01</span>
                <span class="about-tete-q">You have carved out a niche for yourself in real estate world. How did the journey begin?</span>
                <span class="about-tete-icon" aria-hidden="true"></span>
              </summary>
              <div class="about-tete-answer">
                <p>
                  I graduated as a civil engineer from University of Mysore, India in 1986. During my extensive travelling with my parents, I came across skyscrapers and beautiful constructions all over the world. As a child, I had a dream to construct such beautiful and luxurious homes in Nagpur. With this great vision, founded Himalaya Infra project in 1988 and successfully completed our first project &ldquo;Diamond Ring&rdquo; in Ravi Nagar, Nagpur. We have been leading the growth of the company since past four decades.
                </p>
              </div>
            </details>

            <details class="about-tete-item">
              <summary>
                <span class="about-tete-num">02</span>
                <span class="about-tete-q">What are the challenges you have had to face in meeting your goals?</span>
                <span class="about-tete-icon" aria-hidden="true"></span>
              </summary>
              <div class="about-tete-answer">
                <p>
                  At the time I started working in construction field, the challenges I faced during my journey were mainly shortage of qualified workers, generational differences, technology adoption, environmental sustainability and project complexity. As the concept was new, there was no system and no perfect guidelines. Many things, we had to invent and learn by ourselves.
                </p>
              </div>
            </details>

            <details class="about-tete-item">
              <summary>
                <span class="about-tete-num">03</span>
                <span class="about-tete-q">What prospects do you see for yourself in the near future as an entrepreneur?</span>
                <span class="about-tete-icon" aria-hidden="true"></span>
              </summary>
              <div class="about-tete-answer">
                <p>
                  Construction Industry is one of the growing industries of today that has a great impact on the economy of our nation. The scope of Construction Industry is too broad in the future. My vision is to build beautiful and sustainable cities, thereby improving the quality of public life. At the end of the day, it is great satisfaction for me when I am medium to fulfill the dreams of people to build their homes.
                </p>
              </div>
            </details>

            <details class="about-tete-item">
              <summary>
                <span class="about-tete-num">04</span>
                <span class="about-tete-q">What, according to you, has been your mantra for success?</span>
                <span class="about-tete-icon" aria-hidden="true"></span>
              </summary>
              <div class="about-tete-answer">
                <p class="about-tete-mantra">&ldquo;Live in the present moment&rdquo; is my mantra.</p>
                <p>
                  This is always at the top of my list of essential entrepreneurial qualities. Passion and hard work are at the core of many entrepreneurs. We all need those things. But it is very necessary to keep cool during day-to-day events. Abrupt reactions and decisions don't do you or your company any good. To prevent them, I try to plan proactively, calmly and keep the big picture in mind.
                </p>
              </div>
            </details>

            <details class="about-tete-item">
              <summary>
                <span class="about-tete-num">05</span>
                <span class="about-tete-q">What role do you see of your sector/industry in nation-building? How do you see yourself contributing to the cause?</span>
                <span class="about-tete-icon" aria-hidden="true"></span>
              </summary>
              <div class="about-tete-answer">
                <p>
                  Construction is an important sector that contributes greatly in the economic growth of a nation. The Construction Industry is an investment-led sector where government shows high interest. Government contracts with Construction Industry to develop infrastructure related to health, transport as well as education sector. For prosperity of any nation, Construction Industry is quintessential.
                </p>
                <p>
                  Himalaya Infra Project is contributing to this cause by constructing and developing the beautiful, luxurious and comfortable residential projects, apartments, bungalows, row houses and offices.
                </p>
              </div>
            </details>

            <details class="about-tete-item">
              <summary>
                <span class="about-tete-num">06</span>
                <span class="about-tete-q">What are your pursuits (apart from your work interests) that help you to unwind?</span>
                <span class="about-tete-icon" aria-hidden="true"></span>
              </summary>
              <div class="about-tete-answer">
                <p>
                  Spending time with family is the great way to unwind myself. I also spend time with nature, listen to silent music and do meditation.
                </p>
              </div>
            </details>
          </div>
        </div>
      </div>
    </section>

    <!-- SHOWCASE PROJECTS -->
    <section class="section about-showcase-section">
      <div class="container">
        <div class="about-showcase-box reveal">
          <div class="about-showcase-copy">
            <span class="section-tag tag-gold">SHOWCASE PROJECTS</span>
            <h2>Himalaya Infra Landmarks</h2>
            <p class="about-showcase-sub">Twin Bungalows, Row Houses, Apartments &amp; Commercial Spaces</p>
            <p>
              Surely it is a dream to have our own house and Himalaya Infra Projects promises you the life you have been dreaming for. You are going to spend entire life in your Home and thus while choosing it, make such a decision that pleases you for lifetime and lets you feel proud of yourself.
            </p>
            <a href="{{ route('projects') }}" class="btn btn-gold btn-sm">Explore Our Projects &rarr;</a>
          </div>
          <div class="about-showcase-media">
            <img src="{{ asset('assets/hero-architecture.jpg') }}" alt="Himalaya Infra Projects — Twin Bungalows, Row Houses, Apartments and Commercial Spaces" loading="lazy" />
          </div>
        </div>
      </div>
    </section>

    <!-- ACCREDITATIONS & GREEN COMMITMENT -->
    <section class="section about-accreditations">
      <div class="container">
        <div class="accreditations-grid">
          <div class="accred-item reveal">
            <span class="accred-tag">INDUSTRY BODY</span>
            <h3>CREDAI Nagpur</h3>
            <p>Active leadership and adherence to ethical real-estate development practices across Vidarbha.</p>
          </div>
          <div class="accred-item reveal">
            <span class="accred-tag">SUSTAINABILITY</span>
            <h3>CII-IGBC Vidarbha</h3>
            <p>Championing green building architecture, solar readiness, and water conservation.</p>
          </div>
          <div class="accred-item reveal">
            <span class="accred-tag">REGULATORY</span>
            <h3>MahaRERA Compliant</h3>
            <p>Full statutory transparency, clear titles, and milestone-driven project accountability.</p>
          </div>
          <div class="accred-item reveal">
            <span class="accred-tag">ENGINEERING</span>
            <h3>Structural Rigor</h3>
            <p>Seismic-resilient RCC design and multi-stage quality audits on every site.</p>
          </div>
        </div>
      </div>
    </section>
@endsection

@push('modals')
<!-- PRESTIGE-STYLE CORPORATE FOOTER -->
@endpush
