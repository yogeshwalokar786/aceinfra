<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>@yield('title', 'Dashboard') — Ace Infra Admin</title>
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
      display: flex;
    }
    .adv-sidebar {
      width: 264px;
      background: #0f1117;
      border-right: 1px solid rgba(255, 255, 255, 0.07);
      display: flex;
      flex-direction: column;
      flex-shrink: 0;
    }
    .adv-sidebar-head {
      height: 68px;
      padding: 0 22px;
      border-bottom: 1px solid rgba(255, 255, 255, 0.06);
      display: flex;
      align-items: center;
      justify-content: space-between;
    }
    .adv-brand-link {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      text-decoration: none;
    }
    .adv-brand-link img {
      height: 30px;
      width: auto;
      object-fit: contain;
    }
    .adv-brand-tag {
      font-size: 10px;
      font-weight: 800;
      text-transform: uppercase;
      letter-spacing: 0.09em;
      padding: 3px 8px;
      border-radius: 999px;
      background: rgba(201, 162, 39, 0.14);
      color: #e5c158;
      border: 1px solid rgba(201, 162, 39, 0.3);
    }
    .adv-nav {
      padding: 20px 14px;
      flex: 1;
      display: flex;
      flex-direction: column;
      gap: 6px;
    }
    .adv-nav-label {
      font-size: 10.5px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.1em;
      color: #64748b;
      padding: 0 12px 6px;
    }
    .adv-nav-link {
      position: relative;
      display: flex;
      align-items: center;
      gap: 12px;
      padding: 11px 14px;
      border-radius: 12px;
      color: #94a3b8;
      font-size: 13.5px;
      font-weight: 600;
      text-decoration: none;
      border: 1px solid transparent;
      transition: all 0.2s ease;
    }
    .adv-nav-link:hover {
      color: #ffffff;
      background: rgba(255, 255, 255, 0.03);
    }
    .adv-nav-link.is-active {
      background: linear-gradient(90deg, rgba(201, 162, 39, 0.16) 0%, rgba(201, 162, 39, 0.04) 100%);
      border-color: rgba(201, 162, 39, 0.28);
      color: #ffffff;
      font-weight: 700;
    }
    .adv-nav-link.is-active::before {
      content: "";
      position: absolute;
      left: 0;
      top: 8px;
      bottom: 8px;
      width: 3px;
      border-radius: 0 4px 4px 0;
      background: #c9a227;
    }
    .adv-nav-link i {
      width: 18px;
      text-align: center;
      font-size: 14px;
    }
    .adv-nav-link.is-active i {
      color: #c9a227;
    }
    .adv-sidebar-foot {
      padding: 16px;
      border-top: 1px solid rgba(255, 255, 255, 0.06);
    }
    .adv-user-card {
      display: flex;
      align-items: center;
      gap: 11px;
      padding: 10px 12px;
      border-radius: 12px;
      background: rgba(255, 255, 255, 0.03);
      border: 1px solid rgba(255, 255, 255, 0.06);
    }
    .adv-avatar {
      position: relative;
      width: 36px;
      height: 36px;
      border-radius: 10px;
      background: linear-gradient(135deg, #d4af37, #9e7a16);
      color: #0b0c10;
      font-size: 12.5px;
      font-weight: 800;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
    }
    .adv-avatar::after {
      content: "";
      position: absolute;
      right: -2px;
      bottom: -2px;
      width: 9px;
      height: 9px;
      border-radius: 50%;
      background: #22c55e;
      border: 2px solid #0f1117;
    }
    .adv-user-meta { min-width: 0; }
    .adv-user-meta strong {
      display: block;
      font-size: 12.5px;
      font-weight: 700;
      color: #f8fafc;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }
    .adv-user-meta span {
      display: block;
      font-size: 11px;
      color: #64748b;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }
    .adv-shell {
      flex: 1;
      min-width: 0;
      display: flex;
      flex-direction: column;
      min-height: 100vh;
      background: radial-gradient(circle at 85% 0%, rgba(201, 162, 39, 0.06), transparent 40%), #0b0c10;
    }
    .adv-topbar {
      height: 68px;
      padding: 0 28px;
      background: rgba(15, 17, 23, 0.78);
      backdrop-filter: blur(14px);
      border-bottom: 1px solid rgba(255, 255, 255, 0.07);
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 16px;
      position: sticky;
      top: 0;
      z-index: 1020;
    }
    .adv-crumb {
      display: flex;
      align-items: center;
      gap: 10px;
      font-size: 14px;
      font-weight: 700;
      color: #f8fafc;
    }
    .adv-crumb-dot {
      width: 8px;
      height: 8px;
      border-radius: 50%;
      background: #c9a227;
      box-shadow: 0 0 10px rgba(201, 162, 39, 0.7);
    }
    .adv-top-actions {
      display: flex;
      align-items: center;
      gap: 10px;
    }
    .adv-btn-ghost {
      display: inline-flex;
      align-items: center;
      gap: 7px;
      padding: 8px 14px;
      border-radius: 10px;
      border: 1px solid rgba(255, 255, 255, 0.1);
      background: rgba(255, 255, 255, 0.03);
      color: #cbd5e1;
      font-size: 12.5px;
      font-weight: 600;
      text-decoration: none;
      cursor: pointer;
      transition: all 0.2s ease;
    }
    .adv-btn-ghost:hover {
      border-color: rgba(201, 162, 39, 0.45);
      color: #ffffff;
      background: rgba(201, 162, 39, 0.08);
    }
    .adv-btn-gold {
      display: inline-flex;
      align-items: center;
      gap: 7px;
      padding: 9px 16px;
      border-radius: 10px;
      border: 0;
      background: linear-gradient(135deg, #d4af37 0%, #b58d1e 100%);
      color: #0b0c10;
      font-size: 13px;
      font-weight: 800;
      text-decoration: none;
      cursor: pointer;
    }
    .adv-main {
      flex: 1;
      padding: 28px;
      background-image: radial-gradient(rgba(255, 255, 255, 0.035) 1px, transparent 1px);
      background-size: 26px 26px;
    }
    .adv-footer {
      padding: 16px 28px;
      background: rgba(15, 17, 23, 0.6);
      border-top: 1px solid rgba(255, 255, 255, 0.06);
      font-size: 12px;
      color: #64748b;
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 10px;
    }
    .adv-footer strong { color: #cbd5e1; font-weight: 600; }
    .adv-panel {
      background: #0f1117;
      border: 1px solid rgba(255, 255, 255, 0.08);
      border-radius: 16px;
      overflow: hidden;
    }
    .adv-table {
      width: 100%;
      border-collapse: collapse;
    }
    .adv-table th {
      font-size: 11px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.08em;
      color: #64748b;
      padding: 14px 18px;
      border-bottom: 1px solid rgba(255, 255, 255, 0.07);
      background: rgba(255, 255, 255, 0.015);
    }
    .adv-table td {
      padding: 14px 18px;
      border-bottom: 1px solid rgba(255, 255, 255, 0.05);
      vertical-align: middle;
      font-size: 13.5px;
      color: #e2e8f0;
    }
    .adv-table tr:last-child td { border-bottom: 0; }
    @media (max-width: 991px) {
      .adv-sidebar {
        position: fixed;
        inset: 0 auto 0 0;
        z-index: 1040;
        transform: translateX(-100%);
        transition: transform 0.25s ease;
        box-shadow: 16px 0 40px rgba(0, 0, 0, 0.65);
      }
      .adv-sidebar.is-open { transform: translateX(0); }
      .adv-topbar, .adv-main, .adv-footer { padding-left: 18px; padding-right: 18px; }
    }
  </style>
</head>
<body>
  <aside class="adv-sidebar" id="advSidebar">
    <div class="adv-sidebar-head">
      <a href="{{ route('admin.dashboard') }}" class="adv-brand-link">
        <img src="{{ asset('assets/img/Ace-logo.webp') }}" alt="Ace Infra" />
        <span class="adv-brand-tag">Admin</span>
      </a>
      <button type="button" class="btn btn-sm text-secondary d-lg-none p-0" onclick="document.getElementById('advSidebar').classList.remove('is-open')" aria-label="Close sidebar">
        <i class="fa-solid fa-xmark"></i>
      </button>
    </div>

    <nav class="adv-nav">
      <div class="adv-nav-label">Workspace</div>
      <a href="{{ route('admin.dashboard') }}" class="adv-nav-link {{ request()->routeIs('admin.dashboard') ? 'is-active' : '' }}">
        <i class="fa-solid fa-table-cells-large"></i>
        <span>Dashboard</span>
      </a>
      <a href="{{ route('admin.media.index') }}" class="adv-nav-link {{ request()->routeIs('admin.media.*') ? 'is-active' : '' }}">
        <i class="fa-regular fa-newspaper"></i>
        <span>Media &amp; Press</span>
      </a>
    </nav>

    <div class="adv-sidebar-foot">
      <div class="adv-user-card">
        <span class="adv-avatar">{{ strtoupper(substr(session('admin_name', 'AI'), 0, 2)) }}</span>
        <div class="adv-user-meta">
          <strong>{{ session('admin_name', 'Ace Infra Admin') }}</strong>
          <span>{{ session('admin_email') }}</span>
        </div>
      </div>
    </div>
  </aside>

  <div class="adv-shell">
    <header class="adv-topbar">
      <div class="d-flex align-items-center gap-3">
        <button type="button" class="adv-btn-ghost d-lg-none px-2 py-1" onclick="document.getElementById('advSidebar').classList.toggle('is-open')" aria-label="Toggle sidebar">
          <i class="fa-solid fa-bars"></i>
        </button>
        <div class="adv-crumb">
          <span class="adv-crumb-dot"></span>
          <span>@yield('page_title', 'Dashboard')</span>
        </div>
      </div>

      <div class="adv-top-actions">
        <a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer" class="adv-btn-ghost d-none d-sm-inline-flex">
          <i class="fa-solid fa-arrow-up-right-from-square"></i> Live Site
        </a>
        <form method="POST" action="{{ route('admin.logout') }}" class="m-0">
          @csrf
          <button type="submit" class="adv-btn-ghost">
            <i class="fa-solid fa-right-from-bracket"></i> Sign Out
          </button>
        </form>
      </div>
    </header>

    <main class="adv-main">
      @yield('content')
    </main>

    <footer class="adv-footer">
      <span>&copy; {{ date('Y') }} <strong>Ace Infra Private Limited</strong>. Executive Admin.</span>
      <span>Secure Session Active</span>
    </footer>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  @stack('scripts')
</body>
</html>
