@extends('layouts.app')

@section('title', 'Ace Infra Private Limited — Plotted Layouts & Land Development')

@push('styles')
  <link rel="preload" as="image" href="{{ asset('assets/img/hero-poster.webp') }}" fetchpriority="high" />
@endpush

@section('content')
  @php
    $firstSlide = $heroSlides->first();
    $isMultiSlide = $heroSlides->count() > 1;
  @endphp

  @if ($heroSlides->isNotEmpty())
  <!-- 1. Dynamic Hero Section (Single Video/Image OR Multi-Slide Scroller) -->
  <section class="hero-section" id="home">
    @if ($isMultiSlide)
      <div class="swiper hero-swiper" id="heroSwiper">
        <div class="swiper-wrapper">
          @foreach ($heroSlides as $slide)
            <div class="swiper-slide hero-swiper-slide">
              @if ($slide->media_type === 'video')
                <video class="hero-video-bg" muted playsinline preload="metadata" poster="{{ asset('assets/img/hero-poster.webp') }}">
                  <source src="{{ asset($slide->media_path) }}" type="video/mp4" />
                </video>
              @else
                <img src="{{ asset($slide->media_path) }}" alt="{{ strip_tags($slide->title) }}" class="hero-video-bg" loading="eager" decoding="async" />
              @endif
              <div class="hero-slide-overlay"></div>
              <div class="container hero-container">
                <div class="hero-top">
                  <div class="eyebrow">{{ $slide->eyebrow }}</div>
                  <h1 class="hero-title">{!! $slide->title !!}</h1>
                  <p class="hero-sub">{{ $slide->subtitle }}</p>
                </div>
                <div class="hero-bottom">
                  <div class="hero-cta-row">
                    <a href="{{ route('projects') }}" class="slick-btn gold">Explore Layouts <i class="fa-solid fa-arrow-right"></i></a>
                    <a href="{{ route('about') }}" class="slick-btn white">18+ Years of Legacy</a>
                  </div>
                  <div class="hero-meta-strip">
                    <div><strong>24+</strong><span>Delivered Layouts</span></div>
                    <div><strong>650+</strong><span>Acres Planned</span></div>
                    <div><strong>100%</strong><span>Clear Titles</span></div>
                  </div>
                </div>
              </div>
            </div>
          @endforeach
        </div>
        <button type="button" class="hero-nav-btn hero-prev" aria-label="Previous slide"><i class="fa-solid fa-chevron-left"></i></button>
        <button type="button" class="hero-nav-btn hero-next" aria-label="Next slide"><i class="fa-solid fa-chevron-right"></i></button>
        <div class="swiper-pagination hero-pagination"></div>
      </div>
    @else
      @if ($firstSlide && $firstSlide->media_type === 'video')
        <video
          id="heroBgVideo"
          class="hero-video-bg"
          autoplay
          muted
          loop
          playsinline
          preload="metadata"
          poster="{{ asset('assets/img/hero-poster.webp') }}"
        >
          <source src="{{ asset($firstSlide->media_path) }}" type="video/mp4" />
        </video>
      @elseif ($firstSlide)
        <img src="{{ asset($firstSlide->media_path) }}" alt="{{ strip_tags($firstSlide->title) }}" class="hero-video-bg" fetchpriority="high" decoding="async" />
      @endif

      <div class="container hero-container">
        <div class="hero-top">
          <div class="eyebrow">{{ $firstSlide->eyebrow ?? 'Residential Land Developer · Nagpur' }}</div>
          <h1 class="hero-title">{!! $firstSlide->title ?? 'Sanctioned Residential <br> <span>Plotted Layouts</span>' !!}</h1>
          <p class="hero-sub">{{ $firstSlide->subtitle ?? 'NMRDA & Town Planning sanctioned residential plots in Nagpur with clear 7/12 titles, ready paved roads, boundary demarcation, and bank loan approvals.' }}</p>
        </div>

        <div class="hero-bottom">
          <div class="hero-cta-row">
            <a href="{{ route('projects') }}" class="slick-btn gold">
              Explore Layouts <i class="fa-solid fa-arrow-right"></i>
            </a>
            <a href="{{ route('about') }}" class="slick-btn white">
              18+ Years of Legacy
            </a>
          </div>

          <div class="hero-meta-strip">
            <div><strong>24+</strong><span>Delivered Layouts</span></div>
            <div><strong>650+</strong><span>Acres Planned</span></div>
            <div><strong>100%</strong><span>Clear Titles</span></div>
          </div>
        </div>
      </div>
    @endif

    <div class="hero-wave" aria-hidden="true">
      <svg class="wave-layer wave-back" viewBox="0 0 2880 140" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M0,65 C360,15 360,115 720,65 C1080,15 1080,115 1440,65 C1800,15 1800,115 2160,65 C2520,15 2520,115 2880,65 L2880,140 L0,140 Z" fill="rgba(201, 162, 39, 0.30)" />
      </svg>
      <svg class="wave-layer wave-mid" viewBox="0 0 2880 140" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M0,75 C360,125 360,25 720,75 C1080,125 1080,25 1440,75 C1800,125 1800,25 2160,75 C2520,125 2520,25 2880,75 L2880,140 L0,140 Z" fill="rgba(255, 255, 255, 0.48)" />
      </svg>
      <svg class="wave-layer wave-front" viewBox="0 0 2880 140" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M0,85 C360,40 360,130 720,85 C1080,40 1080,130 1440,85 C1800,40 1800,130 2160,85 C2520,40 2520,130 2880,85 L2880,140 L0,140 Z" fill="#ffffff" />
        <path d="M0,85 C360,40 360,130 720,85 C1080,40 1080,130 1440,85 C1800,40 1800,130 2160,85 C2520,40 2520,130 2880,85" fill="none" stroke="rgba(201, 162, 39, 0.72)" stroke-width="2" />
      </svg>
    </div>
  </section>
  @endif

  <!-- 2. Capabilities -->
  <section class="sec-pad cap-section" id="services">
    <div class="container">
      <div class="row align-items-end mb-5">
        <div class="col-lg-6">
          <div class="eyebrow">Residential Land Development</div>
          <h2 class="sec-title mb-lg-0">Trusted Nagpur <span>residential land developers</span></h2>
        </div>
        <div class="col-lg-5 offset-lg-1">
          <p class="mb-0">From raw land acquisition to Town Planning sanction and full site development, we deliver ready-to-build residential plots for families and investors.</p>
        </div>
      </div>

      <div class="cap-grid">
        <div class="cap-item">
          <div class="cap-icon-row"><span class="cap-icon"><i class="fa-solid fa-map-location-dot"></i></span><span class="cap-num">01</span></div>
          <h3>Sanctioned Residential Layouts</h3>
          <p>NA &amp; Town Planning sanctioned layouts with wide 12m &amp; 15m paved roads and landscaped open spaces.</p>
          <div class="cap-footer"><span>NA &amp; TP Sanctioned</span><a href="{{ route('projects') }}" aria-label="View Layouts"><i class="fa-solid fa-arrow-right"></i></a></div>
        </div>
        <div class="cap-item">
          <div class="cap-icon-row"><span class="cap-icon"><i class="fa-solid fa-file-shield"></i></span><span class="cap-num">02</span></div>
          <h3>Clear 7/12 &amp; Legal Titles</h3>
          <p>30-year vetted title search, plot demarcation, and bank loan pre-approvals from leading national banks.</p>
          <div class="cap-footer"><span>100% Bank Loanable</span><a href="{{ route('about') }}" aria-label="View Approvals"><i class="fa-solid fa-arrow-right"></i></a></div>
        </div>
        <div class="cap-item">
          <div class="cap-icon-row"><span class="cap-icon"><i class="fa-solid fa-road"></i></span><span class="cap-num">03</span></div>
          <h3>Ready Site Infrastructure</h3>
          <p>Grand entrance gates, compound boundary walls, electricity lines, water supply, and drainage ready upfront.</p>
          <div class="cap-footer"><span>Ready Before Registry</span><a href="{{ route('projects') }}" aria-label="View Infrastructure"><i class="fa-solid fa-arrow-right"></i></a></div>
        </div>
        <div class="cap-item">
          <div class="cap-icon-row"><span class="cap-icon"><i class="fa-solid fa-building-columns"></i></span><span class="cap-num">04</span></div>
          <h3>Direct Developer Plots</h3>
          <p>Transparent square-foot pricing with zero brokerage, direct sale-deed support, and guided site visits.</p>
          <div class="cap-footer"><span>Zero Brokerage · Direct Sale</span><a href="{{ route('contact') }}" aria-label="Book Plot Advisory"><i class="fa-solid fa-arrow-right"></i></a></div>
        </div>
      </div>
    </div>
  </section>

  <!-- 3. Download App Section (Dark) -->
  <section class="sec-pad app-download-sec is-dark" id="app-download">
    <div class="container">
      <div class="row align-items-end gy-4">
        <div class="col-lg-6 app-copy-col">
          <div class="eyebrow">Mobile App · Launching Soon</div>
          <h2 class="sec-title">All-in-one app for <span>construction &amp; materials</span></h2>
          <p class="app-dark-copy">Once your plot is registered, build effortlessly. Our upcoming mobile app delivers verified building materials, trusted civil contractors, and transparent cost tracking right to your site.</p>

          <div class="app-store-row mt-4 pt-2">
            <a href="https://wa.me/918446915896?text=Hi%2C%20please%20notify%20me%20when%20the%20Ace%20Infra%20Construction%20%26%20Material%20App%20launches." target="_blank" rel="noopener noreferrer" class="app-store-btn">
              <i class="fa-brands fa-google-play"></i>
              <div><span>Coming Soon on</span><strong>Google Play</strong></div>
            </a>
            <a href="https://wa.me/918446915896?text=Hi%2C%20please%20notify%20me%20when%20the%20Ace%20Infra%20Construction%20%26%20Material%20App%20launches." target="_blank" rel="noopener noreferrer" class="app-store-btn">
              <i class="fa-brands fa-apple"></i>
              <div><span>Coming Soon on</span><strong>App Store</strong></div>
            </a>
          </div>
        </div>

        <div class="col-lg-6">
          <div class="app-hand-wrap">
            <img src="{{ asset('assets/img/app-hand-mockup.webp') }}" alt="Ace Infra Construction and Material Mobile App" width="460" height="703" loading="lazy" decoding="async" />
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- 4. Counter / Track Record -->
  <section class="metrics-strip">
    <div class="container">
      <div class="metrics-head">
        <div>
          <div class="eyebrow">Proven Track Record</div>
          <h2 class="sec-title mb-0">Numbers built on <span>clear-title delivery</span></h2>
        </div>
        <div class="metrics-trust-pill"><i class="fa-solid fa-circle-check"></i><span>100% On-Time Handover Since 2008</span></div>
      </div>
      <div class="row gy-4">
        <div class="col-lg-3 col-sm-6">
          <div class="metric-card">
            <span class="metric-watermark">01</span>
            <div class="metric-top"><span class="metric-icon"><i class="fa-solid fa-calendar-check"></i></span><span class="metric-tag">Since 2008</span></div>
            <div class="metric-val"><span class="counter-num" data-target="18">0</span><span class="plus">+</span></div>
            <h3 class="metric-title">Years of Land Development</h3>
            <p class="metric-sub">Consistent growth across high-value urban corridors.</p>
            <div class="metric-bar"><span style="width: 92%;"></span></div>
          </div>
        </div>
        <div class="col-lg-3 col-sm-6">
          <div class="metric-card metric-card-featured">
            <span class="metric-watermark">02</span>
            <div class="metric-top"><span class="metric-icon"><i class="fa-solid fa-layer-group"></i></span><span class="metric-tag">Delivered</span></div>
            <div class="metric-val"><span class="counter-num" data-target="24">0</span><span class="plus">+</span></div>
            <h3 class="metric-title">Gated Layouts Completed</h3>
            <p class="metric-sub">RERA &amp; NMRDA sanctioned townships with ready roads.</p>
            <div class="metric-bar"><span style="width: 86%;"></span></div>
          </div>
        </div>
        <div class="col-lg-3 col-sm-6">
          <div class="metric-card">
            <span class="metric-watermark">03</span>
            <div class="metric-top"><span class="metric-icon"><i class="fa-solid fa-compass"></i></span><span class="metric-tag">Master-Planned</span></div>
            <div class="metric-val"><span class="counter-num" data-target="650">0</span><span class="plus">+</span></div>
            <h3 class="metric-title">Acres Developed</h3>
            <p class="metric-sub">Engineered with underground utilities &amp; civic parks.</p>
            <div class="metric-bar"><span style="width: 88%;"></span></div>
          </div>
        </div>
        <div class="col-lg-3 col-sm-6">
          <div class="metric-card">
            <span class="metric-watermark">04</span>
            <div class="metric-top"><span class="metric-icon"><i class="fa-solid fa-users"></i></span><span class="metric-tag">Verified</span></div>
            <div class="metric-val"><span class="counter-num" data-target="4200">0</span><span class="plus">+</span></div>
            <h3 class="metric-title">Satisfied Plot Owners</h3>
            <p class="metric-sub">Families &amp; investors holding clear-title assets.</p>
            <div class="metric-bar"><span style="width: 96%;"></span></div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- 5. Featured Plotted Layouts (Dark) -->
  <section class="sec-pad layouts-clean" id="layouts">
    <div class="container">
      <div class="d-flex align-items-end justify-content-between flex-wrap gap-3 mb-5">
        <div>
          <div class="eyebrow">Active Townships</div>
          <h2 class="sec-title mb-0">Signature <span>plotted layouts</span></h2>
        </div>
        <div class="home-filter-pills" id="homeProjectFilters" aria-label="Filter Plotted Layouts">
          <button type="button" class="home-pill active" data-filter="all">All ({{ $projects->count() }})</button>
          <button type="button" class="home-pill" data-filter="ready">Ready ({{ $projects->where('category', 'ready')->count() }})</button>
          <button type="button" class="home-pill" data-filter="ongoing">Ongoing ({{ $projects->where('category', 'ongoing')->count() }})</button>
          <button type="button" class="home-pill" data-filter="upcoming">Upcoming ({{ $projects->where('category', 'upcoming')->count() }})</button>
        </div>
      </div>

      <div class="home-projects-grid" id="homeProjectsGrid">
        @foreach ($projects as $project)
          <article class="home-project-card" data-category="{{ $project->category }}">
            <a href="{{ route('project.details', $project->slug) }}" class="home-project-media">
              <img src="{{ asset(str_replace('.jpg', '.webp', $project->image)) }}" alt="{{ $project->name }}" width="854" height="480" loading="lazy" decoding="async" />
              <span class="home-status-badge {{ in_array($project->slug, ['amrutsiddhi']) || $project->category === 'ongoing' ? 'is-gold' : '' }}">{{ $project->status }}</span>
              @if ($project->slug === 'amrutsiddhi')
                <img src="{{ asset('assets/img/amrutsiddhi-logo.webp') }}" alt="Amrutsiddhi Logo" class="home-project-logo-pill" width="72" height="42" loading="lazy" decoding="async" />
              @endif
            </a>
            <div class="home-project-body">
              <div class="home-project-meta">
                <span>{{ $project->acres }}</span>
              </div>
              <h3 class="home-project-title">
                <a href="{{ route('project.details', $project->slug) }}">{{ $project->name }}</a>
              </h3>
              <p class="home-project-desc">{{ \Illuminate\Support\Str::limit($project->overview, 85) }}</p>
              <div class="home-project-actions mt-auto">
                <a href="{{ route('project.details', $project->slug) }}" class="home-text-link">
                  View Project <span aria-hidden="true">&rarr;</span>
                </a>
              </div>
            </div>
          </article>
        @endforeach
      </div>
    </div>
  </section>

  <!-- 6. Buying Process (White) -->
  <section class="sec-pad process-clean" id="process">
    <div class="container">
      <div class="row align-items-end mb-5">
        <div class="col-lg-6">
          <div class="eyebrow">How We Work</div>
          <h2 class="sec-title mb-lg-0">A transparent path from <span>site visit to registration</span></h2>
        </div>
        <div class="col-lg-5 offset-lg-1">
          <p class="mb-0">Zero hidden charges. Our in-house legal and advisory desk guides every step through sub-registrar execution.</p>
        </div>
      </div>
      <div class="row gy-4">
        <div class="col-lg-3 col-md-6"><div class="step-card"><span class="step-idx">01</span><h3>Guided Site Visit</h3><p>Tour the layout in person, inspect road widths, parks, and surrounding growth corridors.</p></div></div>
        <div class="col-lg-3 col-md-6"><div class="step-card"><span class="step-idx">02</span><h3>Plot Selection</h3><p>Pick your preferred dimension, Vaastu facing, or corner plot and lock pricing.</p></div></div>
        <div class="col-lg-3 col-md-6"><div class="step-card"><span class="step-idx">03</span><h3>Legal &amp; Bank Check</h3><p>Review our 30-year legal dossier and avail fast-track loans from leading banks.</p></div></div>
        <div class="col-lg-3 col-md-6"><div class="step-card"><span class="step-idx">04</span><h3>Deed &amp; Handover</h3><p>Seamless registration, title transfer, and physical demarcation of your plot.</p></div></div>
      </div>
    </div>
  </section>

  <!-- 7. Director's Desk Section (Dark) -->
  <section class="sec-pad director-section" id="director">
    <div class="container">
      <div class="row align-items-center gy-5">
        <div class="col-lg-5">
          <div class="director-card">
            <div class="director-photo">
              <img src="{{ asset('assets/img/director-placeholder.svg') }}" alt="Director Portrait Placeholder" width="400" height="400" loading="lazy" decoding="async" />
            </div>
            <div class="director-badge">
              <span>Managing Director</span>
              <strong>Mr. Mahesh Balpande</strong>
            </div>
          </div>
        </div>
        <div class="col-lg-6 offset-lg-1">
          <div class="eyebrow">From The Director's Desk</div>
          <h2 class="sec-title">Building land assets with <span>integrity &amp; clarity</span></h2>
          <blockquote class="director-quote">
            “At Ace Infra Private Limited, every plotted layout begins with one non-negotiable promise — 30-year vetted legal titles, infrastructure completed before handover, and growth corridors built for generational value.”
          </blockquote>
          <p class="director-note">Our engineering and legal teams personally audit every parcel before launch so families and investors can register with complete confidence.</p>
          <div class="director-highlights">
            <div class="dh-item"><strong>18+ Years</strong><span>Land &amp; Infra Leadership</span></div>
            <div class="dh-item"><strong>24+ Layouts</strong><span>Zero-Dispute Handover</span></div>
            <div class="dh-item"><strong>650+ Acres</strong><span>Master-Planned</span></div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- 8. Testimonials & Bank Approvals (White) -->
  <section class="sec-pad">
    <div class="container">
      <div class="d-flex align-items-end justify-content-between flex-wrap gap-3 mb-5">
        <div>
          <div class="eyebrow">Client Stories</div>
          <h2 class="sec-title mb-0">Trusted by <span>thousands of</span> plot owners</h2>
        </div>
        <div class="d-flex align-items-center flex-wrap gap-3">
          <div class="rating-summary-pill">
            <strong>4.90</strong>
            <div>
              <div class="rating-stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div>
              <span>1,480+ Verified Buyers</span>
            </div>
          </div>
          <div class="d-flex gap-2">
            <button type="button" class="nav-circle testi-prev" aria-label="Previous testimonial"><i class="fa-solid fa-arrow-left"></i></button>
            <button type="button" class="nav-circle testi-next" aria-label="Next testimonial"><i class="fa-solid fa-arrow-right"></i></button>
          </div>
        </div>
      </div>

      <div class="swiper testi-carousel">
        <div class="swiper-wrapper">
          @foreach ($testimonials as $t)
            <div class="swiper-slide">
              <div class="testi-card">
                <div class="testi-card-top">
                  <div class="quote-stars">
                    @for ($i = 0; $i < $t->rating; $i++)
                      <i class="fa-solid fa-star"></i>
                    @endfor
                  </div>
                  <span class="testi-project-tag">{{ $t->project_name }}</span>
                </div>
                <p class="testi-quote">{{ $t->quote }}</p>
                <div class="testi-person">
                  <span class="testi-avatar">{{ $t->initials }}</span>
                  <div><strong>{{ $t->name }}</strong><span>{{ $t->role }}</span></div>
                </div>
              </div>
            </div>
          @endforeach
        </div>
      </div>

      <div class="approvals-bar">
        <span class="approval-chip">MahaRERA Registered</span>
        <span class="approval-chip">NMRDA Sanctioned</span>
        <span class="approval-chip">SBI Pre-Approved</span>
        <span class="approval-chip">HDFC Bank</span>
        <span class="approval-chip">ICICI Bank</span>
        <span class="approval-chip">Axis Bank</span>
      </div>
    </div>
  </section>

  <!-- 9. Walkthrough Banner -->
  <section class="walkthrough-banner" id="media">
    <div class="bg-img" style="background-image: url('{{ asset('assets/img/hero-layout-2.jpg') }}');"></div>
    <div class="container">
      <a href="{{ route('media') }}" class="walkthrough-play" aria-label="View Media & Walkthroughs">
        <i class="fa-solid fa-play"></i>
      </a>
      <div class="eyebrow" style="color: rgba(255,255,255,0.75);">On-Site &amp; Virtual Tour</div>
      <h2>Walk through your future plot today</h2>
      <p>Schedule a guided site visit or live drone walkthrough with our property advisors to inspect available corner and park-facing plots.</p>
      <a href="{{ route('contact') }}" class="slick-btn white">Schedule Site Visit <i class="fa-solid fa-arrow-right"></i></a>
    </div>
  </section>

  <!-- 10. Brands Marquee -->
  <section class="brands-marquee-section" aria-label="Our Brands">
    <div class="container mb-4">
      <div class="marquee-label">Our Group &amp; Developments</div>
    </div>
    <div class="marquee-track-wrap">
      <div class="marquee-track">
        @foreach (['sbi' => 'State Bank of India', 'hdfc' => 'HDFC Bank', 'icici' => 'ICICI Bank', 'axis' => 'Axis Bank', 'ultratech' => 'UltraTech Cement', 'tata-steel' => 'Tata Steel', 'lt' => 'L&T Infra'] as $file => $alt)
          <div class="marquee-item"><img src="{{ asset('assets/img/brands/' . $file . '.svg') }}" alt="{{ $alt }}" width="140" height="56" loading="lazy" decoding="async" /></div>
        @endforeach
        @foreach (['sbi', 'hdfc', 'icici', 'axis', 'ultratech', 'tata-steel', 'lt'] as $file)
          <div class="marquee-item" aria-hidden="true"><img src="{{ asset('assets/img/brands/' . $file . '.svg') }}" alt="" width="140" height="56" loading="lazy" decoding="async" /></div>
        @endforeach
      </div>
    </div>
  </section>
@endsection
