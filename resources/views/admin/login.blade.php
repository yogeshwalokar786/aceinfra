<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Admin Portal — Ace Infra Private Limited</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
  <style>
    * { box-sizing: border-box; }
    body {
      margin: 0;
      min-height: 100vh;
      background: #0b0c10;
      color: #f8fafc;
      font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
      display: grid;
      grid-template-columns: 1.05fr 1fr;
    }
    .adv-brand-pane {
      position: relative;
      padding: 48px;
      background: radial-gradient(circle at 18% 20%, rgba(201, 162, 39, 0.16), transparent 52%),
                  radial-gradient(circle at 82% 85%, rgba(201, 162, 39, 0.08), transparent 48%),
                  #0f1117;
      border-right: 1px solid rgba(255, 255, 255, 0.07);
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      overflow: hidden;
    }
    .adv-brand-pane::before {
      content: "";
      position: absolute;
      inset: 0;
      background-image: radial-gradient(rgba(255, 255, 255, 0.06) 1px, transparent 1px);
      background-size: 24px 24px;
      pointer-events: none;
    }
    .adv-brand-top, .adv-brand-mid, .adv-brand-foot {
      position: relative;
      z-index: 1;
    }
    .adv-logo {
      height: 44px;
      width: auto;
      object-fit: contain;
    }
    .adv-pill {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 6px 14px;
      border-radius: 999px;
      background: rgba(201, 162, 39, 0.12);
      border: 1px solid rgba(201, 162, 39, 0.3);
      color: #e5c158;
      font-size: 11.5px;
      font-weight: 700;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      margin-bottom: 18px;
    }
    .adv-brand-mid h1 {
      font-size: clamp(28px, 3vw, 40px);
      font-weight: 800;
      line-height: 1.18;
      letter-spacing: -0.02em;
      margin-bottom: 14px;
    }
    .adv-brand-mid h1 span {
      color: #c9a227;
    }
    .adv-brand-mid p {
      font-size: 15px;
      line-height: 1.7;
      color: #94a3b8;
      max-width: 440px;
      margin: 0;
    }
    .adv-brand-foot {
      display: flex;
      align-items: center;
      gap: 20px;
      font-size: 12.5px;
      color: #64748b;
    }
    .adv-brand-foot span i {
      color: #c9a227;
      margin-right: 6px;
    }

    .adv-form-pane {
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 36px 24px;
      background: #0b0c10;
    }
    .adv-card {
      width: 100%;
      max-width: 420px;
      background: linear-gradient(180deg, rgba(255, 255, 255, 0.04) 0%, rgba(255, 255, 255, 0.015) 100%);
      border: 1px solid rgba(255, 255, 255, 0.1);
      border-radius: 20px;
      padding: 38px 34px;
      box-shadow: 0 30px 70px rgba(0, 0, 0, 0.55);
      backdrop-filter: blur(16px);
    }
    .adv-card-head h2 {
      font-size: 24px;
      font-weight: 800;
      letter-spacing: -0.01em;
      margin-bottom: 6px;
    }
    .adv-card-head p {
      font-size: 13.5px;
      color: #94a3b8;
      margin-bottom: 26px;
    }
    .form-label {
      font-size: 12.5px;
      font-weight: 600;
      color: #cbd5e1;
      margin-bottom: 7px;
    }
    .adv-input-wrap {
      position: relative;
    }
    .adv-input-icon {
      position: absolute;
      left: 14px;
      top: 50%;
      transform: translateY(-50%);
      color: #64748b;
      font-size: 14px;
      pointer-events: none;
    }
    .form-control {
      background: #12141c;
      border: 1px solid rgba(255, 255, 255, 0.12);
      color: #ffffff;
      border-radius: 12px;
      padding: 12px 14px 12px 40px;
      font-size: 14px;
      transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }
    .form-control::placeholder {
      color: #475569;
    }
    .form-control:focus {
      background: #141720;
      color: #ffffff;
      border-color: #c9a227;
      box-shadow: 0 0 0 4px rgba(201, 162, 39, 0.15);
    }
    .pass-toggle {
      position: absolute;
      right: 12px;
      top: 50%;
      transform: translateY(-50%);
      background: none;
      border: 0;
      color: #64748b;
      cursor: pointer;
    }
    .pass-toggle:hover {
      color: #c9a227;
    }
    .btn-adv-gold {
      width: 100%;
      padding: 13px 18px;
      border-radius: 12px;
      border: 0;
      background: linear-gradient(135deg, #d4af37 0%, #b58d1e 100%);
      color: #0b0c10;
      font-size: 14px;
      font-weight: 800;
      letter-spacing: 0.01em;
      box-shadow: 0 10px 26px rgba(201, 162, 39, 0.28);
      transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .btn-adv-gold:hover {
      transform: translateY(-1px);
      box-shadow: 0 14px 32px rgba(201, 162, 39, 0.38);
    }
    .adv-back {
      display: inline-flex;
      align-items: center;
      gap: 7px;
      font-size: 12.5px;
      font-weight: 600;
      color: #94a3b8;
      text-decoration: none;
      transition: color 0.2s ease;
    }
    .adv-back:hover {
      color: #c9a227;
    }

    @media (max-width: 991px) {
      body {
        grid-template-columns: 1fr;
      }
      .adv-brand-pane {
        display: none;
      }
    }
  </style>
</head>
<body>
@php
  $site = \App\Models\SiteSetting::current();
  $siteName = $site?->site_name ?: 'Ace Infra Private Limited';
  $brandDarkLogo = asset(!empty($site?->footer_logo) ? $site->footer_logo : (!empty($site?->header_logo) ? $site->header_logo : 'assets/img/Ace-logo.webp'));
  $brandLightLogo = asset(!empty($site?->header_logo) ? $site->header_logo : 'assets/img/Ace-logo.webp');
@endphp
  <section class="adv-brand-pane">
    <div class="adv-brand-top">
      <img src="{{ $brandDarkLogo }}" alt="{{ $siteName }}" class="adv-logo" />
    </div>

    <div class="adv-brand-mid">
      <span class="adv-pill"><i class="fa-solid fa-shield-halved"></i> Executive Admin Portal</span>
      <h1>Manage <span>Ace Infra</span> townships with clarity.</h1>
      <p>Centralized access for Ace Infra Private Limited administration, project operations, and digital asset governance.</p>
    </div>

    <div class="adv-brand-foot">
      <span><i class="fa-solid fa-lock"></i> Bcrypt Protected</span>
      <span><i class="fa-solid fa-server"></i> MySQL Session Auth</span>
    </div>
  </section>

  <section class="adv-form-pane">
    <div class="adv-card">
      <div class="text-center d-lg-none mb-4">
        <img src="{{ $brandLightLogo }}" alt="{{ $siteName }}" style="height:38px;" />
      </div>

      <div class="adv-card-head">
        <h2>Sign in to Portal</h2>
        <p>Enter your administrator credentials to continue.</p>
      </div>

      @if ($errors->any())
        <div class="alert alert-danger py-2 px-3 small mb-3 border-0" style="background:rgba(239,68,68,0.14); color:#fca5a5;" role="alert">
          <i class="fa-solid fa-circle-exclamation me-1"></i> {{ $errors->first() }}
        </div>
      @endif

      <form method="POST" action="{{ route('admin.login.submit') }}" novalidate>
        @csrf
        <div class="mb-3">
          <label for="email" class="form-label">Email Address</label>
          <div class="adv-input-wrap">
            <i class="fa-regular fa-envelope adv-input-icon"></i>
            <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" placeholder="aceeinfrapvtltd@gmail.com" required autofocus />
          </div>
        </div>

        <div class="mb-4">
          <label for="password" class="form-label">Password</label>
          <div class="adv-input-wrap">
            <i class="fa-solid fa-key adv-input-icon"></i>
            <input type="password" class="form-control pe-5" id="password" name="password" placeholder="Enter password" required />
            <button type="button" class="pass-toggle" onclick="var p=document.getElementById('password');p.type=p.type==='password'?'text':'password';" aria-label="Toggle password visibility">
              <i class="fa-regular fa-eye"></i>
            </button>
          </div>
        </div>

        <button type="submit" class="btn-adv-gold">
          Access Dashboard <i class="fa-solid fa-arrow-right ms-1"></i>
        </button>
      </form>

      <div class="text-center mt-4 pt-2">
        <a href="{{ route('home') }}" class="adv-back"><i class="fa-solid fa-arrow-left"></i> Return to Website</a>
      </div>
    </div>
  </section>
</body>
</html>
