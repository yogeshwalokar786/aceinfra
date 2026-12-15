<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Admin Dashboard — Ace Infra Private Limited</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
</head>
<body style="background:#18191c; color:#ffffff; min-height:100vh; font-family:'Inter',system-ui,sans-serif;">
  <nav class="border-bottom py-3" style="border-color:rgba(255,255,255,0.1)!important; background:#202227;">
    <div class="container d-flex align-items-center justify-content-between">
      <div class="d-flex align-items-center gap-3">
        <img src="{{ asset('assets/img/Ace-logo.webp') }}" alt="Ace Infra" style="height:36px; width:auto;" />
        <span class="badge text-dark" style="background:#c9a227;">Admin Panel</span>
      </div>
      <div class="d-flex align-items-center gap-3">
        <span class="small text-white-50 d-none d-sm-inline">{{ session('admin_email') }}</span>
        <form method="POST" action="{{ route('admin.logout') }}" class="m-0">
          @csrf
          <button type="submit" class="btn btn-sm btn-outline-light">Logout <i class="fa-solid fa-right-from-bracket ms-1"></i></button>
        </form>
      </div>
    </div>
  </nav>

  <main class="container py-5">
    <div class="p-4 rounded-4" style="background:#202227; border:1px solid rgba(255,255,255,0.1);">
      <div class="small text-uppercase fw-bold mb-1" style="color:#c9a227; letter-spacing:0.1em;">Welcome Back</div>
      <h1 class="h3 fw-bold mb-2">{{ session('admin_name') }}</h1>
      <p class="text-white-50 mb-4">You are signed in as <strong>{{ session('admin_role') }}</strong>.</p>
      <a href="{{ route('home') }}" class="btn fw-semibold" style="background:#c9a227; color:#18191c;">View Live Website</a>
    </div>
  </main>
</body>
</html>
