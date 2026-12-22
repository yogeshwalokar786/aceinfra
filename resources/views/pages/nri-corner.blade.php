@extends('layouts.app')

@section('title', 'NRI Corner — Ace Infra Private Limited')
@section('meta_description', 'Dedicated NRI desk for FEMA-compliant, clear-title residential plotted layouts in Nagpur with Power of Attorney registration and video site tours.')

@section('content')
  @php
    $nr = $nri ?? null;
    $site = \App\Models\SiteSetting::current();
    $nPhone = $site->phone ?? '+91 84469 15896';
    $nTel = preg_replace('/[^+\d]/', '', $nPhone) ?: '+918446915896';
    $nWa = preg_replace('/\D/', '', $site->whatsapp ?? '918446915896') ?: '918446915896';
    $nEmail = $site->nri_email ?? ($site->email ?? 'aceeinfrapvtltd@gmail.com');

    $advList = is_array($nr?->advantages) ? $nr->advantages : [
      ['icon' => 'fa-earth-americas', 'title' => 'FEMA & RBI Compliant', 'desc' => 'Seamless NRE / NRO / FCNR inward remittance guidance with transparent documentation and direct sale deeds.'],
      ['icon' => 'fa-file-signature', 'title' => 'PoA Registration', 'desc' => 'End-to-end assistance for Indian Embassy attested Power of Attorney so your family can register locally.'],
      ['icon' => 'fa-video', 'title' => 'Live Video Walkthroughs', 'desc' => 'Real-time WhatsApp / Zoom site tours showing your exact plot number, boundary pillars, and road width.'],
      ['icon' => 'fa-file-shield', 'title' => '30-Year Legal Dossier', 'desc' => 'Complete digital 7/12 extracts, Town Planning sanction, and mother deeds shared upfront before booking.'],
    ];

    $stepsList = is_array($nr?->steps) ? $nr->steps : [
      ['tag' => '01 / TOUR', 'title' => 'Live Video Site Visit', 'desc' => "Inspect Amrutsiddhi's roads, open spaces, and available plot dimensions live with our Nagpur advisor."],
      ['tag' => '02 / AUDIT', 'title' => 'Digital Legal Review', 'desc' => 'Receive scanned 30-year title reports, Town Planning sanction, and Khasra extracts for independent review.'],
      ['tag' => '03 / REMIT', 'title' => 'NRE / NRO & PoA', 'desc' => 'Complete booking via NRE/NRO transfer or pre-approved NRI bank loan and share embassy-attested PoA.'],
      ['tag' => '04 / DEED', 'title' => 'Registry & Demarcation', 'desc' => 'Sub-registrar sale deed execution, 7/12 mutation update, and physical plot demarcation with photo proof.'],
    ];

    $onlineList = is_array($nr?->online_steps) ? $nr->online_steps : [
      ['icon' => 'fa-laptop-file', 'step_label' => 'STEP 01', 'title' => 'Online Booking & KYC', 'desc' => 'Verify 30-year title deeds, 7/12 extracts, and TP sanctions digitally. Reserve your plot from abroad via NRE/NRO transfer and e-KYC.'],
      ['icon' => 'fa-stamp', 'step_label' => 'STEP 02', 'title' => 'Embassy / Apostille PoA', 'desc' => 'Sign a Special Power of Attorney (SPA) for a trusted representative in India and get it Apostilled (US/UK/EU) or Indian Embassy attested (UAE/Gulf).'],
      ['icon' => 'fa-credit-card', 'step_label' => 'STEP 03', 'title' => 'IGR & GRAS Online Payment', 'desc' => 'Our legal desk handles PoA adjudication, Public Data Entry (PDE) on IGR Maharashtra, online GRAS stamp duty payment, and SRO slot booking.'],
      ['icon' => 'fa-file-circle-check', 'step_label' => 'STEP 04', 'title' => 'Digital Index II & 7/12', 'desc' => 'Your PoA holder completes Sub-Registrar biometrics on your behalf. Receive your registered Sale Deed, online Index II, and 7/12 mutation digitally.'],
    ];

    $checkList = is_array($nr?->checklist) ? $nr->checklist : [
      ['label' => 'Valid Passport & Visa / OCI / PIO Card:', 'text' => 'Self-attested copy for KYC & registration.'],
      ['label' => 'Indian PAN Card:', 'text' => 'Mandatory for property registration in Maharashtra.'],
      ['label' => 'NRE / NRO Bank Account:', 'text' => 'For compliant booking payments and stamp duty.'],
      ['label' => 'Power of Attorney (If not visiting):', 'text' => 'Attested by the Indian Embassy / Consulate.'],
    ];
  @endphp

  @include('partials.page-hero', [
    'pageKey' => 'nri-corner',
    'defaultBreadcrumb' => 'NRI Corner',
    'defaultTitle' => 'Global <span>NRI Investment</span> Desk',
    'defaultSubtitle' => 'Acquire 100% clear-title residential plots in Nagpur from anywhere in the world — with FEMA-compliant banking, live drone & video tours, and Power of Attorney registration support.',
  ])

  @if (count($advList))
    <!-- Why NRI Investors Trust Ace Infra (White) -->
    <section class="sec-pad">
      <div class="container">
        <div class="row align-items-end mb-5">
          <div class="col-lg-6">
            <div class="eyebrow">{{ $nr->adv_eyebrow ?? 'NRI Advantage' }}</div>
            <h2 class="sec-title mb-lg-0">{!! $nr->adv_title ?? 'Built for <span>overseas clarity &amp; trust</span>' !!}</h2>
          </div>
          <div class="col-lg-5 offset-lg-1">
            <p class="mb-0">{{ $nr->adv_subtitle ?? 'Over 400+ NRI families across the UAE, USA, UK, Singapore, and Australia hold clear-title plots across our Nagpur townships.' }}</p>
          </div>
        </div>

        <div class="cap-grid">
          @foreach ($advList as $idx => $adv)
            <div class="cap-item">
              <div class="cap-icon-row"><span class="cap-icon"><i class="fa-solid {{ $adv['icon'] ?? 'fa-earth-americas' }}"></i></span><span class="cap-num">{{ str_pad((string)($idx + 1), 2, '0', STR_PAD_LEFT) }}</span></div>
              <h3>{{ $adv['title'] ?? '' }}</h3>
              <p>{{ $adv['desc'] ?? '' }}</p>
            </div>
          @endforeach
        </div>
      </div>
    </section>
  @endif

  @if (count($stepsList))
    <!-- 4-Step Remote Buying Process (Dark) -->
    <section class="sec-pad" style="background: #18191c; color: #ffffff;">
      <div class="container">
        <div class="row align-items-end mb-5">
          <div class="col-lg-6">
            <div class="eyebrow" style="color: #c9a227;">{{ $nr->steps_eyebrow ?? 'Remote Execution' }}</div>
            <h2 class="sec-title text-white mb-lg-0">{!! $nr->steps_title ?? 'How NRIs invest in <span>4 simple steps</span>' !!}</h2>
          </div>
          <div class="col-lg-5 offset-lg-1">
            <p class="mb-0" style="color: rgba(255,255,255,0.72);">{{ $nr->steps_subtitle ?? 'A dedicated NRI relationship officer coordinates every legal, banking, and sub-registrar milestone for you.' }}</p>
          </div>
        </div>

        <div class="row gy-4">
          @foreach ($stepsList as $st)
            <div class="col-lg-3 col-md-6">
              <div class="p-4 rounded-4 h-100" style="background:#202227; border:1px solid rgba(255,255,255,0.08);">
                @if (!empty($st['tag']))
                  <span class="d-inline-block fw-bold mb-3" style="color:#c9a227;">{{ $st['tag'] }}</span>
                @endif
                <h3 class="h5 text-white fw-bold">{{ $st['title'] ?? '' }}</h3>
                <p class="small mb-0" style="color:rgba(255,255,255,0.7);">{{ $st['desc'] ?? '' }}</p>
              </div>
            </div>
          @endforeach
        </div>
      </div>
    </section>
  @endif

  @if (count($onlineList))
    <!-- Zero-Travel Online & PoA Registry Process (Maharashtra IGR) -->
    <section class="sec-pad" style="background: var(--c-surface); border-bottom: 1px solid var(--c-border);">
      <div class="container">
        <div class="row align-items-end mb-5 gy-3">
          <div class="col-lg-6">
            <div class="eyebrow">{{ $nr->online_eyebrow ?? 'No India Visit Required' }}</div>
            <h2 class="sec-title mb-lg-0">{!! $nr->online_title ?? '100% Remote &amp; <span>Online Registry Process</span>' !!}</h2>
          </div>
          <div class="col-lg-5 offset-lg-1">
            <p class="mb-0">{{ $nr->online_subtitle ?? "Under Maharashtra's IGR & GRAS digital framework, NRIs can legally book, pay stamp duty online, and complete plot registration from abroad without travelling to India." }}</p>
          </div>
        </div>

        <div class="row g-4">
          @foreach ($onlineList as $os)
            <div class="col-lg-3 col-md-6">
              <div class="p-4 rounded-4 bg-white h-100 border" style="border-color: var(--c-border) !important;">
                <div class="d-flex align-items-center justify-content-between mb-3">
                  <span class="cap-icon"><i class="fa-solid {{ $os['icon'] ?? 'fa-laptop-file' }}"></i></span>
                  @if (!empty($os['step_label']))<span class="cap-num">{{ $os['step_label'] }}</span>@endif
                </div>
                <h3 class="h5 fw-bold mb-2">{{ $os['title'] ?? '' }}</h3>
                <p class="small text-muted mb-0">{{ $os['desc'] ?? '' }}</p>
              </div>
            </div>
          @endforeach
        </div>
      </div>
    </section>
  @endif

  <!-- NRI Documentation & Banking Checklist (White) -->
  <section class="sec-pad">
    <div class="container">
      <div class="row g-4 align-items-stretch">
        @if (count($checkList))
          <div class="col-lg-6">
            <div class="p-4 p-lg-5 rounded-4 h-100" style="background: var(--c-surface); border: 1px solid var(--c-border);">
              <div class="eyebrow">{{ $nr->docs_eyebrow ?? 'Required Documents' }}</div>
              <h2 class="sec-title fs-3 mb-4">{!! $nr->docs_title ?? 'NRI <span>Documentation Checklist</span>' !!}</h2>
              <ul class="list-unstyled d-grid gap-3 mb-0">
                @foreach ($checkList as $ck)
                  <li class="d-flex align-items-start gap-3">
                    <i class="fa-solid fa-circle-check text-warning mt-1"></i>
                    <span>@if(!empty($ck['label']))<strong>{{ $ck['label'] }}</strong> @endif{{ $ck['text'] ?? '' }}</span>
                  </li>
                @endforeach
              </ul>
            </div>
          </div>
        @endif

        <div class="{{ count($checkList) ? 'col-lg-6' : 'col-12' }}">
          <div class="p-4 p-lg-5 rounded-4 h-100 d-flex flex-column justify-content-between" style="background: #18191c; color: #ffffff;">
            <div>
              <div class="eyebrow" style="color:#c9a227;">{{ $nr->cta_eyebrow ?? 'Direct NRI Advisory' }}</div>
              <h2 class="sec-title text-white fs-3 mb-3">{!! $nr->cta_title ?? 'Speak with our <span>NRI Desk</span>' !!}</h2>
              <p class="mb-4" style="color: rgba(255,255,255,0.74);">{{ $nr->cta_desc ?? 'Schedule a WhatsApp video tour of Amrutsiddhi or request the Town Planning sanction & 30-year legal title pack directly.' }}</p>
            </div>

            <div class="d-flex flex-wrap gap-3">
              @if (($nr->cta_wa_text ?? 'WhatsApp NRI Desk') !== '')
                <a href="https://wa.me/{{ $nWa }}?text=Hello%20Ace%20Infra%20NRI%20Desk%2C%20I%20would%20like%20details%20about%20NRI%20plot%20investment." target="_blank" rel="noopener noreferrer" class="slick-btn gold">
                  <i class="fa-brands fa-whatsapp"></i> {{ $nr->cta_wa_text ?? 'WhatsApp NRI Desk' }}
                </a>
              @endif
              @if (($nr->cta_phone_text ?? $nPhone) !== '')
                <a href="tel:{{ $nTel }}" class="slick-btn white">
                  <i class="fa-solid fa-phone"></i> {{ $nr->cta_phone_text ?? $nPhone }}
                </a>
              @endif
              @if (($nr->cta_email_text ?? 'Email Advisory') !== '')
                <a href="mailto:{{ $nEmail }}" class="slick-btn white">
                  <i class="fa-regular fa-envelope"></i> {{ $nr->cta_email_text ?? 'Email Advisory' }}
                </a>
              @endif
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
@endsection
