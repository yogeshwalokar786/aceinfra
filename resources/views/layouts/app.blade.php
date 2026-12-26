@php
  $site = \App\Models\SiteSetting::current();
  $siteName = !empty($site?->site_name) ? $site->site_name : 'Ace Infra Private Limited';
  $headerLogo = asset(!empty($site?->header_logo) ? $site->header_logo : 'assets/img/Ace-logo.webp');
  $footerLogo = asset(!empty($site?->footer_logo) ? $site->footer_logo : 'assets/img/Ace-logo.webp');
  $sitePhone = $site->phone ?? '+91 84469 15896';
  $siteTel = preg_replace('/[^+\d]/', '', $sitePhone) ?: '+918446915896';
  $siteWa = preg_replace('/\D/', '', $site->whatsapp ?? '918446915896') ?: '918446915896';
  $siteEmail = $site->email ?? 'aceeinfrapvtltd@gmail.com';
  $siteAddress = $site->office_address ?? 'Plot No. 57A, Navjeevan Colony, Wardha Road, Nagpur - 440015';
  $siteHours = $site->office_hours ?? 'Mon – Sun · 9:30 AM – 7:00 PM';
  $siteAbout = $site->footer_about ?? 'Ace Infra Private Limited develops MahaRERA-sanctioned residential and commercial plotted layouts engineered for clear titles and lasting value.';
  $siteReraNote = $site->footer_rera_note ?? 'MahaRERA & NMRDA Compliant Developments';
  $siteCopyright = $site->footer_copyright ?? '© 2026 Ace Infra Private Limited. All Rights Reserved.';

  $routeKey = request()->route()?->getName() ?? '';
  $pageSeo = ($site && $routeKey && !request()->routeIs('project.details')) ? $site->seoFor($routeKey) : [];
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  @php
    $rawTitle = !empty($pageSeo['meta_title']) ? $pageSeo['meta_title'] : View::yieldContent('title', $siteName . ' — Plotted Layouts & Land Development');
    $rawDesc = !empty($pageSeo['meta_description']) ? $pageSeo['meta_description'] : View::yieldContent('meta_description', 'Ace Infra Private Limited — MahaRERA-approved plotted developments and land infrastructure in Nagpur.');
    $resolvedTitle = html_entity_decode((string) $rawTitle, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $resolvedDesc = html_entity_decode((string) $rawDesc, ENT_QUOTES | ENT_HTML5, 'UTF-8');
  @endphp
  <meta name="description" content="{{ $resolvedDesc }}" />
  <title>{{ $resolvedTitle }}</title>
  @if (!request()->routeIs('project.details'))
    @if (!empty($pageSeo['meta_robots']))
      <meta name="robots" content="{{ $pageSeo['meta_robots'] }}" />
    @endif
    @if (!empty($pageSeo['meta_keywords']))
      <meta name="keywords" content="{{ $pageSeo['meta_keywords'] }}" />
    @endif
    <link rel="canonical" href="{{ !empty($pageSeo['canonical_url']) ? $pageSeo['canonical_url'] : url()->current() }}" />
    @if (!empty($pageSeo['og_title']) || !empty($pageSeo['og_description']) || !empty($pageSeo['og_image']) || !empty($pageSeo['meta_title']))
      @php
        $ogT = !empty($pageSeo['og_title']) ? $pageSeo['og_title'] : $resolvedTitle;
        $ogD = !empty($pageSeo['og_description']) ? $pageSeo['og_description'] : $resolvedDesc;
        $ogU = !empty($pageSeo['canonical_url']) ? $pageSeo['canonical_url'] : url()->current();
      @endphp
      <meta property="og:type" content="website" />
      <meta property="og:url" content="{{ $ogU }}" />
      <meta property="og:title" content="{{ $ogT }}" />
      <meta property="og:description" content="{{ $ogD }}" />
      @if (!empty($pageSeo['og_image']))
        <meta property="og:image" content="{{ asset($pageSeo['og_image']) }}" />
        <meta name="twitter:card" content="summary_large_image" />
        <meta name="twitter:image" content="{{ asset($pageSeo['og_image']) }}" />
      @else
        <meta name="twitter:card" content="summary" />
      @endif
      <meta name="twitter:title" content="{{ $ogT }}" />
      <meta name="twitter:description" content="{{ $ogD }}" />
    @endif
    @if (!empty($pageSeo['schema_json']))
      <script type="application/ld+json">{!! $pageSeo['schema_json'] !!}</script>
    @endif
  @endif
  @if (!empty($site?->favicon))
    <link rel="icon" href="{{ asset($site->favicon) }}" />
  @endif
  @stack('head_seo')

  <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin />
  <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link rel="preload" as="image" href="{{ $headerLogo }}" />

  <link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" onload="this.onload=null;this.rel='stylesheet'" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" />
  <link rel="preload" as="style" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" onload="this.onload=null;this.rel='stylesheet'" />
  <link rel="preload" as="style" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" onload="this.onload=null;this.rel='stylesheet'" />
  <noscript>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
  </noscript>
  @stack('styles')
  <link rel="stylesheet" href="{{ asset('assets/css/main.min.css') }}?v={{ filemtime(public_path('assets/css/main.min.css')) }}" />

  @php $tracking = \App\Models\TrackingSetting::current(); @endphp
  @if ($tracking && $tracking->is_enabled)
    @if ($tracking->gsc_active && !empty($tracking->gsc_code))
      <meta name="google-site-verification" content="{{ $tracking->gsc_code }}" />
    @endif
    @if ($tracking->bing_active && !empty($tracking->bing_code))
      <meta name="msvalidate.01" content="{{ $tracking->bing_code }}" />
    @endif
    @if ($tracking->fb_domain_active && !empty($tracking->fb_domain_code))
      <meta name="facebook-domain-verification" content="{{ $tracking->fb_domain_code }}" />
    @endif
    @if ($tracking->gtm_active && !empty($tracking->gtm_id))
      <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer','{{ e($tracking->gtm_id) }}');</script>
    @endif
    @php
      $gtagPrimary = ($tracking->ga4_active && !empty($tracking->ga4_id)) ? $tracking->ga4_id : (($tracking->ads_active && !empty($tracking->ads_id)) ? $tracking->ads_id : null);
    @endphp
    @if ($gtagPrimary)
      <script async src="https://www.googletagmanager.com/gtag/js?id={{ urlencode($gtagPrimary) }}"></script>
      <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        @if ($tracking->ga4_active && !empty($tracking->ga4_id))
          gtag('config', '{{ e($tracking->ga4_id) }}');
        @endif
        @if ($tracking->ads_active && !empty($tracking->ads_id))
          gtag('config', '{{ e($tracking->ads_id) }}');
        @endif
      </script>
    @endif
    @if ($tracking->clarity_active && !empty($tracking->clarity_id))
      <script type="text/javascript">(function(c,l,a,r,i,t,y){c[a]=c[a]||function(){(c[a].q=c[a].q||[]).push(arguments)};t=l.createElement(r);t.async=1;t.src="https://www.clarity.ms/tag/"+i;y=l.getElementsByTagName(r)[0];y.parentNode.insertBefore(t,y);})(window, document, "clarity", "script", "{{ e($tracking->clarity_id) }}");</script>
    @endif
    @if ($tracking->fb_active && !empty($tracking->fb_id))
      <script>!function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window, document,'script','https://connect.facebook.net/en_US/fbevents.js');fbq('init', '{{ e($tracking->fb_id) }}');fbq('track', 'PageView');</script>
      <noscript><img height="1" width="1" style="display:none" src="https://www.facebook.com/tr?id={{ urlencode($tracking->fb_id) }}&ev=PageView&noscript=1" /></noscript>
    @endif
    @if ($tracking->head_active && !empty($tracking->head_scripts))
      {!! $tracking->head_scripts !!}
    @endif
  @endif
