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

  // Hero Video Controls & Ready State
  const heroVideo = document.getElementById('heroVideo');
  const videoPlayToggle = document.getElementById('videoPlayToggle');
  const videoPlayIcon = document.getElementById('videoPlayIcon');
  const videoMuteToggle = document.getElementById('videoMuteToggle');
  const videoMuteIcon = document.getElementById('videoMuteIcon');

  if (heroVideo) {
    const markVideoReady = () => heroVideo.classList.add('is-ready');
    if (heroVideo.readyState >= 2) {
      markVideoReady();
    }
    heroVideo.addEventListener('loadeddata', markVideoReady);
    heroVideo.addEventListener('canplay', markVideoReady);
    heroVideo.addEventListener('playing', markVideoReady);
    heroVideo.play().catch(() => {});

    videoPlayToggle.addEventListener('click', () => {
      if (heroVideo.paused) {
        heroVideo.play().catch(() => {});
        videoPlayIcon.textContent = '❚❚';
        videoPlayToggle.setAttribute('aria-label', 'Pause background video');
      } else {
        heroVideo.pause();
        videoPlayIcon.textContent = '▶';
        videoPlayToggle.setAttribute('aria-label', 'Play background video');
      }
    });

    videoMuteToggle.addEventListener('click', () => {
      heroVideo.muted = !heroVideo.muted;
      videoMuteIcon.textContent = heroVideo.muted ? '🔇' : '🔊';
      videoMuteToggle.setAttribute(
        'aria-label',
        heroVideo.muted ? 'Unmute background video' : 'Mute background video'
      );
    });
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
});
