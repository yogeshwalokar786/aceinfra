<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Admin Dashboard — Ace Infra Private Limited</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
  <style>
    * { box-sizing: border-box; }
    body {
      margin: 0;
      min-height: 100vh;
      background: #18191c;
      color: #ffffff;
      font-family: 'Inter', system-ui, -apple-system, sans-serif;
      display: flex;
    }
    .admin-sidebar {
      width: 240px;
      background: #202227;
      border-right: 1px solid rgba(255, 255, 255, 0.08);
      display: flex;
      flex-direction: column;
      flex-shrink: 0;
    }
    .admin-sidebar-head {
      padding: 18px 20px;
      border-bottom: 1px solid rgba(255, 255, 255, 0.08);
      display: flex;
      align-items: center;
      justify-content: space-between;
    }
    .admin-sidebar-head img {
      height: 34px;
      width: auto;
      object-fit: contain;
    }
    .admin-nav {
      padding: 16px 12px;
      flex: 1;
    }
    .admin-nav-link {
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 10px 14px;
      border-radius: 10px;
      color: #18191c;
      background: #c9a227;
      font-size: 13.5px;
      font-weight: 700;
      text-decoration: none;
    }
    .admin-sidebar-foot {
      padding: 14px 16px;
      border-top: 1px solid rgba(255, 255, 255, 0.08);
      font-size: 12px;
      color: rgba(255, 255, 255, 0.55);
    }
    .admin-shell {
      flex: 1;
      min-width: 0;
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }
    .admin-topbar {
      padding: 14px 24px;
      background: #202227;
      border-bottom: 1px solid rgba(255, 255, 255, 0.08);
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
    }
    .admin-main {
      flex: 1;
      padding: 28px 24px;
    }
    .admin-footer {
      padding: 14px 24px;
      background: #202227;
      border-top: 1px solid rgba(255, 255, 255, 0.08);
      font-size: 12.5px;
      color: rgba(255, 255, 255, 0.55);
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 8px;
    }
    @media (max-width: 991px) {
      .admin-sidebar {
        position: fixed;
        inset: 0 auto 0 0;
        z-index: 1040;
        transform: translateX(-100%);
        transition: transform 0.25s ease;
      }
      .admin-sidebar.is-open {
        transform: translateX(0);
      }
    }
  </style>
</head>
<body>
  <aside class="admin-sidebar" id="adminSidebar">
    <div class="admin-sidebar-head">
      <img src="{{ asset('assets/img/Ace-logo.webp') }}" alt="Ace Infra" />
      <button type="button" class="btn btn-sm text-white d-lg-none p-0" onclick="document.getElementById('adminSidebar').classList.remove('is-open')" aria-label="Close sidebar">
        <i class="fa-solid fa-xmark"></i>
      </button>
    </div>

    <nav class="admin-nav">
      <a href="{{ route('admin.dashboard') }}" class="admin-nav-link">
        <i class="fa-solid fa-gauge-high"></i> Dashboard
      </a>
    </nav>

    <div class="admin-sidebar-foot">
      <div>{{ session('admin_name', 'Admin') }}</div>
      <div class="text-truncate">{{ session('admin_email') }}</div>
    </div>
  </aside>

  <div class="admin-shell">
    <header class="admin-topbar">
      <div class="d-flex align-items-center gap-3">
        <button type="button" class="btn btn-sm btn-outline-light d-lg-none" onclick="document.getElementById('adminSidebar').classList.toggle('is-open')" aria-label="Toggle sidebar">
          <i class="fa-solid fa-bars"></i>
        </button>
        <span class="fw-semibold">Dashboard</span>
      </div>

      <form method="POST" action="{{ route('admin.logout') }}" class="m-0">
        @csrf
        <button type="submit" class="btn btn-sm btn-outline-light">
          Logout <i class="fa-solid fa-right-from-bracket ms-1"></i>
        </button>
      </form>
    </header>

    <main class="admin-main"></main>

    <footer class="admin-footer">
      <span>&copy; {{ date('Y') }} Ace Infra Private Limited. All rights reserved.</span>
      <span>Admin Panel</span>
    </footer>
  </div>
</body>
</html>
