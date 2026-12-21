@extends('layouts.app')

@section('title', 'Projects — Ace Infra Private Limited')

@section('content')
  @include('partials.page-hero', [
    'pageKey' => 'projects',
    'defaultBreadcrumb' => 'Projects',
    'defaultTitle' => 'Sanctioned <span>Residential Layouts</span>',
    'defaultSubtitle' => 'Explore clear-title residential plotted layouts in Nagpur with ready paved roads, demarcated boundaries, and direct brochure & map access.',
  ])

  <section class="sec-pad">
    <div class="container">
      @if ($projects->count() > 1)
        <div class="filter-bar" id="projectFilters">
          <button type="button" class="filter-btn active" data-filter="all">All Layouts ({{ $projects->count() }})</button>
          <button type="button" class="filter-btn" data-filter="ready">Ready to Register</button>
          <button type="button" class="filter-btn" data-filter="ongoing">Ongoing</button>
          <button type="button" class="filter-btn" data-filter="upcoming">Upcoming</button>
        </div>
      @endif

      <div class="row gy-4 justify-content-center" id="projectsGrid">
        @foreach ($projects as $project)
          <div class="col-12 project-card-col" data-category="{{ $project->category }}">
            <div class="catalog-card catalog-card-horizontal">
              <div class="catalog-card-img">
                <img src="{{ asset(str_replace('.jpg', '.webp', $project->image)) }}" alt="{{ $project->name }}" width="854" height="480" loading="lazy" decoding="async" />
                <span class="catalog-status">{{ $project->status }}</span>
              </div>
              <div class="catalog-body">
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-2">
                  <div class="d-flex align-items-center gap-3">
                    @if ($project->slug === 'amrutsiddhi')
                      <img src="{{ asset('assets/img/amrutsiddhi-logo.webp') }}" alt="Amrutsiddhi Logo" width="68" height="40" style="object-fit: contain; border-radius: 8px; background: #fff; padding: 2px;" loading="lazy" decoding="async" />
                    @endif
                    <h2 class="mb-0 fs-3"><a href="{{ route('project.details', $project->slug) }}">{{ $project->name }}</a></h2>
                  </div>
                  <span class="badge bg-dark text-warning px-3 py-2">Zero Brokerage · Direct Sale</span>
                </div>

                <div class="catalog-loc mb-2"><i class="fa-solid fa-location-dot me-1 text-warning"></i> {{ $project->location }}</div>
                <p class="text-muted small mb-3">{{ \Illuminate\Support\Str::limit($project->overview, 165) }}</p>

                <div class="catalog-specs mb-4">
                  <div><span>Total Scale</span><strong>{{ $project->acres }}</strong></div>
                  <div><span>Plot Sizes</span><strong>{{ $project->sizes }}</strong></div>
                  <div><span>Sanction</span><strong>{{ $project->approval }}</strong></div>
                  <div><span>Kh. No. / Ref</span><strong>{{ $project->rera }}</strong></div>
                </div>

                <div class="d-flex flex-wrap gap-2 mt-auto">
                  <a href="{{ route('project.details', $project->slug) }}" class="slick-btn gold">
                    View Details &amp; Gallery <i class="fa-solid fa-arrow-right"></i>
                  </a>
                  <a href="{{ asset('assets/docs/amrutsiddhi-brochure.pdf') }}" download="Amrutsiddhi-Brochure.pdf" target="_blank" rel="noopener noreferrer" class="slick-btn">
                    <i class="fa-solid fa-download"></i> Brochure
                  </a>
                  <a href="{{ route('project.details', $project->slug) }}#project-location-map" class="slick-btn">
                    <i class="fa-solid fa-map-location-dot"></i> Location Map
                  </a>
                  <a href="tel:+918446915896" class="slick-btn">
                    <i class="fa-solid fa-phone"></i> Site Visit
                  </a>
                </div>
              </div>
            </div>
          </div>
        @endforeach
      </div>
    </div>
  </section>
@endsection
