@extends('admin.layout')

@php
  $gapBadges = old('gap_badges', $ai->gap_badges ?? ['50+ Projects Delivered', '1993 — Present', '30+ Years Legacy']);
  $gapItems = old('gap_items', $ai->gap_items ?? [
    ['icon' => 'fa-compass-drafting', 'title' => 'Scattered Plot Updates'],
    ['icon' => 'fa-file-circle-question', 'title' => 'Opaque Legal Milestones'],
    ['icon' => 'fa-comments-dollar', 'title' => 'Disjointed Broker Loops'],
    ['icon' => 'fa-clock-rotate-left', 'title' => 'Post-Sale Blind Spots'],
  ]);
  $idPillars = old('id_pillars', $ai->id_pillars ?? [
    ['icon' => 'fa-fingerprint', 'title' => 'Verified Profile', 'desc' => 'One unified identity across every plot, phase, and interaction.'],
    ['icon' => 'fa-vault', 'title' => 'Document Vault', 'desc' => '7/12 extracts, receipts, and deeds stored securely in one place.'],
    ['icon' => 'fa-chart-line', 'title' => 'Live Stage Tracker', 'desc' => 'Real-time visibility from site visit to registry & possession.'],
    ['icon' => 'fa-headset', 'title' => 'Priority Support', 'desc' => 'Direct escalation channel with timestamped SLAs and updates.'],
  ]);
  $stages = old('stages', $ai->stages ?? [
    ['title' => 'Explore & Shortlist', 'desc' => 'Browse verified layouts, plot dimensions, and location advantages with zero noise.'],
    ['title' => 'Book & KYC', 'desc' => 'Lock your plot, complete digital KYC, and receive instant allotment confirmation.'],
    ['title' => 'Legal & Sanction', 'desc' => 'Review title reports, TP sanctions, and payment schedules directly inside your vault.'],
    ['title' => 'Registry & Mutation', 'desc' => 'Track SRO slot booking, stamp duty, Sale Deed execution, and 7/12 mutation live.'],
    ['title' => 'Possession & Beyond', 'desc' => 'Demarcation photos, handover checklist, and ongoing community updates for life.'],
  ]);
  $hwSteps = old('hw_steps', $ai->hw_steps ?? [
    ['icon' => 'fa-user-check', 'title' => 'Activate ACEE ID', 'desc' => 'Register in 60 seconds with your mobile number or email to unlock your personal portal.'],
    ['icon' => 'fa-map-location-dot', 'title' => 'Link Your Plot', 'desc' => 'Connect existing bookings or explore new Nagpur layouts with verified documentation.'],
    ['icon' => 'fa-bolt', 'title' => 'Track Every Milestone', 'desc' => 'Receive instant alerts for payments, legal clearances, registry dates, and site progress.'],
  ]);
  $appFeatures = old('app_features', $ai->app_features ?? [
    ['tab_label' => 'My Plots & Portfolio', 'icon' => 'fa-layer-group', 'module_title' => 'Unified Plot Portfolio', 'badge' => 'Real-Time Sync', 'desc' => 'View plot dimensions, facing, corner status, payment ledger, and upcoming milestones across all your ACE Infra holdings.', 'foot' => 'Synced with CRM & accounts'],
    ['tab_label' => 'Document Vault', 'icon' => 'fa-file-shield', 'module_title' => 'Encrypted Legal Vault', 'badge' => 'Zero Paperwork Loss', 'desc' => 'Access 30-year mother deeds, 7/12 extracts, Town Planning approvals, receipts, and registered Sale Deeds anytime.', 'foot' => 'Downloadable PDF archive'],
    ['tab_label' => 'Registry Tracker', 'icon' => 'fa-file-signature', 'module_title' => '5-Stage Registry Tracker', 'badge' => 'Live SRO Status', 'desc' => 'Follow stamp duty challans, draft deed review, Sub-Registrar appointment slots, and post-registry 7/12 mutation.', 'foot' => 'NRI PoA workflow supported'],
    ['tab_label' => 'Site Progress', 'icon' => 'fa-helmet-safety', 'module_title' => 'Site & Infra Feed', 'badge' => 'Geo-Tagged Photos', 'desc' => 'See timestamped road construction, drainage, boundary wall, and plantation progress directly from the layout.', 'foot' => 'Updated every milestone'],
    ['tab_label' => 'Direct Support', 'icon' => 'fa-headset', 'module_title' => 'Dedicated Relationship Desk', 'badge' => 'SLA Backed', 'desc' => 'Raise service requests, schedule video walkthroughs, or request legal clarifications without middlemen.', 'foot' => 'Direct team escalation'],
  ]);
  $trustItems = old('trust_items', $ai->trust_items ?? [
    ['icon' => 'fa-shield-halved', 'title' => '100% Title Verified', 'desc' => 'Every layout undergoes strict legal scrutiny with clear 7/12 & TP sanction visibility.'],
    ['icon' => 'fa-lock', 'title' => 'Bank-Grade Privacy', 'desc' => 'Your KYC, receipts, and ownership records remain encrypted and accessible only to you.'],
    ['icon' => 'fa-clock', 'title' => 'Timestamped Audit Trail', 'desc' => 'Every payment, document upload, and support ticket carries a verifiable timestamp.'],
    ['icon' => 'fa-earth-americas', 'title' => 'Built for NRIs Too', 'desc' => 'Track Embassy PoA, NRE/NRO receipts, and remote registration from anywhere in the world.'],
  ]);
  $roles = old('roles', $ai->roles ?? [
    ['tab_label' => 'Homebuyers', 'icon' => 'fa-house-user', 'title' => 'For Plot Owners & Families', 'subtitle' => 'Clarity from booking to boundary demarcation.', 'desc' => 'Keep every receipt, legal sanction, and registry milestone organized for your family in one secure digital home.'],
    ['tab_label' => 'NRI Investors', 'icon' => 'fa-plane-departure', 'title' => 'For Global NRI Buyers', 'subtitle' => 'Invest in Nagpur without flying down.', 'desc' => 'Monitor live video walkthroughs, Embassy PoA adjudication, and digital Index II / 7/12 updates across time zones.'],
    ['tab_label' => 'Channel Partners', 'icon' => 'fa-handshake', 'title' => 'For Channel Partners', 'subtitle' => 'Transparent inventory and client tracking.', 'desc' => 'Share verified project dossiers, track client site visits, and stay aligned on booking milestones effortlessly.'],
  ]);
  $promisePoints = old('promise_points', $ai->promise_points ?? [
    'No hidden clauses, no last-minute paperwork surprises',
    'Every receipt, sanction, and deed archived for life',
    'Direct communication with ACE Infra’s Nagpur team',
  ]);

  $iconChoices = [
    'fa-compass-drafting' => 'Drafting / Planning',
    'fa-file-circle-question' => 'Unclear Docs',
    'fa-comments-dollar' => 'Broker / Pricing',
    'fa-clock-rotate-left' => 'History / Delay',
    'fa-fingerprint' => 'Fingerprint / ID',
    'fa-vault' => 'Document Vault',
    'fa-chart-line' => 'Live Tracker',
    'fa-headset' => 'Support Desk',
    'fa-user-check' => 'Verified User',
    'fa-map-location-dot' => 'Map / Plot',
    'fa-bolt' => 'Instant / Fast',
    'fa-layer-group' => 'Portfolio / Layers',
    'fa-file-shield' => 'Legal Shield',
    'fa-file-signature' => 'Registry / Deed',
    'fa-helmet-safety' => 'Site Infra',
    'fa-shield-halved' => 'Security Shield',
    'fa-lock' => 'Privacy Lock',
    'fa-clock' => 'Timestamp / SLA',
    'fa-earth-americas' => 'Global / NRI',
    'fa-house-user' => 'Homebuyer',
    'fa-plane-departure' => 'NRI / Travel',
    'fa-handshake' => 'Partner / Deal',
    'fa-check-double' => 'Verified Check',
    'fa-mobile-screen-button' => 'Mobile App',
  ];
