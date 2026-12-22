@extends('layouts.app')

@section('title', $policy->title . ' — Ace Infra Private Limited')
@if (!empty($policy->subtitle))
  @section('meta_description', $policy->subtitle)
@endif

@section('content')
  <section class="page-hero">
    <div class="container">
      <div class="page-breadcrumb">
        <a href="{{ route('home') }}">Home</a> <span>/</span> <span class="current">{{ $policy->title }}</span>
      </div>
      <h1 class="page-hero-title mb-2">{{ $policy->title }}</h1>
      @if (!empty($policy->subtitle))
        <p class="page-hero-sub">{{ $policy->subtitle }}</p>
      @endif
    </div>
  </section>

  <section class="sec-pad">
    <div class="container">
      <div class="row gy-5">
        <div class="col-lg-8">
          <div class="p-4 p-lg-5 rounded-4 bg-white border" style="border-color: var(--c-border) !important;">
            @if (!empty($policy->effective_date))
              <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill mb-4 small fw-semibold" style="background: rgba(201,162,39,0.12); color: #9a7412;">
                <i class="fa-regular fa-calendar"></i> {{ $policy->effective_date }}
              </div>
            @endif

            <div class="policy-prose" style="line-height: 1.8; color: #334155;">
              {!! $policy->content !!}
            </div>
          </div>
        </div>

        <div class="col-lg-4">
          <div class="info-panel pd-sticky-card">
            <div class="eyebrow">Legal &amp; Compliance</div>
            <h3>Policy Documents</h3>
            <p class="mb-3">Review our statutory disclosures, data privacy practices, and website terms.</p>

            @if ($allPolicies->count())
              <div class="d-grid gap-2 mb-4">
                @foreach ($allPolicies as $item)
                  <a href="{{ route('policy.show', $item->slug) }}" class="btn btn-sm text-start d-flex align-items-center justify-content-between {{ $item->slug === $policy->slug ? 'btn-dark' : 'btn-outline-secondary' }}">
                    <span>{{ $item->title }}</span>
                    <i class="fa-solid fa-arrow-right small"></i>
                  </a>
                @endforeach
              </div>
            @endif

            <a href="{{ route('contact') }}" class="slick-btn gold w-100 justify-content-between">
              Contact Legal Desk <i class="fa-solid fa-arrow-right"></i>
            </a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <style>
    .policy-prose h2, .policy-prose h3, .policy-prose h4 {
      color: #0f172a;
      font-weight: 700;
      margin-top: 1.6rem;
      margin-bottom: 0.7rem;
    }
    .policy-prose h2:first-child, .policy-prose h3:first-child { margin-top: 0; }
    .policy-prose p { margin-bottom: 1rem; }
    .policy-prose ul, .policy-prose ol { padding-left: 1.25rem; margin-bottom: 1rem; }
    .policy-prose li { margin-bottom: 0.4rem; }
  </style>
@endsection
