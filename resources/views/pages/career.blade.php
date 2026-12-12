@extends('layouts.app')

@section('title', 'Careers — Ace Infra Private Limited')

@section('content')
  <!-- Page Hero -->
  <section class="page-hero">
    <div class="container">
      <div class="page-breadcrumb"><a href="{{ route('home') }}">Home</a> <span>/</span> <span class="current">Careers</span></div>
      <h1 class="page-hero-title">Build enduring <span>landscapes with us</span></h1>
      <p class="page-hero-sub">Join our civil engineering, urban layout planning, legal due-diligence, and property advisory teams.</p>
    </div>
  </section>

  <!-- Why Join Ace Infra -->
  <section class="sec-pad">
    <div class="container">
      <div class="row align-items-end gy-3 mb-5">
        <div class="col-lg-6">
          <div class="eyebrow">Life at Ace Infra</div>
          <h2 class="sec-title mb-0">Why build your <span>future with us</span></h2>
        </div>
        <div class="col-lg-5 offset-lg-1">
          <p class="mb-0">We empower domain specialists with autonomy, transparent governance, and hands-on ownership of large-scale land developments.</p>
        </div>
      </div>

      <div class="cap-grid">
        <div class="cap-item">
          <div class="cap-icon-row"><span class="cap-icon"><i class="fa-solid fa-compass-drafting"></i></span><span class="cap-num">01</span></div>
          <h3>Landmark Scale</h3>
          <p>Work directly on 650+ acres of master-planned residential townships and urban corridors.</p>
        </div>
        <div class="cap-item">
          <div class="cap-icon-row"><span class="cap-icon"><i class="fa-solid fa-arrow-trend-up"></i></span><span class="cap-num">02</span></div>
          <h3>Performance Growth</h3>
          <p>Structured annual appraisals, project-delivery incentives, and leadership mentorship.</p>
        </div>
        <div class="cap-item">
          <div class="cap-icon-row"><span class="cap-icon"><i class="fa-solid fa-heart-pulse"></i></span><span class="cap-num">03</span></div>
          <h3>Health &amp; Safety</h3>
          <p>Comprehensive family medical insurance and strict on-site civil safety protocols.</p>
        </div>
        <div class="cap-item">
          <div class="cap-icon-row"><span class="cap-icon"><i class="fa-solid fa-handshake"></i></span><span class="cap-num">04</span></div>
          <h3>Integrity First</h3>
          <p>A zero-shortcut culture built on 30-year legal clarity and on-time delivery.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Interactive Open Positions -->
  <section class="sec-pad" style="background-color: var(--c-surface); border-top: 1px solid var(--c-border);">
    <div class="container">
      <div class="d-flex align-items-end justify-content-between flex-wrap gap-3 mb-4">
        <div>
          <div class="eyebrow">Open Positions</div>
          <h2 class="sec-title mb-0">Current <span>opportunities</span></h2>
        </div>
        <span class="press-count-label" id="careerCountLabel">Showing {{ $careers->count() }} of {{ $careers->count() }} roles</span>
      </div>

      <!-- Filter + Search Toolbar -->
      <div class="career-toolbar">
        <div class="filter-bar mb-0" id="careerFilters">
          <button type="button" class="filter-btn active" data-dept="all">All Roles ({{ $careers->count() }})</button>
          <button type="button" class="filter-btn" data-dept="engineering">Engineering</button>
          <button type="button" class="filter-btn" data-dept="sales">Sales &amp; Advisory</button>
          <button type="button" class="filter-btn" data-dept="legal">Legal &amp; RERA</button>
          <button type="button" class="filter-btn" data-dept="acquisition">Land Acquisition</button>
        </div>
        <div class="career-search-wrap">
          <i class="fa-solid fa-magnifying-glass"></i>
          <input type="text" id="careerSearchInput" class="career-search-input" placeholder="Search role or location..." aria-label="Search open roles" />
        </div>
      </div>

      <div class="d-flex flex-column gap-3" id="careerJobsList">
        @foreach ($careers as $job)
          <div class="job-card" data-dept="{{ $job->department }}" data-search="{{ $job->search_keywords }}">
            <div>
              <span class="job-dept-tag">{{ $job->department_label }}</span>
              <h3 class="fs-5 mb-1">{{ $job->title }}</h3>
              <p class="mb-0 small">{{ $job->description }}</p>
              <div class="job-meta">
                <span class="job-chip">{{ $job->employment_type }}</span>
                <span class="job-chip">{{ $job->location }}</span>
                <span class="job-chip">{{ $job->experience }}</span>
              </div>
            </div>
            <a href="mailto:aceeinfrapvtltd@gmail.com?subject={{ rawurlencode('Application - ' . $job->title) }}" class="slick-btn gold">Apply Now <i class="fa-solid fa-arrow-right"></i></a>
          </div>
        @endforeach
      </div>

      <!-- Spontaneous Application Banner -->
      <div class="talent-cta-box mt-5">
        <div>
          <div class="eyebrow mb-1">General Talent Pool</div>
          <h3 class="text-white fs-4 mb-1">Don&rsquo;t see your exact role listed?</h3>
          <p class="mb-0" style="color: rgba(255,255,255,0.7); font-size: 14px;">Share your profile with our HR desk and we&rsquo;ll reach out when a matching opportunity opens.</p>
        </div>
        <a href="mailto:aceeinfrapvtltd@gmail.com?subject=Application%20-%20General%20Talent%20Pool" class="slick-btn gold">Submit Your Resume <i class="fa-solid fa-arrow-right"></i></a>
      </div>
    </div>
  </section>
@endsection
