<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Sign In — Ace Infra Admin</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@400;600;700;800&display=swap" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
  <style>
    body {
      min-height: 100vh;
      margin: 0;
      background: #f1f5f9;
      color: #1e293b;
      font-family: 'Nunito Sans', system-ui, -apple-system, sans-serif;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      padding: 24px;
    }
    .nova-login-brand {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      margin-bottom: 24px;
      text-decoration: none;
    }
    .nova-login-mark {
      background: #0f172a;
      border-radius: 10px;
      padding: 8px 12px;
      display: inline-flex;
      align-items: center;
    }
    .nova-login-mark img {
      height: 28px;
      width: auto;
      display: block;
    }
    .nova-login-card {
      width: 100%;
      max-width: 400px;
      background: #ffffff;
      border: 1px solid #e2e8f0;
      border-radius: 12px;
      padding: 32px;
      box-shadow: 0 10px 30px rgba(15, 23, 42, 0.06);
    }
    .nova-login-title {
      font-size: 22px;
      font-weight: 800;
      color: #0f172a;
      text-align: center;
      margin-bottom: 6px;
    }
    .nova-login-sub {
      font-size: 13px;
      color: #64748b;
      text-align: center;
      margin-bottom: 24px;
    }
    .form-label {
      font-size: 13px;
      font-weight: 700;
      color: #334155;
      margin-bottom: 6px;
    }
    .form-control {
      border: 1px solid #cbd5e1;
      border-radius: 8px;
      padding: 10px 13px;
      font-size: 14px;
      color: #0f172a;
    }
    .form-control:focus {
      border-color: #0ea5e9;
      box-shadow: 0 0 0 3px rgba(14, 165, 233, 0.15);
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
      color: #64748b;
      cursor: pointer;
    }
    .btn-nova-primary {
      width: 100%;
      padding: 10px 16px;
      border-radius: 8px;
      border: 0;
      background: #0ea5e9;
      color: #ffffff;
      font-size: 14px;
      font-weight: 800;
      transition: background 0.15s ease;
    }
    .btn-nova-primary:hover {
      background: #0284c7;
    }
    .nova-back-link {
      margin-top: 20px;
      font-size: 12.5px;
      font-weight: 700;
      color: #64748b;
      text-decoration: none;
    }
    .nova-back-link:hover {
      color: #0f172a;
    }
  </style>
</head>
<body>
  <a href="{{ route('home') }}" class="nova-login-brand">
    <span class="nova-login-mark"><img src="{{ asset('assets/img/Ace-logo.webp') }}" alt="Ace Infra Private Limited" /></span>
  </a>

  <div class="nova-login-card">
    <h1 class="nova-login-title">Welcome Back!</h1>
    <p class="nova-login-sub">Sign in to Ace Infra Admin</p>

    @if ($errors->any())
      <div class="alert alert-danger py-2 px-3 small mb-3" role="alert">
        {{ $errors->first() }}
      </div>
    @endif

    <form method="POST" action="{{ route('admin.login.submit') }}" novalidate>
      @csrf
      <div class="mb-3">
        <label for="email" class="form-label">Email Address</label>
        <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" placeholder="aceeinfrapvtltd@gmail.com" required autofocus />
      </div>

      <div class="mb-4">
        <label for="password" class="form-label">Password</label>
        <div class="pass-wrap">
          <input type="password" class="form-control pe-5" id="password" name="password" placeholder="••••••••" required />
          <button type="button" class="pass-toggle" onclick="var p=document.getElementById('password');p.type=p.type==='password'?'text':'password';" aria-label="Toggle password visibility">
            <i class="fa-regular fa-eye"></i>
          </button>
        </div>
      </div>

      <button type="submit" class="btn-nova-primary">Log In</button>
    </form>
  </div>

  <a href="{{ route('home') }}" class="nova-back-link">&larr; Back to Website</a>
</body>
</html>