</head>
<body>
  @if ($tracking && $tracking->is_enabled)
    @if ($tracking->gtm_active && !empty($tracking->gtm_id))
      <noscript><iframe src="https://www.googletagmanager.com/ns.html?id={{ urlencode($tracking->gtm_id) }}" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    @endif
    @if ($tracking->body_top_active && !empty($tracking->body_top_scripts))
      {!! $tracking->body_top_scripts !!}
    @endif
  @endif

  @if ($site->preloader_active ?? true)
    <!-- Site Preloader -->
    <div id="pageLoader" class="site-loader" aria-hidden="true">
      <img src="{{ $headerLogo }}" alt="{{ $siteName }}" class="site-loader-logo" width="260" height="87" />
    </div>
    <script>
      (function(){
        var hide=function(){var l=document.getElementById('pageLoader');if(l)l.classList.add('is-hidden');};
        if(document.readyState==='complete'||document.readyState==='interactive'){setTimeout(hide,220);}
        else{document.addEventListener('DOMContentLoaded',function(){setTimeout(hide,220);});}
        window.addEventListener('pageshow',hide);
        setTimeout(hide,750);
      })();
    </script>
  @endif

  <!-- Header -->
  <header class="header {{ (!request()->routeIs('home') || (isset($heroSlides) && $heroSlides->isEmpty())) ? 'is-sticky' : '' }}" id="mainHeader">
    <div class="container">
      <div class="primary-header-inner">
        <a href="{{ route('home') }}" class="brand-logo">
          <img src="{{ $headerLogo }}" alt="{{ $siteName }}" class="brand-logo-img" width="246" height="82" decoding="async" />
        </a>

        <nav class="header-menu-wrap" aria-label="Primary Navigation">
          <ul>
            <li class="{{ request()->routeIs('about') ? 'active' : '' }}"><a href="{{ route('about') }}">About</a></li>
            <li class="{{ request()->routeIs('projects', 'project.details') ? 'active' : '' }}"><a href="{{ route('projects') }}">Projects</a></li>
            <li class="{{ request()->routeIs('media') ? 'active' : '' }}"><a href="{{ route('media') }}">Media</a></li>
            <li class="{{ request()->routeIs('careers') ? 'active' : '' }}"><a href="{{ route('careers') }}">Careers</a></li>
            <li class="{{ request()->routeIs('nri') ? 'active' : '' }}"><a href="{{ route('nri') }}">NRI Corner</a></li>
            <li class="{{ request()->routeIs('contact') ? 'active' : '' }}"><a href="{{ route('contact') }}">Contact</a></li>
          </ul>
        </nav>

        <div class="header-right-wrap">
          <a href="{{ route('acee.inclusive') }}" class="slick-btn white d-none d-sm-inline-flex">
            ACEE Inclusive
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
        <img src="{{ $headerLogo }}" alt="{{ $siteName }}" class="brand-logo-img" width="204" height="68" loading="lazy" decoding="async" />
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
      <li><a href="{{ route('nri') }}" class="drawer-link"><span class="drawer-link-left"><span class="drawer-idx">05</span>NRI Corner</span><i class="fa-solid fa-arrow-right"></i></a></li>
      <li><a href="{{ route('contact') }}" class="drawer-link"><span class="drawer-link-left"><span class="drawer-idx">06</span>Contact</span><i class="fa-solid fa-arrow-right"></i></a></li>
    </ul>

    <div class="drawer-section-label mt-4">Flagship Layout</div>
    <div class="drawer-layouts-grid">
      <a href="{{ route('project.details', 'amrutsiddhi') }}" class="drawer-layout-chip drawer-link" style="grid-column: 1 / -1;">
        <strong>Amrutsiddhi</strong>
        <span>47 Acres · 463 Plots · Mouza Deoli (Nistane)</span>
      </a>
    </div>

    <div class="drawer-actions">
      <a href="{{ route('acee.inclusive') }}" class="slick-btn gold w-100 justify-content-center">
        ACEE Inclusive
      </a>
      <a href="tel:{{ $siteTel }}" class="slick-btn white w-100 justify-content-between">
        Call {{ $sitePhone }} <i class="fa-solid fa-phone"></i>
      </a>
    </div>

    <div class="drawer-foot">
      <a href="mailto:{{ $siteEmail }}" class="drawer-mail">{{ $siteEmail }}</a>
      <div class="drawer-socials">
        @if (!empty($site?->instagram_url))<a href="{{ $site->instagram_url }}" target="_blank" rel="noopener noreferrer" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>@endif
        @if (!empty($site?->linkedin_url))<a href="{{ $site->linkedin_url }}" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>@endif
        @if (!empty($site?->youtube_url))<a href="{{ $site->youtube_url }}" target="_blank" rel="noopener noreferrer" aria-label="YouTube"><i class="fa-brands fa-youtube"></i></a>@endif
        @if (!empty($site?->facebook_url))<a href="{{ $site->facebook_url }}" target="_blank" rel="noopener noreferrer" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>@endif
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
            <img src="{{ $footerLogo }}" alt="{{ $siteName }}" class="footer-logo-img" width="228" height="76" loading="lazy" decoding="async" />
          </a>
          <p class="footer-desc">{{ $siteAbout }}</p>
          <div class="footer-office-box">
            <i class="fa-solid fa-location-dot"></i>
            <span>{{ $siteAddress }}</span>
          </div>
          <div class="footer-rera-note">{{ $siteReraNote }}</div>
        </div>

        <div class="col-6 col-lg-2 col-md-6">
          <h3 class="footer-col-title">Company</h3>
          <ul class="footer-links">
            <li><a href="{{ route('about') }}">About Us</a></li>
            <li><a href="{{ route('projects') }}">Projects</a></li>
            <li><a href="{{ route('media') }}">Media</a></li>
            <li><a href="{{ route('careers') }}">Careers</a></li>
            <li><a href="{{ route('nri') }}">NRI Corner</a></li>
            <li><a href="{{ route('contact') }}">Contact</a></li>
          </ul>
        </div>

        <div class="col-6 col-lg-3 col-md-6">
          <h3 class="footer-col-title">Developments</h3>
          <ul class="footer-links">
            <li><a href="{{ route('project.details', 'amrutsiddhi') }}">Amrutsiddhi Township</a></li>
            <li><a href="{{ route('projects') }}">All Projects</a></li>
            <li><a href="{{ route('acee.inclusive') }}">ACEE Inclusive App</a></li>
            <li><a href="{{ route('home') }}#specs">Infrastructure Standards</a></li>
            <li><a href="{{ route('home') }}#director">Director's Desk</a></li>
          </ul>
        </div>

        <div class="col-12 col-lg-3 col-md-6" id="contact">
          <h3 class="footer-col-title">Advisory Desk</h3>
          <a class="footer-contact-line" href="tel:{{ $siteTel }}">{{ $sitePhone }}</a>
          <a class="footer-contact-line" href="mailto:{{ $siteEmail }}">{{ $siteEmail }}</a>
          <div class="footer-hours">{{ $siteHours }}</div>
          <div class="footer-socials">
            @if (!empty($site?->instagram_url))<a href="{{ $site->instagram_url }}" target="_blank" rel="noopener noreferrer" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>@endif
            @if (!empty($site?->linkedin_url))<a href="{{ $site->linkedin_url }}" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>@endif
            @if (!empty($site?->youtube_url))<a href="{{ $site->youtube_url }}" target="_blank" rel="noopener noreferrer" aria-label="YouTube"><i class="fa-brands fa-youtube"></i></a>@endif
            @if (!empty($site?->facebook_url))<a href="{{ $site->facebook_url }}" target="_blank" rel="noopener noreferrer" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>@endif
            <a href="https://wa.me/{{ $siteWa }}" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp"><i class="fa-brands fa-whatsapp"></i></a>
          </div>
        </div>
      </div>

      <div class="footer-bottom">
        <span>{{ $siteCopyright }}</span>
        <div class="footer-legal">
          @php
            try {
              $footerPolicies = \App\Models\PolicyPage::where('is_active', 1)->orderBy('id')->get();
            } catch (\Throwable $e) {
              $footerPolicies = collect();
            }
          @endphp
          @if ($footerPolicies->count())
            @foreach ($footerPolicies as $fp)
              <a href="{{ route('policy.show', $fp->slug) }}">{{ $fp->title }}</a>
            @endforeach
          @else
            <a href="{{ route('policy.show', 'rera-disclosures') }}">RERA Disclosures</a>
            <a href="{{ route('policy.show', 'privacy-policy') }}">Privacy Policy</a>
            <a href="{{ route('policy.show', 'terms-of-use') }}">Terms of Use</a>
          @endif
          <a href="#top" onclick="window.scrollTo({top:0,behavior:'smooth'});return false;" class="footer-top-link">Back to Top <i class="fa-solid fa-arrow-up"></i></a>
        </div>
      </div>

      <div class="text-center mt-4 pt-3" style="border-top: 1px solid rgba(255, 255, 255, 0.06);">
        <a
          href="https://bluebasetechnologies.com"
          target="_blank"
          rel="noopener noreferrer"
          style="display: inline-flex; align-items: center; gap: 8px; padding: 6px 14px; border-radius: 999px; background: rgba(255, 255, 255, 0.03); border: 1px solid rgba(201, 162, 39, 0.22); color: rgba(255, 255, 255, 0.62); font-size: 11.5px; letter-spacing: 0.03em; text-decoration: none; transition: all 0.2s ease;"
          onmouseover="this.style.borderColor='rgba(201,162,39,0.55)';this.style.background='rgba(201,162,39,0.08)';"
          onmouseout="this.style.borderColor='rgba(201,162,39,0.22)';this.style.background='rgba(255,255,255,0.03)';"
        >
          <span style="width: 6px; height: 6px; border-radius: 50%; background: #c9a227; display: inline-block;"></span>
          <span>Engineered by</span>
          <strong style="color: #e5c158; font-weight: 600;">Bluebase Technologies</strong>
          <i class="fa-solid fa-arrow-up-right-from-square" style="font-size: 9.5px; color: rgba(229, 193, 88, 0.75);"></i>
        </a>
      </div>
    </div>
  </footer>

  <div class="toast-banner" id="toastBanner" role="status" aria-live="polite"></div>

  <!-- Floating Call & WhatsApp Widget -->
  <div class="floating-contact-widget" aria-label="Quick Contact">
    <a href="tel:{{ $siteTel }}" class="fcw-btn fcw-call" aria-label="Call {{ $sitePhone }}">
      <i class="fa-solid fa-phone"></i>
      <span class="fcw-tooltip">Call {{ $sitePhone }}</span>
    </a>
    <a
      href="https://wa.me/{{ $siteWa }}?text=Hello%20Ace%20Infra%2C%20I%20would%20like%20details%20about%20your%20plotted%20layouts."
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
  @if (isset($tracking) && $tracking && $tracking->is_enabled && $tracking->body_end_active && !empty($tracking->body_end_scripts))
    {!! $tracking->body_end_scripts !!}
  @endif
</body>
</html>