@endphp

@section('title', 'ACEE Inclusive App Page')
@section('page_title', 'ACEE Inclusive Content')

@push('styles')
  <style>
    .ai-icon-box { width: 34px; height: 34px; border-radius: 9px; background: #0f172a; color: #e5c158; display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0; font-size: 13px; }
  </style>
@endpush

@section('content')
  <form method="POST" action="{{ route('admin.acee.update') }}">
    @csrf
    @method('PUT')

    <div class="adv-hero d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
      <div>
        <div class="adv-eyebrow mb-1">Digital Ecosystem &amp; App Page</div>
        <h1 class="h4 fw-bold text-white mb-1">ACEE Inclusive Content</h1>
        <p class="small mb-0" style="color:#94a3b8;">Manage all 7 sections of the ACEE Inclusive page — The Gap, ACEE ID Passport, 5-Stage Journey, App Features, Trust, Roles, Promise &amp; Download CTA.</p>
      </div>
      <div class="d-flex gap-2">
        <a href="{{ route('acee-inclusive') }}" target="_blank" class="adv-btn-ghost text-decoration-none" style="background:rgba(255,255,255,0.08);color:#fff;border-color:rgba(255,255,255,0.16);">
          <i class="fa-solid fa-arrow-up-right-from-square"></i> View Live
        </a>
        <button type="submit" class="adv-btn-gold">
          <i class="fa-solid fa-floppy-disk"></i> Save ACEE Page
        </button>
      </div>
    </div>

    @if (session('success'))
      <div class="alert alert-success py-2 px-3 small mb-4">
        <i class="fa-solid fa-circle-check me-1"></i> {{ session('success') }}
      </div>
    @endif

    <div class="mb-4">
      <ul class="nav nav-pills adv-tabs" role="tablist">
        <li class="nav-item" role="presentation">
          <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#aiTabGap" type="button" role="tab">
            <i class="fa-solid fa-id-card me-2"></i>1. Gap &amp; ACEE ID
          </button>
        </li>
        <li class="nav-item" role="presentation">
          <button class="nav-link" data-bs-toggle="pill" data-bs-target="#aiTabJourney" type="button" role="tab">
            <i class="fa-solid fa-route me-2"></i>2. 5-Stage Journey
          </button>
        </li>
        <li class="nav-item" role="presentation">
          <button class="nav-link" data-bs-toggle="pill" data-bs-target="#aiTabApp" type="button" role="tab">
            <i class="fa-solid fa-mobile-screen-button me-2"></i>3. How It Works &amp; App
          </button>
        </li>
        <li class="nav-item" role="presentation">
          <button class="nav-link" data-bs-toggle="pill" data-bs-target="#aiTabTrust" type="button" role="tab">
            <i class="fa-solid fa-shield-halved me-2"></i>4. Trust &amp; Roles
          </button>
        </li>
        <li class="nav-item" role="presentation">
          <button class="nav-link" data-bs-toggle="pill" data-bs-target="#aiTabCta" type="button" role="tab">
            <i class="fa-solid fa-download me-2"></i>5. Promise &amp; Download
          </button>
        </li>
      </ul>
    </div>

    <div class="tab-content">
      <!-- TAB 1: THE GAP & ACEE ID -->
      <div class="tab-pane fade show active" id="aiTabGap" role="tabpanel">
        <div class="adv-card mb-4">
          <div class="adv-card-head">
            <div class="d-flex align-items-center gap-3">
              <div class="adv-card-icon"><i class="fa-solid fa-triangle-exclamation"></i></div>
              <div>
                <h2 class="h6 fw-bold mb-0">Section 1: The Gap</h2>
                <div class="small text-muted">Headline, stat highlight, legacy badges, and pain-point cards.</div>
              </div>
            </div>
            <button type="button" class="adv-btn-ghost" onclick="addGapItemRow()"><i class="fa-solid fa-plus"></i> Add Gap Card</button>
          </div>

          <div class="row g-3 mb-3">
            <div class="col-md-4">
              <label class="form-label">Eyebrow</label>
              <input type="text" name="gap_eyebrow" class="form-control" value="{{ old('gap_eyebrow', $ai->gap_eyebrow ?? 'WHY WE BUILT THIS') }}">
            </div>
            <div class="col-md-8">
              <label class="form-label">Section Title</label>
              <input type="text" name="gap_title" class="form-control" value="{{ old('gap_title', $ai->gap_title ?? 'Closing the Trust Gap in Land Ownership') }}">
            </div>
            <div class="col-12">
              <label class="form-label">Subtitle</label>
              <textarea name="gap_subtitle" rows="2" class="form-control">{{ old('gap_subtitle', $ai->gap_subtitle ?? 'Buying land often meant scattered WhatsApp updates, unclear paperwork, and waiting weeks for simple answers. ACEE Inclusive replaces guesswork with one structured digital record.') }}</textarea>
            </div>
            <div class="col-md-3">
              <label class="form-label">Stat Number</label>
              <input type="text" name="gap_number" class="form-control" value="{{ old('gap_number', $ai->gap_number ?? '30+') }}">
            </div>
            <div class="col-md-4">
              <label class="form-label">Stat Title</label>
              <input type="text" name="gap_stat_title" class="form-control" value="{{ old('gap_stat_title', $ai->gap_stat_title ?? 'Years of Nagpur Land Legacy') }}">
            </div>
            <div class="col-md-5">
              <label class="form-label">Stat Description</label>
              <input type="text" name="gap_stat_desc" class="form-control" value="{{ old('gap_stat_desc', $ai->gap_stat_desc ?? 'Now unified into one transparent digital experience for every buyer.') }}">
            </div>
          </div>

          <div class="mb-4">
            <div class="d-flex justify-content-between align-items-center mb-2">
              <label class="form-label mb-0">Stat Badges</label>
              <button type="button" class="adv-btn-ghost py-1 px-2" onclick="addStringRow('gapBadgesWrap', 'gap_badges', 'Badge text...')"><i class="fa-solid fa-plus"></i> Add Badge</button>
            </div>
            <div id="gapBadgesWrap" class="row g-2">
              @foreach ($gapBadges as $badge)
                <div class="col-md-4 string-row">
                  <div class="input-group input-group-sm">
                    <input type="text" name="gap_badges[]" class="form-control" value="{{ $badge }}">
                    <button type="button" class="btn btn-outline-danger" onclick="this.closest('.string-row').remove()"><i class="fa-solid fa-xmark"></i></button>
                  </div>
                </div>
              @endforeach
            </div>
          </div>

          <label class="form-label">Gap Pain-Point Cards</label>
          <div id="gapItemsWrap" class="row g-3">
            @foreach ($gapItems as $idx => $item)
              <div class="col-md-6 gap-item-row">
                <div class="adv-subcard">
                  <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="badge bg-dark">Card #{{ $idx + 1 }}</span>
                    <button type="button" class="btn btn-sm text-danger p-0" onclick="this.closest('.gap-item-row').remove()"><i class="fa-solid fa-trash-can"></i> Remove</button>
                  </div>
                  <div class="row g-2">
                    <div class="col-md-5">
                      <label class="form-label">Icon</label>
                      <select name="gap_items[{{ $idx }}][icon]" class="form-select form-select-sm">
                        @foreach ($iconChoices as $ic => $lbl)
                          <option value="{{ $ic }}" {{ ($item['icon'] ?? '') === $ic ? 'selected' : '' }}>{{ $lbl }}</option>
                        @endforeach
                      </select>
                    </div>
                    <div class="col-md-7">
                      <label class="form-label">Title</label>
                      <input type="text" name="gap_items[{{ $idx }}][title]" class="form-control form-control-sm" value="{{ $item['title'] ?? '' }}">
                    </div>
                  </div>
                </div>
              </div>
            @endforeach
          </div>
        </div>

        <div class="adv-card">
          <div class="adv-card-head">
            <div class="d-flex align-items-center gap-3">
              <div class="adv-card-icon"><i class="fa-solid fa-id-badge"></i></div>
              <div>
                <h2 class="h6 fw-bold mb-0">Section 2: ACEE ID Passport</h2>
                <div class="small text-muted">Digital passport card copy and 4 identity pillar cards.</div>
              </div>
            </div>
            <button type="button" class="adv-btn-ghost" onclick="addIdPillarRow()"><i class="fa-solid fa-plus"></i> Add Pillar</button>
          </div>

          <div class="row g-3 mb-4">
            <div class="col-md-3">
              <label class="form-label">Passport Brand Label</label>
              <input type="text" name="id_brand" class="form-control" value="{{ old('id_brand', $ai->id_brand ?? 'ACE INFRA') }}">
            </div>
            <div class="col-md-3">
              <label class="form-label">Member Badge</label>
              <input type="text" name="id_member_badge" class="form-control" value="{{ old('id_member_badge', $ai->id_member_badge ?? 'VERIFIED BUYER') }}">
            </div>
            <div class="col-md-3">
              <label class="form-label">Card Title</label>
              <input type="text" name="id_card_title" class="form-control" value="{{ old('id_card_title', $ai->id_card_title ?? 'ACEE Digital ID') }}">
            </div>
            <div class="col-md-3">
              <label class="form-label">Card Subtitle</label>
              <input type="text" name="id_card_sub" class="form-control" value="{{ old('id_card_sub', $ai->id_card_sub ?? 'Single Ownership Passport') }}">
            </div>
            <div class="col-md-4">
              <label class="form-label">Exclusivity Note</label>
              <input type="text" name="id_exclusivity" class="form-control" value="{{ old('id_exclusivity', $ai->id_exclusivity ?? 'Issued exclusively to verified ACE Infra buyers & partners') }}">
            </div>
            <div class="col-md-4">
              <label class="form-label">Section Eyebrow</label>
              <input type="text" name="id_eyebrow" class="form-control" value="{{ old('id_eyebrow', $ai->id_eyebrow ?? 'YOUR OWNERSHIP PASSPORT') }}">
            </div>
            <div class="col-md-4">
              <label class="form-label">Section Title</label>
              <input type="text" name="id_title" class="form-control" value="{{ old('id_title', $ai->id_title ?? 'One ID. Every Plot, Document & Update.') }}">
            </div>
          </div>

          <label class="form-label">ACEE ID Pillars</label>
          <div id="idPillarsWrap" class="row g-3">
            @foreach ($idPillars as $idx => $pillar)
              <div class="col-md-6 id-pillar-row">
                <div class="adv-subcard">
                  <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="badge bg-dark">Pillar #{{ $idx + 1 }}</span>
                    <button type="button" class="btn btn-sm text-danger p-0" onclick="this.closest('.id-pillar-row').remove()"><i class="fa-solid fa-trash-can"></i> Remove</button>
                  </div>
                  <div class="row g-2">
                    <div class="col-md-5">
                      <label class="form-label">Icon</label>
                      <select name="id_pillars[{{ $idx }}][icon]" class="form-select form-select-sm">
                        @foreach ($iconChoices as $ic => $lbl)
                          <option value="{{ $ic }}" {{ ($pillar['icon'] ?? '') === $ic ? 'selected' : '' }}>{{ $lbl }}</option>
                        @endforeach
                      </select>
                    </div>
                    <div class="col-md-7">
                      <label class="form-label">Title</label>
                      <input type="text" name="id_pillars[{{ $idx }}][title]" class="form-control form-control-sm" value="{{ $pillar['title'] ?? '' }}">
                    </div>
                    <div class="col-12">
                      <label class="form-label">Description</label>
                      <textarea name="id_pillars[{{ $idx }}][desc]" rows="2" class="form-control form-control-sm">{{ $pillar['desc'] ?? '' }}</textarea>
                    </div>
                  </div>
                </div>
              </div>
            @endforeach
          </div>
        </div>
      </div>

      <!-- TAB 2: 5-STAGE JOURNEY -->
      <div class="tab-pane fade" id="aiTabJourney" role="tabpanel">
        <div class="adv-card">
          <div class="adv-card-head">
            <div class="d-flex align-items-center gap-3">
              <div class="adv-card-icon"><i class="fa-solid fa-route"></i></div>
              <div>
                <h2 class="h6 fw-bold mb-0">Section 3: 5-Stage Ownership Journey</h2>
                <div class="small text-muted">Step-by-step lifecycle from discovery to possession.</div>
              </div>
            </div>
            <button type="button" class="adv-btn-ghost" onclick="addStageRow()"><i class="fa-solid fa-plus"></i> Add Stage</button>
          </div>

          <div class="row g-3 mb-4">
            <div class="col-md-4">
              <label class="form-label">Eyebrow</label>
              <input type="text" name="journey_eyebrow" class="form-control" value="{{ old('journey_eyebrow', $ai->journey_eyebrow ?? 'THE 5-STAGE LIFECYCLE') }}">
            </div>
            <div class="col-md-8">
              <label class="form-label">Section Title</label>
              <input type="text" name="journey_title" class="form-control" value="{{ old('journey_title', $ai->journey_title ?? 'Every Step Mapped. Nothing Left to Chance.') }}">
            </div>
            <div class="col-12">
              <label class="form-label">Subtitle</label>
              <textarea name="journey_subtitle" rows="2" class="form-control">{{ old('journey_subtitle', $ai->journey_subtitle ?? 'From your very first site shortlist to physical demarcation and handover, follow every stage with complete clarity.') }}</textarea>
            </div>
          </div>

          <div id="stagesWrap" class="row g-3">
            @foreach ($stages as $idx => $stage)
              <div class="col-md-6 stage-row">
                <div class="adv-subcard">
                  <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="badge bg-dark">Stage {{ str_pad($idx + 1, 2, '0', STR_PAD_LEFT) }}</span>
                    <button type="button" class="btn btn-sm text-danger p-0" onclick="this.closest('.stage-row').remove()"><i class="fa-solid fa-trash-can"></i> Remove</button>
                  </div>
                  <div class="mb-2">
                    <label class="form-label">Title</label>
                    <input type="text" name="stages[{{ $idx }}][title]" class="form-control form-control-sm" value="{{ $stage['title'] ?? '' }}">
                  </div>
                  <div>
                    <label class="form-label">Description</label>
                    <textarea name="stages[{{ $idx }}][desc]" rows="2" class="form-control form-control-sm">{{ $stage['desc'] ?? '' }}</textarea>
                  </div>
                </div>
              </div>
            @endforeach
          </div>
        </div>
      </div>

      <!-- TAB 3: HOW IT WORKS & APP FEATURES -->
      <div class="tab-pane fade" id="aiTabApp" role="tabpanel">
        <div class="adv-card mb-4">
          <div class="adv-card-head">
            <div class="d-flex align-items-center gap-3">
              <div class="adv-card-icon"><i class="fa-solid fa-list-check"></i></div>
              <div>
                <h2 class="h6 fw-bold mb-0">Section 4A: How It Works</h2>
                <div class="small text-muted">3 onboarding steps shown above the interactive app feature switcher.</div>
              </div>
            </div>
            <button type="button" class="adv-btn-ghost" onclick="addHwStepRow()"><i class="fa-solid fa-plus"></i> Add Step</button>
          </div>

          <div class="row g-3 mb-4">
            <div class="col-md-4">
              <label class="form-label">Eyebrow</label>
              <input type="text" name="hw_eyebrow" class="form-control" value="{{ old('hw_eyebrow', $ai->hw_eyebrow ?? 'SIMPLE ONBOARDING') }}">
            </div>
            <div class="col-md-8">
              <label class="form-label">Section Title</label>
              <input type="text" name="hw_title" class="form-control" value="{{ old('hw_title', $ai->hw_title ?? 'How ACEE Inclusive Works') }}">
            </div>
            <div class="col-12">
              <label class="form-label">Subtitle</label>
              <input type="text" name="hw_subtitle" class="form-control" value="{{ old('hw_subtitle', $ai->hw_subtitle ?? 'Three simple steps to bring your entire plot ownership journey online.') }}">
            </div>
          </div>

          <div id="hwStepsWrap" class="row g-3">
            @foreach ($hwSteps as $idx => $step)
              <div class="col-md-4 hw-step-row">
                <div class="adv-subcard">
                  <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="badge bg-dark">Step {{ $idx + 1 }}</span>
                    <button type="button" class="btn btn-sm text-danger p-0" onclick="this.closest('.hw-step-row').remove()"><i class="fa-solid fa-trash-can"></i> Remove</button>
                  </div>
                  <div class="mb-2">
                    <label class="form-label">Icon</label>
                    <select name="hw_steps[{{ $idx }}][icon]" class="form-select form-select-sm">
                      @foreach ($iconChoices as $ic => $lbl)
                        <option value="{{ $ic }}" {{ ($step['icon'] ?? '') === $ic ? 'selected' : '' }}>{{ $lbl }}</option>
                      @endforeach
                    </select>
                  </div>
                  <div class="mb-2">
                    <label class="form-label">Title</label>
                    <input type="text" name="hw_steps[{{ $idx }}][title]" class="form-control form-control-sm" value="{{ $step['title'] ?? '' }}">
                  </div>
                  <div>
                    <label class="form-label">Description</label>
                    <textarea name="hw_steps[{{ $idx }}][desc]" rows="2" class="form-control form-control-sm">{{ $step['desc'] ?? '' }}</textarea>
                  </div>
                </div>
              </div>
            @endforeach
          </div>
        </div>

        <div class="adv-card">
          <div class="adv-card-head">
            <div class="d-flex align-items-center gap-3">
              <div class="adv-card-icon"><i class="fa-solid fa-mobile-screen-button"></i></div>
              <div>
                <h2 class="h6 fw-bold mb-0">Section 4B: Interactive App Modules</h2>
                <div class="small text-muted">Interactive tabs &amp; module showcase cards on the live page.</div>
              </div>
            </div>
            <button type="button" class="adv-btn-ghost" onclick="addAppFeatureRow()"><i class="fa-solid fa-plus"></i> Add Module</button>
          </div>

          <div class="row g-3 mb-4">
            <div class="col-md-4">
              <label class="form-label">Eyebrow</label>
              <input type="text" name="app_eyebrow" class="form-control" value="{{ old('app_eyebrow', $ai->app_eyebrow ?? 'INSIDE THE PLATFORM') }}">
            </div>
            <div class="col-md-8">
              <label class="form-label">Section Title</label>
              <input type="text" name="app_title" class="form-control" value="{{ old('app_title', $ai->app_title ?? 'Built Around What Plot Owners Actually Need') }}">
            </div>
            <div class="col-12">
              <label class="form-label">Subtitle</label>
              <input type="text" name="app_subtitle" class="form-control" value="{{ old('app_subtitle', $ai->app_subtitle ?? 'Explore each module inside ACEE Inclusive — designed for clarity on desktop and mobile.') }}">
            </div>
            <div class="col-md-6">
              <label class="form-label">CTA Button Text</label>
              <input type="text" name="app_cta_text" class="form-control" value="{{ old('app_cta_text', $ai->app_cta_text ?? 'Download ACEE App') }}">
            </div>
            <div class="col-md-6">
              <label class="form-label">CTA Button URL</label>
              <input type="text" name="app_cta_url" class="form-control" value="{{ old('app_cta_url', $ai->app_cta_url ?? '#download-app') }}">
            </div>
          </div>

          <div id="appFeaturesWrap" class="row g-3">
            @foreach ($appFeatures as $idx => $feat)
              <div class="col-md-6 app-feature-row">
                <div class="adv-subcard">
                  <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="badge bg-dark">Module #{{ $idx + 1 }}</span>
                    <button type="button" class="btn btn-sm text-danger p-0" onclick="this.closest('.app-feature-row').remove()"><i class="fa-solid fa-trash-can"></i> Remove</button>
                  </div>
                  <div class="row g-2">
                    <div class="col-md-6">
                      <label class="form-label">Tab Label</label>
                      <input type="text" name="app_features[{{ $idx }}][tab_label]" class="form-control form-control-sm" value="{{ $feat['tab_label'] ?? '' }}">
                    </div>
                    <div class="col-md-6">
                      <label class="form-label">Icon</label>
                      <select name="app_features[{{ $idx }}][icon]" class="form-select form-select-sm">
                        @foreach ($iconChoices as $ic => $lbl)
                          <option value="{{ $ic }}" {{ ($feat['icon'] ?? '') === $ic ? 'selected' : '' }}>{{ $lbl }}</option>
                        @endforeach
                      </select>
                    </div>
                    <div class="col-md-7">
                      <label class="form-label">Module Title</label>
                      <input type="text" name="app_features[{{ $idx }}][module_title]" class="form-control form-control-sm" value="{{ $feat['module_title'] ?? '' }}">
                    </div>
                    <div class="col-md-5">
                      <label class="form-label">Status Badge</label>
                      <input type="text" name="app_features[{{ $idx }}][badge]" class="form-control form-control-sm" value="{{ $feat['badge'] ?? '' }}">
                    </div>
                    <div class="col-12">
                      <label class="form-label">Description</label>
                      <textarea name="app_features[{{ $idx }}][desc]" rows="2" class="form-control form-control-sm">{{ $feat['desc'] ?? '' }}</textarea>
                    </div>
                    <div class="col-12">
                      <label class="form-label">Footer Note</label>
                      <input type="text" name="app_features[{{ $idx }}][foot]" class="form-control form-control-sm" value="{{ $feat['foot'] ?? '' }}">
                    </div>
                  </div>
                </div>
              </div>
            @endforeach
          </div>
        </div>
      </div>

      <!-- TAB 4: TRUST & ROLES -->
      <div class="tab-pane fade" id="aiTabTrust" role="tabpanel">
        <div class="adv-card mb-4">
          <div class="adv-card-head">
            <div class="d-flex align-items-center gap-3">
              <div class="adv-card-icon"><i class="fa-solid fa-shield-halved"></i></div>
              <div>
                <h2 class="h6 fw-bold mb-0">Section 5: Trust Framework</h2>
                <div class="small text-muted">4 trust pillars + legal transparency disclaimer.</div>
              </div>
            </div>
            <button type="button" class="adv-btn-ghost" onclick="addTrustItemRow()"><i class="fa-solid fa-plus"></i> Add Trust Card</button>
          </div>

          <div class="row g-3 mb-4">
            <div class="col-md-4">
              <label class="form-label">Eyebrow</label>
              <input type="text" name="trust_eyebrow" class="form-control" value="{{ old('trust_eyebrow', $ai->trust_eyebrow ?? 'BUILT ON VERIFIED GOVERNANCE') }}">
            </div>
            <div class="col-md-8">
              <label class="form-label">Section Title</label>
              <input type="text" name="trust_title" class="form-control" value="{{ old('trust_title', $ai->trust_title ?? 'Why Buyers Trust the ACEE Framework') }}">
            </div>
            <div class="col-md-6">
              <label class="form-label">Subtitle</label>
              <textarea name="trust_subtitle" rows="2" class="form-control">{{ old('trust_subtitle', $ai->trust_subtitle ?? 'Designed to protect your ownership rights, privacy, and documentation at every stage.') }}</textarea>
            </div>
            <div class="col-md-6">
              <label class="form-label">Disclaimer Note</label>
              <textarea name="trust_disclaimer" rows="2" class="form-control">{{ old('trust_disclaimer', $ai->trust_disclaimer ?? 'All project records on ACEE Inclusive reflect official Town Planning sanctions, RERA filings, and verified payment ledgers.') }}</textarea>
            </div>
          </div>

          <div id="trustItemsWrap" class="row g-3">
            @foreach ($trustItems as $idx => $item)
              <div class="col-md-6 trust-item-row">
                <div class="adv-subcard">
                  <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="badge bg-dark">Trust #{{ $idx + 1 }}</span>
                    <button type="button" class="btn btn-sm text-danger p-0" onclick="this.closest('.trust-item-row').remove()"><i class="fa-solid fa-trash-can"></i> Remove</button>
                  </div>
                  <div class="row g-2">
                    <div class="col-md-5">
                      <label class="form-label">Icon</label>
                      <select name="trust_items[{{ $idx }}][icon]" class="form-select form-select-sm">
                        @foreach ($iconChoices as $ic => $lbl)
                          <option value="{{ $ic }}" {{ ($item['icon'] ?? '') === $ic ? 'selected' : '' }}>{{ $lbl }}</option>
                        @endforeach
                      </select>
                    </div>
                    <div class="col-md-7">
                      <label class="form-label">Title</label>
                      <input type="text" name="trust_items[{{ $idx }}][title]" class="form-control form-control-sm" value="{{ $item['title'] ?? '' }}">
                    </div>
                    <div class="col-12">
                      <label class="form-label">Description</label>
                      <textarea name="trust_items[{{ $idx }}][desc]" rows="2" class="form-control form-control-sm">{{ $item['desc'] ?? '' }}</textarea>
                    </div>
                  </div>
                </div>
              </div>
            @endforeach
          </div>
        </div>

        <div class="adv-card">
          <div class="adv-card-head">
            <div class="d-flex align-items-center gap-3">
              <div class="adv-card-icon"><i class="fa-solid fa-users"></i></div>
              <div>
                <h2 class="h6 fw-bold mb-0">Section 6A: Who It Serves (Role Tabs)</h2>
                <div class="small text-muted">Role switcher tabs for Homebuyers, NRI Investors, and Channel Partners.</div>
              </div>
            </div>
            <button type="button" class="adv-btn-ghost" onclick="addRoleRow()"><i class="fa-solid fa-plus"></i> Add Role</button>
          </div>

          <div class="row g-3 mb-4">
            <div class="col-md-4">
              <label class="form-label">Eyebrow</label>
              <input type="text" name="roles_eyebrow" class="form-control" value="{{ old('roles_eyebrow', $ai->roles_eyebrow ?? 'TAILORED FOR EVERY STAKEHOLDER') }}">
            </div>
            <div class="col-md-8">
              <label class="form-label">Section Title</label>
              <input type="text" name="roles_title" class="form-control" value="{{ old('roles_title', $ai->roles_title ?? 'Who ACEE Inclusive Serves') }}">
            </div>
          </div>

          <div id="rolesWrap" class="row g-3">
            @foreach ($roles as $idx => $role)
              <div class="col-md-6 role-row">
                <div class="adv-subcard">
                  <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="badge bg-dark">Role #{{ $idx + 1 }}</span>
                    <button type="button" class="btn btn-sm text-danger p-0" onclick="this.closest('.role-row').remove()"><i class="fa-solid fa-trash-can"></i> Remove</button>
                  </div>
                  <div class="row g-2">
                    <div class="col-md-6">
                      <label class="form-label">Tab Label</label>
                      <input type="text" name="roles[{{ $idx }}][tab_label]" class="form-control form-control-sm" value="{{ $role['tab_label'] ?? '' }}">
                    </div>
                    <div class="col-md-6">
                      <label class="form-label">Icon</label>
                      <select name="roles[{{ $idx }}][icon]" class="form-select form-select-sm">
                        @foreach ($iconChoices as $ic => $lbl)
                          <option value="{{ $ic }}" {{ ($role['icon'] ?? '') === $ic ? 'selected' : '' }}>{{ $lbl }}</option>
                        @endforeach
                      </select>
                    </div>
                    <div class="col-md-6">
                      <label class="form-label">Title</label>
                      <input type="text" name="roles[{{ $idx }}][title]" class="form-control form-control-sm" value="{{ $role['title'] ?? '' }}">
                    </div>
                    <div class="col-md-6">
                      <label class="form-label">Subtitle</label>
                      <input type="text" name="roles[{{ $idx }}][subtitle]" class="form-control form-control-sm" value="{{ $role['subtitle'] ?? '' }}">
                    </div>
                    <div class="col-12">
                      <label class="form-label">Description</label>
                      <textarea name="roles[{{ $idx }}][desc]" rows="2" class="form-control form-control-sm">{{ $role['desc'] ?? '' }}</textarea>
                    </div>
                  </div>
                </div>
              </div>
            @endforeach
          </div>
        </div>
      </div>

      <!-- TAB 5: PROMISE & DOWNLOAD CTA -->
      <div class="tab-pane fade" id="aiTabCta" role="tabpanel">
        <div class="adv-card mb-4">
          <div class="adv-card-head">
            <div class="d-flex align-items-center gap-3">
              <div class="adv-card-icon"><i class="fa-solid fa-handshake"></i></div>
              <div>
                <h2 class="h6 fw-bold mb-0">Section 6B: Our Promise</h2>
                <div class="small text-muted">Promise statement, bullet points, quote, and action link.</div>
              </div>
            </div>
            <button type="button" class="adv-btn-ghost" onclick="addStringRow('promisePointsWrap', 'promise_points', 'Promise bullet point...')"><i class="fa-solid fa-plus"></i> Add Point</button>
          </div>

          <div class="row g-3 mb-3">
            <div class="col-md-4">
              <label class="form-label">Eyebrow</label>
              <input type="text" name="promise_eyebrow" class="form-control" value="{{ old('promise_eyebrow', $ai->promise_eyebrow ?? 'THE ACE INFRA PROMISE') }}">
            </div>
            <div class="col-md-8">
              <label class="form-label">Section Title</label>
              <input type="text" name="promise_title" class="form-control" value="{{ old('promise_title', $ai->promise_title ?? 'Clarity That Outlasts Possession') }}">
            </div>
            <div class="col-12">
              <label class="form-label">Quote / Commitment Callout</label>
              <textarea name="promise_quote" rows="2" class="form-control">{{ old('promise_quote', $ai->promise_quote ?? 'A plot is more than coordinates on a map — it is a generational asset. ACEE Inclusive keeps your record intact for decades.') }}</textarea>
            </div>
            <div class="col-md-6">
              <label class="form-label">Button Text</label>
              <input type="text" name="promise_btn_text" class="form-control" value="{{ old('promise_btn_text', $ai->promise_btn_text ?? 'Explore Live Projects') }}">
            </div>
            <div class="col-md-6">
              <label class="form-label">Button URL</label>
              <input type="text" name="promise_btn_url" class="form-control" value="{{ old('promise_btn_url', $ai->promise_btn_url ?? '/projects') }}">
            </div>
          </div>

          <label class="form-label">Promise Bullet Points</label>
          <div id="promisePointsWrap" class="row g-2">
            @foreach ($promisePoints as $pt)
              <div class="col-12 string-row">
                <div class="input-group input-group-sm">
                  <input type="text" name="promise_points[]" class="form-control" value="{{ $pt }}">
                  <button type="button" class="btn btn-outline-danger" onclick="this.closest('.string-row').remove()"><i class="fa-solid fa-xmark"></i></button>
                </div>
              </div>
            @endforeach
          </div>
        </div>

        <div class="adv-card">
          <div class="adv-card-head">
            <div class="d-flex align-items-center gap-3">
              <div class="adv-card-icon"><i class="fa-solid fa-download"></i></div>
              <div>
                <h2 class="h6 fw-bold mb-0">Section 7: Download App CTA</h2>
                <div class="small text-muted">Bottom download call-to-action, Play Store &amp; App Store links.</div>
              </div>
            </div>
          </div>

          <div class="row g-3">
            <div class="col-md-4">
              <label class="form-label">Eyebrow</label>
              <input type="text" name="dl_eyebrow" class="form-control" value="{{ old('dl_eyebrow', $ai->dl_eyebrow ?? 'GET THE APP') }}">
            </div>
            <div class="col-md-5">
              <label class="form-label">CTA Title</label>
              <input type="text" name="dl_title" class="form-control" value="{{ old('dl_title', $ai->dl_title ?? 'Download ACEE Inclusive Today') }}">
            </div>
            <div class="col-md-3">
              <label class="form-label">Status Badge</label>
              <input type="text" name="dl_badge" class="form-control" value="{{ old('dl_badge', $ai->dl_badge ?? 'iOS & Android') }}">
            </div>
            <div class="col-12">
              <label class="form-label">Description</label>
              <textarea name="dl_desc" rows="2" class="form-control">{{ old('dl_desc', $ai->dl_desc ?? 'Carry your ACEE ID, verified plot documents, and live registry milestones wherever you go.') }}</textarea>
            </div>
            <div class="col-md-6">
              <label class="form-label">Primary Button Text</label>
              <input type="text" name="dl_btn_text" class="form-control" value="{{ old('dl_btn_text', $ai->dl_btn_text ?? 'Request Early Access') }}">
            </div>
            <div class="col-md-6">
              <label class="form-label">Primary Button URL</label>
              <input type="text" name="dl_btn_url" class="form-control" value="{{ old('dl_btn_url', $ai->dl_btn_url ?? '/contact') }}">
            </div>
            <div class="col-md-6">
              <label class="form-label">Google Play Store URL</label>
              <input type="text" name="dl_play_url" class="form-control" value="{{ old('dl_play_url', $ai->dl_play_url ?? '') }}" placeholder="https://play.google.com/store/apps/...">
            </div>
            <div class="col-md-6">
              <label class="form-label">Apple App Store URL</label>
              <input type="text" name="dl_store_url" class="form-control" value="{{ old('dl_store_url', $ai->dl_store_url ?? '') }}" placeholder="https://apps.apple.com/...">
            </div>
          </div>
        </div>
      </div>
    </div>
  </form>
@endsection

@push('scripts')
  <script>
    const aiIconOptions = @json($iconChoices);
    function buildIconOptions(selected = '') {
      return Object.entries(aiIconOptions).map(([val, label]) =>
        `<option value="${val}" ${val === selected ? 'selected' : ''}>${label}</option>`
      ).join('');
    }

    function addStringRow(wrapId, name, placeholder) {
      const wrap = document.getElementById(wrapId);
      const colClass = wrapId === 'gapBadgesWrap' ? 'col-md-4' : 'col-12';
      const div = document.createElement('div');
      div.className = `${colClass} string-row`;
      div.innerHTML = `
        <div class="input-group input-group-sm">
          <input type="text" name="${name}[]" class="form-control" placeholder="${placeholder}">
          <button type="button" class="btn btn-outline-danger" onclick="this.closest('.string-row').remove()"><i class="fa-solid fa-xmark"></i></button>
        </div>`;
      wrap.appendChild(div);
    }

    let gapIdx = {{ count($gapItems) }};
    function addGapItemRow() {
      const idx = gapIdx++;
      const div = document.createElement('div');
      div.className = 'col-md-6 gap-item-row';
      div.innerHTML = `
        <div class="adv-subcard">
          <div class="d-flex justify-content-between align-items-center mb-2">
            <span class="badge bg-dark">New Card</span>
            <button type="button" class="btn btn-sm text-danger p-0" onclick="this.closest('.gap-item-row').remove()"><i class="fa-solid fa-trash-can"></i> Remove</button>
          </div>
          <div class="row g-2">
            <div class="col-md-5"><label class="form-label">Icon</label><select name="gap_items[${idx}][icon]" class="form-select form-select-sm">${buildIconOptions()}</select></div>
            <div class="col-md-7"><label class="form-label">Title</label><input type="text" name="gap_items[${idx}][title]" class="form-control form-control-sm"></div>
          </div>
        </div>`;
      document.getElementById('gapItemsWrap').appendChild(div);
    }

    let idIdx = {{ count($idPillars) }};
    function addIdPillarRow() {
      const idx = idIdx++;
      const div = document.createElement('div');
      div.className = 'col-md-6 id-pillar-row';
      div.innerHTML = `
        <div class="adv-subcard">
          <div class="d-flex justify-content-between align-items-center mb-2">
            <span class="badge bg-dark">New Pillar</span>
            <button type="button" class="btn btn-sm text-danger p-0" onclick="this.closest('.id-pillar-row').remove()"><i class="fa-solid fa-trash-can"></i> Remove</button>
          </div>
          <div class="row g-2">
            <div class="col-md-5"><label class="form-label">Icon</label><select name="id_pillars[${idx}][icon]" class="form-select form-select-sm">${buildIconOptions()}</select></div>
            <div class="col-md-7"><label class="form-label">Title</label><input type="text" name="id_pillars[${idx}][title]" class="form-control form-control-sm"></div>
            <div class="col-12"><label class="form-label">Description</label><textarea name="id_pillars[${idx}][desc]" rows="2" class="form-control form-control-sm"></textarea></div>
          </div>
        </div>`;
      document.getElementById('idPillarsWrap').appendChild(div);
    }

    let stageIdx = {{ count($stages) }};
    function addStageRow() {
      const idx = stageIdx++;
      const div = document.createElement('div');
      div.className = 'col-md-6 stage-row';
      div.innerHTML = `
        <div class="adv-subcard">
          <div class="d-flex justify-content-between align-items-center mb-2">
            <span class="badge bg-dark">New Stage</span>
            <button type="button" class="btn btn-sm text-danger p-0" onclick="this.closest('.stage-row').remove()"><i class="fa-solid fa-trash-can"></i> Remove</button>
          </div>
          <div class="mb-2"><label class="form-label">Title</label><input type="text" name="stages[${idx}][title]" class="form-control form-control-sm"></div>
          <div><label class="form-label">Description</label><textarea name="stages[${idx}][desc]" rows="2" class="form-control form-control-sm"></textarea></div>
        </div>`;
      document.getElementById('stagesWrap').appendChild(div);
    }

    let hwIdx = {{ count($hwSteps) }};
    function addHwStepRow() {
      const idx = hwIdx++;
      const div = document.createElement('div');
      div.className = 'col-md-4 hw-step-row';
      div.innerHTML = `
        <div class="adv-subcard">
          <div class="d-flex justify-content-between align-items-center mb-2">
            <span class="badge bg-dark">New Step</span>
            <button type="button" class="btn btn-sm text-danger p-0" onclick="this.closest('.hw-step-row').remove()"><i class="fa-solid fa-trash-can"></i> Remove</button>
          </div>
          <div class="mb-2"><label class="form-label">Icon</label><select name="hw_steps[${idx}][icon]" class="form-select form-select-sm">${buildIconOptions()}</select></div>
          <div class="mb-2"><label class="form-label">Title</label><input type="text" name="hw_steps[${idx}][title]" class="form-control form-control-sm"></div>
          <div><label class="form-label">Description</label><textarea name="hw_steps[${idx}][desc]" rows="2" class="form-control form-control-sm"></textarea></div>
        </div>`;
      document.getElementById('hwStepsWrap').appendChild(div);
    }

    let appIdx = {{ count($appFeatures) }};
    function addAppFeatureRow() {
      const idx = appIdx++;
      const div = document.createElement('div');
      div.className = 'col-md-6 app-feature-row';
      div.innerHTML = `
        <div class="adv-subcard">
          <div class="d-flex justify-content-between align-items-center mb-2">
            <span class="badge bg-dark">New Module</span>
            <button type="button" class="btn btn-sm text-danger p-0" onclick="this.closest('.app-feature-row').remove()"><i class="fa-solid fa-trash-can"></i> Remove</button>
          </div>
          <div class="row g-2">
            <div class="col-md-6"><label class="form-label">Tab Label</label><input type="text" name="app_features[${idx}][tab_label]" class="form-control form-control-sm"></div>
            <div class="col-md-6"><label class="form-label">Icon</label><select name="app_features[${idx}][icon]" class="form-select form-select-sm">${buildIconOptions()}</select></div>
            <div class="col-md-7"><label class="form-label">Module Title</label><input type="text" name="app_features[${idx}][module_title]" class="form-control form-control-sm"></div>
            <div class="col-md-5"><label class="form-label">Status Badge</label><input type="text" name="app_features[${idx}][badge]" class="form-control form-control-sm"></div>
            <div class="col-12"><label class="form-label">Description</label><textarea name="app_features[${idx}][desc]" rows="2" class="form-control form-control-sm"></textarea></div>
            <div class="col-12"><label class="form-label">Footer Note</label><input type="text" name="app_features[${idx}][foot]" class="form-control form-control-sm"></div>
          </div>
        </div>`;
      document.getElementById('appFeaturesWrap').appendChild(div);
    }

    let trustIdx = {{ count($trustItems) }};
    function addTrustItemRow() {
      const idx = trustIdx++;
      const div = document.createElement('div');
      div.className = 'col-md-6 trust-item-row';
      div.innerHTML = `
        <div class="adv-subcard">
          <div class="d-flex justify-content-between align-items-center mb-2">
            <span class="badge bg-dark">New Trust Card</span>
            <button type="button" class="btn btn-sm text-danger p-0" onclick="this.closest('.trust-item-row').remove()"><i class="fa-solid fa-trash-can"></i> Remove</button>
          </div>
          <div class="row g-2">
            <div class="col-md-5"><label class="form-label">Icon</label><select name="trust_items[${idx}][icon]" class="form-select form-select-sm">${buildIconOptions()}</select></div>
            <div class="col-md-7"><label class="form-label">Title</label><input type="text" name="trust_items[${idx}][title]" class="form-control form-control-sm"></div>
            <div class="col-12"><label class="form-label">Description</label><textarea name="trust_items[${idx}][desc]" rows="2" class="form-control form-control-sm"></textarea></div>
          </div>
        </div>`;
      document.getElementById('trustItemsWrap').appendChild(div);
    }

    let roleIdx = {{ count($roles) }};
    function addRoleRow() {
      const idx = roleIdx++;
      const div = document.createElement('div');
      div.className = 'col-md-6 role-row';
      div.innerHTML = `
        <div class="adv-subcard">
          <div class="d-flex justify-content-between align-items-center mb-2">
            <span class="badge bg-dark">New Role</span>
            <button type="button" class="btn btn-sm text-danger p-0" onclick="this.closest('.role-row').remove()"><i class="fa-solid fa-trash-can"></i> Remove</button>
          </div>
          <div class="row g-2">
            <div class="col-md-6"><label class="form-label">Tab Label</label><input type="text" name="roles[${idx}][tab_label]" class="form-control form-control-sm"></div>
            <div class="col-md-6"><label class="form-label">Icon</label><select name="roles[${idx}][icon]" class="form-select form-select-sm">${buildIconOptions()}</select></div>
            <div class="col-md-6"><label class="form-label">Title</label><input type="text" name="roles[${idx}][title]" class="form-control form-control-sm"></div>
            <div class="col-md-6"><label class="form-label">Subtitle</label><input type="text" name="roles[${idx}][subtitle]" class="form-control form-control-sm"></div>
            <div class="col-12"><label class="form-label">Description</label><textarea name="roles[${idx}][desc]" rows="2" class="form-control form-control-sm"></textarea></div>
          </div>
        </div>`;
      document.getElementById('rolesWrap').appendChild(div);
    }
  </script>
@endpush
