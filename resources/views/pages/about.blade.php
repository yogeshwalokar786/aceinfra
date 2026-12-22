@extends('layouts.app')

@section('title', 'About Us — Ace Infra Private Limited')

@section('content')
  @php
    $ab = $about ?? null;
    $storyEyebrow = $ab->story_eyebrow ?? 'Our Heritage';
    $storyTitle = $ab->story_title ?? 'Driven by <span>engineering rigor</span> &amp; legal clarity';
    $storyP1 = $ab->story_p1 ?? 'Founded in 2008, Ace Infra Private Limited has transformed over 650 acres across high-growth corridors into 24+ thriving, MahaRERA-approved residential and commercial layouts.';
    $storyP2 = $ab->story_p2 ?? 'Every parcel undergoes a rigorous 30-year parent-deed verification, statutory NMRDA/RERA sanctioning, and complete civil execution — 40ft & 60ft concrete roads, underground power, water lines, and parks — before handover.';
    $storyImg = $ab->story_image ?? 'assets/img/hero-layout-1.webp';
    $storyBtn1Text = $ab->story_btn1_text ?? 'Explore Our Layouts';
    $storyBtn1Url = $ab->story_btn1_url ?? '/projects';
    $storyBtn2Text = $ab->story_btn2_text ?? 'Contact Advisory Desk';
    $storyBtn2Url = $ab->story_btn2_url ?? '/contact';

    $vmEyebrow = $ab->vm_eyebrow ?? 'Purpose & Direction';
    $vmTitle = $ab->vm_title ?? 'Our <span>Vision &amp; Mission</span>';
    $vmSub = $ab->vm_subtitle ?? 'Guided by long-term urban foresight and uncompromising legal and civil engineering standards.';
    $visionTitle = $ab->vision_title ?? 'Our Vision';
    $visionText = $ab->vision_text ?? 'To be the most trusted benchmark in plotted land development — creating self-sustaining, RERA-compliant townships where families build generational homes and investors achieve enduring appreciation.';
    $visionPts = is_array($ab?->vision_points) ? $ab->vision_points : ['Future-ready urban growth corridors', 'Sustainable green & water-positive layouts'];
    $missionTitle = $ab->mission_title ?? 'Our Mission';
    $missionText = $ab->mission_text ?? 'To deliver 100% clear-title residential and commercial layouts backed by 30-year legal due diligence, completed civil infrastructure before handover, and transparent advisory.';
    $missionPts = is_array($ab?->mission_points) ? $ab->mission_points : ['30-year parent-deed & RERA transparency', 'Complete roads & utilities prior to registration'];

    $pillarsEyebrow = $ab->pillars_eyebrow ?? 'Why Choose Ace Infra';
    $pillarsTitle = $ab->pillars_title ?? 'Our <span>four pillars</span> of trust';
    $pillarsList = is_array($ab?->pillars) ? $ab->pillars : [
      ['icon' => 'fa-scale-balanced', 'title' => '100% Legal Clarity', 'desc' => 'Complete 30-year EC, mother deeds, conversion orders, and RERA documentation provided upfront.'],
      ['icon' => 'fa-road', 'title' => 'Ready Civil Infra', 'desc' => 'Concrete roads, stormwater drainage, concealed power cables, and metered water ready at launch.'],
      ['icon' => 'fa-landmark', 'title' => 'Bank Pre-Approved', 'desc' => 'Pre-sanctioned plot & construction loans with SBI, HDFC, ICICI, and Axis Bank.'],
      ['icon' => 'fa-chart-line', 'title' => 'High-Growth Corridors', 'desc' => 'Strategic land selection near expressways, tech hubs, and upcoming transit rings.'],
    ];

    $faqEyebrow = $ab->faq_eyebrow ?? 'Buyer Clarity';
    $faqTitle = $ab->faq_title ?? 'Frequently asked <span>questions</span>';
    $faqSub = $ab->faq_subtitle ?? 'Everything you need to know about our legal approvals, bank loans, and plot registration process.';
    $faqBtnText = $ab->faq_btn_text ?? 'Ask Our Legal Desk';
    $faqBtnUrl = $ab->faq_btn_url ?? '/contact';
  @endphp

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
          @if (!empty($storyEyebrow))<div class="eyebrow">{{ $storyEyebrow }}</div>@endif
          @if (!empty($storyTitle))<h2 class="sec-title">{!! $storyTitle !!}</h2>@endif
          @if (!empty($storyP1))<p>{{ $storyP1 }}</p>@endif
          @if (!empty($storyP2))<p class="mb-4">{{ $storyP2 }}</p>@endif
          <div class="d-flex flex-wrap gap-3">
            @if (!empty($storyBtn1Text) && !empty($storyBtn1Url))
              <a href="{{ url($storyBtn1Url) }}" class="slick-btn gold">{{ $storyBtn1Text }} <i class="fa-solid fa-arrow-right"></i></a>
            @endif
            @if (!empty($storyBtn2Text) && !empty($storyBtn2Url))
              <a href="{{ url($storyBtn2Url) }}" class="slick-btn">{{ $storyBtn2Text }}</a>
            @endif
          </div>
        </div>
        @if (!empty($storyImg))
          <div class="col-lg-6">
            <div class="about-img-clean"><img src="{{ asset($storyImg) }}" alt="Ace Infra plotted layout" width="854" height="480" fetchpriority="high" decoding="async" /></div>
          </div>
        @endif
      </div>
    </div>
  </section>

  <!-- Vision & Mission -->
  <section class="sec-pad vm-section">
    <div class="container">
      <div class="row align-items-end mb-4">
        <div class="col-lg-6">
          @if (!empty($vmEyebrow))<div class="eyebrow">{{ $vmEyebrow }}</div>@endif
          @if (!empty($vmTitle))<h2 class="sec-title mb-0">{!! $vmTitle !!}</h2>@endif
        </div>
        <div class="col-lg-5 offset-lg-1">
          @if (!empty($vmSub))<p class="mb-0">{{ $vmSub }}</p>@endif
        </div>
      </div>

      <div class="row gy-4">
        <div class="col-lg-6">
          <div class="vm-card vm-card-dark">
            <div class="vm-head"><span class="vm-icon"><i class="fa-solid fa-eye"></i></span><span class="vm-idx">01 / VISION</span></div>
            <h3>{{ $visionTitle }}</h3>
            <p>{{ $visionText }}</p>
            @if (count($visionPts))
              <ul class="vm-points">
                @foreach ($visionPts as $pt)
                  <li><i class="fa-solid fa-check"></i> {{ $pt }}</li>
                @endforeach
              </ul>
            @endif
          </div>
        </div>
        <div class="col-lg-6">
          <div class="vm-card vm-card-light">
            <div class="vm-head"><span class="vm-icon"><i class="fa-solid fa-bullseye"></i></span><span class="vm-idx">02 / MISSION</span></div>
            <h3>{{ $missionTitle }}</h3>
            <p>{{ $missionText }}</p>
            @if (count($missionPts))
              <ul class="vm-points">
                @foreach ($missionPts as $pt)
                  <li><i class="fa-solid fa-check"></i> {{ $pt }}</li>
                @endforeach
              </ul>
            @endif
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Director's Desk -->
  @include('partials.director-section')

  @if (count($pillarsList))
    <!-- Core Pillars -->
    <section class="sec-pad cap-section">
      <div class="container">
        <div class="mb-5">
          @if (!empty($pillarsEyebrow))<div class="eyebrow">{{ $pillarsEyebrow }}</div>@endif
          @if (!empty($pillarsTitle))<h2 class="sec-title mb-0">{!! $pillarsTitle !!}</h2>@endif
        </div>
        <div class="cap-grid">
          @foreach ($pillarsList as $idx => $pil)
            <div class="cap-item">
              <div class="cap-icon-row">
                <span class="cap-icon"><i class="fa-solid {{ $pil['icon'] ?? 'fa-scale-balanced' }}"></i></span>
                <span class="cap-num">{{ str_pad((string)($idx + 1), 2, '0', STR_PAD_LEFT) }}</span>
              </div>
              <h3>{{ $pil['title'] ?? '' }}</h3>
              <p>{{ $pil['desc'] ?? '' }}</p>
            </div>
          @endforeach
        </div>
      </div>
    </section>
  @endif

  @if ($teamMembers->count())
    @php $useTeamScroll = $teamMembers->count() > 4; @endphp
    <!-- Leadership & Core Team -->
    <section class="sec-pad team-section-clean" id="team">
      <div class="container">
        <div class="row align-items-end mb-5 gy-3">
          <div class="col-lg-6">
            <div class="eyebrow">Leadership &amp; Experts</div>
            <h2 class="sec-title mb-0">Meet our <span>core team</span></h2>
          </div>
          <div class="col-lg-5 offset-lg-1 d-flex align-items-end justify-content-between gap-3 flex-wrap">
            <p class="mb-0" style="flex:1;min-width:220px;">Civil engineers, legal specialists, and land advisors dedicated to delivering zero-dispute plotted developments.</p>
            @if ($useTeamScroll)
              <div class="d-flex align-items-center gap-2">
                <button type="button" class="btn btn-outline-dark rounded-circle d-inline-flex align-items-center justify-content-center" id="teamScrollPrev" aria-label="Previous team members" style="width:42px;height:42px;">
                  <i class="fa-solid fa-arrow-left"></i>
                </button>
                <button type="button" class="btn btn-dark rounded-circle d-inline-flex align-items-center justify-content-center" id="teamScrollNext" aria-label="Next team members" style="width:42px;height:42px;">
                  <i class="fa-solid fa-arrow-right"></i>
                </button>
              </div>
            @endif
          </div>
        </div>

        @if ($useTeamScroll)
          <div class="team-scroll-track" id="teamScrollTrack">
            @foreach ($teamMembers as $member)
              <div class="team-scroll-slide">
                <div class="team-card h-100">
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

          <style>
            .team-scroll-track {
              display: grid;
              grid-auto-flow: column;
              grid-auto-columns: calc(25% - 18px);
              gap: 24px;
              overflow-x: auto;
              scroll-behavior: smooth;
              scroll-snap-type: x mandatory;
              scrollbar-width: none;
              -ms-overflow-style: none;
              padding-bottom: 6px;
            }
            .team-scroll-track::-webkit-scrollbar { display: none; }
            .team-scroll-slide { scroll-snap-align: start; }
            @media (max-width: 991px) {
              .team-scroll-track { grid-auto-columns: calc(50% - 12px); }
            }
            @media (max-width: 575px) {
              .team-scroll-track { grid-auto-columns: 84%; gap: 16px; }
            }
          </style>
          <script>
            (function () {
              var track = document.getElementById('teamScrollTrack');
              var prev = document.getElementById('teamScrollPrev');
              var next = document.getElementById('teamScrollNext');
              if (!track || !prev || !next) return;
              var step = function () {
                var card = track.querySelector('.team-scroll-slide');
                return card ? (card.getBoundingClientRect().width + 24) * 2 : 600;
              };
              prev.addEventListener('click', function () { track.scrollBy({ left: -step(), behavior: 'smooth' }); });
              next.addEventListener('click', function () { track.scrollBy({ left: step(), behavior: 'smooth' }); });
            })();
          </script>
        @else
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
        @endif
      </div>
    </section>
  @endif

  @if ($faqs->count())
    <!-- FAQ -->
    <section class="sec-pad faq-section" id="faq">
      <div class="container">
        <div class="row gy-5">
          <div class="col-lg-4">
            @if (!empty($faqEyebrow))<div class="eyebrow">{{ $faqEyebrow }}</div>@endif
            @if (!empty($faqTitle))<h2 class="sec-title">{!! $faqTitle !!}</h2>@endif
            @if (!empty($faqSub))<p class="mb-4">{{ $faqSub }}</p>@endif
            @if (!empty($faqBtnText) && !empty($faqBtnUrl))
              <a href="{{ url($faqBtnUrl) }}" class="slick-btn gold">{{ $faqBtnText }} <i class="fa-solid fa-arrow-right"></i></a>
            @endif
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
  @endif
@endsection
