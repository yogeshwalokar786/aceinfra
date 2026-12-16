<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Dashboard — Ace Infra Admin</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@400;600;700;800&display=swap" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
  <style>
    * { box-sizing: border-box; }
    body {
      margin: 0;
      min-height: 100vh;
      background: #f1f5f9;
      color: #1e293b;
      font-family: 'Nunito Sans', system-ui, -apple-system, sans-serif;
      display: flex;
    }
    .nova-sidebar {
      width: 244px;
      background: #ffffff;
      border-right: 1px solid #e2e8f0;
      display: flex;
      flex-direction: column;
      flex-shrink: 0;
    }
    .nova-brand {
      height: 64px;
      padding: 0 20px;
      border-bottom: 1px solid #f1f5f9;
      display: flex;
      align-items: center;
      justify-content: space-between;
    }
    .nova-brand-logo {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      text-decoration: none;
    }
    .nova-brand-mark {
      background: #0f172a;
      border-radius: 8px;
      padding: 5px 8px;
      display: inline-flex;
      align-items: center;
    }
    .nova-brand-mark img {
      height: 22px;
      width: auto;
      display: block;
    }
    .nova-brand-text {
      font-size: 13px;
      font-weight: 800;
      color: #0f172a;
      letter-spacing: 0.02em;
    }
    .nova-nav {
      padding: 18px 14px;
      flex: 1;
    }
    .nova-nav-label {
      font-size: 11px;
      font-weight: 800;
      text-transform: uppercase;
      letter-spacing: 0.08em;
      color: #94a3b8;
      padding: 0 10px 8px;
    }
    .nova-nav-link {
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 9px 12px;
      border-radius: 8px;
      background: #f1f5f9;
      color: #0f172a;
      font-size: 13.5px;
      font-weight: 700;
      text-decoration: none;
    }
    .nova-nav-link i {
      color: #c9a227;
      font-size: 14px;
    }
    .nova-sidebar-foot {
      padding: 14px 16px;
      border-top: 1px solid #f1f5f9;
      display: flex;
      align-items: center;
      gap: 10px;
    }
    .nova-avatar {
      width: 34px;
      height: 34px;
      border-radius: 999px;
      background: #0f172a;
      color: #c9a227;
      font-size: 12px;
      font-weight: 800;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
    }
    .nova-user-meta {
      min-width: 0;
    }
    .nova-user-meta strong {
      display: block;
      font-size: 12.5px;
      font-weight: 700;
      color: #0f172a;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }
    .nova-user-meta span {
      display: block;
      font-size: 11px;
      color: #64748b;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }
    .nova-shell {
      flex: 1;
      min-width: 0;
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }
    .nova-topbar {
      height: 64px;
      padding: 0 28px;
      background: #ffffff;
      border-bottom: 1px solid #e2e8f0;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 16px;
    }
    .nova-breadcrumb {
      font-size: 14px;
      font-weight: 800;
      color: #0f172a;
    }
    .nova-logout-btn {
      border: 1px solid #e2e8f0;
      background: #ffffff;
      color: #334155;
      font-size: 12.5px;
      font-weight: 700;
      padding: 7px 14px;
      border-radius: 8px;
      transition: background 0.15s ease, border-color 0.15s ease;
    }
    .nova-logout-btn:hover {
      background: #f8fafc;
      border-color: #cbd5e1;
      color: #0f172a;
    }
    .nova-main {
      flex: 1;
      padding: 28px;
    }
    .nova-footer {
      padding: 16px 28px;
      font-size: 12px;
      color: #64748b;
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 8px;
    }
    .nova-footer a {
      color: #475569;
      text-decoration: none;
      font-weight: 700;
    }
    @media (max-width: 991px) {
      .nova-sidebar {
        position: fixed;
        inset: 0 auto 0 0;
        z-index: 1040;
        transform: translateX(-100%);
        transition: transform 0.25s ease;
        box-shadow: 8px 0 30px rgba(15, 23, 42, 0.12);
      }
      .nova-sidebar.is-open {
        transform: translateX(0);
      }
      .nova-topbar,
      .nova-main,
      .nova-footer {
        padding-left: 18px;
        padding-right: 18px;
      }
    }
  </style>
</head>
<body>
  <aside class="nova-sidebar" id="novaSidebar">
    <div class="nova-brand">
      <a href="{{ route('admin.dashboard') }}" class="nova-brand-logo">
        <span class="nova-brand-mark"><img src="{{ asset('assets/img/Ace-logo.webp') }}" alt="Ace Infra" /></span>
        <span class="nova-brand-text">Ace Admin</span>
      </a>
      <button type="button" class="btn btn-sm d-lg-none p-0 text-secondary" onclick="document.getElementById('novaSidebar').classList.remove('is-open')" aria-label="Close sidebar">
        <i class="fa-solid fa-xmark"></i>
      </button>
    </div>

    <nav class="nova-nav">
      <div class="nova-nav-label">Main</div>
      <a href="{{ route('admin.dashboard') }}" class="nova-nav-link">
        <i class="fa-solid fa-chart-pie"></i>
        <span>Dashboard</span>
      </a>
    </nav>

    <div class="nova-sidebar-foot">
      <span class="nova-avatar">{{ strtoupper(substr(session('admin_name', 'A'), 0, 2)) }}</span>
      <div class="nova-user-meta">
        <strong>{{ session('admin_name', 'Ace Infra Admin') }}</strong>
        <span>{{ session('admin_email') }}</span>
      </div>
    </div>
  </aside>

  <div class="nova-shell">
    <header class="nova-topbar">
      <div class="d-flex align-items-center gap-3">
        <button type="button" class="btn btn-sm btn-outline-secondary d-lg-none" onclick="document.getElementById('novaSidebar').classList.toggle('is-open')" aria-label="Toggle sidebar">
          <i class="fa-solid fa-bars"></i>
        </button>
        <span class="nova-breadcrumb">Dashboard</span>
      </div>

      <form method="POST" action="{{ route('admin.logout') }}" class="m-0">
        @csrf
        <button type="submit" class="nova-logout-btn">
          <i class="fa-solid fa-right-from-bracket me-1"></i> Logout
        </button>
      </form>
    </header>

    <main class="nova-main"></main>

    <footer class="nova-footer">
      <span>&copy; {{ date('Y') }} Ace Infra Private Limited.</span>
      <a href="{{ route('home') }}">View Website &rarr;</a>
    </footer>
  </div>
</body>
</html>
