<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Admin Login — Ace Infra Private Limited</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
  <style>
    body {
      min-height: 100vh;
      margin: 0;
      background: #18191c;
      color: #ffffff;
      font-family: 'Inter', system-ui, -apple-system, sans-serif;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 24px;
    }
    .admin-login-card {
      width: 100%;
      max-width: 420px;
      background: #202227;
      border: 1px solid rgba(255, 255, 255, 0.1);
      border-radius: 18px;
      padding: 36px 32px;
      box-shadow: 0 24px 60px rgba(0, 0, 0, 0.45);
    }
    .admin-logo {
      display: block;
      height: 44px;
      width: auto;
      margin: 0 auto 20px;
      object-fit: contain;
    }
    .admin-eyebrow {
      text-align: center;
      font-size: 11px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.12em;
      color: #c9a227;
      margin-bottom: 6px;
    }
    .admin-title {
      text-align: center;
      font-size: 24px;
      font-weight: 700;
      margin-bottom: 24px;
    }
    .form-label {
      font-size: 12.5px;
      font-weight: 600;
      color: rgba(255, 255, 255, 0.8);
      margin-bottom: 6px;
    }
    .form-control {
      background: #18191c;
      border: 1px solid rgba(255, 255, 255, 0.14);
      color: #ffffff;
      border-radius: 10px;
      padding: 11px 14px;
      font-size: 14px;
    }
    .form-control:focus {
      background: #18191c;
      color: #ffffff;
      border-color: #c9a227;
      box-shadow: 0 0 0 3px rgba(201, 162, 39, 0.18);
    }
    .pass-wrap {
      position: relative;
    }
    .pass-toggle {
      position: absolute;
      right: 12px;
      top: 50%;
      transform: translateY(-50%);
      background: none;
      border: 0;
      color: rgba(255, 255, 255, 0.6);
      cursor: pointer;
    }
    .btn-admin-gold {
      width: 100%;
      padding: 12px 18px;
      border-radius: 10px;
      border: 0;
      background: #c9a227;
      color: #18191c;
      font-weight: 700;
      font-size: 14px;
      transition: opacity 0.2s ease;
    }
    .btn-admin-gold:hover {
      opacity: 0.92;
    }
    .admin-back {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      font-size: 12.5px;
      color: rgba(255, 255, 255, 0.65);
      text-decoration: none;
    }
    .admin-back:hover {
      color: #c9a227;
    }
  </style>
</head>
<body>
  <div class="admin-login-card">
    <img src="{{ asset('assets/img/Ace-logo.webp') }}" alt="Ace Infra Private Limited" class="admin-logo" />
    <div class="admin-eyebrow">Ace Infra Portal</div>
    <h1 class="admin-title">Admin Sign In</h1>

    @if ($errors->any())
      <div class="alert alert-danger py-2 px-3 small mb-3" role="alert">
        {{ $errors->first() }}
      </div>
    @endif

    <form method="POST" action="{{ route('admin.login.submit') }}" novalidate>
      @csrf
      <div class="mb-3">
        <label for="email" class="form-label">Admin Email</label>
        <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" placeholder="aceeinfrapvtltd@gmail.com" required autofocus />
      </div>

      <div class="mb-4">
        <label for="password" class="form-label">Password</label>
        <div class="pass-wrap">
          <input type="password" class="form-control pe-5" id="password" name="password" placeholder="Enter your password" required />
          <button type="button" class="pass-toggle" onclick="var p=document.getElementById('password');p.type=p.type==='password'?'text':'password';" aria-label="Toggle password visibility">
            <i class="fa-regular fa-eye"></i>
          </button>
        </div>
      </div>

      <button type="submit" class="btn-admin-gold">
        Sign In <i class="fa-solid fa-arrow-right ms-1"></i>
      </button>
    </form>

    <div class="text-center mt-4">
      <a href="{{ route('home') }}" class="admin-back"><i class="fa-solid fa-arrow-left"></i> Back to Website</a>
    </div>
  </div>
</body>
</html>
