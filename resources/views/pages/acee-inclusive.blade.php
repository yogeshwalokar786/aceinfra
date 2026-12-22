@extends('layouts.app')

@section('title', 'ACEE Inclusive App — Plot to Home Ecosystem | Ace Infra Private Limited')
@section('meta_description', 'One app. One ACEE ID. Track documents, live construction status, and book ACEE-approved fencing, architecture, sanction, turnkey build, and maintenance partners.')

@push('styles')
  <style>
    .ai-cream {
      position: relative;
      background-color: #faf7f0;
      background-image:
        linear-gradient(rgba(154, 116, 18, 0.055) 1px, transparent 1px),
        linear-gradient(90deg, rgba(154, 116, 18, 0.055) 1px, transparent 1px),
        linear-gradient(rgba(154, 116, 18, 0.09) 1px, transparent 1px),
        linear-gradient(90deg, rgba(154, 116, 18, 0.09) 1px, transparent 1px);
      background-size: 28px 28px, 28px 28px, 112px 112px, 112px 112px;
    }
    .ai-dark {
      position: relative;
      overflow: hidden;
      background-color: #121316;
      background-image:
        radial-gradient(circle at 82% 22%, rgba(201, 162, 39, 0.14), transparent 46%),
        linear-gradient(rgba(201, 162, 39, 0.05) 1px, transparent 1px),
        linear-gradient(90deg, rgba(201, 162, 39, 0.05) 1px, transparent 1px);
      background-size: 100% 100%, 40px 40px, 40px 40px;
      color: #ffffff;
    }
    .ai-wf-radar {
      position: relative;
    }
    .ai-wf-radar::before {
      content: "";
      position: absolute;
      left: 50%; top: 50%;
      width: 440px; height: 440px;
      transform: translate(-50%, -50%);
      border-radius: 50%;
      background:
        radial-gradient(circle, transparent 28%, rgba(201,162,39,0.16) 28.5%, transparent 29%),
        radial-gradient(circle, transparent 46%, rgba(201,162,39,0.12) 46.5%, transparent 47%),
        radial-gradient(circle, transparent 64%, rgba(201,162,39,0.08) 64.5%, transparent 65%);
      pointer-events: none;
      z-index: 0;
    }
    .ai-wf-radar > * { position: relative; z-index: 1; }
    .ai-wf-card {
      position: relative;
      background-image:
        linear-gradient(135deg, rgba(201, 162, 39, 0.04) 25%, transparent 25%),
        linear-gradient(225deg, rgba(201, 162, 39, 0.04) 25%, transparent 25%);
      background-size: 24px 24px;
    }
    .ai-wf-card::before, .ai-wf-card::after {
      content: "+";
      position: absolute;
      font-family: ui-monospace, monospace;
      font-size: 13px;
      color: rgba(201, 162, 39, 0.45);
      line-height: 1;
      pointer-events: none;
    }
    .ai-wf-card::before { top: 10px; right: 12px; }
    .ai-wf-card::after { bottom: 10px; left: 12px; }
    .ai-big-eight {
      font-size: clamp(64px, 8vw, 92px);
      font-weight: 800;
      line-height: 0.9;
      background: linear-gradient(135deg, #d4af37, #8a640b);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }
    .ai-gap-pill {
      display: flex; align-items: center; gap: 14px;
      padding: 14px 18px; border-radius: 14px;
      background: #ffffff; border: 1px solid rgba(15, 23, 42, 0.08);
      box-shadow: 0 4px 14px rgba(15, 23, 42, 0.03);
      transition: transform 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
    }
    .ai-gap-pill:hover {
      transform: translateX(4px);
      border-color: rgba(201, 162, 39, 0.55);
      box-shadow: 0 10px 24px rgba(15, 23, 42, 0.06);
    }
    .ai-gap-num {
      width: 30px; height: 30px; border-radius: 8px;
      background: rgba(201, 162, 39, 0.14); color: #9a7412;
      font-size: 12px; font-weight: 800;
      display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0;
    }
    .ai-orbit-chip {
      display: inline-flex; align-items: center; gap: 8px;
      padding: 8px 18px; border-radius: 999px;
      border: 1px solid #c9a227; color: #9a7412; background: rgba(201, 162, 39, 0.08);
      font-size: 13px; font-weight: 700;
    }
    .ai-passport-card {
      position: relative;
      border-radius: 22px;
      padding: 32px;
      background: linear-gradient(135deg, #f6cf3b 0%, #d4a115 58%, #b98709 100%);
      color: #111827;
      box-shadow: 0 28px 60px rgba(0, 0, 0, 0.55), inset 0 1px 0 rgba(255, 255, 255, 0.5);
      overflow: hidden;
      transition: transform 0.35s ease;
    }
    .ai-passport-card::after {
      content: "";
      position: absolute;
      inset: -40% -20% auto auto;
      width: 240px; height: 240px;
      border-radius: 50%;
      background: radial-gradient(circle, rgba(255,255,255,0.38), transparent 68%);
      pointer-events: none;
    }
    .ai-passport-card:hover { transform: translateY(-4px) rotate(-0.6deg); }
    .ai-chip-sim {
      width: 52px; height: 36px; border-radius: 8px;
      background: linear-gradient(135deg, rgba(17,24,39,0.2), rgba(17,24,39,0.06));
      border: 1px solid rgba(17, 24, 39, 0.28);
    }
    .ai-pass-row {
      padding: 14px 18px; border-radius: 14px;
      border-left: 3px solid #e5c158;
      background: rgba(255, 255, 255, 0.03);
      transition: background 0.2s ease, transform 0.2s ease;
    }
    .ai-pass-row:hover { background: rgba(201, 162, 39, 0.1); transform: translateX(4px); }

    /* Ascending 5-Stage Staircase */
    .ai-stairs {
      display: grid;
      grid-template-columns: repeat(5, 1fr);
      gap: 16px;
      align-items: end;
    }
    .ai-stair-card {
      background: #141518;
      color: #ffffff;
      border: 1px solid rgba(201, 162, 39, 0.35);
      border-radius: 16px;
      padding: 24px 20px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      transition: transform 0.25s ease, border-color 0.25s ease, box-shadow 0.25s ease;
    }
    .ai-stair-card:hover {
      transform: translateY(-6px);
      border-color: #e5c158;
      box-shadow: 0 18px 36px rgba(15, 23, 42, 0.18);
    }
    .ai-stair-1 { min-height: 210px; }
    .ai-stair-2 { min-height: 245px; }
    .ai-stair-3 { min-height: 280px; }
    .ai-stair-4 { min-height: 315px; }
    .ai-stair-5 { min-height: 350px; }
    @media (max-width: 991px) {
      .ai-stairs { grid-template-columns: repeat(2, 1fr); align-items: stretch; }
      .ai-stair-card { min-height: auto !important; }
    }
    @media (max-width: 575px) { .ai-stairs { grid-template-columns: 1fr; } }

    /* Step Connector */
    .ai-step-box {
      position: relative;
      background: #ffffff;
      border: 1px solid rgba(15, 23, 42, 0.08);
      border-radius: 16px;
      padding: 26px 22px;
      height: 100%;
      box-shadow: 0 6px 20px rgba(15, 23, 42, 0.04);
    }
    .ai-step-dot {
      width: 38px; height: 38px; border-radius: 50%;
      background: linear-gradient(135deg, #f3c623, #c99712);
      color: #111827; font-weight: 800; font-size: 15px;
      display: inline-flex; align-items: center; justify-content: center;
      margin-bottom: 16px;
    }

    /* Interactive Phone Mockup */
    .ai-phone {
      max-width: 340px;
      margin: 0 auto;
      background: #121316;
      border-radius: 36px;
      padding: 24px 20px;
      border: 6px solid #27292e;
      box-shadow: 0 30px 64px rgba(15, 23, 42, 0.25);
      color: #ffffff;
    }
    .ai-phone-notch {
      width: 88px; height: 6px; border-radius: 999px;
      background: rgba(255, 255, 255, 0.14);
      margin: 0 auto 18px;
    }
    .ai-phone-row {
      width: 100%; text-align: left;
      display: flex; align-items: center; gap: 12px;
      padding: 12px 14px; border-radius: 12px;
      background: rgba(255, 255, 255, 0.04);
      border: 1px solid rgba(255, 255, 255, 0.06);
      color: #fff; cursor: pointer;
      transition: all 0.2s ease;
    }
    .ai-phone-row:hover, .ai-phone-row.is-active {
      background: rgba(201, 162, 39, 0.14);
      border-color: rgba(201, 162, 39, 0.5);
    }
  </style>
@endpush

@section('content')
  @include('partials.page-hero', [
    'pageKey' => 'acee-inclusive',
    'defaultBreadcrumb' => 'ACEE Inclusive',
    'defaultTitle' => 'One app. <span>One ACEE ID.</span>',
    'defaultSubtitle' => 'Buying a plot from ACEE Infra is just the beginning. We stay with you until you are home — from registry and sanctions to turnkey construction and care.',
  ])

  <!-- 1. The Gap: 8 Strangers vs Plot · Home · Care -->
  <section class="sec-pad ai-cream">
    <div class="container">
      <div class="row gy-5 align-items-center">
        <div class="col-lg-5">
          <div class="eyebrow">The Gap</div>
          <h2 class="sec-title mb-3">After the plot, <span>who do you call?</span></h2>
          <p class="mb-4">Today a plot owner meets a new stranger at every stage and has to trust each one alone.</p>

          <div class="p-4 rounded-4 bg-white border mb-4" style="border-color: rgba(201,162,39,0.4) !important; box-shadow: 0 10px 28px rgba(15,23,42,0.04);">
            <div class="d-flex align-items-center gap-3">
              <span class="ai-big-eight">8</span>
              <div>
                <strong class="d-block fs-5 text-dark">calls. Eight strangers.</strong>
                <span class="small text-muted">No single point of trust — until ACEE Inclusive unites Plot, Home &amp; Care.</span>
              </div>
            </div>
          </div>

          <div class="d-flex flex-wrap gap-2">
            <span class="ai-orbit-chip"><i class="fa-solid fa-map-pin"></i> Plot</span>
            <span class="ai-orbit-chip"><i class="fa-solid fa-house-chimney"></i> Home</span>
            <span class="ai-orbit-chip"><i class="fa-solid fa-screwdriver-wrench"></i> Care</span>
          </div>
        </div>

        <div class="col-lg-7">
          <div class="row g-3">
            @foreach ([
              ['01', 'Fencing', 'fa-border-all'],
              ['02', 'Architecture', 'fa-compass-drafting'],
              ['03', 'Sanction liaison', 'fa-file-signature'],
              ['04', 'Contractor', 'fa-helmet-safety'],
              ['05', 'Plumber', 'fa-faucet-drip'],
              ['06', 'Waterproofing expert', 'fa-droplet'],
              ['07', 'Painter', 'fa-paint-roller'],
              ['08', 'Interior designer', 'fa-couch'],
            ] as $gap)
              <div class="col-sm-6">
                <div class="ai-gap-pill">
                  <span class="ai-gap-num">{{ $gap[0] }}</span>
                  <span class="fw-semibold text-dark flex-fill">{{ $gap[1] }}</span>
                  <i class="fa-solid {{ $gap[2] }} text-muted small"></i>
                </div>
              </div>
            @endforeach
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- 2. The ACEE ID: Your Plot's Digital Passport -->
  <section class="sec-pad ai-dark">
    <div class="container">
      <div class="row gy-5 align-items-center">
        <div class="col-lg-5 ai-wf-radar">
          <div class="ai-passport-card">
            <div class="d-flex align-items-center justify-content-between mb-4">
              <span class="fw-bold small" style="letter-spacing: 0.14em;">ACEE INCLUSIVE</span>
              <span class="badge bg-dark text-warning rounded-pill px-3 py-1" style="letter-spacing: 0.08em;">MEMBER</span>
            </div>
            <div class="ai-chip-sim mb-4"></div>
            <div class="d-flex align-items-end justify-content-between">
              <div>
                <div class="h2 fw-bold mb-1" style="letter-spacing: 0.04em;">ACEE ID</div>
                <div class="small fw-semibold" style="opacity: 0.78; letter-spacing: 0.08em;">PLOT OWNER &middot; DIGITAL PASSPORT</div>
              </div>
              <i class="fa-solid fa-shield-halved fs-3" style="opacity: 0.55;"></i>
            </div>
          </div>
          <div class="text-center mt-3">
            <span class="badge rounded-pill px-3 py-2" style="background: rgba(201,162,39,0.12); color: #e5c158; border: 1px solid rgba(201,162,39,0.35);">
              Exclusively for clients who bought a plot from ACEE
            </span>
          </div>
        </div>

        <div class="col-lg-6 offset-lg-1">
          <div class="eyebrow" style="color: #e5c158;">The ACEE ID</div>
          <h2 class="sec-title text-white mb-4">Your plot's <span>passport.</span></h2>
          <div class="d-grid gap-3">
            @foreach ([
              ['Documents', 'Every step of the paperwork, tracked.', 'fa-folder-open'],
              ['Construction', 'Live status, whenever you want to look.', 'fa-chart-line'],
              ['Services', 'Approved partners, booked in a few taps.', 'fa-handshake'],
              ['Support', 'ACEE is one message away.', 'fa-headset'],
            ] as $pass)
              <div class="ai-pass-row d-flex align-items-center justify-content-between gap-3">
                <div>
                  <h3 class="h5 text-white fw-bold mb-1">{{ $pass[0] }}</h3>
                  <p class="small mb-0" style="color: rgba(255,255,255,0.72);">{{ $pass[1] }}</p>
                </div>
                <i class="fa-solid {{ $pass[2] }} fs-5" style="color: #e5c158;"></i>
              </div>
            @endforeach
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- 3. Ascending 5-Stage Journey -->
  <section class="sec-pad">
    <div class="container">
      <div class="row align-items-end mb-5 gy-3">
        <div class="col-lg-7">
          <div class="eyebrow">The Journey</div>
          <h2 class="sec-title mb-0">From plot to home, <span>in five stages.</span></h2>
        </div>
        <div class="col-lg-5">
          <p class="mb-0">Step-by-step execution from boundary fencing to interior styling and lifelong home maintenance.</p>
        </div>
      </div>

      <div class="ai-stairs">
        @foreach ([
          ['1', 'Secure your land', 'Fencing and compound walls', 'ai-stair-1'],
          ['2', 'Design it. Sanction it.', 'Architecture, structure and approvals, with liaisoning done for you', 'ai-stair-2'],
          ['3', 'Build it, turnkey', 'One team, from plot to bungalow', 'ai-stair-3'],
          ['4', 'Style it', 'Modular kitchens, wardrobes, ceilings and finishing', 'ai-stair-4'],
          ['5', 'Keep it like new', 'Plumbing, paint and waterproofing, even if you built elsewhere', 'ai-stair-5'],
        ] as $st)
          <div class="ai-stair-card ai-wf-card {{ $st[3] }}">
            <div class="h2 fw-bold mb-4" style="color: #e5c158;">{{ $st[0] }}</div>
            <div>
              <h3 class="h6 fw-bold text-white mb-2">{{ $st[1] }}</h3>
              <p class="small mb-0" style="color: rgba(255,255,255,0.72); line-height: 1.55;">{{ $st[2] }}</p>
            </div>
          </div>
        @endforeach
      </div>
    </div>
  </section>

  <!-- 4. Four Steps + Interactive Pocket App Simulator -->
  <section class="sec-pad ai-cream" style="border-top: 1px solid var(--c-border); border-bottom: 1px solid var(--c-border);">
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
            <div class="ai-step-box ai-wf-card">
              <span class="ai-step-dot">{{ $hw[0] }}</span>
              <h3 class="h5 fw-bold mb-2">{{ $hw[1] }}</h3>
              <p class="small text-muted mb-0">{{ $hw[2] }}</p>
            </div>
          </div>
        @endforeach
      </div>

      <div class="row gy-5 align-items-center pt-4">
        <div class="col-lg-5 ai-wf-radar">
          <div class="ai-phone">
            <div class="ai-phone-notch"></div>
            <div class="d-flex align-items-center justify-content-between mb-1">
              <span class="small fw-bold" style="color: #e5c158; letter-spacing: 0.1em;">ACEE INCLUSIVE</span>
              <span class="badge rounded-pill" style="background: rgba(34,197,94,0.16); color: #4ade80; font-size: 10px;">LIVE SYNC</span>
            </div>
            <div class="h5 fw-bold text-white mb-2">Your build status</div>
            <div class="progress mb-3" style="height: 6px; background: rgba(255,255,255,0.08);">
              <div class="progress-bar" id="aiPhoneProg" style="width: 65%; background: #e5c158; transition: width 0.3s ease;"></div>
            </div>
            <div class="d-grid gap-2 mb-3">
              @foreach ([
                ['Documents verified', 'Done', '100', 'All 7/12 & title papers verified and archived in your ACEE ID.'],
                ['Sanction approved', 'Done', '100', 'Building plan & Town Planning sanction approved.'],
                ['Foundation', 'In progress', '65', 'PCC & footing reinforcement inspected on site today.'],
                ['Plinth', 'Upcoming', '20', 'Scheduled next with approved civil contractor team.'],
              ] as $idx => $row)
                <button type="button" class="ai-phone-row {{ $idx === 2 ? 'is-active' : '' }}" onclick="selectPhoneStep(this, '{{ $row[2] }}', '{{ $row[3] }}')">
                  <span class="rounded-circle" style="width:12px;height:12px;flex-shrink:0;background:{{ $row[1] === 'Done' ? '#e5c158' : ($row[1] === 'In progress' ? 'transparent' : 'transparent') }};border:2px solid {{ $row[1] === 'Upcoming' ? '#64748b' : '#e5c158' }};"></span>
                  <div class="flex-fill">
                    <div class="small fw-bold text-white">{{ $row[0] }}</div>
                    <div style="font-size: 11px; color: #94a3b8;">{{ $row[1] }}</div>
                  </div>
                  <i class="fa-solid fa-chevron-right small text-secondary"></i>
                </button>
              @endforeach
            </div>
            <div class="p-2 px-3 rounded-3 small mb-2" id="aiPhoneNote" style="background: rgba(201,162,39,0.12); color: #f8fafc; font-size: 11.5px;">
              PCC &amp; footing reinforcement inspected on site today.
            </div>
            <div class="text-center" style="font-size: 10.5px; color: #64748b;">Tap any stage to inspect live status</div>
          </div>
        </div>

        <div class="col-lg-6 offset-lg-1">
          <div class="eyebrow">The App</div>
          <h2 class="sec-title mb-4">Everything in <span>your pocket.</span></h2>
          <div class="d-grid gap-3 mb-4">
            @foreach ([
              ['Track every document and approval', 'fa-file-circle-check'],
              ['See live construction status', 'fa-bars-progress'],
              ['Book approved partners in a few taps', 'fa-calendar-check'],
              ['Rate every job you receive', 'fa-star'],
              ['Message ACEE support any time', 'fa-comments'],
            ] as $feat)
              <div class="d-flex align-items-center gap-3 p-3 rounded-3 bg-white border" style="border-color: var(--c-border) !important;">
                <span class="d-inline-flex align-items-center justify-content-center rounded-circle" style="width:32px;height:32px;background:rgba(201,162,39,0.16);color:#9a7412;flex-shrink:0;">
                  <i class="fa-solid {{ $feat[1] }} small"></i>
                </span>
                <span class="fw-semibold text-dark">{{ $feat[0] }}</span>
              </div>
            @endforeach
          </div>
          <a href="{{ route('contact') }}" class="slick-btn gold">Enquire About ACEE Inclusive <i class="fa-solid fa-arrow-right"></i></a>
        </div>
      </div>
    </div>
  </section>

  <!-- 5. Trust Framework + Who It Serves + Promise -->
  <section class="sec-pad ai-dark">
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
            <div class="p-4 rounded-4 h-100 ai-wf-card" style="background-color: rgba(255,255,255,0.03); border: 1px solid rgba(201,162,39,0.28);">
              <span class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3" style="width: 30px; height: 30px; background: #e5c158; color: #111827;"><i class="fa-solid fa-check"></i></span>
              <h3 class="h5 text-white fw-bold">{{ $tr[0] }}</h3>
              <p class="small mb-0" style="color: rgba(255,255,255,0.72);">{{ $tr[1] }}</p>
            </div>
          </div>
        @endforeach
      </div>
      <p class="small mb-5" style="color: rgba(255,255,255,0.55);">Services are provided by independent ACEE-approved partners. Final scope and price are agreed with the partner.</p>

      <div class="pt-5 border-top" style="border-color: rgba(255,255,255,0.1) !important;">
        <div class="row gy-5 align-items-center">
          <div class="col-lg-7">
            <div class="eyebrow mb-2" style="color: #e5c158;">Who It Serves</div>
            <h2 class="sec-title text-white mb-4">Built for <span>everyone in the chain.</span></h2>
            <div class="row g-3">
              @foreach ([
                ['01', 'Plot owner', 'End-to-end support after the purchase.'],
                ['02', 'Referrer', 'Tracks the live status of the plot they referred.'],
                ['03', 'Approved partner', 'Steady, verified work from ACEE families.'],
                ['04', 'ACEE team', 'Business handled without hassle, from papers to service.'],
              ] as $wh)
                <div class="col-sm-6">
                  <div class="p-4 rounded-4 h-100" style="background: rgba(255,255,255,0.02); border: 1px solid rgba(201,162,39,0.25);">
                    <div class="small fw-bold mb-2" style="color: #e5c158;">{{ $wh[0] }}</div>
                    <h3 class="h5 text-white fw-bold">{{ $wh[1] }}</h3>
                    <p class="small mb-0" style="color: rgba(255,255,255,0.7);">{{ $wh[2] }}</p>
                  </div>
                </div>
              @endforeach
            </div>
          </div>

          <div class="col-lg-5">
            <div class="p-4 p-lg-5 rounded-4 ai-wf-card" style="background-color: rgba(201,162,39,0.08); border: 1px solid rgba(201,162,39,0.35);">
              <div class="eyebrow mb-2" style="color: #e5c158;">Our Promise</div>
              <h2 class="h2 fw-bold text-white mb-4">Trust. <span style="color:#e5c158;">Reliability.</span></h2>
              <div class="d-grid gap-3 mb-4">
                <div class="ps-3" style="border-left: 3px solid #e5c158;"><strong class="text-white">We tell you where things stand.</strong></div>
                <div class="ps-3" style="border-left: 3px solid #e5c158;"><strong class="text-white">We send only approved experts.</strong></div>
                <div class="ps-3" style="border-left: 3px solid #e5c158;"><strong class="text-white">We stay after the sale.</strong></div>
              </div>
              <div class="fw-bold" style="color: #e5c158; font-style: italic;">When everyone is included, everyone wins.</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <script>
    function selectPhoneStep(btn, pct, note) {
      document.querySelectorAll('.ai-phone-row').forEach(function (el) { el.classList.remove('is-active'); });
      btn.classList.add('is-active');
      document.getElementById('aiPhoneProg').style.width = pct + '%';
      document.getElementById('aiPhoneNote').textContent = note;
    }
  </script>
@endsection
