<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <meta name="description" content="@yield('meta_description', 'Ace Infra Private Limited — MahaRERA-approved plotted developments and land infrastructure in Nagpur.')" />
  <title>@yield('title', 'Ace Infra Private Limited — Plotted Layouts & Land Development')</title>

  <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin />
  <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link rel="preload" as="image" href="{{ asset('assets/img/Ace-logo.webp') }}" />

  <link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" onload="this.onload=null;this.rel='stylesheet'" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" media="print" onload="this.media='all'" />
  <link rel="preload" as="style" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" onload="this.onload=null;this.rel='stylesheet'" />
  <link rel="preload" as="style" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" onload="this.onload=null;this.rel='stylesheet'" />
  @stack('styles')
  <link rel="stylesheet" href="{{ asset('assets/css/main.min.css') }}?v={{ filemtime(public_path('assets/css/main.min.css')) }}" media="print" onload="this.media='all'" />
  <noscript>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <link rel="stylesheet" href="{{ asset('assets/css/main.min.css') }}?v={{ filemtime(public_path('assets/css/main.min.css')) }}" />
  </noscript>
  <style>
    body{margin:0;font-family:'Plus Jakarta Sans','Inter',system-ui,sans-serif;background:#fff;color:#18191c}
    .site-loader{position:fixed;inset:0;z-index:9999;background:#18191c;display:flex;align-items:center;justify-content:center;transition:opacity .28s ease,visibility .28s ease}
    .site-loader.is-hidden{opacity:0;visibility:hidden;pointer-events:none}
    .site-loader-logo{width:260px;max-width:75vw;height:auto;object-fit:contain;animation:siteLoaderZoomIn .42s ease-out forwards}
    @keyframes siteLoaderZoomIn{0%{transform:scale(.35);opacity:0}100%{transform:scale(1);opacity:1}}
    .header{position:fixed;top:0;left:0;right:0;z-index:100;padding:18px 0}
    .hero-section{position:relative;min-height:86vh;display:flex;padding:116px 0 100px;background:#18191c;overflow:hidden;color:#fff}
    .hero-video-bg{position:absolute;inset:0;width:100%;height:100%;object-fit:cover}
  </style>
</head>
<body>

  <!-- Site Preloader -->
  <div id="pageLoader" class="site-loader" aria-hidden="true">
    <img src="{{ asset('assets/img/Ace-logo.webp') }}" alt="Ace Infra" class="site-loader-logo" width="260" height="87" fetchpriority="high" />
  </div>
  <script>
    (function(){
      var hide=function(){var l=document.getElementById('pageLoader');if(l)l.classList.add('is-hidden');};
      if(document.readyState==='complete'||document.readyState==='interactive'){setTimeout(hide,260);}
      else{document.addEventListener('DOMContentLoaded',function(){setTimeout(hide,260);});}
      window.addEventListener('pageshow',function(e){if(e.persisted)hide();});
      setTimeout(hide,600);
    })();
  </script>

  <!-- Header -->
  <header class="header {{ request()->routeIs('home') ? '' : 'is-sticky' }}" id="mainHeader">
    <div class="container">
      <div class="primary-header-inner">
        <a href="{{ route('home') }}" class="brand-logo">
          <img src="{{ asset('assets/img/Ace-logo.webp') }}" alt="Ace Infra Private Limited" class="brand-logo-img" width="204" height="68" decoding="async" />
        </a>

        <nav class="header-menu-wrap" aria-label="Primary Navigation">
          <ul>
            <li class="{{ request()->routeIs('about') ? 'active' : '' }}"><a href="{{ route('about') }}">About</a></li>
            <li class="{{ request()->routeIs('projects', 'project.details') ? 'active' : '' }}"><a href="{{ route('projects') }}">Projects</a></li>
            <li class="{{ request()->routeIs('media') ? 'active' : '' }}"><a href="{{ route('media') }}">Media</a></li>
            <li class="{{ request()->routeIs('careers') ? 'active' : '' }}"><a href="{{ route('careers') }}">Careers</a></li>
            <li class="{{ request()->routeIs('contact') ? 'active' : '' }}"><a href="{{ route('contact') }}">Contact</a></li>
          </ul>
        </nav>

        <div class="header-right-wrap">
          <a href="{{ route('contact') }}" class="slick-btn white d-none d-sm-inline-flex">
            Book Site Visit <i class="fa-solid fa-arrow-right"></i>
          </a>
          <button type="button" class="header-icon-btn mobile-menu-trigger" id="mobileMenuBtn" aria-label="Open menu">
            <i class="fa-solid fa-bars"></i>
          </button>
        </div>
      </div>
    </div>
  </header>

  <!-- Mobile Drawer (Left-to-Right) -->
  <div class="drawer-overlay" id="drawerOverlay"></div>
  <aside class="mobile-drawer" id="mobileDrawer" aria-label="Mobile Navigation">
    <div class="drawer-head">
      <a href="{{ route('home') }}" class="brand-logo">
        <img src="{{ asset('assets/img/Ace-logo.webp') }}" alt="Ace Infra Private Limited" class="brand-logo-img" width="204" height="68" loading="lazy" decoding="async" />
      </a>
      <button type="button" class="header-icon-btn" id="drawerCloseBtn" aria-label="Close menu">
        <i class="fa-solid fa-xmark"></i>
      </button>
    </div>

    <div class="drawer-status">
      <span class="status-dot"></span>
      <span>MahaRERA &amp; NMRDA Approved Layouts</span>
    </div>

    <div class="drawer-section-label">Navigation</div>
    <ul class="drawer-nav">
      <li><a href="{{ route('about') }}" class="drawer-link"><span class="drawer-link-left"><span class="drawer-idx">01</span>About</span><i class="fa-solid fa-arrow-right"></i></a></li>
      <li><a href="{{ route('projects') }}" class="drawer-link"><span class="drawer-link-left"><span class="drawer-idx">02</span>Projects</span><i class="fa-solid fa-arrow-right"></i></a></li>
      <li><a href="{{ route('media') }}" class="drawer-link"><span class="drawer-link-left"><span class="drawer-idx">03</span>Media</span><i class="fa-solid fa-arrow-right"></i></a></li>
      <li><a href="{{ route('careers') }}" class="drawer-link"><span class="drawer-link-left"><span class="drawer-idx">04</span>Careers</span><i class="fa-solid fa-arrow-right"></i></a></li>
      <li><a href="{{ route('contact') }}" class="drawer-link"><span class="drawer-link-left"><span class="drawer-idx">05</span>Contact</span><i class="fa-solid fa-arrow-right"></i></a></li>
    </ul>

    <div class="drawer-section-label mt-4">Flagship Layout</div>
    <div class="drawer-layouts-grid">
      <a href="{{ route('project.details', 'amrutsiddhi') }}" class="drawer-layout-chip drawer-link" style="grid-column: 1 / -1;">
        <strong>Amrutsiddhi</strong>
        <span>47 Acres · 463 Plots · Mouza Deoli (Nistane)</span>
      </a>
    </div>

    <div class="drawer-actions">
      <a href="{{ route('contact') }}" class="slick-btn gold w-100 justify-content-between">
        Book Site Visit <i class="fa-solid fa-arrow-right"></i>
      </a>
      <a href="tel:+918446915896" class="slick-btn white w-100 justify-content-between">
        Call +91 84469 15896 <i class="fa-solid fa-phone"></i>
      </a>
    </div>

    <div class="drawer-foot">
      <a href="mailto:aceeinfrapvtltd@gmail.com" class="drawer-mail">aceeinfrapvtltd@gmail.com</a>
      <div class="drawer-socials">
        <a href="#" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
        <a href="#" aria-label="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
        <a href="#" aria-label="YouTube"><i class="fa-brands fa-youtube"></i></a>
      </div>
    </div>
  </aside>

  @yield('content')

  <!-- Corporate Professional Footer -->
  <footer class="footer-clean">
    <div class="container">
      <div class="row gx-lg-5 gy-4 align-items-start">
        <div class="col-12 col-lg-4 col-md-6">
          <a href="{{ route('home') }}" class="brand-logo mb-3">
            <img src="{{ asset('assets/img/Ace-logo.webp') }}" alt="Ace Infra Private Limited" class="footer-logo-img" width="192" height="64" loading="lazy" decoding="async" />
          </a>
          <p class="footer-desc">Ace Infra Private Limited develops MahaRERA-sanctioned residential and commercial plotted layouts engineered for clear titles and lasting value.</p>
          <div class="footer-office-box">
            <i class="fa-solid fa-location-dot"></i>
            <span>Plot No. 57A, Navjeevan Colony, Wardha Road, Nagpur - 440015</span>
          </div>
          <div class="footer-rera-note">MahaRERA &amp; NMRDA Compliant Developments</div>
        </div>

        <div class="col-6 col-lg-2 col-md-6">
          <h3 class="footer-col-title">Company</h3>
          <ul class="footer-links">
            <li><a href="{{ route('about') }}">About Us</a></li>
            <li><a href="{{ route('projects') }}">Projects</a></li>
            <li><a href="{{ route('media') }}">Media</a></li>
            <li><a href="{{ route('careers') }}">Careers</a></li>
            <li><a href="{{ route('contact') }}">Contact</a></li>
          </ul>
        </div>

        <div class="col-6 col-lg-3 col-md-6">
          <h3 class="footer-col-title">Developments</h3>
          <ul class="footer-links">
            <li><a href="{{ route('project.details', 'amrutsiddhi') }}">Amrutsiddhi Township</a></li>
            <li><a href="{{ route('projects') }}">All Projects</a></li>
            <li><a href="{{ route('home') }}#specs">Infrastructure Standards</a></li>
            <li><a href="{{ route('home') }}#director">Director's Desk</a></li>
          </ul>
        </div>

        <div class="col-12 col-lg-3 col-md-6" id="contact">
          <h3 class="footer-col-title">Advisory Desk</h3>
          <a class="footer-contact-line" href="tel:+918446915896">+91 84469 15896</a>
          <a class="footer-contact-line" href="mailto:aceeinfrapvtltd@gmail.com">aceeinfrapvtltd@gmail.com</a>
          <div class="footer-hours">Mon – Sun &middot; 9:30 AM – 7:00 PM</div>
          <div class="footer-socials">
            <a href="#" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
            <a href="#" aria-label="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
            <a href="#" aria-label="YouTube"><i class="fa-brands fa-youtube"></i></a>
            <a href="https://wa.me/918446915896" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp"><i class="fa-brands fa-whatsapp"></i></a>
          </div>
        </div>
      </div>

      <div class="footer-bottom">
        <span>&copy; 2026 Ace Infra Private Limited. All Rights Reserved.</span>
        <div class="footer-legal">
          <a href="{{ route('about') }}">RERA Disclosures</a>
          <a href="{{ route('contact') }}">Privacy Policy</a>
          <a href="{{ route('careers') }}">Terms of Use</a>
          <a href="#top" onclick="window.scrollTo({top:0,behavior:'smooth'});return false;" class="footer-top-link">Back to Top <i class="fa-solid fa-arrow-up"></i></a>
        </div>
      </div>
    </div>
  </footer>

  <div class="toast-banner" id="toastBanner" role="status" aria-live="polite"></div>

  <!-- Floating Call & WhatsApp Widget -->
  <div class="floating-contact-widget" aria-label="Quick Contact">
    <a href="tel:+918446915896" class="fcw-btn fcw-call" aria-label="Call +91 84469 15896">
      <i class="fa-solid fa-phone"></i>
      <span class="fcw-tooltip">Call +91 84469 15896</span>
    </a>
    <a
      href="https://wa.me/918446915896?text=Hello%20Ace%20Infra%2C%20I%20would%20like%20details%20about%20your%20plotted%20layouts."
      target="_blank"
      rel="noopener noreferrer"
      class="fcw-btn fcw-whatsapp"
      aria-label="Chat on WhatsApp"
    >
      <i class="fa-brands fa-whatsapp"></i>
      <span class="fcw-tooltip">WhatsApp Us</span>
    </a>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>
  <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js" defer></script>
  @stack('scripts')
  <script src="{{ asset('assets/js/main.min.js') }}?v={{ filemtime(public_path('assets/js/main.min.js')) }}" defer></script>
  <script type="speculationrules">
    {
      "prefetch": [
        {
          "source": "document",
          "where": {
            "and": [
              { "href_matches": "/*" },
              { "not": { "href_matches": "/assets/*" } }
            ]
          },
          "eagerness": "moderate"
        }
      ]
    }
  </script>
</body>
</html>
