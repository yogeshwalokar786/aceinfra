@extends('layouts.app')

@section('title', $project->name . ' — Ace Infra Private Limited')

@section('content')
  <!-- Project Single Hero -->
  <section class="page-hero">
    <div class="container">
      <div class="page-breadcrumb">
        <a href="{{ route('home') }}">Home</a> <span>/</span> <a href="{{ route('projects') }}">Projects</a> <span>/</span> <span class="current" id="pdBreadcrumb">{{ $project->name }}</span>
      </div>
      <div class="d-flex align-items-end justify-content-between flex-wrap gap-4">
        <div class="d-flex align-items-center gap-3 flex-wrap">
          @if ($project->slug === 'amrutsiddhi')
            <img src="{{ asset('assets/img/amrutsiddhi-logo.webp') }}" alt="Amrutsiddhi Logo" width="84" height="49" style="width: 84px; height: 84px; object-fit: contain; border-radius: 50%; background: #fff; padding: 4px; border: 2px solid rgba(201, 162, 39,0.6);" />
          @endif
          <div>
            <span class="pd-status-pill mb-3" id="pdStatus">{{ $project->status }}</span>
            <h1 class="page-hero-title mb-2" id="pdTitle">{{ $project->name }}</h1>
            <p class="page-hero-sub" id="pdLocation"><i class="fa-solid fa-location-dot me-1 text-warning"></i> {{ $project->location }}</p>
          </div>
        </div>
        <div class="pd-hero-price">
          <span>Starting From</span>
          <strong id="pdPrice">{{ $project->price }}</strong>
        </div>
      </div>
    </div>
  </section>

  <!-- Overview + Sidebar Fact Sheet -->
  <section class="sec-pad">
    <div class="container">
      <div class="row gy-5">
        <!-- Left Content -->
        <div class="col-lg-8">
          <div class="pd-gallery-main">
            <img id="pdMainImg" src="{{ asset(str_replace('.jpg', '.webp', $project->image)) }}" alt="{{ $project->name }}" width="854" height="480" />
          </div>

          <div class="pd-thumbs" id="pdThumbs">
            <button type="button" class="pd-thumb active" data-img="{{ asset('assets/img/hero-layout-1.webp') }}"><img src="{{ asset('assets/img/hero-layout-1.webp') }}" alt="{{ $project->name }} view" /></button>
            <button type="button" class="pd-thumb" data-img="{{ asset('assets/img/hero-layout-2.webp') }}"><img src="{{ asset('assets/img/hero-layout-2.webp') }}" alt="Aerial layout view" /></button>
            <button type="button" class="pd-thumb" data-img="{{ asset('assets/img/feature-plot.webp') }}"><img src="{{ asset('assets/img/feature-plot.webp') }}" alt="Plot infrastructure" /></button>
            <button type="button" class="pd-thumb" data-img="{{ asset('assets/img/amrutsiddhi-zoning-map.webp') }}"><img src="{{ asset('assets/img/amrutsiddhi-zoning-map.webp') }}" alt="Wakeshwar zoning map" /></button>
          </div>

          <div class="mt-5">
            <div class="eyebrow">Project Overview</div>
            <h2 class="sec-title" style="font-size: 30px;">Master-planned <span>gated villa plots</span></h2>
            <p id="pdOverview">{{ $project->overview }}</p>
          </div>

          <!-- Plot Configurations Table -->
          <div class="mt-5">
            <div class="eyebrow">Plot Dimensions &amp; Pricing</div>
            <h3 class="fs-4 mb-3">Available Plot Configurations</h3>
            <div class="table-responsive">
              <table class="table pd-table align-middle">
                <thead>
                  <tr>
                    <th>Dimension</th>
                    <th>Area (Sq.Ft)</th>
                    <th>Facing</th>
                    <th>Status</th>
                    <th class="text-end">Action</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td><strong>30 &times; 40 ft</strong></td>
                    <td>1,200 Sq.Ft</td>
                    <td>East / North</td>
                    <td><span class="pd-avail">Available</span></td>
                    <td class="text-end"><a href="{{ route('contact') }}" class="slick-btn">Enquire</a></td>
                  </tr>
                  <tr>
                    <td><strong>30 &times; 50 ft</strong></td>
                    <td>1,500 Sq.Ft</td>
                    <td>East / North / West</td>
                    <td><span class="pd-avail">Available</span></td>
                    <td class="text-end"><a href="{{ route('contact') }}" class="slick-btn">Enquire</a></td>
                  </tr>
                  <tr>
                    <td><strong>40 &times; 60 ft</strong></td>
                    <td>2,400 Sq.Ft</td>
                    <td>Corner / Park-Facing</td>
                    <td><span class="pd-avail limited">Limited</span></td>
                    <td class="text-end"><a href="{{ route('contact') }}" class="slick-btn">Enquire</a></td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>

        <!-- Right Sticky Fact Sheet -->
        <div class="col-lg-4">
          <div class="info-panel pd-sticky-card">
            <div class="eyebrow">Project Dossier</div>
            <h3 id="pdSidebarTitle">{{ $project->name }}</h3>
            <p class="mb-3">Complete statutory compliance and pre-approved national bank financing.</p>

            <div class="info-row">
              <i class="fa-solid fa-expand"></i>
              <div><strong>Total Acreage</strong><span id="pdAcres">{{ $project->acres }}</span></div>
            </div>
            <div class="info-row">
              <i class="fa-solid fa-ruler-combined"></i>
              <div><strong>Plot Sizes</strong><span id="pdSizes">{{ $project->sizes }}</span></div>
            </div>
            <div class="info-row">
              <i class="fa-solid fa-certificate"></i>
              <div><strong>Approvals</strong><span id="pdApproval">{{ $project->approval }}</span></div>
            </div>
            <div class="info-row">
              <i class="fa-solid fa-hashtag"></i>
              <div><strong>RERA Reg. No</strong><span id="pdRera">{{ $project->rera }}</span></div>
            </div>
            <div class="info-row">
              <i class="fa-solid fa-landmark"></i>
              <div><strong>Approved Banks</strong><span>SBI, HDFC, ICICI &amp; Axis Bank</span></div>
            </div>

            <div class="d-flex flex-column gap-2 mt-4">
              <a href="{{ asset('assets/docs/amrutsiddhi-brochure.pdf') }}" download="Amrutsiddhi-Brochure.pdf" target="_blank" rel="noopener noreferrer" class="slick-btn gold w-100 justify-content-between">
                Download Brochure <i class="fa-solid fa-download"></i>
              </a>
              <a href="tel:+918446915896" class="slick-btn white w-100 justify-content-between">
                Book Guided Site Visit <i class="fa-solid fa-phone"></i>
              </a>
            </div>
          </div>
        </div>
      </div>

      <!-- Full-Width Infrastructure Highlights -->
      <div class="mt-5 pt-4">
        <div class="eyebrow">Civil &amp; Amenity Standards</div>
        <h3 class="fs-4 mb-4">Ready-to-Build Infrastructure</h3>
        @php
          $amenities = $project->slug === 'amrutsiddhi'
            ? [
                ['icon' => 'fa-expand', 'title' => '47 Acres Township', 'sub' => '463 well-planned residential plots'],
                ['icon' => 'fa-road', 'title' => '12m & 15m Tar Roads', 'sub' => 'Wide paved internal road network'],
                ['icon' => 'fa-bolt', 'title' => 'Power & Water Supply', 'sub' => 'Electricity lines & common water well'],
                ['icon' => 'fa-tree', 'title' => '20% Open Greens', 'sub' => 'Landscaped parks & fenced perimeter'],
                ['icon' => 'fa-border-all', 'title' => 'Plot Demarcation', 'sub' => 'Precisely marked boundaries & access'],
                ['icon' => 'fa-file-shield', 'title' => 'TP Sanctioned', 'sub' => 'Town Planning approved layout'],
              ]
            : [
                ['icon' => 'fa-road', 'title' => '40ft & 60ft RCC Roads', 'sub' => 'Heavy-duty concrete internal avenues'],
                ['icon' => 'fa-bolt', 'title' => 'Underground Power', 'sub' => 'Concealed cabling & optical fiber'],
                ['icon' => 'fa-droplet', 'title' => 'Water & Drainage', 'sub' => 'Individual water & rainwater pits'],
                ['icon' => 'fa-shield-halved', 'title' => '24/7 Gated Security', 'sub' => 'Entry gate & CCTV surveillance'],
                ['icon' => 'fa-tree', 'title' => 'Civic Parks', 'sub' => 'Landscaped greens & walking tracks'],
                ['icon' => 'fa-file-shield', 'title' => '30-Yr Clear Titles', 'sub' => 'Vetted deeds & bank pre-approvals'],
              ];
        @endphp
        <div class="row g-2 g-md-3">
          @foreach ($amenities as $idx => $am)
            <div class="col-6 col-lg-4">
              <div class="pd-amenity-card">
                <div class="pd-amenity-top">
                  <span class="pd-amenity-icon"><i class="fa-solid {{ $am['icon'] }}"></i></span>
                  <span class="pd-amenity-num">0{{ $idx + 1 }}</span>
                </div>
                <h4>{{ $am['title'] }}</h4>
                <p>{{ $am['sub'] }}</p>
              </div>
            </div>
          @endforeach
        </div>
      </div>

      @if ($project->slug === 'amrutsiddhi')
        <!-- Full-Width Growth Highlights -->
        <div class="mt-5 pt-2">
          <div class="eyebrow">Nearby Growth</div>
          <h3 class="fs-4 mb-4">Major Growth Highlights Near Site</h3>
          @php
            $drivers = [
              ['icon' => 'fa-city', 'title' => 'New Nagpur Business Hub', 'sub' => '1,710-acre commercial & finance zone'],
              ['icon' => 'fa-industry', 'title' => 'Butibori Industrial Area', 'sub' => '3,846-acre MIDC Phase II auto hub'],
              ['icon' => 'fa-battery-full', 'title' => 'EV & Battery Plant', 'sub' => 'Upcoming Vardhaan Lithium refinery'],
              ['icon' => 'fa-solar-panel', 'title' => 'Solar Energy Parks', 'sub' => 'Avaada, Jupiter & JSW Solar projects'],
              ['icon' => 'fa-train-subway', 'title' => 'Upcoming Metro Line', 'sub' => 'Proposed metro route to Butibori'],
              ['icon' => 'fa-road', 'title' => 'New Ring Road', 'sub' => 'Fast 3rd Ring Road highway access'],
            ];
          @endphp
          <div class="row g-2 g-md-3">
            @foreach ($drivers as $idx => $dr)
              <div class="col-6 col-lg-4">
                <div class="pd-amenity-card">
                  <div class="pd-amenity-top">
                    <span class="pd-amenity-icon"><i class="fa-solid {{ $dr['icon'] }}"></i></span>
                    <span class="pd-amenity-num">0{{ $idx + 1 }}</span>
                  </div>
                  <h4>{{ $dr['title'] }}</h4>
                  <p>{{ $dr['sub'] }}</p>
                </div>
              </div>
            @endforeach
          </div>
        </div>
      @endif
    </div>
  </section>

  <!-- Location Connectivity -->
  <section class="sec-pad" style="background-color: var(--c-surface); border-top: 1px solid var(--c-border);">
    <div class="container">
      <div class="mb-4">
        <div class="eyebrow">Connectivity</div>
        <h2 class="sec-title mb-0">Strategic <span>corridor access</span></h2>
      </div>
      <div class="row gy-4">
        @if ($project->slug === 'amrutsiddhi')
          <div class="col-lg-3 col-sm-6">
            <div class="cap-item">
              <div class="cap-icon-row"><span class="cap-icon"><i class="fa-solid fa-train-subway"></i></span><span class="cap-num">05 MIN</span></div>
              <h3>Butibori Metro Station</h3>
              <p>Quick access to Butibori Metro Station and upcoming metro extension corridor.</p>
            </div>
          </div>
          <div class="col-lg-3 col-sm-6">
            <div class="cap-item">
              <div class="cap-icon-row"><span class="cap-icon"><i class="fa-solid fa-road"></i></span><span class="cap-num">15 MIN</span></div>
              <h3>Samruddhi Circle</h3>
              <p>Direct connectivity to the Samruddhi Expressway and 200ft Express Way.</p>
            </div>
          </div>
          <div class="col-lg-3 col-sm-6">
            <div class="cap-item">
              <div class="cap-icon-row"><span class="cap-icon"><i class="fa-solid fa-plane-departure"></i></span><span class="cap-num">25 MIN</span></div>
              <h3>International Airport</h3>
              <p>Seamless highway access to MIHAN Cargo Terminal and Nagpur International Airport.</p>
            </div>
          </div>
          <div class="col-lg-3 col-sm-6">
            <div class="cap-item">
              <div class="cap-icon-row"><span class="cap-icon"><i class="fa-solid fa-industry"></i></span><span class="cap-num">10 MIN</span></div>
              <h3>Butibori MIDC &amp; MIHAN</h3>
              <p>Close to 3,846-acre Butibori MIDC-II, AIIMS, Infosys, and New Nagpur IBFC.</p>
            </div>
          </div>
        @else
          <div class="col-lg-3 col-sm-6">
            <div class="cap-item">
              <div class="cap-icon-row"><span class="cap-icon"><i class="fa-solid fa-laptop-code"></i></span><span class="cap-num">12 MIN</span></div>
              <h3>IT &amp; Tech Hubs</h3>
              <p>Direct arterial access to major SEZs, tech parks, and business districts.</p>
            </div>
          </div>
          <div class="col-lg-3 col-sm-6">
            <div class="cap-item">
              <div class="cap-icon-row"><span class="cap-icon"><i class="fa-solid fa-graduation-cap"></i></span><span class="cap-num">08 MIN</span></div>
              <h3>Schools &amp; Campuses</h3>
              <p>Surrounded by leading CBSE, IB, and international residential schools.</p>
            </div>
          </div>
          <div class="col-lg-3 col-sm-6">
            <div class="cap-item">
              <div class="cap-icon-row"><span class="cap-icon"><i class="fa-solid fa-hospital"></i></span><span class="cap-num">10 MIN</span></div>
              <h3>Multi-Specialty Care</h3>
              <p>Quick connectivity to 24/7 tertiary hospitals and wellness centers.</p>
            </div>
          </div>
          <div class="col-lg-3 col-sm-6">
            <div class="cap-item">
              <div class="cap-icon-row"><span class="cap-icon"><i class="fa-solid fa-train-subway"></i></span><span class="cap-num">15 MIN</span></div>
              <h3>Expressway &amp; Transit</h3>
              <p>Seamless highway and upcoming metro corridor connectivity.</p>
            </div>
          </div>
        @endif
      </div>
    </div>
  </section>

  <!-- Project Gallery (White) -->
  <section class="sec-pad sp-gallery-section" id="project-gallery">
    <div class="container">
      <div class="d-flex align-items-end justify-content-between flex-wrap gap-3 mb-5">
        <div>
          <div class="eyebrow">Visual Tour</div>
          <h2 class="sec-title mb-0">Project <span>Gallery</span></h2>
        </div>
        <p class="mb-0 text-muted" style="max-width: 420px;">
          Click any site view or zoning map to inspect full-screen details.
        </p>
      </div>

      <div class="sp-gallery-grid">
        <button type="button" class="sp-gallery-item" data-lightbox-src="{{ asset('assets/img/hero-layout-1.webp') }}" data-lightbox-cap="Grand Township Entrance &amp; Boulevard">
          <img src="{{ asset('assets/img/hero-layout-1.webp') }}" alt="{{ $project->name }} Entrance" width="854" height="480" loading="lazy" decoding="async" />
          <span class="sp-gallery-cap">Grand Township Entrance</span>
        </button>
        <button type="button" class="sp-gallery-item" data-lightbox-src="{{ asset('assets/img/hero-poster.webp') }}" data-lightbox-cap="Sanctioned Plot Markings &amp; Paved Roads">
          <img src="{{ asset('assets/img/hero-poster.webp') }}" alt="{{ $project->name }} Plot Markings &amp; Roads" width="854" height="480" loading="lazy" decoding="async" />
          <span class="sp-gallery-cap">Sanctioned Plot Markings &amp; Roads</span>
        </button>
        <button type="button" class="sp-gallery-item" data-lightbox-src="{{ asset('assets/img/hero-layout-2.webp') }}" data-lightbox-cap="Gated Entry &amp; Internal Tar Roads">
          <img src="{{ asset('assets/img/hero-layout-2.webp') }}" alt="{{ $project->name }} Gated Entry" width="854" height="480" loading="lazy" decoding="async" />
          <span class="sp-gallery-cap">Gated Entry &amp; Internal Roads</span>
        </button>
        <button type="button" class="sp-gallery-item" data-lightbox-src="{{ asset('assets/img/feature-plot.webp') }}" data-lightbox-cap="Landscaped Open Space &amp; Civic Park">
          <img src="{{ asset('assets/img/feature-plot.webp') }}" alt="{{ $project->name }} Landscaped Park" width="800" height="533" loading="lazy" decoding="async" />
          <span class="sp-gallery-cap">Landscaped Open Spaces</span>
        </button>
        <button type="button" class="sp-gallery-item" data-lightbox-src="{{ asset('assets/img/amrutsiddhi-zoning-map.webp') }}" data-lightbox-cap="Wakeshwar · NH 7 &amp; ODR 163 Corridor Zoning Map">
          <img src="{{ asset('assets/img/amrutsiddhi-zoning-map.webp') }}" alt="{{ $project->name }} Corridor Zoning Map" width="472" height="1024" loading="lazy" decoding="async" />
          <span class="sp-gallery-cap">Wakeshwar · NH 7 Zoning Map</span>
        </button>
      </div>
    </div>
  </section>

  <!-- Full-Screen Gallery Lightbox -->
  <div id="spLightbox" class="sp-lightbox" aria-hidden="true">
    <button type="button" class="sp-lightbox-close" id="spLightboxClose" aria-label="Close gallery">&times;</button>
    <div class="sp-lightbox-body">
      <img id="spLightboxImg" src="" alt="" />
      <p id="spLightboxCap"></p>
    </div>
  </div>
  <script>
    (function () {
      var box = document.getElementById('spLightbox');
      var img = document.getElementById('spLightboxImg');
      var cap = document.getElementById('spLightboxCap');
      var closeBtn = document.getElementById('spLightboxClose');
      if (!box || !img) return;
      document.querySelectorAll('[data-lightbox-src]').forEach(function (btn) {
        btn.addEventListener('click', function () {
          img.src = btn.getAttribute('data-lightbox-src');
          img.alt = btn.getAttribute('data-lightbox-cap') || '';
          if (cap) cap.textContent = btn.getAttribute('data-lightbox-cap') || '';
          box.classList.add('is-open');
          box.setAttribute('aria-hidden', 'false');
        });
      });
      var close = function () {
        box.classList.remove('is-open');
        box.setAttribute('aria-hidden', 'true');
      };
      if (closeBtn) closeBtn.addEventListener('click', close);
      box.addEventListener('click', function (e) { if (e.target === box) close(); });
      document.addEventListener('keydown', function (e) { if (e.key === 'Escape') close(); });
    })();
  </script>

  <!-- Project Location Map (Dark) -->
  <section class="sec-pad sp-map-dark" id="project-location-map">
    <div class="container">
      <div class="d-flex align-items-end justify-content-between flex-wrap gap-3 mb-4">
        <div>
          <div class="eyebrow">Location &amp; Connectivity</div>
          <h2 class="sec-title mb-0">Situated in <span>Mouza Deoli (Nistane), Nagpur</span></h2>
        </div>
        <a href="{{ route('projects') }}" class="slick-btn white">&larr; Back to All Projects</a>
      </div>

      <div class="sp-single-map-wrap">
        <iframe
          title="{{ $project->name }} Location Map"
          src="https://maps.google.com/maps?q=20.95681319,79.04732431&amp;t=k&amp;z=15&amp;ie=UTF8&amp;iwloc=&amp;output=embed"
          loading="lazy"
          referrerpolicy="no-referrer-when-downgrade"
          allowfullscreen
        ></iframe>
      </div>

      <div class="sp-sanction-card mt-4">
        <div class="sp-sanction-thumb">
          <img src="{{ asset('assets/img/amrutsiddhi-zoning-map.webp') }}" alt="Wakeshwar Corridor Zoning Map" width="472" height="1024" loading="lazy" decoding="async" />
        </div>
        <div class="sp-sanction-info">
          <span class="sp-sanction-tag"><i class="fa-solid fa-file-shield"></i> Town Planning Sanctioned &amp; Zoning</span>
          <h3>{{ $project->name }} · {{ $project->rera }}</h3>
          <p>{{ $project->location }} · GPS: 20.9568° N, 79.0473° E</p>
        </div>
        <div class="sp-sanction-actions">
          <a href="https://www.google.com/maps?q=20.95681319,79.04732431" target="_blank" rel="noopener noreferrer" class="slick-btn gold">
            Open Google Maps <i class="fa-solid fa-arrow-up-right-from-square"></i>
          </a>
          <a href="tel:+918446915896" class="slick-btn white">
            <i class="fa-solid fa-phone"></i> Site Visit
          </a>
        </div>
      </div>
    </div>
  </section>
@endsection
