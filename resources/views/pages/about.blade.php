@extends('layouts.app')

@section('title', 'About Us — Ace Infra Private Limited')

@section('content')
  @include('partials.page-hero', [
    'pageKey' => 'about',
    'defaultBreadcrumb' => 'About Us',
    'defaultTitle' => 'Building <span>Clear-Title</span> Landmarks Since 2008',
    'defaultSubtitle' => 'Ace Infra Private Limited is a plotted development and urban infrastructure company dedicated to transparent land ownership and enduring civil quality.',
  ])

  <!-- Company Story -->
  <section class="sec-pad">
    <div class="container">
      <div class="row align-items-center gy-5">
        <div class="col-lg-6">
          <div class="eyebrow">Our Heritage</div>
          <h2 class="sec-title">Driven by <span>engineering rigor</span> &amp; legal clarity</h2>
          <p>Founded in 2008, Ace Infra Private Limited has transformed over 650 acres across high-growth corridors into 24+ thriving, MahaRERA-approved residential and commercial layouts.</p>
          <p class="mb-4">Every parcel undergoes a rigorous 30-year parent-deed verification, statutory NMRDA/RERA sanctioning, and complete civil execution — 40ft &amp; 60ft concrete roads, underground power, water lines, and parks — before handover.</p>
          <div class="d-flex flex-wrap gap-3">
            <a href="{{ route('projects') }}" class="slick-btn gold">Explore Our Layouts <i class="fa-solid fa-arrow-right"></i></a>
            <a href="{{ route('contact') }}" class="slick-btn">Contact Advisory Desk</a>
          </div>
        </div>
        <div class="col-lg-6">
          <div class="about-img-clean"><img src="{{ asset('assets/img/hero-layout-1.webp') }}" alt="Ace Infra aerial plotted layout" width="854" height="480" fetchpriority="high" decoding="async" /></div>
        </div>
      </div>
    </div>
  </section>

  <!-- Vision & Mission -->
  <section class="sec-pad vm-section">
    <div class="container">
      <div class="row align-items-end mb-4">
        <div class="col-lg-6">
          <div class="eyebrow">Purpose &amp; Direction</div>
          <h2 class="sec-title mb-0">Our <span>Vision &amp; Mission</span></h2>
        </div>
        <div class="col-lg-5 offset-lg-1">
          <p class="mb-0">Guided by long-term urban foresight and uncompromising legal and civil engineering standards.</p>
        </div>
      </div>

      <div class="row gy-4">
        <div class="col-lg-6">
          <div class="vm-card vm-card-dark">
            <div class="vm-head"><span class="vm-icon"><i class="fa-solid fa-eye"></i></span><span class="vm-idx">01 / VISION</span></div>
            <h3>Our Vision</h3>
            <p>To be the most trusted benchmark in plotted land development — creating self-sustaining, RERA-compliant townships where families build generational homes and investors achieve enduring appreciation.</p>
            <ul class="vm-points">
              <li><i class="fa-solid fa-check"></i> Future-ready urban growth corridors</li>
              <li><i class="fa-solid fa-check"></i> Sustainable green &amp; water-positive layouts</li>
            </ul>
          </div>
        </div>
        <div class="col-lg-6">
          <div class="vm-card vm-card-light">
            <div class="vm-head"><span class="vm-icon"><i class="fa-solid fa-bullseye"></i></span><span class="vm-idx">02 / MISSION</span></div>
            <h3>Our Mission</h3>
            <p>To deliver 100% clear-title residential and commercial layouts backed by 30-year legal due diligence, completed civil infrastructure before handover, and transparent advisory.</p>
            <ul class="vm-points">
              <li><i class="fa-solid fa-check"></i> 30-year parent-deed &amp; RERA transparency</li>
              <li><i class="fa-solid fa-check"></i> Complete roads &amp; utilities prior to registration</li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Director's Desk -->
  <section class="sec-pad director-section">
    <div class="container">
      <div class="row align-items-center gy-5">
        <div class="col-lg-5">
          <div class="director-card">
            <div class="director-photo"><img src="{{ asset('assets/img/director-placeholder.svg') }}" alt="Mr. Mahesh Balpande - Managing Director" width="400" height="400" loading="lazy" decoding="async" /></div>
            <div class="director-badge"><span>Managing Director</span><strong>Mr. Mahesh Balpande</strong></div>
          </div>
        </div>
        <div class="col-lg-6 offset-lg-1">
          <div class="eyebrow">Leadership</div>
          <h2 class="sec-title">Building land assets with <span>integrity &amp; clarity</span></h2>
          <blockquote class="director-quote">
            “At Ace Infra Private Limited, every plotted layout begins with one non-negotiable promise — 30-year vetted legal titles, infrastructure completed before handover, and growth corridors built for generational value.”
          </blockquote>
          <p class="director-note">Under Mr. Mahesh Balpande's leadership, Ace Infra has delivered 24+ zero-dispute townships trusted by over 4,200 plot owners and leading national banks.</p>
          <div class="director-highlights">
            <div class="dh-item"><strong>18+ Years</strong><span>Infra Leadership</span></div>
            <div class="dh-item"><strong>24+ Layouts</strong><span>Zero-Dispute Handover</span></div>
            <div class="dh-item"><strong>4,200+</strong><span>Plot Owners</span></div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Core Pillars -->
  <section class="sec-pad cap-section">
    <div class="container">
      <div class="mb-5">
        <div class="eyebrow">Why Choose Ace Infra</div>
        <h2 class="sec-title mb-0">Our <span>four pillars</span> of trust</h2>
      </div>
      <div class="cap-grid">
        <div class="cap-item"><div class="cap-icon-row"><span class="cap-icon"><i class="fa-solid fa-scale-balanced"></i></span><span class="cap-num">01</span></div><h3>100% Legal Clarity</h3><p>Complete 30-year EC, mother deeds, conversion orders, and RERA documentation provided upfront.</p></div>
        <div class="cap-item"><div class="cap-icon-row"><span class="cap-icon"><i class="fa-solid fa-road"></i></span><span class="cap-num">02</span></div><h3>Ready Civil Infra</h3><p>Concrete roads, stormwater drainage, concealed power cables, and metered water ready at launch.</p></div>
        <div class="cap-item"><div class="cap-icon-row"><span class="cap-icon"><i class="fa-solid fa-landmark"></i></span><span class="cap-num">03</span></div><h3>Bank Pre-Approved</h3><p>Pre-sanctioned plot &amp; construction loans with SBI, HDFC, ICICI, and Axis Bank.</p></div>
        <div class="cap-item"><div class="cap-icon-row"><span class="cap-icon"><i class="fa-solid fa-chart-line"></i></span><span class="cap-num">04</span></div><h3>High-Growth Corridors</h3><p>Strategic land selection near expressways, tech hubs, and upcoming transit rings.</p></div>
      </div>
    </div>
  </section>

  @if ($teamMembers->count())
    <!-- Leadership & Core Team -->
    <section class="sec-pad team-section-clean" id="team">
      <div class="container">
        <div class="row align-items-end mb-5">
          <div class="col-lg-6">
            <div class="eyebrow">Leadership &amp; Experts</div>
            <h2 class="sec-title mb-0">Meet our <span>core team</span></h2>
          </div>
          <div class="col-lg-5 offset-lg-1">
            <p class="mb-0">Civil engineers, legal specialists, and land advisors dedicated to delivering zero-dispute plotted developments.</p>
          </div>
        </div>

        <div class="row gy-4">
          @foreach ($teamMembers as $member)
            <div class="col-lg-3 col-sm-6">
              <div class="team-card">
                <div class="team-photo"><img src="{{ asset($member->photo ?: 'assets/img/director-placeholder.svg') }}" alt="{{ $member->name }}" width="320" height="320" loading="lazy" decoding="async" /></div>
                <div class="team-body">
                  <span class="team-role">{{ $member->role }}</span>
                  <h3>{{ $member->name }}</h3>
                  @if (!empty($member->education))
                    <div class="small fw-semibold mb-2" style="color: #64748b;">
                      <i class="fa-solid fa-graduation-cap text-warning me-1"></i> {{ $member->education }}
                    </div>
                  @endif
                  @if (!empty($member->bio))
                    <p>{{ $member->bio }}</p>
                  @endif
                </div>
              </div>
            </div>
          @endforeach
        </div>
      </div>
    </section>
  @endif

  <!-- FAQ (From MySQL) -->
  <section class="sec-pad faq-section" id="faq">
    <div class="container">
      <div class="row gy-5">
        <div class="col-lg-4">
          <div class="eyebrow">Buyer Clarity</div>
          <h2 class="sec-title">Frequently asked <span>questions</span></h2>
          <p class="mb-4">Everything you need to know about our legal approvals, bank loans, and plot registration process.</p>
          <a href="{{ route('contact') }}" class="slick-btn gold">Ask Our Legal Desk <i class="fa-solid fa-arrow-right"></i></a>
        </div>
        <div class="col-lg-7 offset-lg-1">
          <div class="accordion ace-faq" id="aboutFaqAccordion">
            @foreach ($faqs as $index => $faq)
              <div class="accordion-item">
                <h3 class="accordion-header">
                  <button class="accordion-button {{ $index === 0 ? '' : 'collapsed' }}" type="button" data-bs-toggle="collapse" data-bs-target="#faq{{ $faq->id }}" aria-expanded="{{ $index === 0 ? 'true' : 'false' }}">
                    {{ $faq->question }}
                  </button>
                </h3>
                <div id="faq{{ $faq->id }}" class="accordion-collapse collapse {{ $index === 0 ? 'show' : '' }}" data-bs-parent="#aboutFaqAccordion">
                  <div class="accordion-body">{{ $faq->answer }}</div>
                </div>
              </div>
            @endforeach
          </div>
        </div>
      </div>
    </div>
  </section>
@endsection
