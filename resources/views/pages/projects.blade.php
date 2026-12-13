@extends('layouts.app')

@section('title', 'Projects — Ace Infra Private Limited')

@section('content')
  <section class="page-hero">
    <div class="container">
      <div class="page-breadcrumb"><a href="{{ route('home') }}">Home</a> <span>/</span> <span class="current">Projects</span></div>
      <h1 class="page-hero-title">Signature <span>Plotted Layouts</span></h1>
      <p class="page-hero-sub">Explore our MahaRERA-sanctioned residential and villa plot communities with ready roads, underground utilities, and instant bank loan approvals.</p>
    </div>
  </section>

  <section class="sec-pad">
    <div class="container">
      <div class="row gy-4 justify-content-center" id="projectsGrid">
        @foreach ($projects as $project)
          <div class="col-lg-10 project-card-col" data-category="{{ $project->category }}">
            <div class="catalog-card">
              <div class="catalog-card-img">
                <img src="{{ asset(str_replace('.jpg', '.webp', $project->image)) }}" alt="{{ $project->name }}" width="854" height="480" loading="lazy" decoding="async" />
                <span class="catalog-status">{{ $project->status }}</span>
              </div>
              <div class="catalog-body">
                <div class="d-flex align-items-center gap-3 mb-2">
                  <img src="{{ asset('assets/img/amrutsiddhi-logo.webp') }}" alt="Amrutsiddhi Logo" width="68" height="40" style="object-fit: contain; border-radius: 8px; background: #fff; padding: 2px;" loading="lazy" decoding="async" />
                  <h3 class="mb-0"><a href="{{ route('project.details', $project->slug) }}">{{ $project->name }}</a></h3>
                </div>
                <div class="catalog-loc"><i class="fa-solid fa-location-dot me-1 text-warning"></i> {{ $project->location }} &middot; {{ $project->acres }}</div>
                <div class="catalog-specs">
                  <div><span>Plot Dimensions</span><strong>{{ $project->sizes }}</strong></div>
                  <div><span>Starting Price</span><strong>{{ $project->price }}</strong></div>
                  <div><span>Approval</span><strong>{{ $project->approval }}</strong></div>
                  <div><span>Kh. No. / Location</span><strong>{{ $project->rera }}</strong></div>
                </div>
                <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mt-auto">
                  <a href="{{ route('project.details', $project->slug) }}" class="slick-btn gold">Explore Amrutsiddhi <i class="fa-solid fa-arrow-right"></i></a>
                  <a href="tel:+918446915896" class="slick-btn"><i class="fa-solid fa-phone"></i> +91 84469 15896</a>
                </div>
              </div>
            </div>
          </div>
        @endforeach
      </div>
    </div>
  </section>
@endsection
