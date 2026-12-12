@extends('layouts.app')

@section('title', 'Contact Us — Ace Infra Private Limited')

@push('styles')
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
@endpush

@push('scripts')
  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
@endpush

@section('content')
  <!-- Page Hero -->
  <section class="page-hero">
    <div class="container">
      <div class="page-breadcrumb"><a href="{{ route('home') }}">Home</a> <span>/</span> <span class="current">Contact</span></div>
      <h1 class="page-hero-title">Connect with our <span>advisory desk</span></h1>
      <p class="page-hero-sub">Reach our Nagpur corporate headquarters directly by phone, email, or WhatsApp for site visits, legal dossiers, and plot availability.</p>
    </div>
  </section>

  <!-- Quick Direct Action Strip -->
  <section class="sec-pad pb-0">
    <div class="container">
      <div class="row g-3">
        <div class="col-lg-3 col-sm-6">
          <a href="tel:+918446915896" class="contact-quick-card">
            <span class="cq-icon"><i class="fa-solid fa-phone-volume"></i></span>
            <div>
              <span class="cq-label">Call Advisory</span>
              <strong class="cq-val">+91 84469 15896</strong>
            </div>
          </a>
        </div>
        <div class="col-lg-3 col-sm-6">
          <a href="https://wa.me/918446915896?text=Hello%20Ace%20Infra%2C%20I%20would%20like%20to%20schedule%20a%20site%20visit%20and%20get%20plot%20details." target="_blank" rel="noopener" class="contact-quick-card">
            <span class="cq-icon"><i class="fa-brands fa-whatsapp"></i></span>
            <div>
              <span class="cq-label">WhatsApp Desk</span>
              <strong class="cq-val">Instant Brochure &amp; Chat</strong>
            </div>
          </a>
        </div>
        <div class="col-lg-3 col-sm-6">
          <a href="mailto:aceeinfrapvtltd@gmail.com?subject=Plot%20Enquiry%20-%20Ace%20Infra" class="contact-quick-card">
            <span class="cq-icon"><i class="fa-solid fa-envelope-open-text"></i></span>
            <div>
              <span class="cq-label">Official Email</span>
              <strong class="cq-val">aceeinfrapvtltd@gmail.com</strong>
            </div>
          </a>
        </div>
        <div class="col-lg-3 col-sm-6">
          <a href="mailto:aceeinfrapvtltd@gmail.com?subject=NRI%20Desk%20Enquiry%20-%20Ace%20Infra" class="contact-quick-card">
            <span class="cq-icon"><i class="fa-solid fa-globe"></i></span>
            <div>
              <span class="cq-label">NRI Desk Email</span>
              <strong class="cq-val">aceeinfrapvtltd@gmail.com</strong>
            </div>
          </a>
        </div>
      </div>
    </div>
  </section>

  <!-- Corporate Office & Direct Channels -->
  <section class="sec-pad">
    <div class="container">
      <div class="row gy-5 align-items-stretch">
        <div class="col-lg-6">
          <div class="info-panel h-100 d-flex flex-column justify-content-between">
            <div>
              <div class="eyebrow">Corporate Headquarters</div>
              <h3>Ace Infra Private Limited</h3>
              <p class="mb-4">Visit our Nagpur office for one-on-one consultations, title verification reviews, and complimentary chauffeured site tours.</p>

              <div class="info-row">
                <i class="fa-solid fa-location-dot"></i>
                <div>
                  <strong>Office Address</strong>
                  <span>Plot No. 57A, Navjeevan Colony,<br />Wardha Road, Nagpur &ndash; 440015</span>
                </div>
              </div>
              <div class="info-row">
                <i class="fa-solid fa-phone"></i>
                <div>
                  <strong>Direct Phone</strong>
                  <span><a href="tel:+918446915896" class="text-white text-decoration-none">+91 84469 15896</a></span>
                </div>
              </div>
              <div class="info-row">
                <i class="fa-solid fa-envelope"></i>
                <div>
                  <strong>Email Address</strong>
                  <span><a href="mailto:aceeinfrapvtltd@gmail.com" class="text-white text-decoration-none">aceeinfrapvtltd@gmail.com</a></span>
                </div>
              </div>
              <div class="info-row">
                <i class="fa-solid fa-clock"></i>
                <div>
                  <strong>Visiting Hours</strong>
                  <span>Mon &ndash; Sun: 9:30 AM &ndash; 7:00 PM IST</span>
                </div>
              </div>
            </div>

            <div class="d-flex flex-wrap gap-3 mt-4 pt-3 border-top" style="border-color: rgba(255,255,255,0.1) !important;">
              <a href="https://maps.google.com/?q=21.114222,79.073417" target="_blank" rel="noopener" class="slick-btn gold">
                <i class="fa-solid fa-diamond-turn-right"></i> Get Directions
              </a>
              <a href="tel:+918446915896" class="slick-btn white">
                <i class="fa-solid fa-phone"></i> Call Now
              </a>
            </div>
          </div>
        </div>

        <div class="col-lg-6">
          <div class="contact-direct-panel h-100">
            <div class="eyebrow">Direct Assistance</div>
            <h2 class="sec-title mb-3" style="font-size: 32px;">Schedule a visit <span>without waiting</span></h2>
            <p class="mb-4">We believe in instant human connection. Skip lengthy web forms—reach our property advisors directly for live plot availability, legal title papers, and site visit pickups.</p>

            <div class="direct-channel-list">
              <div class="direct-channel-item">
                <div class="dc-num">01</div>
                <div class="dc-body">
                  <h4>Site Visit &amp; Plot Selection</h4>
                  <p>Call or WhatsApp to book a guided layout tour with complimentary pickup across Nagpur.</p>
                </div>
                <a href="tel:+918446915896" class="slick-btn">Call</a>
              </div>

              <div class="direct-channel-item">
                <div class="dc-num">02</div>
                <div class="dc-body">
                  <h4>Legal Dossiers &amp; RERA Sanctions</h4>
                  <p>Request 30-year title deeds, NMRDA/RERA certificates, and CAD layout plans over email.</p>
                </div>
                <a href="mailto:aceeinfrapvtltd@gmail.com?subject=Request%20for%20Legal%20Dossier%20%26%20CAD%20Plan" class="slick-btn">Email</a>
              </div>

              <div class="direct-channel-item">
                <div class="dc-num">03</div>
                <div class="dc-body">
                  <h4>Bank Loans &amp; NRI Investments</h4>
                  <p>Connect on WhatsApp for pre-approved SBI, HDFC &amp; ICICI loan eligibility and POA guidance.</p>
                </div>
                <a href="https://wa.me/918446915896?text=Hello%20Ace%20Infra%2C%20I%20need%20information%20on%20plot%20availability%20and%20bank%20loans." target="_blank" rel="noopener" class="slick-btn gold">WhatsApp</a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Location Map Section -->
  <section class="sec-pad" style="background-color: var(--c-surface); border-top: 1px solid var(--c-border);">
    <div class="container">
      <div class="row align-items-end gy-3 mb-4">
        <div class="col-lg-7">
          <div class="eyebrow">Locate Us</div>
          <h2 class="sec-title mb-0">Visit our <span>Nagpur office</span></h2>
        </div>
        <div class="col-lg-5 text-lg-end">
          <a href="https://maps.google.com/?q=21.114222,79.073417" target="_blank" rel="noopener" class="slick-btn">
            Open in Google Maps <i class="fa-solid fa-arrow-up-right-from-square"></i>
          </a>
        </div>
      </div>

      <div class="map-frame-wrap">
        <div id="aceOfficeMap" class="contact-leaflet-map" aria-label="Ace Infra Private Limited Nagpur Office Map"></div>
        <div class="map-floating-card">
          <div class="map-card-badge"><i class="fa-solid fa-building"></i> Head Office</div>
          <h4>Ace Infra Private Limited</h4>
          <p>Plot No. 57A, Navjeevan Colony, Wardha Road, Nagpur &ndash; 440015</p>
          <a href="https://maps.google.com/?q=21.114222,79.073417" target="_blank" rel="noopener" class="map-dir-link">
            Navigate via Google Maps <i class="fa-solid fa-arrow-right"></i>
          </a>
        </div>
      </div>
    </div>
  </section>
@endsection
