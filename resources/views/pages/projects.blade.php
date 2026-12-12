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
      <div class="filter-bar" id="projectFilters">
        <button type="button" class="filter-btn active" data-filter="all">All Layouts ({{ $projects->count() }})</button>
        <button type="button" class="filter-btn" data-filter="ready">Ready to Register</button>
        <button type="button" class="filter-btn" data-filter="ongoing">Ongoing Phase II</button>
        <button type="button" class="filter-btn" data-filter="upcoming">New Launches</button>
      </div>

      <div class="row gy-4" id="projectsGrid">
        @foreach ($projects as $project)
          <div class="col-lg-6 project-card-col" data-category="{{ $project->category }}">
            <div class="catalog-card">
              <div class="catalog-card-img">
                <img src="{{ asset($project->image) }}" alt="{{ $project->name }}" />
                <span class="catalog-status">{{ $project->status }}</span>
              </div>
              <div class="catalog-body">
                <h3><a href="{{ route('project.details', $project->slug) }}">{{ $project->name }}</a></h3>
                <div class="catalog-loc"><i class="fa-solid fa-location-dot me-1 text-warning"></i> {{ $project->location }} &middot; {{ $project->acres }}</div>
                <div class="catalog-specs">
                  <div><span>Plot Dimensions</span><strong>{{ $project->sizes }}</strong></div>
                  <div><span>Starting Price</span><strong>{{ $project->price }}</strong></div>
                  <div><span>Approval</span><strong>{{ $project->approval }}</strong></div>
                  <div><span>RERA ID</span><strong>{{ $project->rera }}</strong></div>
                </div>
                <div class="d-flex justify-content-between align-items-center mt-auto">
                  <a href="{{ route('contact') }}" class="slick-btn gold">Book Site Visit <i class="fa-solid fa-arrow-right"></i></a>
                  <a href="{{ route('project.details', $project->slug) }}" class="slick-btn">View Details</a>
                </div>
              </div>
            </div>
          </div>
        @endforeach
      </div>
    </div>
  </section>
@endsection
