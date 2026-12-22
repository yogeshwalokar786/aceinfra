document.addEventListener("DOMContentLoaded", () => {
  // 1. Preloader & Network-Aware Hero Video
  const preloader = document.getElementById("preloader");
  if (preloader) {
    window.setTimeout(() => preloader.classList.add("loaded"), 50);
  }

  const heroVideo = document.getElementById("heroBgVideo");
  if (heroVideo) {
    const conn = navigator.connection || navigator.mozConnection || navigator.webkitConnection;
    const isSlow = conn && (conn.saveData || conn.effectiveType === "slow-2g" || conn.effectiveType === "2g");
    if (!isSlow) {
      heroVideo.preload = "metadata";
      const p = heroVideo.play();
      if (p && typeof p.catch === "function") p.catch(() => {});
    }
    window.addEventListener("pagehide", () => heroVideo.pause());
    document.querySelectorAll('a[href]:not([href^="#"]):not([href^="tel:"]):not([href^="mailto:"]):not([target="_blank"])').forEach((link) => {
      link.addEventListener("click", () => heroVideo.pause());
    });
  }

  // 2. Sticky Header (keep solid sticky on inner pages, toggle on home hero scroll)
  const header = document.getElementById("mainHeader");
  const hasHomeHero = Boolean(document.querySelector(".hero-section"));
  const onScroll = () => {
    if (!header) return;
    if (!hasHomeHero || window.scrollY > 40) {
      header.classList.add("is-sticky");
    } else {
      header.classList.remove("is-sticky");
    }
  };
  window.addEventListener("scroll", onScroll, { passive: true });
  onScroll();

  // 3. Mobile Drawer
  const mobileBtn = document.getElementById("mobileMenuBtn");
  const drawer = document.getElementById("mobileDrawer");
  const overlay = document.getElementById("drawerOverlay");
  const closeBtn = document.getElementById("drawerCloseBtn");
  const drawerLinks = document.querySelectorAll(".drawer-link");

  const toggleDrawer = (open) => {
    drawer?.classList.toggle("open", open);
    overlay?.classList.toggle("open", open);
  };

  mobileBtn?.addEventListener("click", () => toggleDrawer(true));
  closeBtn?.addEventListener("click", () => toggleDrawer(false));
  overlay?.addEventListener("click", () => toggleDrawer(false));
  drawerLinks.forEach((link) => link.addEventListener("click", () => toggleDrawer(false)));

  // 4. Carousels
  if (typeof Swiper !== "undefined") {
    new Swiper(".project-carousel", {
      slidesPerView: 1,
      spaceBetween: 28,
      loop: true,
      speed: 700,
      navigation: {
        nextEl: ".project-next",
        prevEl: ".project-prev",
      },
      breakpoints: {
        768: { slidesPerView: 2 },
        1200: { slidesPerView: 3 },
      },
    });

    new Swiper(".testi-carousel", {
      slidesPerView: 1,
      spaceBetween: 22,
      loop: true,
      speed: 700,
      autoplay: {
        delay: 5000,
        disableOnInteraction: false,
      },
      navigation: {
        nextEl: ".testi-next",
        prevEl: ".testi-prev",
      },
      breakpoints: {
        768: { slidesPerView: 2 },
        1200: { slidesPerView: 3 },
      },
    });
  }

  // 5. About Interactive Pillar Tabs
  const aboutData = {
    vision: {
      img: "assets/img/feature-plot.webp",
      desc: "We acquire high-appreciation growth corridors and engineer master-planned townships where families build custom villas and investors secure generational wealth.",
    },
    legal: {
      img: "assets/img/hero-layout-2.webp",
      desc: "Every Ace Infra layout undergoes a 30-year parent-deed title audit, RERA registration, DTCP/BMRDA sanction, and pre-approval with SBI, HDFC, and ICICI.",
    },
    civil: {
      img: "assets/img/hero-layout-1.webp",
      desc: "Before a single plot is handed over, we complete 40ft & 60ft RCC roads, concealed underground power & fiber, metered water lines, and landscaped parks.",
    },
  };

  const aboutTabs = document.querySelectorAll("#aboutTabs .about-tab");
  const aboutMainImg = document.getElementById("aboutMainImg");
  const aboutTabDesc = document.getElementById("aboutTabDesc");

  aboutTabs.forEach((tab) => {
    tab.addEventListener("click", () => {
      const key = tab.getAttribute("data-tab");
      const entry = aboutData[key];
      if (!entry) return;
      aboutTabs.forEach((t) => {
        t.classList.remove("active");
        t.setAttribute("aria-selected", "false");
      });
      tab.classList.add("active");
      tab.setAttribute("aria-selected", "true");
      if (aboutMainImg) aboutMainImg.src = entry.img;
      if (aboutTabDesc) aboutTabDesc.textContent = entry.desc;
    });
  });

  // 6. Animated Counters on Scroll
  const counters = document.querySelectorAll(".counter-num");
  const animateCounter = (el) => {
    const target = Number(el.getAttribute("data-target") || 0);
    const duration = 1200;
    const start = performance.now();
    const step = (now) => {
      const progress = Math.min((now - start) / duration, 1);
      el.textContent = Math.floor(progress * target).toLocaleString();
      if (progress < 1) requestAnimationFrame(step);
      else el.textContent = target.toLocaleString();
    };
    requestAnimationFrame(step);
  };

  if ("IntersectionObserver" in window && counters.length) {
    const observer = new IntersectionObserver(
      (entries, obs) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            animateCounter(entry.target);
            obs.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.35 }
    );
    counters.forEach((c) => observer.observe(c));
  }

  // 6b. Dynamic Multi-Slide Hero Scroller (supports mixed Video + Image slides)
  const heroSwiperEl = document.getElementById("heroSwiper");
  if (heroSwiperEl && typeof Swiper !== "undefined") {
    const syncHeroSlideMedia = (swiper) => {
      const slides = swiper.slides || [];
      slides.forEach((s) => {
        const vid = s.querySelector("video");
        if (vid) {
          vid.pause();
          vid.onended = null;
        }
      });
      const activeSlide = slides[swiper.activeIndex];
      const activeVid = activeSlide ? activeSlide.querySelector("video") : null;
      if (activeVid) {
        swiper.autoplay?.stop();
        activeVid.currentTime = 0;
        activeVid.onended = () => swiper.slideNext();
        activeVid.play().catch(() => {
          swiper.autoplay?.start();
        });
      } else {
        swiper.autoplay?.start();
      }
    };

    const heroSwiper = new Swiper(heroSwiperEl, {
      loop: true,
      speed: 750,
      autoplay: {
        delay: 5200,
        disableOnInteraction: false,
      },
      navigation: {
        nextEl: ".hero-next",
        prevEl: ".hero-prev",
      },
      pagination: {
        el: ".hero-pagination",
        clickable: true,
      },
      on: {
        init(sw) {
          syncHeroSlideMedia(sw);
        },
        slideChangeTransitionEnd(sw) {
          syncHeroSlideMedia(sw);
        },
      },
    });
  }

  // 7. Toast Helper
  const toast = document.getElementById("toastBanner");
  const showToast = (msg) => {
    if (!toast) return;
    toast.textContent = msg;
    toast.classList.add("show");
    window.setTimeout(() => toast.classList.remove("show"), 4200);
  };

  // 8a. Home Projects Quick Filter Pills
  const homeFilterBar = document.getElementById("homeProjectFilters");
  if (homeFilterBar) {
    const homeBtns = homeFilterBar.querySelectorAll(".home-pill");
    const homeCards = document.querySelectorAll("#homeProjectsGrid .home-project-card");
    homeBtns.forEach((btn) => {
      btn.addEventListener("click", () => {
        const filter = btn.getAttribute("data-filter");
        homeBtns.forEach((b) => b.classList.remove("active"));
        btn.classList.add("active");
        homeCards.forEach((card) => {
          const cat = card.getAttribute("data-category");
          card.style.display = filter === "all" || cat === filter ? "" : "none";
        });
      });
    });
  }

  // 8. Projects Page Filtering
  const projectBar = document.getElementById("projectFilters");
  if (projectBar) {
    const btns = projectBar.querySelectorAll(".filter-btn");
    const cards = document.querySelectorAll(".project-card-col");
    btns.forEach((btn) => {
      btn.addEventListener("click", () => {
        const filter = btn.getAttribute("data-filter");
        btns.forEach((b) => b.classList.remove("active"));
        btn.classList.add("active");
        cards.forEach((card) => {
          const cat = card.getAttribute("data-category");
          card.style.display = filter === "all" || cat === filter ? "" : "none";
        });
      });
    });
  }

  // 9. Press Newspaper Clippings Filter & Lightbox
  const pressBar = document.getElementById("pressFilters");
  const pressCountLabel = document.getElementById("pressCountLabel");
  if (pressBar) {
    const pressBtns = pressBar.querySelectorAll(".filter-btn");
    const pressCards = document.querySelectorAll("#pressClippingsGrid .press-item, #pressClippingsGrid .media-clipping-card");
    pressBtns.forEach((btn) => {
      btn.addEventListener("click", () => {
        const pub = btn.getAttribute("data-pub");
        pressBtns.forEach((b) => b.classList.remove("active"));
        btn.classList.add("active");
        let shown = 0;
        pressCards.forEach((card) => {
          const match = pub === "all" || card.getAttribute("data-pub") === pub;
          card.style.display = match ? "" : "none";
          if (match) shown += 1;
        });
        if (pressCountLabel) {
          pressCountLabel.textContent = `Showing ${shown} of ${pressCards.length} clippings`;
        }
      });
    });
  }

  const lightboxModalEl = document.getElementById("mediaLightboxModal");
  const lightboxImg = document.getElementById("lightboxImg");
  const lightboxMeta = document.getElementById("lightboxMeta");
  const lightboxCaption = document.getElementById("lightboxCaption") || document.getElementById("lightboxTitle");
  document.querySelectorAll(".press-card, .media-card").forEach((card) => {
    card.addEventListener("click", () => {
      if (!lightboxModalEl || typeof bootstrap === "undefined") return;
      if (lightboxImg) lightboxImg.src = card.getAttribute("data-img") || "";
      if (lightboxMeta) {
        const pub = card.getAttribute("data-pub") || "";
        const dt = card.getAttribute("data-date") || "";
        lightboxMeta.textContent = dt ? `${pub} · ${dt}` : pub;
      }
      if (lightboxCaption) lightboxCaption.textContent = card.getAttribute("data-title") || "Preview";
      bootstrap.Modal.getOrCreateInstance(lightboxModalEl).show();
    });
  });

  // 10. Career Page Department Filter + Search
  const careerBar = document.getElementById("careerFilters");
  const careerSearch = document.getElementById("careerSearchInput");
  const careerCount = document.getElementById("careerCountLabel");
  const careerCards = document.querySelectorAll("#careerJobsList .job-card");

  const filterCareers = () => {
    if (!careerCards.length) return;
    const activeDept = careerBar?.querySelector(".filter-btn.active")?.getAttribute("data-dept") || "all";
    const query = (careerSearch?.value || "").trim().toLowerCase();
    let shown = 0;
    careerCards.forEach((card) => {
      const matchDept = activeDept === "all" || card.getAttribute("data-dept") === activeDept;
      const matchText = !query || (card.getAttribute("data-search") || "").includes(query) || card.textContent.toLowerCase().includes(query);
      const visible = matchDept && matchText;
      card.style.display = visible ? "" : "none";
      if (visible) shown += 1;
    });
    if (careerCount) {
      careerCount.textContent = `Showing ${shown} of ${careerCards.length} roles`;
    }
  };

  if (careerBar) {
    careerBar.querySelectorAll(".filter-btn").forEach((btn) => {
      btn.addEventListener("click", () => {
        careerBar.querySelectorAll(".filter-btn").forEach((b) => b.classList.remove("active"));
        btn.classList.add("active");
        filterCareers();
      });
    });
  }
  careerSearch?.addEventListener("input", filterCareers);

  const careerApplyModalEl = document.getElementById("careerApplyModal");
  const applyRoleLabel = document.getElementById("applyRoleLabel");
  const applyRoleInput = document.getElementById("applyRoleInput");
  const applyRoleIdInput = document.getElementById("applyRoleIdInput");
  const careerApplyForm = document.getElementById("careerApplyForm");
  document.querySelectorAll(".career-apply-btn").forEach((btn) => {
    btn.addEventListener("click", () => {
      if (!careerApplyModalEl || typeof bootstrap === "undefined") return;
      const role = btn.getAttribute("data-role") || "Open Role";
      const roleId = btn.getAttribute("data-role-id") || "";
      if (applyRoleLabel) applyRoleLabel.textContent = `Apply — ${role}`;
      if (applyRoleInput) applyRoleInput.value = role;
      if (applyRoleIdInput) applyRoleIdInput.value = roleId;
      bootstrap.Modal.getOrCreateInstance(careerApplyModalEl).show();
    });
  });
  careerApplyForm?.addEventListener("submit", (e) => {
    e.preventDefault();
    const submitBtn = careerApplyForm.querySelector('button[type="submit"]');
    if (submitBtn) submitBtn.disabled = true;
    const fd = new FormData(careerApplyForm);
    fetch(careerApplyForm.getAttribute("action") || "/careers/apply", {
      method: "POST",
      headers: { Accept: "application/json" },
      body: fd,
    })
      .then((r) => r.json())
      .then((res) => {
        if (submitBtn) submitBtn.disabled = false;
        if (res.success) {
          if (careerApplyModalEl && typeof bootstrap !== "undefined") {
            bootstrap.Modal.getOrCreateInstance(careerApplyModalEl).hide();
          }
          careerApplyForm.reset();
          showToast(res.message || "Application submitted successfully.");
        } else {
          showToast(res.message || "Please check your details and try again.");
        }
      })
      .catch(() => {
        if (submitBtn) submitBtn.disabled = false;
        showToast("Unable to submit right now. Please try again.");
      });
  });

  // 11. Project Single Page Dynamic Loader & Thumbnail Switcher
  const projectCatalog = {
    "emerald-enclave": {
      name: "Ace Emerald Enclave",
      status: "Ready to Register",
      location: "Sarjapur Road Growth Corridor · Bengaluru",
      price: "₹4,499 / sq.ft",
      acres: "28 Acres · 340 Villa Plots",
      sizes: "1,200 – 2,400 Sq.Ft",
      approval: "RERA & BMRDA Sanctioned",
      rera: "PRM/KA/RERA/1251/309/PR/240812",
      img: "assets/img/hero-layout-1.jpg",
      overview: "Spread across 28 lush acres off Sarjapur Road, Ace Emerald Enclave offers 340 RERA-approved villa plots with 40ft & 60ft RCC roads, underground power & fiber, and immediate registration readiness.",
    },
    "meridian-greens": {
      name: "Ace Meridian Greens",
      status: "Ready to Register",
      location: "North Airport Corridor · Bengaluru",
      price: "₹3,850 / sq.ft",
      acres: "42 Acres · 490 Gated Plots",
      sizes: "1,500 – 3,000 Sq.Ft",
      approval: "RERA & DTCP Sanctioned",
      rera: "PRM/KA/RERA/1251/309/PR/241104",
      img: "assets/img/hero-layout-2.jpg",
      overview: "Strategically located in the high-appreciation North Airport Corridor, Ace Meridian Greens spans 42 acres with grand entrance boulevards, landscaped parks, and pre-approved loans from SBI, HDFC, and ICICI.",
    },
    "crest-boulevard": {
      name: "Ace Crest Boulevard",
      status: "Ongoing Phase II",
      location: "Kanakapura Green Belt · Bengaluru",
      price: "₹4,150 / sq.ft",
      acres: "19 Acres · 210 Villa Plots",
      sizes: "1,200 – 4,000 Sq.Ft",
      approval: "RERA Sanctioned",
      rera: "PRM/KA/RERA/1251/309/PR/250118",
      img: "assets/img/feature-plot.jpg",
      overview: "Nestled in the serene Kanakapura Green Belt, Ace Crest Boulevard features Phase II villa plots with a completed community clubhouse, jogging tracks, and 100% underground utilities.",
    },
    "horizon-estates": {
      name: "Ace Horizon Estates",
      status: "New Launch",
      location: "Expressway Junction · Bengaluru",
      price: "₹3,499 / sq.ft",
      acres: "35 Acres · 410 Corner & Park Plots",
      sizes: "1,500 – 2,400 Sq.Ft",
      approval: "RERA Approved",
      rera: "PRM/KA/RERA/1251/309/PR/250622",
      img: "assets/img/hero-layout-1.jpg",
      overview: "Positioned at the Expressway Junction growth node, Ace Horizon Estates brings 35 acres of master-planned corner and park-facing plots engineered for strong capital appreciation.",
    },
  };

  const pdTitle = document.getElementById("pdTitle");
  const pdParams = new URLSearchParams(window.location.search);
  if (pdTitle && pdParams.has("slug")) {
    const slug = pdParams.get("slug");
    const data = projectCatalog[slug] || projectCatalog["emerald-enclave"];

    document.title = `${data.name} — Ace Infra Private Limited`;
    pdTitle.textContent = data.name;
    const setText = (id, val) => {
      const el = document.getElementById(id);
      if (el) el.textContent = val;
    };
    setText("pdBreadcrumb", data.name);
    setText("pdStatus", data.status);
    setText("pdPrice", data.price);
    setText("pdSidebarTitle", data.name);
    setText("pdAcres", data.acres);
    setText("pdSizes", data.sizes);
    setText("pdApproval", data.approval);
    setText("pdRera", data.rera);
    setText("pdOverview", data.overview);

    const locEl = document.getElementById("pdLocation");
    if (locEl) locEl.innerHTML = `<i class="fa-solid fa-location-dot me-1 text-warning"></i> ${data.location}`;

    const mainImg = document.getElementById("pdMainImg");
    if (mainImg) mainImg.src = data.img;
  }

  document.querySelectorAll("#pdThumbs .pd-thumb").forEach((thumb) => {
    thumb.addEventListener("click", () => {
      document.querySelectorAll("#pdThumbs .pd-thumb").forEach((t) => t.classList.remove("active"));
      thumb.classList.add("active");
      const mainImg = document.getElementById("pdMainImg");
      if (mainImg) mainImg.src = thumb.getAttribute("data-img") || "";
    });
  });

  // 12. Contact Page Custom Branded Office Map (No GMB / No API Key)
  const mapEl = document.getElementById("aceOfficeMap");
  if (mapEl && typeof L !== "undefined") {
    const lat = parseFloat(mapEl.dataset.lat) || 21.114222;
    const lng = parseFloat(mapEl.dataset.lng) || 79.073417;
    const officeName = mapEl.dataset.name || "Ace Infra Private Limited";
    const officeAddr = mapEl.dataset.address || "Plot No. 57A, Navjeevan Colony, Wardha Road, Nagpur - 440015";
    const coords = [lat, lng];
    const map = L.map("aceOfficeMap", {
      center: coords,
      zoom: 16,
      scrollWheelZoom: false,
    });

    L.tileLayer("https://mt1.google.com/vt/lyrs=m&x={x}&y={y}&z={z}", {
      attribution: "&copy; Google Maps",
      maxZoom: 20,
    }).addTo(map);

    const aceIcon = L.divIcon({
      className: "",
      html: '<div class="ace-map-pin"></div>',
      iconSize: [34, 34],
      iconAnchor: [17, 34],
      popupAnchor: [0, -34],
    });

    const marker = L.marker(coords, { icon: aceIcon }).addTo(map);
    marker
      .bindPopup(
        '<div style="font-family: Plus Jakarta Sans, sans-serif; min-width: 210px;">' +
          '<strong style="color:#0b111e; font-size:14px; display:block; margin-bottom:4px;">' + officeName + '</strong>' +
          '<span style="color:#5c5e63; font-size:12px; display:block; line-height:1.45; margin-bottom:8px;">' + officeAddr + '</span>' +
          '<a href="https://maps.google.com/?q=' + lat + ',' + lng + '" target="_blank" rel="noopener" style="color:#b38945; font-weight:700; font-size:12px;">Open Directions &rarr;</a>' +
        "</div>"
      )
      .openPopup();
  }

  // 13. Copy-to-Clipboard Helper on Contact Page
  document.querySelectorAll(".copy-trigger").forEach((btn) => {
    btn.addEventListener("click", () => {
      const val = btn.getAttribute("data-copy");
      if (val && navigator.clipboard) {
        navigator.clipboard.writeText(val).then(() => showToast("Office address copied to clipboard."));
      }
    });
  });
});
