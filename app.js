/* ==========================================================================
   Theme Name: bluebasetechnologies
   Author: Bluebase Technologies
   Project: Himalaya Infra Projects
   ========================================================================== */

document.addEventListener('DOMContentLoaded', () => {
  const header = document.getElementById('siteHeader');
  const menuToggle = document.getElementById('menuToggle');
  const mobileDrawer = document.getElementById('mobileDrawer');
  const drawerClose = document.getElementById('drawerClose');
  const drawerLinks = document.querySelectorAll('.drawer-link');

  // Hero Video Ready State
  const heroVideo = document.getElementById('heroVideo');

  if (heroVideo) {
    const markVideoReady = () => heroVideo.classList.add('is-ready');
    if (heroVideo.readyState >= 2) {
      markVideoReady();
    }
    heroVideo.addEventListener('loadeddata', markVideoReady);
    heroVideo.addEventListener('canplay', markVideoReady);
    heroVideo.addEventListener('playing', markVideoReady);
    heroVideo.play().catch(() => {});
  }

  // Sticky Header Scroll State
  const handleScroll = () => {
    if (window.scrollY > 40) {
      header.classList.add('scrolled');
    } else {
      header.classList.remove('scrolled');
    }
  };
  window.addEventListener('scroll', handleScroll, { passive: true });
  handleScroll();

  // Mobile Drawer Controls
  const toggleDrawer = (open) => {
    mobileDrawer.classList.toggle('open', open);
    mobileDrawer.setAttribute('aria-hidden', String(!open));
    menuToggle.setAttribute('aria-expanded', String(open));
  };

  menuToggle.addEventListener('click', () => toggleDrawer(true));
  drawerClose.addEventListener('click', () => toggleDrawer(false));
  mobileDrawer.addEventListener('click', (e) => {
    if (e.target === mobileDrawer) toggleDrawer(false);
  });
  drawerLinks.forEach((link) => {
    link.addEventListener('click', () => toggleDrawer(false));
  });

  // Scroll Reveal Observer
  const revealItems = document.querySelectorAll('.reveal');
  const revealObserver = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add('visible');
          revealObserver.unobserve(entry.target);
        }
      });
    },
    { threshold: 0.12, rootMargin: '0px 0px -30px 0px' }
  );
  revealItems.forEach((el) => revealObserver.observe(el));

  // Antra-Style Counter Count-Up Animation (runs when user scrolls to #counters)
  const countersContainer = document.getElementById('counters');
  const counterValues = document.querySelectorAll('.counter-value[data-count]');
  let countersStarted = false;

  counterValues.forEach((el) => {
    el.textContent = '0';
  });

  if (countersContainer && counterValues.length) {
    const counterObserver = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (!entry.isIntersecting || countersStarted) return;
          countersStarted = true;

          counterValues.forEach((el) => {
            const target = parseInt(el.dataset.count, 10) || 0;
            const duration = 1400;
            const start = performance.now();

            const step = (now) => {
              const progress = Math.min((now - start) / duration, 1);
              const eased = 1 - Math.pow(1 - progress, 3);
              el.textContent = Math.floor(eased * target).toLocaleString('en-IN');
              if (progress < 1) {
                requestAnimationFrame(step);
              } else {
                el.textContent = target.toLocaleString('en-IN');
              }
            };
            requestAnimationFrame(step);
          });

          counterObserver.unobserve(countersContainer);
        });
      },
      { threshold: 0.25, rootMargin: '0px 0px -12% 0px' }
    );
    counterObserver.observe(countersContainer);
  }

  // Scroll-Linked Floor Plan Motion in Counter Section
  const counterSection = document.getElementById('counters');
  const counterScrollImg = document.getElementById('counterScrollImg');
  if (counterSection && counterScrollImg) {
    const updateScrollFloorPlan = () => {
      const rect = counterSection.getBoundingClientRect();
      const vh = window.innerHeight || 800;
      if (rect.bottom >= 0 && rect.top <= vh) {
        const progress = (vh - rect.top) / (vh + rect.height);
        const factor = window.innerWidth <= 768 ? 0.22 : 1;
        const shiftX = (120 - 240 * progress) * factor;
        counterScrollImg.style.transform = `translate3d(${shiftX.toFixed(1)}px, 0px, 0px)`;
      }
    };
    window.addEventListener('scroll', updateScrollFloorPlan, { passive: true });
    updateScrollFloorPlan();
  }

  // Quick Filter Logic
  const quickPills = document.querySelectorAll('[data-quick-filter]');
  const projectCards = document.querySelectorAll('.project-card');
  const emptyState = document.getElementById('emptyState');
  const resetFiltersBtn = document.getElementById('resetFiltersBtn');
  let activeStatus = 'all';

  const applyFilters = (status = activeStatus) => {
    activeStatus = status;
    let visibleCount = 0;

    projectCards.forEach((card) => {
      const isVisible = status === 'all' || card.dataset.status === status;
      card.style.display = isVisible ? 'flex' : 'none';
      if (isVisible) visibleCount++;
    });

    if (emptyState) emptyState.hidden = visibleCount > 0;
  };

  quickPills.forEach((pill) => {
    pill.addEventListener('click', () => {
      const targetStatus = pill.dataset.quickFilter;
      quickPills.forEach((p) => p.classList.remove('active'));
      pill.classList.add('active');
      applyFilters(targetStatus);
    });
  });

  if (resetFiltersBtn) {
    resetFiltersBtn.addEventListener('click', () => {
      quickPills.forEach((p) => p.classList.toggle('active', p.dataset.quickFilter === 'all'));
      applyFilters('all');
    });
  }

  // Google Maps (Nagpur) Interactive Pins & Timeline List Sync
  const mapEl = document.getElementById('nagpurGoogleMap');
  const mapListItems = document.querySelectorAll('.map-list-item[data-pin-target]');

  if (mapEl && typeof L !== 'undefined') {
    const nagpurMap = L.map('nagpurGoogleMap', {
      center: [21.1458, 79.0882],
      zoom: 12,
      dragging: false,
      touchZoom: false,
      scrollWheelZoom: false,
      doubleClickZoom: false,
      boxZoom: false,
      keyboard: false,
      zoomControl: false,
    });

    L.tileLayer('https://mt1.google.com/vt/lyrs=m&x={x}&y={y}&z={z}', {
      maxZoom: 20,
      attribution: '&copy; Google Maps',
    }).addTo(nagpurMap);

    const nagpurProjects = [
      { id: 'signature', cat: 'ongoing', name: 'Himalaya Signature', year: '2025 · Flagship', loc: 'West Nagpur', coords: [21.1498, 79.0485] },
      { id: 'sunshine', cat: 'ongoing', name: 'Himalaya Sunshine', year: '2024 · Ongoing', loc: 'Dabha, Nagpur', coords: [21.1705, 78.9990] },
      { id: 'capital', cat: 'commercial', name: 'Himalaya Capital', year: '2023 · Commercial', loc: 'Central Nagpur', coords: [21.1458, 79.0882] },
      { id: 'empire', cat: 'completed', name: 'Himalaya Empire', year: '2021 · Ready to Move', loc: 'Narendra Nagar, Nagpur', coords: [21.1072, 79.0706] },
      { id: 'paradise', cat: 'completed', name: 'Himalaya Paradise', year: '2015 · Completed', loc: 'South-West Nagpur', coords: [21.1185, 79.0460] },
      { id: 'himsagar', cat: 'completed', name: 'Himalaya Himsagar', year: '2010 · Completed', loc: 'East-Central Nagpur', coords: [21.1535, 79.1120] },
      { id: 'himgauri', cat: 'completed', name: 'Him Gauri', year: '2004 · Completed', loc: 'West Nagpur', coords: [21.1420, 79.0585] },
      { id: 'himsai', cat: 'completed', name: 'Him Sai & Manoshanti', year: '1998 · Heritage', loc: 'Nagpur', coords: [21.1245, 79.0925] },
      { id: 'apartments', cat: 'completed', name: 'Himalaya Apartments', year: '1992 · Foundational', loc: 'Nagpur', coords: [21.1365, 79.0760] },
    ];

    const markerMap = {};

    nagpurProjects.forEach((proj) => {
      const icon = L.divIcon({
        className: 'himalaya-map-pin-wrap',
        html: `<div class="himalaya-map-pin" data-pin-id="${proj.id}"><span class="pin-pulse"></span><span class="pin-dot"></span></div>`,
        iconSize: [28, 28],
        iconAnchor: [14, 14],
      });

      const marker = L.marker(proj.coords, { icon }).addTo(nagpurMap);
      marker.bindTooltip(
        `<span class="tt-year">${proj.year}</span><strong>${proj.name}</strong><span class="tt-loc">${proj.loc}</span>`,
        {
          direction: 'top',
          offset: [0, -10],
          className: 'himalaya-map-tooltip',
          opacity: 1,
        }
      );

      marker.on('mouseover', () => {
        mapListItems.forEach((item) => item.classList.toggle('active', item.dataset.pinTarget === proj.id));
      });
      marker.on('mouseout', () => {
        mapListItems.forEach((item) => item.classList.remove('active'));
      });

      markerMap[proj.id] = { marker, cat: proj.cat };
    });

    const mapFilterPills = document.querySelectorAll('[data-map-filter]');
    const mapCountBadge = document.getElementById('mapCountBadge');
    const mapResetBtn = document.getElementById('mapResetView');

    const fitVisibleMarkers = () => {
      const visibleCoords = [];
      Object.values(markerMap).forEach(({ marker }) => {
        if (nagpurMap.hasLayer(marker)) visibleCoords.push(marker.getLatLng());
      });
      if (visibleCoords.length > 1) {
        nagpurMap.fitBounds(L.latLngBounds(visibleCoords), { padding: [36, 36] });
      } else if (visibleCoords.length === 1) {
        nagpurMap.setView(visibleCoords[0], 13, { animate: true });
      } else {
        nagpurMap.setView([21.1458, 79.0882], 12, { animate: true });
      }
    };

    mapFilterPills.forEach((pill) => {
      pill.addEventListener('click', () => {
        const filterCat = pill.dataset.mapFilter;
        mapFilterPills.forEach((p) => p.classList.remove('active'));
        pill.classList.add('active');

        let visibleCount = 0;
        Object.entries(markerMap).forEach(([id, entry]) => {
          const show = filterCat === 'all' || entry.cat === filterCat;
          if (show) {
            if (!nagpurMap.hasLayer(entry.marker)) entry.marker.addTo(nagpurMap);
            visibleCount++;
          } else {
            if (nagpurMap.hasLayer(entry.marker)) nagpurMap.removeLayer(entry.marker);
          }
        });

        mapListItems.forEach((item) => {
          const show = filterCat === 'all' || item.dataset.mapCat === filterCat;
          item.style.display = show ? 'grid' : 'none';
        });

        if (mapCountBadge) mapCountBadge.textContent = `${visibleCount} ${visibleCount === 1 ? 'Site' : 'Sites'}`;
        fitVisibleMarkers();
      });
    });

    if (mapResetBtn) {
      mapResetBtn.addEventListener('click', fitVisibleMarkers);
    }

    mapListItems.forEach((item) => {
      const targetId = item.dataset.pinTarget;
      item.addEventListener('mouseenter', () => {
        mapListItems.forEach((el) => el.classList.toggle('active', el === item));
        const entry = markerMap[targetId];
        if (entry && nagpurMap.hasLayer(entry.marker)) {
          nagpurMap.panTo(entry.marker.getLatLng(), { animate: true });
          entry.marker.openTooltip();
        }
      });
      item.addEventListener('click', () => {
        const entry = markerMap[targetId];
        if (entry && nagpurMap.hasLayer(entry.marker)) {
          nagpurMap.setView(entry.marker.getLatLng(), 13, { animate: true });
          entry.marker.openTooltip();
        }
      });
      item.addEventListener('mouseleave', () => {
        item.classList.remove('active');
        const entry = markerMap[targetId];
        if (entry) entry.marker.closeTooltip();
      });
    });
  }

  // Scrollable Project Timeline Hint (blinks until scrolled to bottom)
  const mapProjectList = document.getElementById('mapProjectList');
  const mapScrollHint = document.getElementById('mapScrollHint');
  if (mapProjectList && mapScrollHint) {
    const updateScrollHint = () => {
      const canScroll = mapProjectList.scrollHeight > mapProjectList.clientHeight + 4;
      const atBottom =
        mapProjectList.scrollTop + mapProjectList.clientHeight >= mapProjectList.scrollHeight - 8;
      mapScrollHint.classList.toggle('hidden', !canScroll || atBottom);
    };
    mapProjectList.addEventListener('scroll', updateScrollHint, { passive: true });
    window.addEventListener('resize', updateScrollHint);
    updateScrollHint();
  }

  // Inquiry Modal Controls
  const inquiryModal = document.getElementById('inquiryModal');
  const modalClose = document.getElementById('modalClose');
  const modalProjectSubtitle = document.getElementById('modalProjectSubtitle');
  const modalProjectInput = document.getElementById('modalProjectInput');
  const modalForm = document.getElementById('modalForm');
  const modalFeedback = document.getElementById('modalFeedback');

  const openModal = (projectName) => {
    modalProjectInput.value = projectName;
    modalProjectSubtitle.textContent = `Enquiry for ${projectName} — Nagpur`;
    modalFeedback.textContent = '';
    inquiryModal.classList.add('open');
    inquiryModal.setAttribute('aria-hidden', 'false');
    toggleDrawer(false);
  };

  const closeModal = () => {
    inquiryModal.classList.remove('open');
    inquiryModal.setAttribute('aria-hidden', 'true');
  };

  if (inquiryModal && modalClose && modalForm) {
    document.querySelectorAll('[data-open-inquiry]').forEach((btn) => {
      btn.addEventListener('click', () => openModal(btn.dataset.openInquiry));
    });

    modalClose.addEventListener('click', closeModal);
    inquiryModal.addEventListener('click', (e) => {
      if (e.target === inquiryModal) closeModal();
    });
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && inquiryModal.classList.contains('open')) closeModal();
    });

    modalForm.addEventListener('submit', (e) => {
      e.preventDefault();
      const name = document.getElementById('modalName').value.trim();
      const project = modalProjectInput.value || 'Himalaya Infra Projects';
      modalFeedback.textContent = `Thank you, ${name}. Our advisory team will contact you shortly regarding ${project}.`;
      modalForm.reset();
    });
  }

  // Inline CTA Form (if present)
  const inlineForm = document.getElementById('inlineInquiryForm');
  const inlineFeedback = document.getElementById('inlineFeedback');

  if (inlineForm && inlineFeedback) {
    inlineForm.addEventListener('submit', (e) => {
      e.preventDefault();
      const name = document.getElementById('inlineName').value.trim();
      const project = document.getElementById('inlineProject').value;
      inlineFeedback.textContent = `Thank you, ${name}. Your site visit request for ${project} has been received.`;
      inlineForm.reset();
    });
  }

  // Single Project Page Dynamic Loader (project.html?id=...)
  const spTitle = document.getElementById('spTitle');
  if (spTitle) {
    const projectCatalog = {
      signature: {
        name: 'Himalaya Signature',
        stage: 'Current',
        statusPill: 'CURRENT · ONGOING · NAGPUR',
        subtitle: 'Flagship luxury residences in West Nagpur crafted with spacious 3D layouts, cross-ventilation, and CII-IGBC green building standards.',
        location: 'West Nagpur',
        config: 'Flat No. 101 – 601',
        floors: 'G + 6 Floors',
        flatsPerFloor: '1 Exclusive Flat',
        parking: '2 Covered Car Parks',
        rera: 'P50500054321',
        statusYear: 'Ongoing · 2025',
        heroImg: 'assets/hero-architecture.jpg',
        planImg: 'assets/k-flat-101.png',
        planHeading: '3D Isometric Floor Plan (101 – 601)',
        planDesc: 'Engineered for effortless natural daylight, privacy, and zero-waste circulation—featuring expansive living and dining zones, en-suite bedrooms, and private sit-out balconies.',
        coords: [21.1498, 79.0485],
      },
      sunshine: {
        name: 'Himalaya Sunshine',
        stage: 'Current',
        statusPill: 'CURRENT · ONGOING · DABHA',
        subtitle: 'An integrated residential enclave in Dabha blending private twin bungalows, contemporary row houses, and sunlit 2 & 3 BHK apartments.',
        location: 'Dabha, Nagpur',
        config: 'Bungalows & 2/3 BHK',
        floors: 'G + 4 Floors / Villas',
        flatsPerFloor: '4 Flats / Floor',
        parking: '1–2 Covered Car Parks',
        rera: 'P50500048912',
        statusYear: 'Ongoing · 2024',
        heroImg: 'assets/project-sunshine.jpg',
        planImg: 'assets/project-sunshine.jpg',
        planHeading: 'Enclave & Villa Masterview',
        planDesc: 'Thoughtfully planned low-density living surrounded by landscaped avenues, children’s play areas, and serene green parks in Dabha.',
        coords: [21.1705, 78.9990],
      },
      capital: {
        name: 'Himalaya Capital',
        stage: 'Current',
        statusPill: 'CURRENT · COMMERCIAL · NAGPUR',
        subtitle: 'Grade-A commercial destination in Central Nagpur engineered for corporate headquarters, boutique retail showrooms, and enterprise offices.',
        location: 'Central Nagpur',
        config: 'Offices & Retail',
        floors: 'B + G + 8 Floors',
        flatsPerFloor: '6 Units / Floor',
        parking: 'Multi-Level Basement',
        rera: 'P50500051204',
        statusYear: 'Ongoing · 2023',
        heroImg: 'assets/project-capital.jpg',
        planImg: 'assets/project-capital.jpg',
        planHeading: 'Commercial Plaza & Floor Plates',
        planDesc: 'Flexible, column-free commercial floor plates with double-height retail frontage, ample parking, and high-visibility arterial access.',
        coords: [21.1458, 79.0882],
      },
      empire: {
        name: 'Himalaya Empire',
        stage: 'Current',
        statusPill: 'CURRENT · READY TO MOVE · NAGPUR',
        subtitle: 'Elevated urban living in Narendra Nagar offering spacious 2 & 3 BHK residences ready for immediate possession.',
        location: 'Narendra Nagar, Nagpur',
        config: '2 & 3 BHK Residences',
        floors: 'G + 7 Floors',
        flatsPerFloor: '4 Flats / Floor',
        parking: '1 Covered Car Park',
        rera: 'P50500031088',
        statusYear: 'Ready to Move · 2021',
        heroImg: 'assets/project-empire.jpg',
        planImg: 'assets/project-empire.jpg',
        planHeading: 'Ready-to-Move Residences',
        planDesc: 'Move into a thriving residential community with superior structural finishes, spacious balconies, and seamless Wardha Road connectivity.',
        coords: [21.1072, 79.0706],
      },
      'signature-2': {
        name: 'Himalaya Signature Phase II',
        stage: 'Upcoming',
        statusPill: 'UPCOMING · 2026 · WEST NAGPUR',
        subtitle: 'Next-generation IGBC-certified sky residences featuring private decks, smart home readiness, and curated lifestyle amenities.',
        location: 'West Nagpur',
        config: '3 & 4 BHK Sky Residences',
        floors: 'G + 12 Floors',
        flatsPerFloor: '2 Flats / Floor',
        parking: '2 Covered EV Parks',
        rera: 'Applied (MahaRERA)',
        statusYear: 'Upcoming · 2026',
        heroImg: 'assets/hero-architecture.jpg',
        planImg: 'assets/k-flat-101.png',
        planHeading: 'Signature Phase II Spatial Concept',
        planDesc: 'Expanding on the flagship Signature design with larger sky decks, enhanced acoustic insulation, and EV-ready parking.',
        coords: [21.1515, 79.0460],
      },
      'business-park': {
        name: 'Himalaya Business Park',
        stage: 'Upcoming',
        statusPill: 'UPCOMING · COMMERCIAL · WARDHA RD',
        subtitle: 'A contemporary commercial hub strategically positioned along Nagpur’s Wardha Road corridor with double-height retail plazas.',
        location: 'Wardha Road Corridor',
        config: 'Corporate Suites & Retail',
        floors: '2B + G + 10 Floors',
        flatsPerFloor: '8 Suites / Floor',
        parking: '2-Tier Basement Parking',
        rera: 'Applied (MahaRERA)',
        statusYear: 'Upcoming · 2026',
        heroImg: 'assets/project-capital.jpg',
        planImg: 'assets/project-capital.jpg',
        planHeading: 'Business Hub Masterplan',
        planDesc: 'Engineered for IT firms, medical hubs, and flagship retail showrooms near Nagpur Airport and Metro connectivity.',
        coords: [21.0950, 79.0650],
      },
      greens: {
        name: 'Himalaya Greens',
        stage: 'Upcoming',
        statusPill: 'UPCOMING · VILLA ENCLAVE · NAGPUR',
        subtitle: 'Low-density gated villa community designed around tree-lined avenues, rainwater harvesting, and tranquil open parks.',
        location: 'Outer Ring Road, Nagpur',
        config: 'Bespoke Villas & Plots',
        floors: 'G + 1 Duplex Villas',
        flatsPerFloor: 'Independent Plots',
        parking: '2 Private Car Bays',
        rera: 'Applied (MahaRERA)',
        statusYear: 'Upcoming · 2026',
        heroImg: 'assets/project-sunshine.jpg',
        planImg: 'assets/project-sunshine.jpg',
        planHeading: 'Gated Villa Masterplan',
        planDesc: 'Spacious plots and bespoke twin bungalows crafted for multi-generational families seeking greenery and privacy.',
        coords: [21.1780, 79.0120],
      },
      paradise: {
        name: 'Himalaya Paradise',
        stage: 'Past',
        statusPill: 'PAST LANDMARK · COMPLETED 2015',
        subtitle: 'A celebrated residential address in South-West Nagpur known for enduring structural quality and a thriving community.',
        location: 'South-West Nagpur',
        config: 'Residential Enclave',
        floors: 'G + 5 Floors',
        flatsPerFloor: '4 Flats / Floor',
        parking: '1 Covered Car Park',
        rera: 'OC Received (2015)',
        statusYear: 'Completed · 2015',
        heroImg: 'assets/project-empire.jpg',
        planImg: 'assets/project-empire.jpg',
        planHeading: 'Delivered Community Showcase',
        planDesc: 'Delivered on schedule with timeless architectural proportions and sustainable rainwater management.',
        coords: [21.1185, 79.0460],
      },
      himsagar: {
        name: 'Himalaya Himsagar',
        stage: 'Past',
        statusPill: 'PAST LANDMARK · COMPLETED 2010',
        subtitle: 'Thoughtfully planned urban apartments in Central Nagpur setting a benchmark for residential reliability.',
        location: 'Central Nagpur',
        config: 'Urban Apartments',
        floors: 'G + 4 Floors',
        flatsPerFloor: '4 Flats / Floor',
        parking: '1 Stilt Car Park',
        rera: 'OC Received (2010)',
        statusYear: 'Completed · 2010',
        heroImg: 'assets/hero-architecture.jpg',
        planImg: 'assets/hero-architecture.jpg',
        planHeading: 'Central Nagpur Landmark',
        planDesc: 'Built with rigorous civil engineering standards and spacious cross-ventilated layouts.',
        coords: [21.1535, 79.1120],
      },
      himgauri: {
        name: 'Him Gauri',
        stage: 'Past',
        statusPill: 'PAST LANDMARK · COMPLETED 2004',
        subtitle: 'Classic residential apartments in West Nagpur recognized for timeless proportions and lasting homeowner satisfaction.',
        location: 'West Nagpur',
        config: 'Classic Residences',
        floors: 'G + 4 Floors',
        flatsPerFloor: '3 Flats / Floor',
        parking: '1 Stilt Car Park',
        rera: 'OC Received (2004)',
        statusYear: 'Completed · 2004',
        heroImg: 'assets/project-sunshine.jpg',
        planImg: 'assets/project-sunshine.jpg',
        planHeading: 'Classic West Nagpur Living',
        planDesc: 'A quiet, well-maintained residential community trusted by families for over two decades.',
        coords: [21.1420, 79.0585],
      },
      himsai: {
        name: 'Him Sai & Manoshanti',
        stage: 'Past',
        statusPill: 'PAST LANDMARK · COMPLETED 1998',
        subtitle: 'Twin foundational residential landmarks built on civil engineering integrity and enduring craftsmanship.',
        location: 'Nagpur',
        config: 'Heritage Residences',
        floors: 'G + 3 Floors',
        flatsPerFloor: '4 Flats / Floor',
        parking: 'Allotted Parking',
        rera: 'OC Received (1998)',
        statusYear: 'Completed · 1998',
        heroImg: 'assets/project-empire.jpg',
        planImg: 'assets/project-empire.jpg',
        planHeading: 'Foundational Craftsmanship',
        planDesc: 'Among our earliest landmarks that established Himalaya Infra’s reputation for structural permanence.',
        coords: [21.1245, 79.0925],
      },
      apartments: {
        name: 'Himalaya Apartments',
        stage: 'Past',
        statusPill: 'PAST LANDMARK · COMPLETED 1992',
        subtitle: 'One of our earliest residential communities in Nagpur, establishing the trust that defines Himalaya Infra today.',
        location: 'Nagpur',
        config: 'Foundational Landmark',
        floors: 'G + 3 Floors',
        flatsPerFloor: '4 Flats / Floor',
        parking: 'Allotted Parking',
        rera: 'OC Received (1992)',
        statusYear: 'Completed · 1992',
        heroImg: 'assets/project-capital.jpg',
        planImg: 'assets/project-capital.jpg',
        planHeading: 'Where the Legacy Began',
        planDesc: 'Delivered in 1992 with enduring construction quality that continues to serve residents decades later.',
        coords: [21.1365, 79.0760],
      },
    };

    const params = new URLSearchParams(window.location.search);
    const id = params.get('id') || 'signature';
    const data = projectCatalog[id] || projectCatalog.signature;

    document.title = `${data.name} — Himalaya Infra Projects | Nagpur`;
    document.getElementById('spStageLabel').textContent = data.stage;
    document.getElementById('spStatusPill').textContent = data.statusPill;
    spTitle.textContent = data.name;
    document.getElementById('spSubtitle').textContent = data.subtitle;
    document.getElementById('spSpecLocation').textContent = data.location;
    document.getElementById('spSpecConfig').textContent = data.config;
    document.getElementById('spSpecFloors').textContent = data.floors;
    document.getElementById('spSpecFlatsPerFloor').textContent = data.flatsPerFloor;
    document.getElementById('spSpecParking').textContent = data.parking;
    document.getElementById('spSpecStatus').textContent = data.statusYear;
    document.getElementById('spReraNumber').textContent = data.rera;
    document.getElementById('spHeroImg').src = data.heroImg;
    document.getElementById('spHeroImg').alt = data.name;
    document.getElementById('spPlanHeading').textContent = data.planHeading;
    document.getElementById('spPlanDesc').textContent = data.planDesc;
    document.getElementById('spPlanImg').src = data.planImg;
    document.getElementById('spPlanImg').alt = `${data.name} Layout`;
    document.getElementById('spMapLocHeading').textContent = data.location;
    document.getElementById('spEnquireBtn').dataset.openInquiry = data.name;
    document.getElementById('spBrochureBtn').dataset.openInquiry = `${data.name} Floor Plan`;

    const spMapEl = document.getElementById('spNagpurMap');
    if (spMapEl && typeof L !== 'undefined') {
      const spMap = L.map('spNagpurMap', {
        center: data.coords,
        zoom: 14,
        dragging: false,
        touchZoom: false,
        scrollWheelZoom: false,
        doubleClickZoom: false,
        boxZoom: false,
        keyboard: false,
        zoomControl: false,
      });
      L.tileLayer('https://mt1.google.com/vt/lyrs=m&x={x}&y={y}&z={z}', {
        maxZoom: 20,
        attribution: '&copy; Google Maps',
      }).addTo(spMap);
      const pinIcon = L.divIcon({
        className: 'himalaya-map-pin-wrap',
        html: '<div class="himalaya-map-pin active"><span class="pin-pulse"></span><span class="pin-dot"></span></div>',
        iconSize: [28, 28],
        iconAnchor: [14, 14],
      });
      L.marker(data.coords, { icon: pinIcon })
        .addTo(spMap)
        .bindTooltip(`<span class="tt-year">${data.statusYear}</span><strong>${data.name}</strong><span class="tt-loc">${data.location}</span>`, {
          direction: 'top',
          offset: [0, -10],
          className: 'himalaya-map-tooltip',
          permanent: true,
        });
    }
  }

  // Project Gallery Lightbox (project.html)
  const galleryLightbox = document.getElementById('galleryLightbox');
  const lightboxImg = document.getElementById('lightboxImg');
  const lightboxCaption = document.getElementById('lightboxCaption');
  const lightboxClose = document.getElementById('lightboxClose');
  const galleryButtons = document.querySelectorAll('[data-gallery-src]');

  if (galleryLightbox && lightboxImg && galleryButtons.length) {
    const closeLightbox = () => {
      galleryLightbox.classList.remove('open');
      galleryLightbox.setAttribute('aria-hidden', 'true');
    };

    galleryButtons.forEach((btn) => {
      btn.addEventListener('click', () => {
        lightboxImg.src = btn.dataset.gallerySrc;
        lightboxImg.alt = btn.dataset.galleryCaption || 'Project Gallery';
        if (lightboxCaption) lightboxCaption.textContent = btn.dataset.galleryCaption || '';
        galleryLightbox.classList.add('open');
        galleryLightbox.setAttribute('aria-hidden', 'false');
      });
    });

    if (lightboxClose) lightboxClose.addEventListener('click', closeLightbox);
    galleryLightbox.addEventListener('click', (e) => {
      if (e.target === galleryLightbox) closeLightbox();
    });
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && galleryLightbox.classList.contains('open')) closeLightbox();
    });
  }

  // Projects Page Stage Filter Tabs (All / Current / Upcoming / Past)
  const projTabs = document.querySelectorAll('[data-proj-tab]');
  const projSections = document.querySelectorAll('[data-proj-section]');

  if (projTabs.length && projSections.length) {
    projTabs.forEach((tab) => {
      tab.addEventListener('click', () => {
        const selected = tab.dataset.projTab;
        projTabs.forEach((t) => t.classList.toggle('active', t === tab));
        projSections.forEach((sec) => {
          const show = selected === 'all' || sec.dataset.projSection === selected;
          sec.hidden = !show;
        });
      });
    });
  }

  // About Page Decade-by-Decade Timeline Tabs
  const decadeTabs = document.querySelectorAll('[data-decade]');
  const decadeGroups = document.querySelectorAll('[data-decade-group]');

  if (decadeTabs.length && decadeGroups.length) {
    decadeTabs.forEach((tab) => {
      tab.addEventListener('click', () => {
        const selected = tab.dataset.decade;
        decadeTabs.forEach((t) => t.classList.toggle('active', t === tab));
        decadeGroups.forEach((group) => {
          const show = selected === 'all' || group.dataset.decadeGroup === selected;
          group.classList.toggle('active', show);
        });
      });
    });
  }

  // Scrollable Testimonials Prev/Next Controls
  const testimonialsTrack = document.getElementById('testimonialsTrack');
  const testimonialPrev = document.getElementById('testimonialPrev');
  const testimonialNext = document.getElementById('testimonialNext');

  if (testimonialsTrack && testimonialPrev && testimonialNext) {
    const getScrollStep = () => {
      const card = testimonialsTrack.querySelector('.testimonial-card');
      return card ? card.offsetWidth + 24 : 360;
    };

    testimonialPrev.addEventListener('click', () => {
      testimonialsTrack.scrollBy({ left: -getScrollStep(), behavior: 'smooth' });
    });

    testimonialNext.addEventListener('click', () => {
      testimonialsTrack.scrollBy({ left: getScrollStep(), behavior: 'smooth' });
    });
  }

  // Footer Newsletter Form
  const newsletterForm = document.getElementById('footerNewsletter');
  const newsletterFeedback = document.getElementById('newsletterFeedback');

  if (newsletterForm) {
    newsletterForm.addEventListener('submit', (e) => {
      e.preventDefault();
      newsletterFeedback.textContent = 'Thank you for subscribing to Himalaya Infra updates.';
      newsletterForm.reset();
    });
  }

  // Media Page Filter & Clipping Lightbox
  const mediaFilterBtns = document.querySelectorAll('.media-filter-btn');
  const mediaClippingCards = document.querySelectorAll('.media-clipping-card');
  const mediaCountLabel = document.getElementById('mediaCountLabel');

  if (mediaFilterBtns.length && mediaClippingCards.length) {
    mediaFilterBtns.forEach((btn) => {
      btn.addEventListener('click', () => {
        const pub = btn.dataset.pub;
        let visibleCount = 0;
        mediaFilterBtns.forEach((b) => b.classList.toggle('active', b === btn));
        mediaClippingCards.forEach((card) => {
          const match = pub === 'all' || card.dataset.pub === pub;
          card.hidden = !match;
          if (match) visibleCount += 1;
        });
        if (mediaCountLabel) {
          mediaCountLabel.textContent = `Showing ${visibleCount} of ${mediaClippingCards.length} clippings`;
        }
      });
    });
  }

  const mediaLightbox = document.getElementById('mediaLightbox');
  const mediaLightboxBackdrop = document.getElementById('mediaLightboxBackdrop');
  const mediaLightboxClose = document.getElementById('mediaLightboxClose');
  const mediaLightboxImg = document.getElementById('mediaLightboxImg');
  const mediaLightboxTitle = document.getElementById('mediaLightboxTitle');
  const mediaLightboxExternalLink = document.getElementById('mediaLightboxExternalLink');
  const mediaLightboxPrev = document.getElementById('mediaLightboxPrev');
  const mediaLightboxNext = document.getElementById('mediaLightboxNext');
  const clippingBtns = Array.from(document.querySelectorAll('.clipping-thumb-btn'));

  if (mediaLightbox && clippingBtns.length) {
    let currentIdx = 0;

    const getVisibleBtns = () =>
      clippingBtns.filter((btn) => !btn.closest('.media-clipping-card')?.hidden);

    const openLightboxAt = (visibleIndex) => {
      const visible = getVisibleBtns();
      if (!visible.length) return;
      currentIdx = (visibleIndex + visible.length) % visible.length;
      const btn = visible[currentIdx];
      mediaLightboxImg.src = btn.dataset.src;
      mediaLightboxImg.alt = btn.dataset.title || 'Newspaper Clipping';
      mediaLightboxTitle.textContent = btn.dataset.title || 'Newspaper Clipping';
      if (mediaLightboxExternalLink) {
        if (btn.dataset.url) {
          mediaLightboxExternalLink.href = btn.dataset.url;
          mediaLightboxExternalLink.textContent = 'Read Exact Article \u2197';
        } else {
          mediaLightboxExternalLink.href = btn.dataset.src || '#';
          mediaLightboxExternalLink.textContent = 'Open Full Image \u2197';
        }
      }
      mediaLightbox.classList.add('open');
      mediaLightbox.setAttribute('aria-hidden', 'false');
      document.body.style.overflow = 'hidden';
    };

    const closeMediaLightbox = () => {
      mediaLightbox.classList.remove('open');
      mediaLightbox.setAttribute('aria-hidden', 'true');
      document.body.style.overflow = '';
    };

    clippingBtns.forEach((btn) => {
      btn.addEventListener('click', () => {
        const visible = getVisibleBtns();
        const idx = visible.indexOf(btn);
        openLightboxAt(idx >= 0 ? idx : 0);
      });
    });

    if (mediaLightboxPrev) {
      mediaLightboxPrev.addEventListener('click', () => openLightboxAt(currentIdx - 1));
    }
    if (mediaLightboxNext) {
      mediaLightboxNext.addEventListener('click', () => openLightboxAt(currentIdx + 1));
    }
    if (mediaLightboxClose) mediaLightboxClose.addEventListener('click', closeMediaLightbox);
    if (mediaLightboxBackdrop) mediaLightboxBackdrop.addEventListener('click', closeMediaLightbox);

    document.addEventListener('keydown', (e) => {
      if (!mediaLightbox.classList.contains('open')) return;
      if (e.key === 'Escape') closeMediaLightbox();
      if (e.key === 'ArrowLeft') openLightboxAt(currentIdx - 1);
      if (e.key === 'ArrowRight') openLightboxAt(currentIdx + 1);
    });
  }

  // Career Page Jobs / Internships Tabs
  const careerTabs = document.querySelectorAll('[data-career-tab]');
  const careerJobsPanel = document.getElementById('careerJobsPanel');
  const careerInternshipsPanel = document.getElementById('careerInternshipsPanel');

  if (careerTabs.length && careerJobsPanel && careerInternshipsPanel) {
    careerTabs.forEach((tab) => {
      tab.addEventListener('click', () => {
        const selected = tab.dataset.careerTab;
        careerTabs.forEach((t) => t.classList.toggle('active', t === tab));
        careerJobsPanel.hidden = selected !== 'jobs';
        careerInternshipsPanel.hidden = selected !== 'internships';
      });
    });
  }

  // Career Application Modal
  const careerModal = document.getElementById('careerModal');
  const careerModalClose = document.getElementById('careerModalClose');
  const careerModalForm = document.getElementById('careerModalForm');
  const careerModalRole = document.getElementById('careerModalRole');
  const careerModalFeedback = document.getElementById('careerModalFeedback');
  const careerApplyBtns = document.querySelectorAll('.career-apply-btn');

  if (careerModal && careerModalClose && careerModalForm) {
    const openCareerModal = (roleName) => {
      if (careerModalRole && roleName) {
        const match = Array.from(careerModalRole.options).find((o) => o.value === roleName);
        if (match) careerModalRole.value = roleName;
      }
      if (careerModalFeedback) careerModalFeedback.textContent = '';
      careerModal.classList.add('open');
      careerModal.setAttribute('aria-hidden', 'false');
      document.body.style.overflow = 'hidden';
    };

    const closeCareerModal = () => {
      careerModal.classList.remove('open');
      careerModal.setAttribute('aria-hidden', 'true');
      document.body.style.overflow = '';
    };

    careerApplyBtns.forEach((btn) => {
      btn.addEventListener('click', () => {
        openCareerModal(btn.dataset.role || 'General Application');
      });
    });

    careerModalClose.addEventListener('click', closeCareerModal);
    careerModal.addEventListener('click', (e) => {
      if (e.target === careerModal) closeCareerModal();
    });

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && careerModal.classList.contains('open')) {
        closeCareerModal();
      }
    });

    careerModalForm.addEventListener('submit', (e) => {
      e.preventDefault();
      const role = careerModalRole ? careerModalRole.value : 'this position';
      careerModalFeedback.textContent = `Thank you! Your application for ${role} has been received by our Nagpur HR team.`;
      careerModalForm.reset();
    });
  }

  // Blogs Page Category Filter & Reader Modal
  const blogFilterBtns = document.querySelectorAll('[data-blog-cat].media-filter-btn');
  const blogCards = document.querySelectorAll('.blog-card[data-blog-cat]');
  const blogCountLabel = document.getElementById('blogCountLabel');

  if (blogFilterBtns.length && blogCards.length) {
    blogFilterBtns.forEach((btn) => {
      btn.addEventListener('click', () => {
        const cat = btn.dataset.blogCat;
        let visibleCount = 0;
        blogFilterBtns.forEach((b) => b.classList.toggle('active', b === btn));
        blogCards.forEach((card) => {
          const match = cat === 'all' || card.dataset.blogCat === cat;
          card.hidden = !match;
          if (match) visibleCount += 1;
        });
        if (blogCountLabel) {
          blogCountLabel.textContent = `Showing ${visibleCount} of ${blogCards.length} articles`;
        }
      });
    });
  }

  const blogArticles = {
    'nagpur-corridors': {
      category: 'Nagpur Real Estate',
      time: '5 min read',
      title: 'Why Shivaji Nagar & Wardha Road Remain Nagpur\u2019s Premier Growth Corridors',
      img: 'assets/hero-architecture.jpg',
      excerpt: 'From metro connectivity to established social infrastructure, explore what sustains long-term residential and commercial value in West and South Nagpur.',
      paragraphs: [
        'Over the past three decades, Nagpur has evolved from a quiet administrative hub into central India\u2019s fastest-maturing residential and commercial market. Amid this expansion, Shivaji Nagar and the Wardha Road\u2013Narendra Nagar belt continue to anchor end-user demand and long-term capital appreciation.',
        'Shivaji Nagar offers unmatched central convenience: tree-lined avenues, immediate proximity to leading schools, healthcare, and Ambazari Lake, making low-density luxury developments like Himalaya Signature deeply sought after by multi-generational families.',
        'Meanwhile, Wardha Road and Narendra Nagar benefit directly from Nagpur Metro connectivity, airport access, and proximity to MIHAN\u2014driving consistent demand for both ready-to-move residences and Grade-A commercial spaces.'
      ],
      takeaways: [
        'Central West Nagpur (Shivaji Nagar) commands enduring scarcity value for low-density luxury residences.',
        'Wardha Road and Narendra Nagar combine Metro transit access with strong rental and commercial demand.',
        'Established social infrastructure protects long-term resale liquidity.'
      ]
    },
    'igbc-green-homes': {
      category: 'Sustainability',
      time: '4 min read',
      title: 'Designing IGBC-Aligned Green Homes for Vidarbha\u2019s Climate',
      img: 'assets/project-empire.jpg',
      excerpt: 'How passive cross-ventilation, solar orientation, rainwater harvesting, and low-heat glazing reduce energy bills while elevating year-round comfort.',
      paragraphs: [
        'Vidarbha\u2019s intense summer heat demands architecture that works with the climate rather than against it. At Himalaya Infra Projects, sustainable design begins at the site-orientation and massing stage long before mechanical cooling is considered.',
        'Cross-ventilated floor plates, shaded balconies, rainwater harvesting pits, and solar-ready rooftops help reduce peak indoor temperatures and lower recurring maintenance costs for residents.',
        'Inspired by CII-IGBC green building principles championed by our leadership, every contemporary Himalaya development balances daylight, air movement, and water conservation.'
      ],
      takeaways: [
        'North-south orientation and shaded balconies cut direct summer solar heat gain.',
        'Rainwater harvesting and STP water recycling support sustainable community landscaping.',
        'Natural cross-ventilation improves indoor air quality and lowers cooling loads.'
      ]
    },
    'maharera-checklist': {
      category: 'Homebuyer Guide',
      time: '6 min read',
      title: 'The Homebuyer\u2019s MahaRERA & Legal Due-Diligence Checklist',
      img: 'assets/project-capital.jpg',
      excerpt: 'A step-by-step guide to verifying MahaRERA registration, QR-coded disclosures, carpet area definitions, and sanctioned floor plans before booking.',
      paragraphs: [
        'Before committing to any residential or commercial property in Maharashtra, buyers should verify the project\u2019s MahaRERA registration number and scan the mandatory QR code on official brochures and advertisements.',
        'Always review the sanctioned building plan, verify carpet area versus balcony/terrace specifications, and check the developer\u2019s delivered track record across completed projects.',
        'Working with an established developer with decades of clean title history and on-time handovers removes uncertainty and protects your family\u2019s long-term investment.'
      ],
      takeaways: [
        'Verify the MahaRERA registration number and QR code on every project advertisement.',
        'Review sanctioned plans and exact RERA carpet area before signing the allotment.',
        'Prioritize developers with a multi-decade track record of completed deliveries.'
      ]
    },
    'biophilic-clubhouses': {
      category: 'Architecture',
      time: '4 min read',
      title: 'Beyond Four Walls: Why Clubhouses & Open Greens Define Modern Luxury',
      img: 'assets/gallery-clubhouse.jpg',
      excerpt: 'Today\u2019s families look for wellness decks, double-height lobbies, and community lounges that extend everyday living beyond the apartment door.',
      paragraphs: [
        'Modern luxury in Nagpur is no longer measured solely by square footage inside an apartment. Families increasingly value landscaped podiums, quiet reading lounges, fitness studios, and safe play zones for children and seniors.',
        'Thoughtfully planned arrival lobbies and shared clubhouses foster genuine neighbourhood community while giving residents dedicated spaces to host, unwind, and stay active without leaving their gates.'
      ],
      takeaways: [
        'Shared wellness decks and lounges extend functional living space for every family member.',
        'Landscaped open greens improve microclimate comfort and daily well-being.',
        'Well-managed common amenities strengthen long-term property desirability.'
      ]
    },
    'nri-nagpur-investment': {
      category: 'Nagpur Real Estate',
      time: '5 min read',
      title: 'Nagpur for NRI Investors: Stability, Rental Yields & Infrastructure Momentum',
      img: 'assets/gallery-pool.jpg',
      excerpt: 'With Samruddhi Mahamarg, MIHAN IT & aviation hubs, and Nagpur Metro Phase II, discover why NRIs are anchoring portfolios in central India.',
      paragraphs: [
        'With the Samruddhi Mahamarg expressway, expanding Metro corridors, and steady growth across MIHAN\u2019s IT and aviation ecosystem, Nagpur offers NRIs a rare combination of entry-point value and steady rental demand.',
        'Unlike hyper-speculative metro markets, Nagpur\u2019s end-user-driven economy provides resilient capital preservation, transparent MahaRERA governance, and strong preference for reputed local developers.'
      ],
      takeaways: [
        'Major infrastructure corridors (Samruddhi Mahamarg, Metro, MIHAN) drive steady demand.',
        'End-user-led pricing keeps Nagpur resilient against speculative volatility.',
        'Dedicated NRI advisory support simplifies documentation and remote site walkthroughs.'
      ]
    },
    'resale-vs-new': {
      category: 'Homebuyer Guide',
      time: '5 min read',
      title: 'Ready-to-Move Resale vs. Under-Construction Luxury: Making the Right Call',
      img: 'assets/gallery-lobby.jpg',
      excerpt: 'Compare immediate possession, GST savings, and established neighbourhoods against modern floor plans and phased payment milestones.',
      paragraphs: [
        'Choosing between a ready-to-move resale residence and a newly launched under-construction home depends on your timeline and financial goals. Ready homes offer immediate possession, zero GST, and an already-thriving neighbourhood.',
        'Under-construction luxury projects, on the other hand, provide milestone-linked payment schedules, brand-new specifications, and early-bird appreciation. Our advisory desk assists buyers with both primary launches and verified resale opportunities across Nagpur.'
      ],
      takeaways: [
        'Ready-to-move resale homes offer immediate handover and zero GST.',
        'New launches provide modern layouts, updated amenities, and staggered payment plans.',
        'Himalaya Infra assists with both primary bookings and verified resale properties.'
      ]
    }
  };

  // Populate Single Blog Page (blog.html?id=...)
  const singleBlogTitle = document.getElementById('singleBlogTitle');
  const singleBlogCategory = document.getElementById('singleBlogCategory');
  const singleBlogTime = document.getElementById('singleBlogTime');
  const singleBlogSideCat = document.getElementById('singleBlogSideCat');
  const singleBlogSideTime = document.getElementById('singleBlogSideTime');
  const singleBlogBodyImg = document.getElementById('singleBlogBodyImg');
  const singleBlogBody = document.getElementById('singleBlogBody');
  const singleBlogTakeaways = document.getElementById('singleBlogTakeaways');
  const singleBlogRelatedGrid = document.getElementById('singleBlogRelatedGrid');

  if (singleBlogTitle && singleBlogBody) {
    const params = new URLSearchParams(window.location.search);
    const id = params.get('id');
    const currentId = blogArticles[id] ? id : 'nagpur-corridors';
    const article = blogArticles[currentId];

    document.title = `${article.title} — Himalaya Infra Projects`;
    singleBlogTitle.textContent = article.title;
    if (singleBlogCategory) singleBlogCategory.textContent = article.category.toUpperCase();
    if (singleBlogTime) singleBlogTime.textContent = article.time.toUpperCase();
    if (singleBlogSideCat) singleBlogSideCat.textContent = article.category;
    if (singleBlogSideTime) singleBlogSideTime.textContent = article.time;
    if (singleBlogBodyImg) {
      singleBlogBodyImg.src = article.img;
      singleBlogBodyImg.alt = article.title;
    }
    singleBlogBody.innerHTML = article.paragraphs.map((p) => `<p>${p}</p>`).join('');
    if (singleBlogTakeaways && article.takeaways) {
      singleBlogTakeaways.innerHTML = article.takeaways.map((t) => `<li>${t}</li>`).join('');
    }
    if (singleBlogRelatedGrid) {
      const relatedKeys = Object.keys(blogArticles).filter((k) => k !== currentId).slice(0, 3);
      singleBlogRelatedGrid.innerHTML = relatedKeys
        .map((key) => {
          const item = blogArticles[key];
          return `
            <article class="blog-card">
              <a href="blog.html?id=${key}" class="blog-thumb-btn" aria-label="Read ${item.title}">
                <img src="${item.img}" alt="${item.title}" loading="lazy" />
              </a>
              <div class="blog-card-body">
                <div class="blog-card-meta">
                  <span class="blog-cat-badge">${item.category}</span>
                  <span class="blog-read-time">${item.time}</span>
                </div>
                <h3>${item.title}</h3>
                <p>${item.excerpt}</p>
                <a href="blog.html?id=${key}" class="blog-read-btn">Read Full Article &rarr;</a>
              </div>
            </article>
          `;
        })
        .join('');
    }
  }

  const blogReaderModal = document.getElementById('blogReaderModal');
  const blogModalClose = document.getElementById('blogModalClose');
  const blogModalCat = document.getElementById('blogModalCat');
  const blogModalTime = document.getElementById('blogModalTime');
  const blogModalTitle = document.getElementById('blogModalTitle');
  const blogModalImg = document.getElementById('blogModalImg');
  const blogModalContent = document.getElementById('blogModalContent');
  const blogOpenTriggers = document.querySelectorAll('[data-blog-id]');

  if (blogReaderModal && blogModalClose && blogOpenTriggers.length) {
    const openBlogModal = (id) => {
      const article = blogArticles[id];
      if (!article) return;
      blogModalCat.textContent = article.category;
      blogModalTime.textContent = article.time;
      blogModalTitle.textContent = article.title;
      blogModalImg.src = article.img;
      blogModalImg.alt = article.title;
      blogModalContent.innerHTML = article.paragraphs.map((p) => `<p>${p}</p>`).join('');
      blogReaderModal.classList.add('open');
      blogReaderModal.setAttribute('aria-hidden', 'false');
      document.body.style.overflow = 'hidden';
    };

    const closeBlogModal = () => {
      blogReaderModal.classList.remove('open');
      blogReaderModal.setAttribute('aria-hidden', 'true');
      document.body.style.overflow = '';
    };

    blogOpenTriggers.forEach((trigger) => {
      trigger.addEventListener('click', () => openBlogModal(trigger.dataset.blogId));
    });

    blogModalClose.addEventListener('click', closeBlogModal);
    blogReaderModal.addEventListener('click', (e) => {
      if (e.target === blogReaderModal) closeBlogModal();
    });

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && blogReaderModal.classList.contains('open')) {
        closeBlogModal();
      }
    });
  }
});
