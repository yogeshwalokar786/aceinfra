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

    /* Interactive Live Build Tracker Card */
    .ai-tracker-card {
      background: #ffffff;
      border: 1px solid rgba(201, 162, 39, 0.38);
      border-radius: 20px;
      padding: 28px;
      box-shadow: 0 20px 50px rgba(15, 23, 42, 0.08);
    }
    .ai-tracker-row {
      width: 100%; text-align: left;
      display: flex; align-items: center; gap: 14px;
      padding: 13px 16px; border-radius: 12px;
      background: #f8fafc;
      border: 1px solid #e2e8f0;
      color: #0f172a; cursor: pointer;
      transition: all 0.2s ease;
    }
    .ai-tracker-row:hover, .ai-tracker-row.is-active {
      background: #fffbeb;
      border-color: #c9a227;
      box-shadow: 0 6px 16px rgba(201, 162, 39, 0.12);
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

  @php
    $gapBadges = !empty($ai?->gap_badges) ? $ai->gap_badges : ['Plot', 'Home', 'Care'];
    $gapBadgeIcons = ['fa-map-pin', 'fa-house-chimney', 'fa-screwdriver-wrench'];
    $gapItems = !empty($ai?->gap_items) ? $ai->gap_items : [
      ['title' => 'Fencing', 'icon' => 'fa-border-all'],
      ['title' => 'Architecture', 'icon' => 'fa-compass-drafting'],
      ['title' => 'Sanction liaison', 'icon' => 'fa-file-signature'],
      ['title' => 'Contractor', 'icon' => 'fa-helmet-safety'],
      ['title' => 'Plumber', 'icon' => 'fa-faucet-drip'],
      ['title' => 'Waterproofing expert', 'icon' => 'fa-droplet'],
      ['title' => 'Painter', 'icon' => 'fa-paint-roller'],
      ['title' => 'Interior designer', 'icon' => 'fa-couch'],
    ];
    $idPillars = !empty($ai?->id_pillars) ? $ai->id_pillars : [
      ['title' => 'Documents', 'desc' => 'Every step of the paperwork, tracked.', 'icon' => 'fa-folder-open'],
      ['title' => 'Construction', 'desc' => 'Live status, whenever you want to look.', 'icon' => 'fa-chart-line'],
      ['title' => 'Services', 'desc' => 'Approved partners, booked in a few taps.', 'icon' => 'fa-handshake'],
      ['title' => 'Support', 'desc' => 'ACEE is one message away.', 'icon' => 'fa-headset'],
    ];
    $stages = !empty($ai?->stages) ? $ai->stages : [
      ['title' => 'Secure your land', 'desc' => 'Fencing and compound walls'],
      ['title' => 'Design it. Sanction it.', 'desc' => 'Architecture, structure and approvals, with liaisoning done for you'],
      ['title' => 'Build it, turnkey', 'desc' => 'One team, from plot to bungalow'],
      ['title' => 'Style it', 'desc' => 'Modular kitchens, wardrobes, ceilings and finishing'],
      ['title' => 'Keep it like new', 'desc' => 'Plumbing, paint and waterproofing, even if you built elsewhere'],
    ];
    $hwSteps = !empty($ai?->hw_steps) ? $ai->hw_steps : [
      ['title' => 'Buy from ACEE', 'desc' => 'Your plot is your entry ticket.', 'icon' => 'fa-key'],
      ['title' => 'Get your ACEE ID', 'desc' => 'We share your ID and password.', 'icon' => 'fa-id-badge'],
      ['title' => 'Choose a service', 'desc' => 'Pick a stage or search.', 'icon' => 'fa-sliders'],
      ['title' => 'Get it done', 'desc' => 'An approved partner delivers. You track it.', 'icon' => 'fa-circle-check'],
    ];
    $appFeatures = !empty($ai?->app_features) ? $ai->app_features : [
      ['tab_label' => 'Track every document and approval', 'icon' => 'fa-file-circle-check', 'module_title' => 'Digital Document Vault', 'badge' => '100% Verified', 'desc' => '7/12 extracts, Town Planning sanction, Sale Deed, and mutation copies — organized and downloadable 24/7.', 'foot' => 'Documents verified · Ready'],
      ['tab_label' => 'See live construction status', 'icon' => 'fa-bars-progress', 'module_title' => 'Live Site Progress', 'badge' => '65% Complete', 'desc' => 'Follow Foundation, Plinth, Slab, and Finishing milestones with timestamped engineer inspection updates.', 'foot' => 'Foundation · In Progress'],
      ['tab_label' => 'Book approved partners in a few taps', 'icon' => 'fa-calendar-check', 'module_title' => 'Verified Partner Booking', 'badge' => '8 Categories', 'desc' => 'Schedule fencing, architecture, sanction liaison, turnkey civil build, waterproofing, or interiors with one tap.', 'foot' => 'Partner Assigned · 24h SLA'],
      ['tab_label' => 'Rate every job you receive', 'icon' => 'fa-star', 'module_title' => 'Quality & Rating System', 'badge' => '4.9 / 5 Avg', 'desc' => 'Every completed job is reviewed and rated by ACEE plot owners to keep partner quality consistently high.', 'foot' => 'Verified Family Review'],
      ['tab_label' => 'Message ACEE support any time', 'icon' => 'fa-comments', 'module_title' => 'Dedicated ACEE Desk', 'badge' => 'Direct Chat', 'desc' => 'Need clarification on sanctions, timelines, or partner scope? Message your ACEE coordinator directly in-app.', 'foot' => 'Avg Response · Under 15m'],
    ];
    $trustItems = !empty($ai?->trust_items) ? $ai->trust_items : [
      ['title' => 'Registered', 'desc' => 'Every partner is registered with ACEE.', 'icon' => 'fa-id-card-clip'],
      ['title' => 'Checked', 'desc' => 'Verified by ACEE before approval.', 'icon' => 'fa-user-check'],
      ['title' => 'Approved only', 'desc' => 'Only approved experts, only for ACEE families.', 'icon' => 'fa-shield-halved'],
      ['title' => 'Rated by you', 'desc' => 'Every job is tracked and rated.', 'icon' => 'fa-star'],
    ];
    $roles = !empty($ai?->roles) ? $ai->roles : [
      ['tab_label' => '01 · Plot Owner', 'title' => 'Plot Owner', 'subtitle' => 'End-to-end support after the purchase.', 'desc' => 'Access your digital 7/12 & sanction vault, track live construction milestones, and book verified contractors without chasing.', 'icon' => 'fa-house-user'],
      ['tab_label' => '02 · Referrer', 'title' => 'Referrer', 'subtitle' => 'Tracks the live status of the plot they referred.', 'desc' => 'Stay updated on booking, registration, and milestone progress for every family you introduce to ACEE Infra.', 'icon' => 'fa-user-group'],
      ['tab_label' => '03 · Approved Partner', 'title' => 'Approved Partner', 'subtitle' => 'Steady, verified work from ACEE families.', 'desc' => 'Connect directly with verified ACEE plot owners for fencing, architecture, turnkey build, and maintenance contracts.', 'icon' => 'fa-handshake'],
      ['tab_label' => '04 · ACEE Team', 'title' => 'ACEE Team', 'subtitle' => 'Business handled without hassle, from papers to service.', 'desc' => 'Coordinate documentation, sanction updates, and partner quality audits cleanly from one unified workspace.', 'icon' => 'fa-building-shield'],
    ];
    $promisePoints = !empty($ai?->promise_points) ? $ai->promise_points : [
      'We tell you where things stand.',
      'We send only approved experts.',
      'We stay after the sale.',
    ];
    $firstFeat = $appFeatures[0] ?? ['module_title' => '', 'badge' => '', 'desc' => '', 'foot' => '', 'icon' => 'fa-file-circle-check'];
    $firstRole = $roles[0] ?? ['title' => '', 'subtitle' => '', 'desc' => '', 'icon' => 'fa-house-user'];
  @endphp

  <!-- 1. The Gap: 8 Strangers vs Plot · Home · Care -->
  <section class="sec-pad ai-cream">
    <div class="container">
      <div class="row gy-5 align-items-center">
        <div class="col-lg-5">
          <div class="eyebrow">{{ $ai->gap_eyebrow ?? 'The Gap' }}</div>
          <h2 class="sec-title mb-3">{!! $ai->gap_title ?? 'After the plot, <span>who do you call?</span>' !!}</h2>
          <p class="mb-4">{{ $ai->gap_subtitle ?? 'Today a plot owner meets a new stranger at every stage and has to trust each one alone.' }}</p>

          <div class="p-4 rounded-4 bg-white border mb-4" style="border-color: rgba(201,162,39,0.4) !important; box-shadow: 0 10px 28px rgba(15,23,42,0.04);">
            <div class="d-flex align-items-center gap-3">
              <span class="ai-big-eight">{{ $ai->gap_number ?? '8' }}</span>
              <div>
                <strong class="d-block fs-5 text-dark">{{ $ai->gap_stat_title ?? 'calls. Eight strangers.' }}</strong>
                <span class="small text-muted">{{ $ai->gap_stat_desc ?? 'No single point of trust — until ACEE Inclusive unites Plot, Home & Care.' }}</span>
              </div>
            </div>
          </div>

          <div class="d-flex flex-wrap gap-2">
            @foreach ($gapBadges as $bIdx => $badge)
              <span class="ai-orbit-chip"><i class="fa-solid {{ $gapBadgeIcons[$bIdx % count($gapBadgeIcons)] }}"></i> {{ $badge }}</span>
            @endforeach
          </div>
        </div>

        <div class="col-lg-7">
          <div class="row g-3">
            @foreach ($gapItems as $gIdx => $gap)
              <div class="col-sm-6">
                <div class="ai-gap-pill">
                  <span class="ai-gap-num">{{ str_pad($gIdx + 1, 2, '0', STR_PAD_LEFT) }}</span>
                  <span class="fw-semibold text-dark flex-fill">{{ $gap['title'] ?? '' }}</span>
                  <i class="fa-solid {{ $gap['icon'] ?? 'fa-circle-check' }} text-muted small"></i>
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
              <span class="fw-bold small" style="letter-spacing: 0.14em;">{{ $ai->id_brand ?? 'ACEE INCLUSIVE' }}</span>
              <span class="badge bg-dark text-warning rounded-pill px-3 py-1" style="letter-spacing: 0.08em;">{{ $ai->id_member_badge ?? 'MEMBER' }}</span>
            </div>
            <div class="ai-chip-sim mb-4"></div>
            <div class="d-flex align-items-end justify-content-between">
              <div>
                <div class="h2 fw-bold mb-1" style="letter-spacing: 0.04em;">{{ $ai->id_card_title ?? 'ACEE ID' }}</div>
                <div class="small fw-semibold" style="opacity: 0.78; letter-spacing: 0.08em;">{{ $ai->id_card_sub ?? 'PLOT OWNER · DIGITAL PASSPORT' }}</div>
              </div>
              <i class="fa-solid fa-shield-halved fs-3" style="opacity: 0.55;"></i>
            </div>
          </div>
          <div class="text-center mt-3">
            <span class="badge rounded-pill px-3 py-2" style="background: rgba(201,162,39,0.12); color: #e5c158; border: 1px solid rgba(201,162,39,0.35);">
              {{ $ai->id_exclusivity ?? 'Exclusively for clients who bought a plot from ACEE' }}
            </span>
          </div>
        </div>

        <div class="col-lg-6 offset-lg-1">
          <div class="eyebrow" style="color: #e5c158;">{{ $ai->id_eyebrow ?? 'The ACEE ID' }}</div>
          <h2 class="sec-title text-white mb-4">{!! $ai->id_title ?? 'Your plot\'s <span>passport.</span>' !!}</h2>
          <div class="d-grid gap-3">
            @foreach ($idPillars as $pass)
              <div class="ai-pass-row d-flex align-items-center justify-content-between gap-3">
                <div>
                  <h3 class="h5 text-white fw-bold mb-1">{{ $pass['title'] ?? '' }}</h3>
                  <p class="small mb-0" style="color: rgba(255,255,255,0.72);">{{ $pass['desc'] ?? '' }}</p>
                </div>
                <i class="fa-solid {{ $pass['icon'] ?? 'fa-folder-open' }} fs-5" style="color: #e5c158;"></i>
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
          <div class="eyebrow">{{ $ai->journey_eyebrow ?? 'The Journey' }}</div>
          <h2 class="sec-title mb-0">{!! $ai->journey_title ?? 'From plot to home, <span>in five stages.</span>' !!}</h2>
        </div>
        <div class="col-lg-5">
          <p class="mb-0">{{ $ai->journey_subtitle ?? 'Step-by-step execution from boundary fencing to interior styling and lifelong home maintenance.' }}</p>
        </div>
      </div>

      <div class="ai-stairs">
        @foreach ($stages as $sIdx => $st)
          @php $stairClass = 'ai-stair-' . (($sIdx % 5) + 1); @endphp
          <div class="ai-stair-card ai-wf-card {{ $stairClass }}">
            <div class="h2 fw-bold mb-4" style="color: #e5c158;">{{ $sIdx + 1 }}</div>
            <div>
              <h3 class="h6 fw-bold text-white mb-2">{{ $st['title'] ?? '' }}</h3>
              <p class="small mb-0" style="color: rgba(255,255,255,0.72); line-height: 1.55;">{{ $st['desc'] ?? '' }}</p>
            </div>
          </div>
        @endforeach
      </div>
    </div>
  </section>

  <!-- 4. Connected 4-Step Flow + Interactive Ecosystem Explorer -->
  <section class="sec-pad ai-cream" style="border-top: 1px solid var(--c-border); border-bottom: 1px solid var(--c-border);">
    <div class="container">
      <div class="row align-items-end mb-5 gy-3">
        <div class="col-lg-6">
          <div class="eyebrow">{{ $ai->hw_eyebrow ?? 'How It Works' }}</div>
          <h2 class="sec-title mb-0">{!! $ai->hw_title ?? 'Four steps. <span>Zero chasing.</span>' !!}</h2>
        </div>
        <div class="col-lg-5 offset-lg-1">
          <p class="mb-0">{{ $ai->hw_subtitle ?? 'Your plot purchase unlocks your private ACEE ID — giving you instant access to every vetted partner and live milestone.' }}</p>
        </div>
      </div>

      <!-- Horizontal Connected Stepper -->
      <div class="row g-4 mb-5">
        @foreach ($hwSteps as $hwIdx => $hw)
          <div class="col-lg-3 col-sm-6">
            <div class="step-card h-100 bg-white">
              <div class="d-flex align-items-center justify-content-between mb-3">
                <span class="step-idx mb-0">{{ str_pad($hwIdx + 1, 2, '0', STR_PAD_LEFT) }}</span>
                <i class="fa-solid {{ $hw['icon'] ?? 'fa-key' }} text-warning"></i>
              </div>
              <h3>{{ $hw['title'] ?? '' }}</h3>
              <p class="mb-0">{{ $hw['desc'] ?? '' }}</p>
            </div>
          </div>
        @endforeach
      </div>

      <!-- Interactive App Feature Switcher -->
      <div class="p-4 p-lg-5 rounded-4 bg-white border shadow-sm" style="border-color: rgba(201,162,39,0.35) !important;">
        <div class="row gy-4 align-items-center">
          <div class="col-lg-5">
            <div class="eyebrow">{{ $ai->app_eyebrow ?? 'Inside Your ACEE ID' }}</div>
            <h3 class="sec-title fs-2 mb-3">{!! $ai->app_title ?? 'Everything in <span>your pocket.</span>' !!}</h3>
            <p class="text-muted small mb-4">{{ $ai->app_subtitle ?? 'Select a capability to preview how ACEE Inclusive keeps you in full control after plot purchase.' }}</p>

            <div class="d-grid gap-2" id="aiFeatTabs">
              @foreach ($appFeatures as $idx => $ft)
                <button
                  type="button"
                  class="ai-tracker-row {{ $idx === 0 ? 'is-active' : '' }}"
                  data-title="{{ $ft['module_title'] ?? '' }}"
                  data-badge="{{ $ft['badge'] ?? '' }}"
                  data-desc="{{ $ft['desc'] ?? '' }}"
                  data-foot="{{ $ft['foot'] ?? '' }}"
                  data-icon="{{ $ft['icon'] ?? 'fa-file-circle-check' }}"
                  onclick="switchAppFeature(this)"
                >
                  <i class="fa-solid {{ $ft['icon'] ?? 'fa-file-circle-check' }} text-warning"></i>
                  <span class="small fw-bold flex-fill">{{ $ft['tab_label'] ?? '' }}</span>
                  <i class="fa-solid fa-arrow-right small text-secondary"></i>
                </button>
              @endforeach
            </div>
          </div>

          <div class="col-lg-6 offset-lg-1">
            <div class="p-4 p-lg-5 rounded-4 ai-wf-card" style="background-color: #141518; color: #fff; border: 1px solid rgba(201,162,39,0.4);">
              <div class="d-flex align-items-center justify-content-between mb-4">
                <span class="d-inline-flex align-items-center justify-content-center rounded-3" style="width:46px;height:46px;background:rgba(201,162,39,0.16);color:#e5c158;">
                  <i id="aiFeatIcon" class="fa-solid {{ $firstFeat['icon'] ?? 'fa-file-circle-check' }} fs-5"></i>
                </span>
                <span id="aiFeatBadge" class="badge rounded-pill px-3 py-2" style="background: rgba(201,162,39,0.18); color: #e5c158;">{{ $firstFeat['badge'] ?? '' }}</span>
              </div>
              <div class="small text-uppercase fw-bold mb-1" style="color: #94a3b8; letter-spacing: 0.08em;">ACEE INCLUSIVE MODULE</div>
              <h4 id="aiFeatTitle" class="h3 fw-bold text-white mb-3">{{ $firstFeat['module_title'] ?? '' }}</h4>
              <p id="aiFeatDesc" class="mb-4" style="color: rgba(255,255,255,0.78); line-height: 1.7;">{{ $firstFeat['desc'] ?? '' }}</p>
              <div class="p-3 rounded-3 d-flex align-items-center justify-content-between mb-4" style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.08);">
                <span id="aiFeatFoot" class="small fw-semibold text-white">{{ $firstFeat['foot'] ?? '' }}</span>
                <span class="small fw-bold" style="color: #4ade80;"><i class="fa-solid fa-circle me-1" style="font-size: 8px;"></i> Active</span>
              </div>
              <a href="{{ $ai->app_cta_url ?? route('contact') }}" class="slick-btn gold">{{ $ai->app_cta_text ?? 'Request ACEE ID Demo' }} <i class="fa-solid fa-arrow-right"></i></a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- 5. The Trust Framework (4-Column Dark Architectural Grid) -->
  <section class="sec-pad ai-dark">
    <div class="container">
      <div class="row align-items-end mb-5 gy-3">
        <div class="col-lg-6">
          <div class="eyebrow" style="color: #e5c158;">{{ $ai->trust_eyebrow ?? 'The Trust Framework' }}</div>
          <h2 class="sec-title text-white mb-0">{!! $ai->trust_title ?? 'Trust is built <span>into every job.</span>' !!}</h2>
        </div>
        <div class="col-lg-5 offset-lg-1">
          <p class="mb-0" style="color: rgba(255,255,255,0.7);">{{ $ai->trust_subtitle ?? 'Every service provider inside ACEE Inclusive passes a strict 4-tier verification protocol before serving a single family.' }}</p>
        </div>
      </div>

      <div class="row g-4 mb-4">
        @foreach ($trustItems as $trIdx => $tr)
          <div class="col-lg-3 col-sm-6">
            <div class="p-4 rounded-4 h-100 ai-wf-card" style="background-color: rgba(255,255,255,0.03); border: 1px solid rgba(201,162,39,0.28);">
              <div class="d-flex align-items-center justify-content-between mb-4">
                <span class="d-inline-flex align-items-center justify-content-center rounded-3" style="width:40px;height:40px;background:rgba(201,162,39,0.16);color:#e5c158;">
                  <i class="fa-solid {{ $tr['icon'] ?? 'fa-shield-halved' }}"></i>
                </span>
                <span class="fw-bold small" style="color: rgba(229,193,88,0.65);">{{ str_pad($trIdx + 1, 2, '0', STR_PAD_LEFT) }}</span>
              </div>
              <h3 class="h5 text-white fw-bold mb-2">{{ $tr['title'] ?? '' }}</h3>
              <p class="small mb-0" style="color: rgba(255,255,255,0.72);">{{ $tr['desc'] ?? '' }}</p>
            </div>
          </div>
        @endforeach
      </div>

      <div class="p-3 px-4 rounded-3 d-inline-flex align-items-center gap-2 small" style="background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08); color: rgba(255,255,255,0.65);">
        <i class="fa-solid fa-circle-info text-warning"></i>
        <span>{{ $ai->trust_disclaimer ?? 'Services are provided by independent ACEE-approved partners. Final scope and price are agreed with the partner.' }}</span>
      </div>
    </div>
  </section>

  <!-- 6. Interactive Ecosystem Roles + Promise (Clean White before Dark Footer) -->
  <section class="sec-pad bg-white">
    <div class="container">
      <div class="row gy-5 align-items-stretch">
        <div class="col-lg-7">
          <div class="eyebrow mb-2">{{ $ai->roles_eyebrow ?? 'Who It Serves' }}</div>
          <h2 class="sec-title mb-4">{!! $ai->roles_title ?? 'Built for <span>everyone in the chain.</span>' !!}</h2>

          <!-- Interactive Role Pills -->
          <div class="d-flex flex-wrap gap-2 mb-4" id="aiRoleTabs">
            @foreach ($roles as $idx => $rl)
              <button
                type="button"
                class="btn btn-sm rounded-pill px-3 py-2 fw-semibold {{ $idx === 0 ? 'btn-dark text-warning' : 'btn-outline-secondary' }}"
                data-title="{{ $rl['title'] ?? '' }}"
                data-sub="{{ $rl['subtitle'] ?? '' }}"
                data-desc="{{ $rl['desc'] ?? '' }}"
                data-icon="{{ $rl['icon'] ?? 'fa-house-user' }}"
                onclick="switchRoleTab(this)"
              >
                {{ $rl['tab_label'] ?? '' }}
              </button>
            @endforeach
          </div>

          <div class="p-4 p-lg-5 rounded-4 ai-wf-card" style="background-color: #faf7f0; border: 1px solid rgba(201,162,39,0.38);">
            <div class="d-flex align-items-center gap-3 mb-3">
              <span class="d-inline-flex align-items-center justify-content-center rounded-3 bg-dark text-warning" style="width:46px;height:46px;">
                <i id="aiRoleIcon" class="fa-solid {{ $firstRole['icon'] ?? 'fa-house-user' }} fs-5"></i>
              </span>
              <div>
                <h3 id="aiRoleTitle" class="h4 fw-bold text-dark mb-0">{{ $firstRole['title'] ?? '' }}</h3>
                <div id="aiRoleSub" class="small fw-semibold" style="color: #9a7412;">{{ $firstRole['subtitle'] ?? '' }}</div>
              </div>
            </div>
            <p id="aiRoleDesc" class="text-muted mb-0" style="line-height: 1.7;">{{ $firstRole['desc'] ?? '' }}</p>
          </div>
        </div>

        <div class="col-lg-5">
          <div class="p-4 p-lg-5 rounded-4 h-100 d-flex flex-column justify-content-between ai-wf-card" style="background-color: #141518; color: #ffffff; border: 1px solid rgba(201,162,39,0.4);">
            <div>
              <div class="eyebrow mb-2" style="color: #e5c158;">{{ $ai->promise_eyebrow ?? 'Our Promise' }}</div>
              <h2 class="h2 fw-bold text-white mb-4">{!! $ai->promise_title ?? 'Trust. <span style="color:#e5c158;">Reliability.</span>' !!}</h2>
              <div class="d-grid gap-3 mb-4">
                @foreach ($promisePoints as $pt)
                  <div class="d-flex align-items-center gap-3">
                    <i class="fa-solid fa-circle-check text-warning"></i>
                    <strong class="text-white">{{ $pt }}</strong>
                  </div>
                @endforeach
              </div>
            </div>

            <div class="pt-3 border-top d-flex align-items-center justify-content-between flex-wrap gap-3" style="border-color: rgba(255,255,255,0.12) !important;">
              <span class="fw-bold small" style="color: #e5c158; font-style: italic;">{{ $ai->promise_quote ?? 'When everyone is included, everyone wins.' }}</span>
              <a href="{{ $ai->promise_btn_url ?? route('contact') }}" class="slick-btn gold">{{ $ai->promise_btn_text ?? 'Talk to Us' }} <i class="fa-solid fa-arrow-right"></i></a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- 7. Main App Download CTA Banner (Warm Cream Wireframe before Dark Footer) -->
  @php
    $hm = \App\Models\HomeSetting::current();
    $waNotify = 'https://wa.me/918446915896?text=Hi%2C%20please%20share%20the%20ACEE%20Inclusive%20App%20download%20link.';
    $playHref = !empty($ai?->dl_play_url) ? $ai->dl_play_url : (!empty($hm?->app_play_url) ? $hm->app_play_url : $waNotify);
    $storeHref = !empty($ai?->dl_store_url) ? $ai->dl_store_url : (!empty($hm?->app_store_url) ? $hm->app_store_url : $waNotify);
  @endphp
  <section id="download-app" class="sec-pad ai-cream" style="border-top: 1px solid var(--c-border);">
    <div class="container">
      <div class="p-4 p-lg-5 rounded-4 ai-wf-card" style="background-color: #141518; color: #ffffff; border: 1px solid rgba(201,162,39,0.45); box-shadow: 0 24px 54px rgba(15,23,42,0.14);">
        <div class="row gy-4 align-items-center">
          <div class="col-lg-7">
            <div class="eyebrow mb-2" style="color: #e5c158;">{{ $ai->dl_eyebrow ?? 'Download ACEE Inclusive' }}</div>
            <h2 class="sec-title text-white mb-3">{!! $ai->dl_title ?? 'Ready to unlock your <span>ACEE ID?</span>' !!}</h2>
            <p class="mb-4" style="color: rgba(255,255,255,0.75); max-width: 540px;">{{ $ai->dl_desc ?? 'Download the ACEE Inclusive App on Android or iOS — exclusively for ACEE plot owners to track documents, live construction, and approved partners.' }}</p>
            <div class="app-store-row">
              <a href="{{ $playHref }}" target="_blank" rel="noopener noreferrer" class="app-store-btn">
                <i class="fa-brands fa-google-play"></i>
                <div><span>Get it on</span><strong>Google Play</strong></div>
              </a>
              <a href="{{ $storeHref }}" target="_blank" rel="noopener noreferrer" class="app-store-btn">
                <i class="fa-brands fa-apple"></i>
                <div><span>Download on the</span><strong>App Store</strong></div>
              </a>
            </div>
          </div>
          <div class="col-lg-5 text-lg-end">
            <div class="d-inline-flex flex-column align-items-lg-end gap-3">
              <span class="badge rounded-pill px-3 py-2" style="background: rgba(201,162,39,0.14); color: #e5c158; border: 1px solid rgba(201,162,39,0.35);">
                <i class="fa-solid fa-shield-halved me-1"></i> {{ $ai->dl_badge ?? 'Plot Owner Access Only' }}
              </span>
              <a href="{{ $ai->dl_btn_url ?? route('contact') }}" class="slick-btn gold">
                {{ $ai->dl_btn_text ?? 'Request Your ACEE ID' }} <i class="fa-solid fa-arrow-right"></i>
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <script>
    function switchAppFeature(btn) {
      document.querySelectorAll('#aiFeatTabs .ai-tracker-row').forEach(function (el) { el.classList.remove('is-active'); });
      btn.classList.add('is-active');
      document.getElementById('aiFeatTitle').textContent = btn.dataset.title || '';
      document.getElementById('aiFeatBadge').textContent = btn.dataset.badge || '';
      document.getElementById('aiFeatDesc').textContent = btn.dataset.desc || '';
      document.getElementById('aiFeatFoot').textContent = btn.dataset.foot || '';
      document.getElementById('aiFeatIcon').className = 'fa-solid ' + (btn.dataset.icon || 'fa-file-circle-check') + ' fs-5';
    }

    function switchRoleTab(btn) {
      document.querySelectorAll('#aiRoleTabs button').forEach(function (b) {
        b.classList.remove('btn-dark', 'text-warning');
        b.classList.add('btn-outline-secondary');
      });
      btn.classList.remove('btn-outline-secondary');
      btn.classList.add('btn-dark', 'text-warning');
      document.getElementById('aiRoleTitle').textContent = btn.dataset.title || '';
      document.getElementById('aiRoleSub').textContent = btn.dataset.sub || '';
      document.getElementById('aiRoleDesc').textContent = btn.dataset.desc || '';
      document.getElementById('aiRoleIcon').className = 'fa-solid ' + (btn.dataset.icon || 'fa-house-user') + ' fs-5';
    }
  </script>
@endsection
