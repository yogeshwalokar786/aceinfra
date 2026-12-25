@extends('layouts.app')

@section('title', 'Page Not Found — Ace Infra Private Limited')

@push('styles')
  <style>
    .err-404-wrap {
      position: relative;
      min-height: 78vh;
      display: flex;
      align-items: center;
      background-color: #141518;
      background-image:
        radial-gradient(circle at 18% 22%, rgba(201, 162, 39, 0.14), transparent 46%),
        radial-gradient(circle at 82% 78%, rgba(201, 162, 39, 0.09), transparent 44%),
        linear-gradient(rgba(229, 193, 88, 0.05) 1px, transparent 1px),
        linear-gradient(90deg, rgba(229, 193, 88, 0.05) 1px, transparent 1px);
      background-size: 100% 100%, 100% 100%, 44px 44px, 44px 44px;
      padding: 130px 0 84px;
      overflow: hidden;
      color: #ffffff;
    }
    .err-404-card {
      position: relative;
      background: rgba(255, 255, 255, 0.03);
      border: 1px solid rgba(201, 162, 39, 0.32);
      border-radius: 22px;
      padding: 48px 36px;
      box-shadow: 0 28px 64px rgba(0, 0, 0, 0.38);
      backdrop-filter: blur(8px);
    }
    .err-404-num {
      font-size: clamp(72px, 12vw, 132px);
      font-weight: 800;
      line-height: 0.92;
      letter-spacing: -0.04em;
      background: linear-gradient(135deg, #f3d778 0%, #c9a227 55%, #8b6b14 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      margin-bottom: 14px;
    }
    .err-404-pill {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 6px 14px;
      border-radius: 999px;
      background: rgba(201, 162, 39, 0.14);
      border: 1px solid rgba(201, 162, 39, 0.35);
      color: #e5c158;
      font-size: 11.5px;
      font-weight: 700;
      letter-spacing: 0.1em;
      text-transform: uppercase;
      margin-bottom: 18px;
    }
    .err-404-link {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 10px;
      padding: 13px 16px;
      border-radius: 12px;
      background: rgba(255, 255, 255, 0.04);
      border: 1px solid rgba(255, 255, 255, 0.1);
      color: #f8fafc;
      text-decoration: none;
      font-size: 13.5px;
      font-weight: 600;
      transition: all 0.2s ease;
    }
    .err-404-link:hover {
      border-color: #c9a227;
      background: rgba(201, 162, 39, 0.12);
      color: #e5c158;
      transform: translateY(-2px);
    }
    @media (max-width: 575px) {
      .err-404-card {
        padding: 32px 22px;
      }
    }
  </style>
@endpush

@section('content')
  <section class="err-404-wrap">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-9">
          <div class="err-404-card">
            <div class="row gy-4 align-items-center">
              <div class="col-lg-7">
                <span class="err-404-pill"><i class="fa-solid fa-compass"></i> Error 404</span>
                <div class="err-404-num">404</div>
                <h1 class="h2 fw-bold text-white mb-3">This plot isn't on our map.</h1>
                <p class="mb-4" style="color: rgba(255,255,255,0.74); line-height: 1.7;">
                  The page you're looking for may have been moved, renamed, or is no longer available. Explore our sanctioned layouts or head back to the homepage.
                </p>
                <div class="d-flex flex-wrap gap-3">
                  <a href="{{ route('home') }}" class="slick-btn gold">
                    <i class="fa-solid fa-house"></i> Back to Home
                  </a>
                  <a href="{{ route('projects') }}" class="slick-btn" style="background: rgba(255,255,255,0.08); color: #fff; border: 1px solid rgba(255,255,255,0.2);">
                    View Projects <i class="fa-solid fa-arrow-right"></i>
                  </a>
                </div>
              </div>

              <div class="col-lg-5">
                <div class="p-3 rounded-4" style="background: rgba(0,0,0,0.28); border: 1px solid rgba(255,255,255,0.08);">
                  <div class="small fw-bold text-uppercase mb-3 px-1" style="color: #e5c158; letter-spacing: 0.09em;">Quick Destinations</div>
                  <div class="d-grid gap-2">
                    <a href="{{ route('projects') }}" class="err-404-link">
                      <span><i class="fa-solid fa-building me-2 text-warning"></i> Plotted Layouts</span>
                      <i class="fa-solid fa-chevron-right small"></i>
                    </a>
                    <a href="{{ route('acee.inclusive') }}" class="err-404-link">
                      <span><i class="fa-solid fa-mobile-screen-button me-2 text-warning"></i> ACEE Inclusive App</span>
                      <i class="fa-solid fa-chevron-right small"></i>
                    </a>
                    <a href="{{ route('nri') }}" class="err-404-link">
                      <span><i class="fa-solid fa-earth-americas me-2 text-warning"></i> NRI Corner</span>
                      <i class="fa-solid fa-chevron-right small"></i>
                    </a>
                    <a href="{{ route('contact') }}" class="err-404-link">
                      <span><i class="fa-solid fa-phone me-2 text-warning"></i> Contact Us</span>
                      <i class="fa-solid fa-chevron-right small"></i>
                    </a>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
@endsection
