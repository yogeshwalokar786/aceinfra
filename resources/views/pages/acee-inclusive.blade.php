@extends('layouts.app')

@section('title', 'ACEE Inclusive App — Plot to Home Ecosystem | Ace Infra Private Limited')
@section('meta_description', 'One app. One ACEE ID. Track documents, live construction status, and book ACEE-approved fencing, architecture, sanction, turnkey build, and maintenance partners.')

@section('content')
  @include('partials.page-hero', [
    'pageKey' => 'acee-inclusive',
    'defaultBreadcrumb' => 'ACEE Inclusive',
    'defaultTitle' => 'One app. <span>One ACEE ID.</span>',
    'defaultSubtitle' => 'Buying a plot from ACEE Infra is just the beginning. We stay with you until you are home — from registry and sanctions to turnkey construction and care.',
  ])

  <!-- 1. The Gap: 8 Calls vs One ACEE ID -->
  <section class="sec-pad" style="background: #faf7f0;">
    <div class="container">
      <div class="row gy-5 align-items-center">
        <div class="col-lg-5">
          <div class="eyebrow">The Gap</div>
          <h2 class="sec-title mb-3">After the plot, <span>who do you call?</span></h2>
          <p class="mb-4">Today a plot owner meets a new stranger at every stage and has to trust each one alone.</p>
          <div class="d-flex align-items-center gap-3 p-4 rounded-4 bg-white border" style="border-color: rgba(201,162,39,0.35) !important;">
            <span style="font-size: 52px; font-weight: 800; line-height: 1; color: #9a7412;">8</span>
            <div>
              <strong class="d-block text-dark">calls. Eight strangers.</strong>
              <span class="small text-muted">No single point of trust — until ACEE Inclusive.</span>
            </div>
          </div>
          <div class="d-flex flex-wrap gap-2 mt-4">
            <span class="badge rounded-pill px-3 py-2 bg-dark text-warning">Plot</span>
            <span class="badge rounded-pill px-3 py-2 bg-dark text-warning">Home</span>
            <span class="badge rounded-pill px-3 py-2 bg-dark text-warning">Care</span>
          </div>
        </div>

        <div class="col-lg-7">
          <div class="row g-2">
            @foreach ([
              ['01', 'Fencing'],
              ['02', 'Architecture'],
              ['03', 'Sanction liaison'],
              ['04', 'Contractor'],
              ['05', 'Plumber'],
              ['06', 'Waterproofing expert'],
              ['07', 'Painter'],
              ['08', 'Interior designer'],
            ] as $gap)
              <div class="col-sm-6">
                <div class="d-flex align-items-center gap-3 p-3 rounded-3 bg-white border" style="border-color: var(--c-border) !important;">
                  <span class="fw-bold small" style="color: #9a7412;">{{ $gap[0] }}</span>
                  <span class="fw-semibold text-dark">{{ $gap[1] }}</span>
                </div>
              </div>
            @endforeach
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- 2. The ACEE ID: Your Plot's Passport (Dark) -->
  <section class="sec-pad" style="background: #141518; color: #ffffff;">
    <div class="container">
      <div class="row gy-5 align-items-center">
        <div class="col-lg-5">
          <div class="p-4 p-md-5 rounded-4 shadow-lg position-relative overflow-hidden" style="background: linear-gradient(135deg, #f3c623 0%, #d4a115 100%); color: #111827;">
            <div class="d-flex align-items-center justify-content-between mb-4">
              <span class="fw-bold small" style="letter-spacing: 0.12em;">ACEE INCLUSIVE</span>
              <span class="fw-bold small" style="letter-spacing: 0.12em;">MEMBER</span>
            </div>
            <div class="rounded-2 mb-4" style="width: 48px; height: 34px; background: rgba(17,24,39,0.16); border: 1px solid rgba(17,24,39,0.28);"></div>
            <div class="h3 fw-bold mb-1" style="letter-spacing: 0.04em;">ACEE ID</div>
            <div class="small fw-semibold" style="opacity: 0.78; letter-spacing: 0.08em;">PLOT OWNER &middot; DIGITAL PASSPORT</div>
          </div>
          <div class="text-center mt-3">
            <span class="badge rounded-pill px-3 py-2" style="background: rgba(201,162,39,0.14); color: #e5c158; border: 1px solid rgba(201,162,39,0.35);">
              Exclusively for clients who bought a plot from ACEE
            </span>
          </div>
        </div>

        <div class="col-lg-6 offset-lg-1">
          <div class="eyebrow" style="color: #e5c158;">The ACEE ID</div>
          <h2 class="sec-title text-white mb-4">Your plot's <span>passport.</span></h2>
          <div class="d-grid gap-3">
            @foreach ([
              ['Documents', 'Every step of the paperwork, tracked.'],
              ['Construction', 'Live status, whenever you want to look.'],
              ['Services', 'Approved partners, booked in a few taps.'],
              ['Support', 'ACEE is one message away.'],
            ] as $pass)
              <div class="ps-3" style="border-left: 3px solid #e5c158;">
                <h3 class="h5 text-white fw-bold mb-1">{{ $pass[0] }}</h3>
                <p class="small mb-0" style="color: rgba(255,255,255,0.72);">{{ $pass[1] }}</p>
              </div>
            @endforeach
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- 3. From Plot to Home, in Five Stages -->
  <section class="sec-pad">
    <div class="container">
      <div class="row align-items-end mb-5 gy-3">
        <div class="col-lg-7">
          <div class="eyebrow">The Journey</div>
          <h2 class="sec-title mb-0">From plot to home, <span>in five stages.</span></h2>
        </div>
        <div class="col-lg-5">
          <p class="mb-0">Every stage from boundary fencing to interior finishing and long-term care — handled through one trusted ecosystem.</p>
        </div>
      </div>

      <div class="row g-3">
        @foreach ([
          ['01', 'Secure your land', 'Fencing and compound walls'],
          ['02', 'Design it. Sanction it.', 'Architecture, structure and approvals, with liaisoning done for you'],
          ['03', 'Build it, turnkey', 'One team, from plot to bungalow'],
          ['04', 'Style it', 'Modular kitchens, wardrobes, ceilings and finishing'],
          ['05', 'Keep it like new', 'Plumbing, paint and waterproofing, even if you built elsewhere'],
        ] as $st)
          <div class="col-lg col-md-4 col-sm-6">
            <div class="p-4 rounded-4 h-100 border" style="background: #141518; color: #fff; border-color: rgba(201,162,39,0.35) !important;">
              <div class="h3 fw-bold mb-3" style="color: #e5c158;">{{ $st[0] }}</div>
              <h3 class="h6 fw-bold text-white mb-2">{{ $st[1] }}</h3>
              <p class="small mb-0" style="color: rgba(255,255,255,0.72);">{{ $st[2] }}</p>
            </div>
          </div>
        @endforeach
      </div>
    </div>
  </section>

  <!-- 4. How It Works + Everything in Your Pocket -->
  <section class="sec-pad" style="background: #faf7f0; border-top: 1px solid var(--c-border); border-bottom: 1px solid var(--c-border);">
    <div class="container">
      <div class="mb-5">
        <div class="eyebrow">How It Works</div>
        <h2 class="sec-title mb-0">Four steps. <span>Zero chasing.</span></h2>
      </div>

      <div class="row g-4 mb-5">
        @foreach ([
          ['1', 'Buy from ACEE', 'Your plot is your entry ticket.'],
          ['2', 'Get your ACEE ID', 'We share your ID and password.'],
          ['3', 'Choose a service', 'Pick a stage or search.'],
          ['4', 'Get it done', 'An approved partner delivers. You track it.'],
        ] as $hw)
          <div class="col-lg-3 col-sm-6">
            <div class="p-4 rounded-4 bg-white h-100 border" style="border-color: var(--c-border) !important;">
              <span class="d-inline-flex align-items-center justify-content-center rounded-circle fw-bold mb-3" style="width: 34px; height: 34px; background: #e5c158; color: #111827;">{{ $hw[0] }}</span>
              <h3 class="h5 fw-bold mb-2">{{ $hw[1] }}</h3>
              <p class="small text-muted mb-0">{{ $hw[2] }}</p>
            </div>
          </div>
        @endforeach
      </div>

      <!-- Pocket App Live Status Preview -->
      <div class="row gy-5 align-items-center pt-3">
        <div class="col-lg-5">
          <div class="mx-auto p-4 rounded-4 shadow-lg" style="max-width: 340px; background: #141518; color: #fff; border: 6px solid #26272b;">
            <div class="small fw-bold mb-1" style="color: #e5c158; letter-spacing: 0.1em;">ACEE INCLUSIVE</div>
            <div class="h5 fw-bold text-white mb-4">Your build status</div>
            <div class="d-grid gap-2 mb-4">
              @foreach ([
                ['Documents verified', 'Done', '#e5c158'],
                ['Sanction approved', 'Done', '#e5c158'],
                ['Foundation', 'In progress', 'outline'],
                ['Plinth', 'Upcoming', 'muted'],
              ] as $row)
                <div class="d-flex align-items-center gap-3 p-3 rounded-3" style="background: rgba(255,255,255,0.05);">
                  @if ($row[2] === '#e5c158')
                    <span class="rounded-circle" style="width: 14px; height: 14px; background: #e5c158; flex-shrink: 0;"></span>
                  @elseif ($row[2] === 'outline')
                    <span class="rounded-circle" style="width: 14px; height: 14px; border: 2px solid #e5c158; flex-shrink: 0;"></span>
                  @else
                    <span class="rounded-circle" style="width: 14px; height: 14px; border: 2px solid #64748b; flex-shrink: 0;"></span>
                  @endif
                  <div>
                    <div class="small fw-bold text-white">{{ $row[0] }}</div>
                    <div style="font-size: 11px; color: #94a3b8;">{{ $row[1] }}</div>
                  </div>
                </div>
              @endforeach
            </div>
            <div class="text-center" style="font-size: 11px; color: #64748b;">Illustrative screen</div>
          </div>
        </div>

        <div class="col-lg-6 offset-lg-1">
          <div class="eyebrow">The App</div>
          <h2 class="sec-title mb-4">Everything in <span>your pocket.</span></h2>
          <ul class="list-unstyled d-grid gap-3 mb-4">
            @foreach ([
              'Track every document and approval',
              'See live construction status',
              'Book approved partners in a few taps',
              'Rate every job you receive',
              'Message ACEE support any time',
            ] as $feat)
              <li class="d-flex align-items-center gap-3 fw-semibold text-dark">
                <span class="rounded-circle" style="width: 10px; height: 10px; background: #e5c158; flex-shrink: 0;"></span>
                <span>{{ $feat }}</span>
              </li>
            @endforeach
          </ul>
          <a href="{{ route('contact') }}" class="slick-btn gold">Enquire About ACEE Inclusive <i class="fa-solid fa-arrow-right"></i></a>
        </div>
      </div>
    </div>
  </section>

  <!-- 5. The Trust Framework & Who It Serves (Dark) -->
  <section class="sec-pad" style="background: #141518; color: #ffffff;">
    <div class="container">
      <div class="mb-5">
        <div class="eyebrow" style="color: #e5c158;">The Trust Framework</div>
        <h2 class="sec-title text-white mb-0">Trust is built <span>into every job.</span></h2>
      </div>

      <div class="row g-4 mb-4">
        @foreach ([
          ['Registered', 'Every partner is registered with ACEE.'],
          ['Checked', 'Verified by ACEE before approval.'],
          ['Approved only', 'Only approved experts, only for ACEE families.'],
          ['Rated by you', 'Every job is tracked and rated.'],
        ] as $tr)
          <div class="col-md-6">
            <div class="p-4 rounded-4 h-100" style="background: rgba(255,255,255,0.03); border: 1px solid rgba(201,162,39,0.28);">
              <span class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3" style="width: 30px; height: 30px; background: #e5c158; color: #111827;"><i class="fa-solid fa-check"></i></span>
              <h3 class="h5 text-white fw-bold">{{ $tr[0] }}</h3>
              <p class="small mb-0" style="color: rgba(255,255,255,0.72);">{{ $tr[1] }}</p>
            </div>
          </div>
        @endforeach
      </div>
      <p class="small mb-5" style="color: rgba(255,255,255,0.55);">Services are provided by independent ACEE-approved partners. Final scope and price are agreed with the partner.</p>

      <div class="pt-4 border-top" style="border-color: rgba(255,255,255,0.1) !important;">
        <div class="eyebrow mb-2" style="color: #e5c158;">Who It Serves</div>
        <h2 class="sec-title text-white mb-4">Built for <span>everyone in the chain.</span></h2>
        <div class="row g-3 mb-4">
          @foreach ([
            ['01', 'Plot owner', 'End-to-end support after the purchase.'],
            ['02', 'Referrer', 'Tracks the live status of the plot they referred.'],
            ['03', 'Approved partner', 'Steady, verified work from ACEE families.'],
            ['04', 'ACEE team', 'Business handled without hassle, from papers to service.'],
          ] as $wh)
            <div class="col-lg-3 col-sm-6">
              <div class="p-4 rounded-4 h-100" style="background: rgba(255,255,255,0.02); border: 1px solid rgba(201,162,39,0.25);">
                <div class="small fw-bold mb-2" style="color: #e5c158;">{{ $wh[0] }}</div>
                <h3 class="h5 text-white fw-bold">{{ $wh[1] }}</h3>
                <p class="small mb-0" style="color: rgba(255,255,255,0.7);">{{ $wh[2] }}</p>
              </div>
            </div>
          @endforeach
        </div>
        <p class="h5 fw-bold mb-0" style="color: #e5c158; font-style: italic;">When everyone is included, everyone wins.</p>
      </div>
    </div>
  </section>
@endsection
