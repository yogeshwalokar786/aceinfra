@extends('layouts.app')

@section('title', $project->name . ' — Ace Infra Private Limited')

@section('content')
  @php
    $coverImg = asset(str_replace('.jpg', '.webp', $project->image ?: 'assets/img/hero-layout-1.webp'));
    $logoImg = $project->logo_image ?? ($project->slug === 'amrutsiddhi' ? 'assets/img/amrutsiddhi-logo.webp' : null);
    $brochure = $project->brochure_path ?? ($project->slug === 'amrutsiddhi' ? 'assets/docs/amrutsiddhi-brochure.pdf' : null);
    $banks = $project->approved_banks ?? 'SBI, HDFC, ICICI & Axis Bank';
    $lat = $project->map_lat ?? '20.95681319';
    $lng = $project->map_lng ?? '79.04732431';
    $zoningImg = $project->zoning_map_image ?? ($project->slug === 'amrutsiddhi' ? 'assets/img/amrutsiddhi-zoning-map.webp' : null);

    $plotConfigs = !empty($project->plot_configs) ? $project->plot_configs : [
      ['dimension' => '30 × 40 ft', 'area' => '1,200 Sq.Ft', 'facing' => 'East / North', 'status' => 'Available'],
      ['dimension' => '30 × 50 ft', 'area' => '1,500 Sq.Ft', 'facing' => 'East / North / West', 'status' => 'Available'],
      ['dimension' => '40 × 60 ft', 'area' => '2,400 Sq.Ft', 'facing' => 'Corner / Park-Facing', 'status' => 'Limited'],
    ];

    $amenities = !empty($project->amenities) ? $project->amenities : ($project->slug === 'amrutsiddhi' ? [
      ['icon' => 'fa-expand', 'title' => '47 Acres Township', 'sub' => '463 well-planned residential plots'],
      ['icon' => 'fa-road', 'title' => '12m & 15m Tar Roads', 'sub' => 'Wide paved internal road network'],
      ['icon' => 'fa-bolt', 'title' => 'Power & Water Supply', 'sub' => 'Electricity lines & common water well'],
      ['icon' => 'fa-tree', 'title' => '20% Open Greens', 'sub' => 'Landscaped parks & fenced perimeter'],
      ['icon' => 'fa-border-all', 'title' => 'Plot Demarcation', 'sub' => 'Precisely marked boundaries & access'],
      ['icon' => 'fa-file-shield', 'title' => 'TP Sanctioned', 'sub' => 'Town Planning approved layout'],
    ] : []);

    $drivers = !empty($project->growth_drivers) ? $project->growth_drivers : ($project->slug === 'amrutsiddhi' ? [
      ['icon' => 'fa-city', 'title' => 'New Nagpur Business Hub', 'sub' => '1,710-acre commercial & finance zone'],
      ['icon' => 'fa-industry', 'title' => 'Butibori Industrial Area', 'sub' => '3,846-acre MIDC Phase II auto hub'],
      ['icon' => 'fa-battery-full', 'title' => 'EV & Battery Plant', 'sub' => 'Upcoming Vardhaan Lithium refinery'],
      ['icon' => 'fa-solar-panel', 'title' => 'Solar Energy Parks', 'sub' => 'Avaada, Jupiter & JSW Solar projects'],
      ['icon' => 'fa-train-subway', 'title' => 'Upcoming Metro Line', 'sub' => 'Proposed metro route to Butibori'],
      ['icon' => 'fa-road', 'title' => 'New Ring Road', 'sub' => 'Fast 3rd Ring Road highway access'],
    ] : []);

    $connectivity = !empty($project->connectivity) ? $project->connectivity : ($project->slug === 'amrutsiddhi' ? [
      ['icon' => 'fa-train-subway', 'time' => '05 MIN', 'title' => 'Butibori Metro Station', 'desc' => 'Quick access to Butibori Metro Station and upcoming metro extension corridor.'],
      ['icon' => 'fa-road', 'time' => '15 MIN', 'title' => 'Samruddhi Circle', 'desc' => 'Direct connectivity to the Samruddhi Expressway and 200ft Express Way.'],
      ['icon' => 'fa-plane-departure', 'time' => '25 MIN', 'title' => 'International Airport', 'desc' => 'Seamless highway access to MIHAN Cargo Terminal and Nagpur International Airport.'],
      ['icon' => 'fa-industry', 'time' => '10 MIN', 'title' => 'Butibori MIDC & MIHAN', 'desc' => 'Close to 3,846-acre Butibori MIDC-II, AIIMS, Infosys, and New Nagpur IBFC.'],
    ] : []);

    $gallery = !empty($project->gallery_images) ? $project->gallery_images : [
      ['image' => 'assets/img/hero-layout-1.webp', 'caption' => 'Grand Township Entrance & Boulevard'],
      ['image' => 'assets/img/hero-poster.webp', 'caption' => 'Sanctioned Plot Markings & Paved Roads'],
      ['image' => 'assets/img/hero-layout-2.webp', 'caption' => 'Gated Entry & Internal Tar Roads'],
      ['image' => 'assets/img/feature-plot.webp', 'caption' => 'Landscaped Open Space & Civic Park'],
      ['image' => 'assets/img/amrutsiddhi-zoning-map.webp', 'caption' => 'Wakeshwar · NH 7 & ODR 163 Corridor Zoning Map'],
    ];
  @endphp

  <!-- Project Single Hero -->
  <section class="page-hero">
    <div class="container">
      <div class="page-breadcrumb">
        <a href="{{ route('home') }}">Home</a> <span>/</span> <a href="{{ route('projects') }}">Projects</a> <span>/</span> <span class="current" id="pdBreadcrumb">{{ $project->name }}</span>
      </div>
      <div class="d-flex align-items-end justify-content-between flex-wrap gap-4">
        <div class="d-flex align-items-center gap-3 flex-wrap">
          @if ($logoImg && file_exists(public_path($logoImg)))
            <img src="{{ asset($logoImg) }}" alt="{{ $project->name }} Logo" width="84" height="49" style="width: 84px; height: 84px; object-fit: contain; border-radius: 50%; background: #fff; padding: 4px; border: 2px solid rgba(201, 162, 39,0.6);" />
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
            <img id="pdMainImg" src="{{ $coverImg }}" alt="{{ $project->name }}" width="854" height="480" />
          </div>

          <div class="pd-thumbs" id="pdThumbs">
            <button type="button" class="pd-thumb active" data-img="{{ $coverImg }}"><img src="{{ $coverImg }}" alt="{{ $project->name }} view" /></button>
            @foreach (array_slice($gallery, 0, 3) as $g)
              <button type="button" class="pd-thumb" data-img="{{ asset($g['image']) }}"><img src="{{ asset($g['image']) }}" alt="{{ $g['caption'] ?? $project->name }}" /></button>
            @endforeach
          </div>

          <div class="mt-5">
            <div class="eyebrow">Project Overview</div>
            <h2 class="sec-title" style="font-size: 30px;">Master-planned <span>gated villa plots</span></h2>
            <p id="pdOverview">{{ $project->overview }}</p>
          </div>

          @if (count($plotConfigs))
            <!-- Plot Configurations Table -->
            <div class="mt-5">
              <div class="eyebrow">Plot Dimensions &amp; Pricing</div>
              <h3 class="fs-4 mb-3">Available Plot Configurations</h3>
              <div class="table-responsive">
                <table class="table pd-table align-middle">
                  <thead>
                    <tr>
                      <th>Dimension</th>
                      <th>Area</th>
                      <th>Facing</th>
                      <th>Status</th>
                      <th class="text-end">Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach ($plotConfigs as $pc)
                      <tr>
                        <td><strong>{{ $pc['dimension'] }}</strong></td>
                        <td>{{ $pc['area'] }}</td>
                        <td>{{ $pc['facing'] }}</td>
                        <td><span class="pd-avail {{ strtolower($pc['status'] ?? '') === 'limited' ? 'limited' : '' }}">{{ $pc['status'] ?: 'Available' }}</span></td>
                        <td class="text-end"><a href="{{ route('contact') }}" class="slick-btn">Enquire</a></td>
                      </tr>
                    @endforeach
                  </tbody>
                </table>
              </div>
            </div>
          @endif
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
              <div><strong>Khasra / RERA No</strong><span id="pdRera">{{ $project->rera }}</span></div>
            </div>
            <div class="info-row">
              <i class="fa-solid fa-landmark"></i>
              <div><strong>Approved Banks</strong><span>{{ $banks }}</span></div>
            </div>

            <div class="d-flex flex-column gap-2 mt-4">
              @if ($brochure && file_exists(public_path($brochure)))
                <a href="{{ asset($brochure) }}" download target="_blank" rel="noopener noreferrer" class="slick-btn gold w-100 justify-content-between">
                  Download Brochure <i class="fa-solid fa-download"></i>
                </a>
              @endif
              <a href="tel:+918446915896" class="slick-btn white w-100 justify-content-between">
                Book Guided Site Visit <i class="fa-solid fa-phone"></i>
              </a>
            </div>
          </div>
        </div>
      </div>

      @if (count($amenities))
        <!-- Full-Width Infrastructure Highlights -->
        <div class="mt-5 pt-4">
          <div class="eyebrow">Civil &amp; Amenity Standards</div>
          <h3 class="fs-4 mb-4">Ready-to-Build Infrastructure</h3>
          <div class="row g-2 g-md-3">
            @foreach ($amenities as $idx => $am)
              <div class="col-6 col-lg-4">
                <div class="pd-amenity-card">
                  <div class="pd-amenity-top">
                    <span class="pd-amenity-icon"><i class="fa-solid {{ $am['icon'] ?: 'fa-check' }}"></i></span>
                    <span class="pd-amenity-num">{{ str_pad((string)($idx + 1), 2, '0', STR_PAD_LEFT) }}</span>
                  </div>
                  <h4>{{ $am['title'] }}</h4>
                  <p>{{ $am['sub'] }}</p>
                </div>
              </div>
            @endforeach
          </div>
        </div>
      @endif

      @if (count($drivers))
        <!-- Full-Width Growth Highlights -->
        <div class="mt-5 pt-2">
          <div class="eyebrow">Nearby Growth</div>
          <h3 class="fs-4 mb-4">Major Growth Highlights Near Site</h3>
          <div class="row g-2 g-md-3">
            @foreach ($drivers as $idx => $dr)
              <div class="col-6 col-lg-4">
                <div class="pd-amenity-card">
                  <div class="pd-amenity-top">
                    <span class="pd-amenity-icon"><i class="fa-solid {{ $dr['icon'] ?: 'fa-chart-line' }}"></i></span>
                    <span class="pd-amenity-num">{{ str_pad((string)($idx + 1), 2, '0', STR_PAD_LEFT) }}</span>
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

  @if (count($connectivity))
    <!-- Location Connectivity -->
    <section class="sec-pad" style="background-color: var(--c-surface); border-top: 1px solid var(--c-border);">
      <div class="container">
        <div class="mb-4">
          <div class="eyebrow">Connectivity</div>
          <h2 class="sec-title mb-0">Strategic <span>corridor access</span></h2>
        </div>
        <div class="row gy-4">
          @foreach ($connectivity as $cn)
            <div class="col-lg-3 col-sm-6">
              <div class="cap-item">
                <div class="cap-icon-row"><span class="cap-icon"><i class="fa-solid {{ $cn['icon'] ?: 'fa-location-dot' }}"></i></span><span class="cap-num">{{ $cn['time'] }}</span></div>
                <h3>{{ $cn['title'] }}</h3>
                <p>{{ $cn['desc'] }}</p>
              </div>
            </div>
          @endforeach
        </div>
      </div>
    </section>
  @endif

  @if (count($gallery))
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
          @foreach ($gallery as $g)
            <button type="button" class="sp-gallery-item" data-lightbox-src="{{ asset($g['image']) }}" data-lightbox-cap="{{ $g['caption'] ?? $project->name }}">
              <img src="{{ asset($g['image']) }}" alt="{{ $g['caption'] ?? $project->name }}" width="854" height="480" loading="lazy" decoding="async" />
              @if (!empty($g['caption']))
                <span class="sp-gallery-cap">{{ $g['caption'] }}</span>
              @endif
            </button>
          @endforeach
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
  @endif

  @if ($lat && $lng)
    <!-- Project Location Map (Dark) -->
    <section class="sec-pad sp-map-dark" id="project-location-map">
      <div class="container">
        <div class="d-flex align-items-end justify-content-between flex-wrap gap-3 mb-4">
          <div>
            <div class="eyebrow">Location &amp; Connectivity</div>
            <h2 class="sec-title mb-0">Situated in <span>{{ $project->location }}</span></h2>
          </div>
          <a href="{{ route('projects') }}" class="slick-btn white">&larr; Back to All Projects</a>
        </div>

        <div class="sp-single-map-wrap">
          <iframe
            title="{{ $project->name }} Location Map"
            src="https://maps.google.com/maps?q={{ $lat }},{{ $lng }}&amp;t=k&amp;z=15&amp;ie=UTF8&amp;iwloc=&amp;output=embed"
            loading="lazy"
            referrerpolicy="no-referrer-when-downgrade"
            allowfullscreen
          ></iframe>
        </div>

        <div class="sp-sanction-card mt-4">
          @if ($zoningImg && file_exists(public_path($zoningImg)))
            <div class="sp-sanction-thumb">
              <img src="{{ asset($zoningImg) }}" alt="Corridor Zoning Map" width="472" height="1024" loading="lazy" decoding="async" />
            </div>
          @endif
          <div class="sp-sanction-info">
            <span class="sp-sanction-tag"><i class="fa-solid fa-file-shield"></i> Town Planning Sanctioned &amp; Zoning</span>
            <h3>{{ $project->name }} · {{ $project->rera }}</h3>
            <p>{{ $project->location }} · GPS: {{ $lat }}, {{ $lng }}</p>
          </div>
          <div class="sp-sanction-actions">
            <a href="https://www.google.com/maps?q={{ $lat }},{{ $lng }}" target="_blank" rel="noopener noreferrer" class="slick-btn gold">
              Open Google Maps <i class="fa-solid fa-arrow-up-right-from-square"></i>
            </a>
            <a href="tel:+918446915896" class="slick-btn white">
              <i class="fa-solid fa-phone"></i> Site Visit
            </a>
          </div>
        </div>
      </div>
    </section>
  @endif
@endsection
