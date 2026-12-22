@extends('layouts.app')

@section('title', 'NRI Corner — Ace Infra Private Limited')
@section('meta_description', 'Dedicated NRI desk for FEMA-compliant, clear-title residential plotted layouts in Nagpur with Power of Attorney registration and video site tours.')

@section('content')
  @include('partials.page-hero', [
    'pageKey' => 'nri-corner',
    'defaultBreadcrumb' => 'NRI Corner',
    'defaultTitle' => 'Global <span>NRI Investment</span> Desk',
    'defaultSubtitle' => 'Acquire 100% clear-title residential plots in Nagpur from anywhere in the world — with FEMA-compliant banking, live drone & video tours, and Power of Attorney registration support.',
  ])

  <!-- Why NRI Investors Trust Ace Infra (White) -->
  <section class="sec-pad">
    <div class="container">
      <div class="row align-items-end mb-5">
        <div class="col-lg-6">
          <div class="eyebrow">NRI Advantage</div>
          <h2 class="sec-title mb-lg-0">Built for <span>overseas clarity &amp; trust</span></h2>
        </div>
        <div class="col-lg-5 offset-lg-1">
          <p class="mb-0">Over 400+ NRI families across the UAE, USA, UK, Singapore, and Australia hold clear-title plots across our Nagpur townships.</p>
        </div>
      </div>

      <div class="cap-grid">
        <div class="cap-item">
          <div class="cap-icon-row"><span class="cap-icon"><i class="fa-solid fa-earth-americas"></i></span><span class="cap-num">01</span></div>
          <h3>FEMA &amp; RBI Compliant</h3>
          <p>Seamless NRE / NRO / FCNR inward remittance guidance with transparent documentation and direct sale deeds.</p>
        </div>
        <div class="cap-item">
          <div class="cap-icon-row"><span class="cap-icon"><i class="fa-solid fa-file-signature"></i></span><span class="cap-num">02</span></div>
          <h3>PoA Registration</h3>
          <p>End-to-end assistance for Indian Embassy attested Power of Attorney so your family can register locally.</p>
        </div>
        <div class="cap-item">
          <div class="cap-icon-row"><span class="cap-icon"><i class="fa-solid fa-video"></i></span><span class="cap-num">03</span></div>
          <h3>Live Video Walkthroughs</h3>
          <p>Real-time WhatsApp / Zoom site tours showing your exact plot number, boundary pillars, and road width.</p>
        </div>
        <div class="cap-item">
          <div class="cap-icon-row"><span class="cap-icon"><i class="fa-solid fa-file-shield"></i></span><span class="cap-num">04</span></div>
          <h3>30-Year Legal Dossier</h3>
          <p>Complete digital 7/12 extracts, Town Planning sanction, and mother deeds shared upfront before booking.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- 4-Step Remote Buying Process (Dark) -->
  <section class="sec-pad" style="background: #18191c; color: #ffffff;">
    <div class="container">
      <div class="row align-items-end mb-5">
        <div class="col-lg-6">
          <div class="eyebrow" style="color: #c9a227;">Remote Execution</div>
          <h2 class="sec-title text-white mb-lg-0">How NRIs invest in <span>4 simple steps</span></h2>
        </div>
        <div class="col-lg-5 offset-lg-1">
          <p class="mb-0" style="color: rgba(255,255,255,0.72);">A dedicated NRI relationship officer coordinates every legal, banking, and sub-registrar milestone for you.</p>
        </div>
      </div>

      <div class="row gy-4">
        <div class="col-lg-3 col-md-6">
          <div class="p-4 rounded-4 h-100" style="background:#202227; border:1px solid rgba(255,255,255,0.08);">
            <span class="d-inline-block fw-bold mb-3" style="color:#c9a227;">01 / TOUR</span>
            <h3 class="h5 text-white fw-bold">Live Video Site Visit</h3>
            <p class="small mb-0" style="color:rgba(255,255,255,0.7);">Inspect Amrutsiddhi’s roads, open spaces, and available plot dimensions live with our Nagpur advisor.</p>
          </div>
        </div>
        <div class="col-lg-3 col-md-6">
          <div class="p-4 rounded-4 h-100" style="background:#202227; border:1px solid rgba(255,255,255,0.08);">
            <span class="d-inline-block fw-bold mb-3" style="color:#c9a227;">02 / AUDIT</span>
            <h3 class="h5 text-white fw-bold">Digital Legal Review</h3>
            <p class="small mb-0" style="color:rgba(255,255,255,0.7);">Receive scanned 30-year title reports, Town Planning sanction, and Khasra extracts for independent review.</p>
          </div>
        </div>
        <div class="col-lg-3 col-md-6">
          <div class="p-4 rounded-4 h-100" style="background:#202227; border:1px solid rgba(255,255,255,0.08);">
            <span class="d-inline-block fw-bold mb-3" style="color:#c9a227;">03 / REMIT</span>
            <h3 class="h5 text-white fw-bold">NRE / NRO &amp; PoA</h3>
            <p class="small mb-0" style="color:rgba(255,255,255,0.7);">Complete booking via NRE/NRO transfer or pre-approved NRI bank loan and share embassy-attested PoA.</p>
          </div>
        </div>
        <div class="col-lg-3 col-md-6">
          <div class="p-4 rounded-4 h-100" style="background:#202227; border:1px solid rgba(255,255,255,0.08);">
            <span class="d-inline-block fw-bold mb-3" style="color:#c9a227;">04 / DEED</span>
            <h3 class="h5 text-white fw-bold">Registry &amp; Demarcation</h3>
            <p class="small mb-0" style="color:rgba(255,255,255,0.7);">Sub-registrar sale deed execution, 7/12 mutation update, and physical plot demarcation with photo proof.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Zero-Travel Online & PoA Registry Process (Maharashtra IGR) -->
  <section class="sec-pad" style="background: var(--c-surface); border-bottom: 1px solid var(--c-border);">
    <div class="container">
      <div class="row align-items-end mb-5 gy-3">
        <div class="col-lg-6">
          <div class="eyebrow">No India Visit Required</div>
          <h2 class="sec-title mb-lg-0">100% Remote &amp; <span>Online Registry Process</span></h2>
        </div>
        <div class="col-lg-5 offset-lg-1">
          <p class="mb-0">Under Maharashtra's IGR &amp; GRAS digital framework, NRIs can legally book, pay stamp duty online, and complete plot registration from abroad without travelling to India.</p>
        </div>
      </div>

      <div class="row g-4">
        <div class="col-lg-3 col-md-6">
          <div class="p-4 rounded-4 bg-white h-100 border" style="border-color: var(--c-border) !important;">
            <div class="d-flex align-items-center justify-content-between mb-3">
              <span class="cap-icon"><i class="fa-solid fa-laptop-file"></i></span>
              <span class="cap-num">STEP 01</span>
            </div>
            <h3 class="h5 fw-bold mb-2">Online Booking &amp; KYC</h3>
            <p class="small text-muted mb-0">Verify 30-year title deeds, 7/12 extracts, and TP sanctions digitally. Reserve your plot from abroad via NRE/NRO transfer and e-KYC.</p>
          </div>
        </div>

        <div class="col-lg-3 col-md-6">
          <div class="p-4 rounded-4 bg-white h-100 border" style="border-color: var(--c-border) !important;">
            <div class="d-flex align-items-center justify-content-between mb-3">
              <span class="cap-icon"><i class="fa-solid fa-stamp"></i></span>
              <span class="cap-num">STEP 02</span>
            </div>
            <h3 class="h5 fw-bold mb-2">Embassy / Apostille PoA</h3>
            <p class="small text-muted mb-0">Sign a Special Power of Attorney (SPA) for a trusted representative in India and get it Apostilled (US/UK/EU) or Indian Embassy attested (UAE/Gulf).</p>
          </div>
        </div>

        <div class="col-lg-3 col-md-6">
          <div class="p-4 rounded-4 bg-white h-100 border" style="border-color: var(--c-border) !important;">
            <div class="d-flex align-items-center justify-content-between mb-3">
              <span class="cap-icon"><i class="fa-solid fa-credit-card"></i></span>
              <span class="cap-num">STEP 03</span>
            </div>
            <h3 class="h5 fw-bold mb-2">IGR &amp; GRAS Online Payment</h3>
            <p class="small text-muted mb-0">Our legal desk handles PoA adjudication, Public Data Entry (PDE) on IGR Maharashtra, online GRAS stamp duty payment, and SRO slot booking.</p>
          </div>
        </div>

        <div class="col-lg-3 col-md-6">
          <div class="p-4 rounded-4 bg-white h-100 border" style="border-color: var(--c-border) !important;">
            <div class="d-flex align-items-center justify-content-between mb-3">
              <span class="cap-icon"><i class="fa-solid fa-file-circle-check"></i></span>
              <span class="cap-num">STEP 04</span>
            </div>
            <h3 class="h5 fw-bold mb-2">Digital Index II &amp; 7/12</h3>
            <p class="small text-muted mb-0">Your PoA holder completes Sub-Registrar biometrics on your behalf. Receive your registered Sale Deed, online Index II, and 7/12 mutation digitally.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- NRI Documentation & Banking Checklist (White) -->
  <section class="sec-pad">
    <div class="container">
      <div class="row g-4 align-items-stretch">
        <div class="col-lg-6">
          <div class="p-4 p-lg-5 rounded-4 h-100" style="background: var(--c-surface); border: 1px solid var(--c-border);">
            <div class="eyebrow">Required Documents</div>
            <h2 class="sec-title fs-3 mb-4">NRI <span>Documentation Checklist</span></h2>
            <ul class="list-unstyled d-grid gap-3 mb-0">
              <li class="d-flex align-items-start gap-3"><i class="fa-solid fa-circle-check text-warning mt-1"></i><span><strong>Valid Passport &amp; Visa / OCI / PIO Card:</strong> Self-attested copy for KYC &amp; registration.</span></li>
              <li class="d-flex align-items-start gap-3"><i class="fa-solid fa-circle-check text-warning mt-1"></i><span><strong>Indian PAN Card:</strong> Mandatory for property registration in Maharashtra.</span></li>
              <li class="d-flex align-items-start gap-3"><i class="fa-solid fa-circle-check text-warning mt-1"></i><span><strong>NRE / NRO Bank Account:</strong> For compliant booking payments and stamp duty.</span></li>
              <li class="d-flex align-items-start gap-3"><i class="fa-solid fa-circle-check text-warning mt-1"></i><span><strong>Power of Attorney (If not visiting):</strong> Attested by the Indian Embassy / Consulate.</span></li>
            </ul>
          </div>
        </div>

        <div class="col-lg-6">
          <div class="p-4 p-lg-5 rounded-4 h-100 d-flex flex-column justify-content-between" style="background: #18191c; color: #ffffff;">
            <div>
              <div class="eyebrow" style="color:#c9a227;">Direct NRI Advisory</div>
              <h2 class="sec-title text-white fs-3 mb-3">Speak with our <span>NRI Desk</span></h2>
              <p class="mb-4" style="color: rgba(255,255,255,0.74);">Schedule a WhatsApp video tour of Amrutsiddhi or request the Town Planning sanction &amp; 30-year legal title pack directly.</p>
            </div>

            <div class="d-flex flex-wrap gap-3">
              <a href="https://wa.me/918446915896?text=Hello%20Ace%20Infra%20NRI%20Desk%2C%20I%20would%20like%20details%20about%20NRI%20plot%20investment." target="_blank" rel="noopener noreferrer" class="slick-btn gold">
                <i class="fa-brands fa-whatsapp"></i> WhatsApp NRI Desk
              </a>
              <a href="tel:+918446915896" class="slick-btn white">
                <i class="fa-solid fa-phone"></i> +91 84469 15896
              </a>
              <a href="mailto:aceeinfrapvtltd@gmail.com" class="slick-btn white">
                <i class="fa-regular fa-envelope"></i> Email Advisory
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
@endsection
