/* ==========================================================================
   Theme Name: bluebasetechnologies
   Author: Bluebase Technologies
   Project: Himalaya Infra Projects
   ========================================================================== */

document.addEventListener('DOMContentLoaded', () => {
  // Admin Mobile Sidebar Drawer (Left-to-Right 75%)
  const adminSidebar = document.getElementById('adminSidebar');
  const adminSidebarToggle = document.getElementById('adminSidebarToggle');
  const adminSidebarClose = document.getElementById('adminSidebarClose');
  const adminSidebarBackdrop = document.getElementById('adminSidebarBackdrop');

  if (adminSidebar && adminSidebarToggle) {
    const setAdminSidebarOpen = (open) => {
      adminSidebar.classList.toggle('is-open', open);
      if (adminSidebarBackdrop) {
        adminSidebarBackdrop.classList.toggle('is-open', open);
      }
      adminSidebarToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
      document.body.style.overflow = open ? 'hidden' : '';
    };

    adminSidebarToggle.addEventListener('click', () => {
      const isOpen = adminSidebar.classList.contains('is-open');
      setAdminSidebarOpen(!isOpen);
    });

    if (adminSidebarClose) {
      adminSidebarClose.addEventListener('click', () => setAdminSidebarOpen(false));
    }

    if (adminSidebarBackdrop) {
      adminSidebarBackdrop.addEventListener('click', () => setAdminSidebarOpen(false));
    }

    adminSidebar.querySelectorAll('.admin-nav-link').forEach((link) => {
      link.addEventListener('click', () => {
        if (window.innerWidth <= 860) {
          setAdminSidebarOpen(false);
        }
      });
    });

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && adminSidebar.classList.contains('is-open')) {
        setAdminSidebarOpen(false);
      }
    });
  }

  // Nova-style Admin Search & User Menu
  const adminSearchInput = document.getElementById('adminSearchInput');
  const adminSearchResults = document.getElementById('adminSearchResults');
  const adminNovaSearch = document.getElementById('adminNovaSearch');
  if (adminSearchInput && adminSearchResults && adminNovaSearch) {
    const items = Array.from(adminSearchResults.querySelectorAll('.admin-nova-result'));
    const filterResults = () => {
      const q = adminSearchInput.value.trim().toLowerCase();
      let visibleCount = 0;
      items.forEach((item) => {
        const hay = `${item.textContent} ${item.dataset.keywords || ''}`.toLowerCase();
        const match = !q || hay.includes(q);
        item.hidden = !match;
        if (match) visibleCount++;
      });
      adminSearchResults.hidden = visibleCount === 0;
    };

    adminSearchInput.addEventListener('focus', filterResults);
    adminSearchInput.addEventListener('input', filterResults);

    document.addEventListener('keydown', (e) => {
      if (e.key === '/' && document.activeElement?.tagName !== 'INPUT' && document.activeElement?.tagName !== 'TEXTAREA') {
        e.preventDefault();
        adminSearchInput.focus();
      } else if (e.key === 'Escape') {
        adminSearchResults.hidden = true;
        adminSearchInput.blur();
      }
    });

    document.addEventListener('click', (e) => {
      if (!adminNovaSearch.contains(e.target)) {
        adminSearchResults.hidden = true;
      }
    });
  }

  const adminUserMenu = document.getElementById('adminUserMenu');
  const adminUserTrigger = document.getElementById('adminUserTrigger');
  const adminUserDropdown = document.getElementById('adminUserDropdown');
  if (adminUserMenu && adminUserTrigger && adminUserDropdown) {
    adminUserTrigger.addEventListener('click', () => {
      const willOpen = adminUserDropdown.hidden;
      adminUserDropdown.hidden = !willOpen;
      adminUserTrigger.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
    });

    document.addEventListener('click', (e) => {
      if (!adminUserMenu.contains(e.target)) {
        adminUserDropdown.hidden = true;
        adminUserTrigger.setAttribute('aria-expanded', 'false');
      }
    });
  }

  document.querySelectorAll('.admin-switch input[type="checkbox"]').forEach((checkbox) => {
    checkbox.addEventListener('change', () => {
      const label = checkbox.nextElementSibling;
      if (label) {
        label.textContent = checkbox.checked ? 'Active' : 'Hidden';
      }
    });
  });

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

  // Dynamic Hero Video / Banner Slider
  const heroSlides = document.querySelectorAll('[data-hero-slide]');
  const heroDots = document.querySelectorAll('[data-hero-dot]');
  const heroPrev = document.getElementById('heroSliderPrev');
  const heroNext = document.getElementById('heroSliderNext');
  if (heroSlides.length > 1) {
    let activeHeroIdx = 0;
    let heroTimer = null;

    const showHeroSlide = (nextIdx) => {
      activeHeroIdx = (nextIdx + heroSlides.length) % heroSlides.length;
      heroSlides.forEach((slide, idx) => {
        const isCurrent = idx === activeHeroIdx;
        slide.classList.toggle('is-active', isCurrent);
        if (isCurrent) {
          slide.querySelectorAll('.reveal').forEach((el) => el.classList.add('visible'));
          const vid = slide.querySelector('video');
          if (vid) vid.play().catch(() => {});
        }
      });
      heroDots.forEach((dot, idx) => dot.classList.toggle('active', idx === activeHeroIdx));
    };

    const startHeroAuto = () => {
      clearInterval(heroTimer);
      heroTimer = setInterval(() => showHeroSlide(activeHeroIdx + 1), 6000);
    };

    heroPrev?.addEventListener('click', () => {
      showHeroSlide(activeHeroIdx - 1);
      startHeroAuto();
    });

    heroNext?.addEventListener('click', () => {
      showHeroSlide(activeHeroIdx + 1);
      startHeroAuto();
    });

    heroDots.forEach((dot) => {
      dot.addEventListener('click', () => {
        showHeroSlide(Number(dot.dataset.heroDot || 0));
        startHeroAuto();
      });
    });

    startHeroAuto();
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
      center: [21.138, 79.058],
      zoom: 15,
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

    let nagpurProjects = [];
    try {
      nagpurProjects = JSON.parse(mapEl.dataset.projects || '[]');
    } catch (e) {
      nagpurProjects = [];
    }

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
        nagpurMap.fitBounds(L.latLngBounds(visibleCoords), { padding: [6, 6], maxZoom: 17 });
      } else if (visibleCoords.length === 1) {
        nagpurMap.setView(visibleCoords[0], 17, { animate: true });
      } else {
        nagpurMap.setView([21.138, 79.058], 15, { animate: true });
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
          nagpurMap.setView(entry.marker.getLatLng(), 17, { animate: true });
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

  // Dynamic Single Project Map (/projects/{slug})
  const dynamicSpMapEl = document.getElementById('spNagpurMap');
  if (dynamicSpMapEl && typeof L !== 'undefined') {
    const lat = parseFloat(dynamicSpMapEl.dataset.lat || '21.1458');
    const lng = parseFloat(dynamicSpMapEl.dataset.lng || '79.0882');
    const pName = dynamicSpMapEl.dataset.name || 'Himalaya Infra Project';
    const pLoc = dynamicSpMapEl.dataset.location || 'Nagpur';
    const pYear = dynamicSpMapEl.dataset.year || '';
    const coords = [isNaN(lat) ? 21.1458 : lat, isNaN(lng) ? 79.0882 : lng];

    const spMap = L.map('spNagpurMap', {
      center: coords,
      zoom: 18,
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
    L.marker(coords, { icon: pinIcon })
      .addTo(spMap)
      .bindTooltip(`<span class="tt-year">${pYear}</span><strong>${pName}</strong><span class="tt-loc">${pLoc}</span>`, {
        direction: 'top',
        offset: [0, -10],
        className: 'himalaya-map-tooltip',
        permanent: true,
      });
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

    careerModalForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      const submitBtn = careerModalForm.querySelector('button[type="submit"]');
      const originalBtnText = submitBtn ? submitBtn.textContent : '';
      if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.textContent = 'Submitting...';
      }
      if (careerModalFeedback) {
        careerModalFeedback.textContent = '';
        careerModalFeedback.style.color = '#186043';
      }

      try {
        const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
        const res = await fetch(careerModalForm.action, {
          method: 'POST',
          headers: {
            'X-CSRF-TOKEN': csrf,
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
          },
          body: new FormData(careerModalForm)
        });
        const payload = await res.json().catch(() => ({}));
        if (!res.ok) {
          throw new Error(payload.message || 'Could not submit application. Please check all fields.');
        }
        const role = careerModalRole ? careerModalRole.value : 'this position';
        if (careerModalFeedback) {
          careerModalFeedback.textContent = payload.message || `Thank you! Your application for ${role} has been received by our Nagpur HR team.`;
        }
        careerModalForm.reset();
      } catch (err) {
        if (careerModalFeedback) {
          careerModalFeedback.style.color = '#b91c1c';
          careerModalFeedback.textContent = err.message || 'Could not submit application.';
        }
      } finally {
        if (submitBtn) {
          submitBtn.disabled = false;
          submitBtn.textContent = originalBtnText;
        }
      }
    });
  }

  // Blogs Page AJAX Category Switcher, Search & Pagination
  const blogsContainer = document.getElementById('blogsSectionContainer');
  if (blogsContainer) {
    const loadBlogsView = async (url, pushHistory = true) => {
      blogsContainer.style.opacity = '0.55';
      blogsContainer.style.transition = 'opacity 0.2s ease';
      try {
        const res = await fetch(url, {
          headers: { 'X-Requested-With': 'XMLHttpRequest' }
        });
        if (!res.ok) {
          window.location.href = url;
          return;
        }
        const html = await res.text();
        const doc = new DOMParser().parseFromString(html, 'text/html');
        const nextContainer = doc.getElementById('blogsSectionContainer');
        if (!nextContainer) {
          window.location.href = url;
          return;
        }
        blogsContainer.innerHTML = nextContainer.innerHTML;
        blogsContainer.querySelectorAll('.reveal').forEach((el) => el.classList.add('visible'));
        if (doc.title) document.title = doc.title;
        if (pushHistory) {
          window.history.pushState({ blogsAjax: true }, '', url);
        }
      } catch (err) {
        window.location.href = url;
      } finally {
        blogsContainer.style.opacity = '1';
      }
    };

    blogsContainer.addEventListener('click', (e) => {
      const link = e.target.closest('.media-filter-btn, .himalaya-pagination a, .blog-search-form a, .blog-empty-state a');
      if (!link || !link.href) return;
      e.preventDefault();
      loadBlogsView(link.href, true);
    });

    blogsContainer.addEventListener('submit', (e) => {
      const form = e.target.closest('.blog-search-form');
      if (!form) return;
      e.preventDefault();
      const params = new URLSearchParams(new FormData(form));
      const base = form.getAttribute('action') || window.location.pathname;
      const targetUrl = params.toString() ? `${base}?${params.toString()}` : base;
      loadBlogsView(targetUrl, true);
    });

    window.addEventListener('popstate', () => {
      loadBlogsView(window.location.href, false);
    });
  }

  // Directors Page Tab Switching & URL Param (?director=sunil|kunal)
  const directorTabBtns = document.querySelectorAll('[data-director-tab]');
  const directorPanels = document.querySelectorAll('[data-director-panel]');

  if (directorTabBtns.length && directorPanels.length) {
    const activateDirectorTab = (key) => {
      const target = Array.from(directorPanels).some((p) => p.dataset.directorPanel === key)
        ? key
        : (directorPanels[0]?.dataset.directorPanel || '');

      directorTabBtns.forEach((btn) => {
        const isActive = btn.dataset.directorTab === target;
        btn.classList.toggle('active', isActive);
        btn.setAttribute('aria-selected', isActive ? 'true' : 'false');
      });

      directorPanels.forEach((panel) => {
        panel.hidden = panel.dataset.directorPanel !== target;
      });
    };

    const params = new URLSearchParams(window.location.search);
    const initialDirector = params.get('director');
    if (initialDirector) {
      activateDirectorTab(initialDirector.toLowerCase());
    }

    directorTabBtns.forEach((btn) => {
      btn.addEventListener('click', () => {
        const selected = btn.dataset.directorTab;
        activateDirectorTab(selected);
        const url = new URL(window.location.href);
        url.searchParams.set('director', selected);
        window.history.replaceState({}, '', url);
      });
    });
  }

  // NRI Corner Page Tabs
  const nriTabBtns = document.querySelectorAll('[data-nri-tab]');
  const nriPanels = document.querySelectorAll('[data-nri-panel]');

  if (nriTabBtns.length && nriPanels.length) {
    nriTabBtns.forEach((btn) => {
      btn.addEventListener('click', () => {
        const selected = btn.dataset.nriTab;
        nriTabBtns.forEach((b) => b.classList.toggle('active', b === btn));
        nriPanels.forEach((panel) => {
          panel.hidden = panel.dataset.nriPanel !== selected;
        });
      });
    });
  }

  // NRI Corner FAQ Accordion
  const nriFaqItems = document.querySelectorAll('#nriFaqList .nri-faq-item');
  if (nriFaqItems.length) {
    nriFaqItems.forEach((item) => {
      const btn = item.querySelector('.nri-faq-question');
      const answer = item.querySelector('.nri-faq-answer');
      const icon = item.querySelector('.nri-faq-icon');
      if (!btn || !answer) return;

      btn.addEventListener('click', () => {
        const isOpen = item.classList.contains('is-open');
        nriFaqItems.forEach((other) => {
          other.classList.remove('is-open');
          const ob = other.querySelector('.nri-faq-question');
          const oa = other.querySelector('.nri-faq-answer');
          const oi = other.querySelector('.nri-faq-icon');
          if (ob) ob.setAttribute('aria-expanded', 'false');
          if (oa) oa.hidden = true;
          if (oi) oi.textContent = '+';
        });

        if (!isOpen) {
          item.classList.add('is-open');
          btn.setAttribute('aria-expanded', 'true');
          answer.hidden = false;
          if (icon) icon.textContent = '\u2212';
        }
      });
    });
  }

  // FAQs Page Category Filter & Accordion (/faqs)
  const faqFilterBtns = document.querySelectorAll('[data-faq-cat].media-filter-btn');
  const faqItems = document.querySelectorAll('#faqAccordionList .faq-item');
  const faqCountLabel = document.getElementById('faqCountLabel');

  if (faqItems.length) {
    faqItems.forEach((item) => {
      const btn = item.querySelector('.faq-question');
      const answer = item.querySelector('.faq-answer');
      const icon = item.querySelector('.faq-icon');
      if (!btn || !answer) return;

      btn.addEventListener('click', () => {
        const isOpen = item.classList.contains('is-open');
        faqItems.forEach((other) => {
          other.classList.remove('is-open');
          const ob = other.querySelector('.faq-question');
          const oa = other.querySelector('.faq-answer');
          const oi = other.querySelector('.faq-icon');
          if (ob) ob.setAttribute('aria-expanded', 'false');
          if (oa) oa.hidden = true;
          if (oi) oi.textContent = '+';
        });

        if (!isOpen) {
          item.classList.add('is-open');
          btn.setAttribute('aria-expanded', 'true');
          answer.hidden = false;
          if (icon) icon.textContent = '\u2212';
        }
      });
    });

    if (faqFilterBtns.length) {
      faqFilterBtns.forEach((btn) => {
        btn.addEventListener('click', () => {
          const cat = btn.dataset.faqCat;
          let visibleCount = 0;
          faqFilterBtns.forEach((b) => b.classList.toggle('active', b === btn));
          faqItems.forEach((item) => {
            const match = cat === 'all' || item.dataset.faqCat === cat;
            item.hidden = !match;
            if (match) visibleCount += 1;
          });
          if (faqCountLabel) {
            faqCountLabel.textContent = `Showing ${visibleCount} of ${faqItems.length} questions`;
          }
        });
      });
    }
  }

  // Antra-Style Custom Cursor (Fine-pointer desktop devices only)
  if (window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
    const dot = document.createElement('div');
    dot.className = 'antra-cursor-dot';
    const ring = document.createElement('div');
    ring.className = 'antra-cursor-ring';
    document.body.appendChild(dot);
    document.body.appendChild(ring);

    let mouseX = -100;
    let mouseY = -100;
    let ringX = -100;
    let ringY = -100;
    let visible = false;
    let rafId = null;

    const renderCursor = () => {
      ringX += (mouseX - ringX) * 0.18;
      ringY += (mouseY - ringY) * 0.18;
      dot.style.transform = `translate3d(${mouseX}px, ${mouseY}px, 0)`;
      ring.style.transform = `translate3d(${ringX}px, ${ringY}px, 0)`;
      if (Math.abs(mouseX - ringX) > 0.1 || Math.abs(mouseY - ringY) > 0.1) {
        rafId = requestAnimationFrame(renderCursor);
      } else {
        rafId = null;
      }
    };

    document.addEventListener('mousemove', (e) => {
      mouseX = e.clientX;
      mouseY = e.clientY;
      if (!visible) {
        ringX = mouseX;
        ringY = mouseY;
        visible = true;
        document.body.classList.add('has-antra-cursor');
        dot.classList.add('is-visible');
        ring.classList.add('is-visible');
      }
      if (!rafId) {
        rafId = requestAnimationFrame(renderCursor);
      }
    });

    document.addEventListener('mouseleave', () => {
      visible = false;
      dot.classList.remove('is-visible');
      ring.classList.remove('is-visible');
    });

    document.addEventListener('mousedown', () => ring.classList.add('is-pressed'));
    document.addEventListener('mouseup', () => ring.classList.remove('is-pressed'));

    const hoverSelector = 'a, button, [role="button"], .project-card, .director-card, .media-clipping-card, .blog-card, input, select';
    document.addEventListener('mouseover', (e) => {
      if (e.target.closest(hoverSelector)) {
        dot.classList.add('is-hover');
        ring.classList.add('is-hover');
      }
    });
    document.addEventListener('mouseout', (e) => {
      if (e.target.closest(hoverSelector)) {
        dot.classList.remove('is-hover');
        ring.classList.remove('is-hover');
      }
    });
  }

  /* =========================================================
     SPATIAL LAYOUT SLIDER (PREV / NEXT ARROWS)
  ========================================================= */
  const spatialSlider = document.querySelector('[data-spatial-slider]');
  if (spatialSlider) {
    const slides = Array.from(spatialSlider.querySelectorAll('[data-spatial-slide]'));
    const dots = Array.from(spatialSlider.querySelectorAll('[data-spatial-dot]'));
    const prevBtn = document.getElementById('spatialPrevBtn');
    const nextBtn = document.getElementById('spatialNextBtn');
    const counterEl = document.getElementById('spatialCounter');
    let currentIndex = 0;

    const showSpatialSlide = (idx, direction = 'next') => {
      if (!slides.length) return;
      currentIndex = (idx + slides.length) % slides.length;
      slides.forEach((slide, i) => {
        const isActive = i === currentIndex;
        slide.classList.remove('slide-next', 'slide-prev');
        slide.classList.toggle('is-active', isActive);
        if (isActive) {
          slide.classList.add(direction === 'prev' ? 'slide-prev' : 'slide-next');
          slide.querySelectorAll('.reveal').forEach((el) => el.classList.add('visible'));
        }
      });
      dots.forEach((dot, i) => {
        const isActive = i === currentIndex;
        dot.classList.toggle('is-active', isActive);
        dot.setAttribute('aria-selected', isActive ? 'true' : 'false');
      });
      if (counterEl) {
        const curStr = String(currentIndex + 1).padStart(2, '0');
        const totStr = String(slides.length).padStart(2, '0');
        counterEl.textContent = `${curStr} / ${totStr}`;
      }
    };

    if (prevBtn) {
      prevBtn.addEventListener('click', () => showSpatialSlide(currentIndex - 1, 'prev'));
    }
    if (nextBtn) {
      nextBtn.addEventListener('click', () => showSpatialSlide(currentIndex + 1, 'next'));
    }
    dots.forEach((dot) => {
      dot.addEventListener('click', () => {
        const targetIdx = Number(dot.dataset.spatialDot || 0);
        if (targetIdx !== currentIndex) {
          showSpatialSlide(targetIdx, targetIdx > currentIndex ? 'next' : 'prev');
        }
      });
    });

    if (slides.length > 1 && 'IntersectionObserver' in window) {
      const spatialObserver = new IntersectionObserver(
        (entries) => {
          entries.forEach((entry) => {
            if (entry.isIntersecting) {
              spatialSlider.classList.add('is-in-view');
              spatialObserver.disconnect();
            }
          });
        },
        { threshold: 0.25 }
      );
      spatialObserver.observe(spatialSlider);
    }

    if (slides.length > 1) {
      let touchStartX = 0;
      let touchStartY = 0;
      spatialSlider.addEventListener(
        'touchstart',
        (e) => {
          if (!e.touches.length) return;
          touchStartX = e.touches[0].clientX;
          touchStartY = e.touches[0].clientY;
        },
        { passive: true }
      );
      spatialSlider.addEventListener(
        'touchend',
        (e) => {
          if (!e.changedTouches.length) return;
          const dx = e.changedTouches[0].clientX - touchStartX;
          const dy = e.changedTouches[0].clientY - touchStartY;
          if (Math.abs(dx) > 45 && Math.abs(dx) > Math.abs(dy) * 1.2) {
            showSpatialSlide(currentIndex + (dx < 0 ? 1 : -1), dx < 0 ? 'next' : 'prev');
          }
        },
        { passive: true }
      );
    }
  }
});
