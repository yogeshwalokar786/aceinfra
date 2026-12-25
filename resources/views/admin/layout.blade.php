@php
  $site = \App\Models\SiteSetting::current();
  $siteName = $site?->site_name ?: 'Ace Infra';
  $adminLogo = asset(!empty($site?->footer_logo) ? $site->footer_logo : (!empty($site?->header_logo) ? $site->header_logo : 'assets/img/Ace-logo.webp'));
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>@yield('title', 'Dashboard') — {{ $siteName }} Admin</title>
  @if (!empty($site?->favicon))
    <link rel="icon" href="{{ asset($site->favicon) }}" />
  @endif
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/cropperjs@1.6.2/dist/cropper.min.css" />
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  @stack('styles')
  <style>
    * { box-sizing: border-box; }
    body {
      margin: 0;
      min-height: 100vh;
      background: #f4f6f9;
      color: #0f172a;
      font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
      display: flex;
    }
    .adv-sidebar {
      width: 264px;
      height: 100vh;
      position: sticky;
      top: 0;
      overflow: hidden;
      background: #0f1117;
      border-right: 1px solid rgba(255, 255, 255, 0.07);
      display: flex;
      flex-direction: column;
      flex-shrink: 0;
    }
    .adv-sidebar-head {
      position: relative;
      height: 86px;
      padding: 0 20px;
      border-bottom: 1px solid rgba(255, 255, 255, 0.06);
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
    }
    .adv-brand-link {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
      text-decoration: none;
    }
    .adv-brand-link img {
      height: 56px;
      max-width: 210px;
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
      min-height: 0;
      overflow-y: auto;
      scrollbar-width: none;
      -ms-overflow-style: none;
      display: flex;
      flex-direction: column;
      gap: 6px;
    }
    .adv-nav::-webkit-scrollbar {
      display: none;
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
    .adv-nav-group-btn {
      width: 100%;
      background: transparent;
      cursor: pointer;
      justify-content: space-between;
    }
    .adv-nav-group-left {
      display: inline-flex;
      align-items: center;
      gap: 12px;
    }
    .adv-nav-caret {
      font-size: 11px !important;
      width: auto !important;
      color: #64748b;
      transition: transform 0.2s ease;
    }
    .adv-nav-group-btn[aria-expanded="true"] .adv-nav-caret {
      transform: rotate(180deg);
      color: #e5c158;
    }
    .adv-subnav {
      display: flex;
      flex-direction: column;
      gap: 3px;
      padding: 4px 0 6px 22px;
      margin-left: 20px;
      border-left: 1px solid rgba(255, 255, 255, 0.08);
    }
    .adv-subnav-link {
      display: block;
      padding: 7px 12px;
      border-radius: 8px;
      color: #94a3b8;
      font-size: 12.5px;
      font-weight: 500;
      text-decoration: none;
      transition: all 0.15s ease;
    }
    .adv-subnav-link:hover {
      color: #ffffff;
      background: rgba(255, 255, 255, 0.04);
    }
    .adv-subnav-link.is-active {
      color: #e5c158;
      font-weight: 700;
      background: rgba(201, 162, 39, 0.1);
    }
    .adv-sidebar-foot {
      padding: 16px;
      border-top: 1px solid rgba(255, 255, 255, 0.06);
      flex-shrink: 0;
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
      background: #f4f6f9;
    }
    .adv-topbar {
      height: 68px;
      padding: 0 28px;
      background: rgba(255, 255, 255, 0.92);
      backdrop-filter: blur(12px);
      border-bottom: 1px solid #e2e8f0;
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
      color: #0f172a;
    }
    .adv-crumb-dot {
      width: 8px;
      height: 8px;
      border-radius: 50%;
      background: #c9a227;
      box-shadow: 0 0 8px rgba(201, 162, 39, 0.55);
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
      border: 1px solid #cbd5e1;
      background: #ffffff;
      color: #334155;
      font-size: 12.5px;
      font-weight: 600;
      text-decoration: none;
      cursor: pointer;
      transition: all 0.2s ease;
    }
    .adv-btn-ghost:hover {
      border-color: #c9a227;
      color: #0f172a;
      background: #fffdf5;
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
    }
    .adv-footer {
      padding: 16px 28px;
      background: #ffffff;
      border-top: 1px solid #e2e8f0;
      font-size: 12px;
      color: #64748b;
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 10px;
    }
    .adv-footer strong { color: #0f172a; font-weight: 700; }
    .adv-panel {
      background: #ffffff;
      border: 1px solid #e2e8f0;
      border-radius: 16px;
      box-shadow: 0 4px 18px rgba(15, 23, 42, 0.04);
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
      border-bottom: 1px solid #e2e8f0;
      background: #f8fafc;
    }
    .adv-table td {
      padding: 14px 18px;
      border-bottom: 1px solid #f1f5f9;
      vertical-align: middle;
      font-size: 13.5px;
      color: #1e293b;
      transition: background 0.15s ease;
    }
    .adv-table tbody tr:hover td {
      background: #fffdf7;
    }
    .adv-table tr:last-child td { border-bottom: 0; }

    /* Polished Form Controls & Modals */
    .modal-content {
      border: 1px solid #e2e8f0 !important;
      border-radius: 18px !important;
      box-shadow: 0 24px 64px rgba(15, 23, 42, 0.18) !important;
      overflow: hidden;
    }
    .modal-header {
      background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
      padding: 18px 24px !important;
    }
    .modal-footer {
      background: #f8fafc;
      padding: 14px 24px !important;
    }
    .form-label,
    .pf-label,
    .st-label,
    .ab-label {
      font-size: 12px !important;
      font-weight: 700 !important;
      letter-spacing: 0.02em;
      color: #1e293b !important;
      margin-bottom: 7px;
      display: block;
    }
    .form-control,
    .form-select {
      background-color: #ffffff;
      border: 1.5px solid #e2e8f0;
      border-radius: 11px;
      padding: 10px 14px;
      font-size: 13.5px;
      font-weight: 500;
      color: #0f172a;
      box-shadow: inset 0 1px 2px rgba(15, 23, 42, 0.03);
      transition: border-color 0.18s ease, box-shadow 0.18s ease, background-color 0.18s ease;
    }
    .form-control::placeholder {
      color: #94a3b8;
      font-weight: 400;
    }
    .form-control:hover,
    .form-select:hover {
      border-color: #cbd5e1;
      box-shadow: 0 2px 6px rgba(15, 23, 42, 0.04);
    }
    .form-control:focus,
    .form-select:focus {
      background-color: #ffffff;
      border-color: #c9a227;
      box-shadow: 0 0 0 4px rgba(201, 162, 39, 0.14), 0 2px 8px rgba(15, 23, 42, 0.04);
      color: #0f172a;
    }
    .form-control[readonly],
    .form-control:disabled {
      background-color: #f8fafc;
      color: #64748b;
    }
    textarea.form-control {
      line-height: 1.55;
    }
    .form-control-sm,
    .form-select-sm {
      padding: 8px 12px;
      font-size: 12.5px;
      border-radius: 9px;
    }
    .input-group-text {
      background-color: #f8fafc;
      border: 1.5px solid #e2e8f0;
      color: #64748b;
      font-size: 12.5px;
      font-weight: 600;
    }
    .input-group > .form-control:first-child,
    .input-group > .input-group-text:first-child {
      border-top-left-radius: 11px;
      border-bottom-left-radius: 11px;
    }
    .input-group-sm > .form-control:first-child,
    .input-group-sm > .input-group-text:first-child {
      border-top-left-radius: 9px;
      border-bottom-left-radius: 9px;
    }
    .input-group > .btn:last-child,
    .input-group > .form-control:last-child {
      border-top-right-radius: 11px;
      border-bottom-right-radius: 11px;
    }
    .input-group-sm > .btn:last-child,
    .input-group-sm > .form-control:last-child {
      border-top-right-radius: 9px;
      border-bottom-right-radius: 9px;
    }
    .form-switch .form-check-input {
      width: 2.5em;
      height: 1.3em;
      cursor: pointer;
      border-color: #cbd5e1;
    }
    .form-check-input:checked {
      background-color: #c9a227;
      border-color: #c9a227;
    }
    .form-check-input:focus {
      box-shadow: 0 0 0 3px rgba(201, 162, 39, 0.2);
      border-color: #c9a227;
    }
    .adv-hero {
      background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
      border-radius: 16px;
      padding: 22px 26px;
      color: #ffffff;
      box-shadow: 0 10px 28px rgba(15, 23, 42, 0.12);
    }
    .adv-eyebrow {
      font-size: 11px;
      font-weight: 700;
      letter-spacing: 0.1em;
      text-transform: uppercase;
      color: #e5c158;
    }
    .adv-tabs {
      background: #ffffff;
      border: 1px solid #e2e8f0;
      border-radius: 14px;
      padding: 6px;
      display: inline-flex;
      flex-wrap: wrap;
      gap: 6px;
      box-shadow: 0 1px 4px rgba(15, 23, 42, 0.03);
    }
    .adv-tabs .nav-link {
      color: #475569;
      font-weight: 600;
      font-size: 13px;
      border-radius: 10px;
      padding: 9px 18px;
      border: none;
      transition: all 0.15s ease;
    }
    .adv-tabs .nav-link:hover { color: #0f172a; background: #f8fafc; }
    .adv-tabs .nav-link.active {
      background: #0f172a;
      color: #ffffff;
      box-shadow: 0 4px 12px rgba(15, 23, 42, 0.16);
    }
    .adv-tabs .nav-link.active i { color: #e5c158; }
    .adv-card {
      background: #ffffff;
      border: 1px solid #e2e8f0;
      border-radius: 16px;
      padding: 22px 24px;
      box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);
    }
    .adv-card-head {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
      padding-bottom: 14px;
      margin-bottom: 18px;
      border-bottom: 1px solid #f1f5f9;
    }
    .adv-card-title {
      font-size: 15px;
      font-weight: 700;
      color: #0f172a;
      margin: 0;
      display: flex;
      align-items: center;
      gap: 9px;
    }
    .adv-card-icon {
      width: 30px;
      height: 30px;
      border-radius: 8px;
      background: rgba(201, 162, 39, 0.12);
      color: #b48a14;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-size: 13px;
    }
    .adv-subcard {
      background: #fafbfc;
      border: 1px solid #e2e8f0;
      border-radius: 12px;
      padding: 16px;
    }
    .adv-btn-gold {
      box-shadow: 0 6px 18px rgba(201, 162, 39, 0.25);
      transition: transform 0.18s ease, box-shadow 0.18s ease;
    }
    .adv-btn-gold:hover {
      transform: translateY(-1px);
      box-shadow: 0 10px 24px rgba(201, 162, 39, 0.35);
      color: #0b0c10;
    }

    /* Global Polished Buttons & Icon Buttons inside Admin Workspace */
    .adv-main .btn:not(.nav-link):not(.btn-close) {
      border-radius: 10px;
      font-weight: 600;
      font-size: 13px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 6px;
      padding: 8px 15px;
      transition: all 0.18s ease;
      line-height: 1.3;
    }
    .adv-main .btn-sm:not(.nav-link) {
      padding: 6px 12px;
      font-size: 12px;
      border-radius: 8px;
    }
    .adv-main .btn-outline-dark {
      border: 1.5px solid #cbd5e1;
      color: #0f172a;
      background: #ffffff;
    }
    .adv-main .btn-outline-dark:hover {
      background: #0f172a;
      border-color: #0f172a;
      color: #e5c158;
      transform: translateY(-1px);
      box-shadow: 0 4px 12px rgba(15, 23, 42, 0.14);
    }
    .adv-main .btn-outline-secondary {
      border: 1.5px solid #e2e8f0;
      color: #475569;
      background: #ffffff;
    }
    .adv-main .btn-outline-secondary:hover {
      background: #f8fafc;
      border-color: #cbd5e1;
      color: #0f172a;
      transform: translateY(-1px);
    }
    .adv-main .btn-outline-danger {
      border: 1.5px solid #fecaca;
      color: #dc2626;
      background: #fff5f5;
    }
    .adv-main .btn-outline-danger:hover {
      background: #dc2626;
      border-color: #dc2626;
      color: #ffffff;
      transform: translateY(-1px);
      box-shadow: 0 4px 12px rgba(220, 38, 38, 0.22);
    }
    .adv-main .btn-dark {
      background: #0f172a;
      border: 1.5px solid #0f172a;
      color: #ffffff;
    }
    .adv-main .btn-dark:hover {
      background: #1e293b;
      border-color: #1e293b;
      color: #e5c158;
      transform: translateY(-1px);
      box-shadow: 0 4px 12px rgba(15, 23, 42, 0.16);
    }
    .adv-main .btn-warning {
      background: linear-gradient(135deg, #d4af37 0%, #b58d1e 100%);
      border: 0;
      color: #0b0c10;
      font-weight: 700;
      box-shadow: 0 4px 12px rgba(201, 162, 39, 0.25);
    }
    .adv-main .btn-warning:hover {
      transform: translateY(-1px);
      box-shadow: 0 8px 18px rgba(201, 162, 39, 0.35);
      color: #0b0c10;
    }
    .adv-main .btn-primary {
      background: #0f172a;
      border: 1.5px solid #0f172a;
      color: #e5c158;
      font-weight: 700;
    }
    .adv-main .btn-primary:hover {
      background: #1e293b;
      border-color: #1e293b;
      color: #f3d778;
      transform: translateY(-1px);
    }
    .adv-main .btn-link,
    .adv-main .btn.p-0 {
      padding: 4px 10px !important;
      border-radius: 7px !important;
      text-decoration: none !important;
      font-size: 12px !important;
      font-weight: 600;
      background: transparent;
      border: 1px solid transparent;
    }
    .adv-main .btn.text-danger.p-0:hover,
    .adv-main .btn-link.text-danger:hover {
      background: #fef2f2;
      border-color: #fecaca;
      color: #b91c1c !important;
    }
    .adv-main .btn.text-secondary.p-0:hover,
    .adv-main .btn-link.text-secondary:hover {
      background: #f1f5f9;
      border-color: #e2e8f0;
      color: #0f172a !important;
    }
    .adv-main .input-group > .btn {
      border-top-left-radius: 0 !important;
      border-bottom-left-radius: 0 !important;
      transform: none !important;
    }
    .adv-main .input-group-sm > .btn {
      padding: 5px 11px;
    }
    .adv-main table .btn-sm {
      min-width: 32px;
      height: 32px;
      padding: 0 9px;
      border-radius: 8px;
    }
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
        <img src="{{ $adminLogo }}" alt="{{ $siteName }}" />
      </a>
      <button type="button" class="btn btn-sm text-secondary d-lg-none p-0 position-absolute" style="right:16px;" onclick="document.getElementById('advSidebar').classList.remove('is-open')" aria-label="Close sidebar">
        <i class="fa-solid fa-xmark"></i>
      </button>
    </div>

    <nav class="adv-nav">
      <div class="adv-nav-label">Overview</div>
      <a href="{{ route('admin.dashboard') }}" class="adv-nav-link {{ request()->routeIs('admin.dashboard') ? 'is-active' : '' }}">
        <i class="fa-solid fa-table-cells-large"></i>
        <span>Dashboard</span>
      </a>

      @php
        $projOpen = request()->routeIs('admin.projects.*');
        $mediaOpen = request()->routeIs('admin.media.*');
        $aboutOpen = request()->routeIs('admin.about.*', 'admin.team.*');
        $pagesOpen = request()->routeIs('admin.hero.*', 'admin.headers.*', 'admin.testimonials.*', 'admin.brands.*', 'admin.policies.*', 'admin.nri.*', 'admin.home.*', 'admin.acee.*');
        $careersOpen = request()->routeIs('admin.careers.*', 'admin.applications.*');
      @endphp

      <div class="adv-nav-label mt-3">Portfolio &amp; Content</div>

      <!-- Projects Dropdown -->
      <div>
        <button type="button" class="adv-nav-link adv-nav-group-btn {{ $projOpen ? 'is-active' : '' }}" data-bs-toggle="collapse" data-bs-target="#navProjects" aria-expanded="{{ $projOpen ? 'true' : 'false' }}">
          <span class="adv-nav-group-left"><i class="fa-solid fa-map-location-dot"></i><span>Projects</span></span>
          <i class="fa-solid fa-chevron-down adv-nav-caret"></i>
        </button>
        <div class="collapse {{ $projOpen ? 'show' : '' }}" id="navProjects">
          <div class="adv-subnav">
            <a href="{{ route('admin.projects.index') }}" class="adv-subnav-link {{ request()->routeIs('admin.projects.index', 'admin.projects.edit') ? 'is-active' : '' }}">All Projects</a>
            <a href="{{ route('admin.projects.create') }}" class="adv-subnav-link {{ request()->routeIs('admin.projects.create') ? 'is-active' : '' }}">Add Project</a>
          </div>
        </div>
      </div>

      <!-- Media & Press Dropdown -->
      <div>
        <button type="button" class="adv-nav-link adv-nav-group-btn {{ $mediaOpen ? 'is-active' : '' }}" data-bs-toggle="collapse" data-bs-target="#navMedia" aria-expanded="{{ $mediaOpen ? 'true' : 'false' }}">
          <span class="adv-nav-group-left"><i class="fa-regular fa-newspaper"></i><span>Media &amp; Press</span></span>
          <i class="fa-solid fa-chevron-down adv-nav-caret"></i>
        </button>
        <div class="collapse {{ $mediaOpen ? 'show' : '' }}" id="navMedia">
          <div class="adv-subnav">
            <a href="{{ route('admin.media.index') }}" class="adv-subnav-link {{ request()->routeIs('admin.media.index', 'admin.media.edit') ? 'is-active' : '' }}">All Media</a>
            <a href="{{ route('admin.media.create') }}" class="adv-subnav-link {{ request()->routeIs('admin.media.create') ? 'is-active' : '' }}">Add Media</a>
          </div>
        </div>
      </div>

      <!-- About & Team Dropdown -->
      <div>
        <button type="button" class="adv-nav-link adv-nav-group-btn {{ $aboutOpen ? 'is-active' : '' }}" data-bs-toggle="collapse" data-bs-target="#navAbout" aria-expanded="{{ $aboutOpen ? 'true' : 'false' }}">
          <span class="adv-nav-group-left"><i class="fa-solid fa-building-columns"></i><span>About &amp; Team</span></span>
          <i class="fa-solid fa-chevron-down adv-nav-caret"></i>
        </button>
        <div class="collapse {{ $aboutOpen ? 'show' : '' }}" id="navAbout">
          <div class="adv-subnav">
            <a href="{{ route('admin.about.index') }}" class="adv-subnav-link {{ request()->routeIs('admin.about.*') ? 'is-active' : '' }}">About Page</a>
            <a href="{{ route('admin.team.index') }}" class="adv-subnav-link {{ request()->routeIs('admin.team.*') ? 'is-active' : '' }}">Director &amp; Team</a>
          </div>
        </div>
      </div>

      <!-- Website Sections Dropdown -->
      <div>
        <button type="button" class="adv-nav-link adv-nav-group-btn {{ $pagesOpen ? 'is-active' : '' }}" data-bs-toggle="collapse" data-bs-target="#navSections" aria-expanded="{{ $pagesOpen ? 'true' : 'false' }}">
          <span class="adv-nav-group-left"><i class="fa-solid fa-layer-group"></i><span>Site Sections</span></span>
          <i class="fa-solid fa-chevron-down adv-nav-caret"></i>
        </button>
        <div class="collapse {{ $pagesOpen ? 'show' : '' }}" id="navSections">
          <div class="adv-subnav">
            <a href="{{ route('admin.home.index') }}" class="adv-subnav-link {{ request()->routeIs('admin.home.*') ? 'is-active' : '' }}">Home Sections</a>
            <a href="{{ route('admin.acee.index') }}" class="adv-subnav-link {{ request()->routeIs('admin.acee.*') ? 'is-active' : '' }}">ACEE Inclusive</a>
            <a href="{{ route('admin.hero.index') }}" class="adv-subnav-link {{ request()->routeIs('admin.hero.*') ? 'is-active' : '' }}">Hero Slider</a>
            <a href="{{ route('admin.headers.index') }}" class="adv-subnav-link {{ request()->routeIs('admin.headers.*') ? 'is-active' : '' }}">Page Headers</a>
            <a href="{{ route('admin.testimonials.index') }}" class="adv-subnav-link {{ request()->routeIs('admin.testimonials.*') ? 'is-active' : '' }}">Testimonials</a>
            <a href="{{ route('admin.brands.index') }}" class="adv-subnav-link {{ request()->routeIs('admin.brands.*') ? 'is-active' : '' }}">Brand Logos</a>
            <a href="{{ route('admin.nri.index') }}" class="adv-subnav-link {{ request()->routeIs('admin.nri.*') ? 'is-active' : '' }}">NRI Corner</a>
            <a href="{{ route('admin.policies.index') }}" class="adv-subnav-link {{ request()->routeIs('admin.policies.*') ? 'is-active' : '' }}">Policy Pages</a>
          </div>
        </div>
      </div>

      <!-- Careers Dropdown -->
      <div>
        <button type="button" class="adv-nav-link adv-nav-group-btn {{ $careersOpen ? 'is-active' : '' }}" data-bs-toggle="collapse" data-bs-target="#navCareers" aria-expanded="{{ $careersOpen ? 'true' : 'false' }}">
          <span class="adv-nav-group-left"><i class="fa-solid fa-briefcase"></i><span>Careers</span></span>
          <i class="fa-solid fa-chevron-down adv-nav-caret"></i>
        </button>
        <div class="collapse {{ $careersOpen ? 'show' : '' }}" id="navCareers">
          <div class="adv-subnav">
            <a href="{{ route('admin.careers.index') }}" class="adv-subnav-link {{ request()->routeIs('admin.careers.*') ? 'is-active' : '' }}">Job Postings</a>
            <a href="{{ route('admin.applications.index') }}" class="adv-subnav-link {{ request()->routeIs('admin.applications.*') ? 'is-active' : '' }}">Applications</a>
          </div>
        </div>
      </div>

      <div class="adv-nav-label mt-3">Marketing &amp; Settings</div>
      <a href="{{ route('admin.tracking.index') }}" class="adv-nav-link {{ request()->routeIs('admin.tracking.*') ? 'is-active' : '' }}">
        <i class="fa-solid fa-chart-line"></i>
        <span>Analytics &amp; Pixels</span>
      </a>
      <a href="{{ route('admin.files.index') }}" class="adv-nav-link {{ request()->routeIs('admin.files.*') ? 'is-active' : '' }}">
        <i class="fa-regular fa-images"></i>
        <span>File Manager</span>
      </a>
      <a href="{{ route('admin.settings.index') }}" class="adv-nav-link {{ request()->routeIs('admin.settings.*') ? 'is-active' : '' }}">
        <i class="fa-solid fa-sliders"></i>
        <span>Site Settings</span>
      </a>
      <a href="{{ route('admin.profile') }}" class="adv-nav-link {{ request()->routeIs('admin.profile*') ? 'is-active' : '' }}">
        <i class="fa-solid fa-user-gear"></i>
        <span>Profile &amp; Password</span>
      </a>
    </nav>

    <div class="adv-sidebar-foot">
      <a href="{{ route('admin.profile') }}" class="adv-user-card text-decoration-none">
        <span class="adv-avatar">{{ strtoupper(substr(session('admin_name', 'AI'), 0, 2)) }}</span>
        <div class="adv-user-meta">
          <strong>{{ session('admin_name', 'Ace Infra Admin') }}</strong>
          <span>{{ session('admin_email') }}</span>
        </div>
      </a>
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

  @include('admin.partials.file-manager-modal')

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/cropperjs@1.6.2/dist/cropper.min.js"></script>
  <script>
    (function () {
      var modalEl = document.getElementById('globalFileManagerModal');
      if (!modalEl) return;

      var csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
      var libPane = document.getElementById('fmLibraryPane');
      var cropPane = document.getElementById('fmCropPane');
      var tabLibBtn = document.getElementById('fmTabLibraryBtn');
      var tabUploadBtn = document.getElementById('fmTabUploadBtn');
      var grid = document.getElementById('fmFilesGrid');
      var fileInput = document.getElementById('fmFileInput');
      var dropZone = document.getElementById('fmDropZone');
      var cropWrap = document.getElementById('fmCropCanvasWrap');
      var cropImg = document.getElementById('fmCropTarget');
      var saveNewBtn = document.getElementById('fmSaveNewBtn');
      var overwriteBtn = document.getElementById('fmOverwriteBtn');
      var folderWrap = document.getElementById('fmFolderSelectWrap');

      var cropper = null;
      var activeCallback = null;
      var editingPath = null;
      var editingName = 'image';
      var flipScaleX = 1;
      var cachedFiles = [];

      function showTab(tab) {
        if (tab === 'upload') {
          libPane.classList.add('d-none');
          cropPane.classList.remove('d-none');
          tabLibBtn.classList.remove('active');
          tabUploadBtn.classList.add('active');
        } else {
          cropPane.classList.add('d-none');
          libPane.classList.remove('d-none');
          tabUploadBtn.classList.remove('active');
          tabLibBtn.classList.add('active');
        }
      }

      function initCropper(src) {
        if (cropper) { cropper.destroy(); cropper = null; }
        cropImg.src = src;
        cropWrap.classList.remove('d-none');
        saveNewBtn.disabled = false;
        flipScaleX = 1;
        cropper = new Cropper(cropImg, {
          viewMode: 1,
          autoCropArea: 0.92,
          responsive: true,
          background: false
        });
      }

      function renderLibrary() {
        var q = (document.getElementById('fmSearchInput')?.value || '').trim().toLowerCase();
        var list = cachedFiles.filter(function (f) {
          return !q || f.name.toLowerCase().includes(q);
        });
        if (!list.length) {
          grid.innerHTML = '<div class="col-12 text-center text-secondary py-4">No images found in this folder.</div>';
          return;
        }
        grid.innerHTML = list.map(function (f) {
          var mediaThumb = f.type === 'video'
            ? '<video src="' + f.url + '" muted style="width:100%;height:100%;object-fit:cover;"></video>'
            : (f.type === 'doc'
              ? '<div class="w-100 h-100 d-flex flex-column align-items-center justify-content-center text-secondary"><i class="fa-regular fa-file-pdf fs-2 text-danger mb-1"></i><span style="font-size:10px;text-transform:uppercase;">' + f.ext + '</span></div>'
              : '<img src="' + f.url + '" alt="' + f.name + '" style="width:100%;height:100%;object-fit:cover;" loading="lazy" />');
          var selectBtn = activeCallback
            ? '<button type="button" class="btn btn-sm btn-warning text-dark fw-bold flex-fill fm-pick-btn" data-path="' + f.path + '" data-url="' + f.url + '">Select</button>'
            : '<button type="button" class="btn btn-sm btn-outline-dark flex-fill" onclick="navigator.clipboard&&navigator.clipboard.writeText(\'' + f.path + '\')">Copy Path</button>';
          var cropBtn = f.croppable
            ? '<button type="button" class="btn btn-sm btn-outline-secondary fm-crop-existing-btn" data-path="' + f.path + '" data-url="' + f.url + '" title="Crop"><i class="fa-solid fa-crop-simple"></i></button>'
            : '';
          return '<div class="col-6 col-md-4 col-lg-3">' +
            '<div class="p-2 rounded-3 h-100 d-flex flex-column" style="background:#f8fafc;border:1px solid #e2e8f0;">' +
              '<div class="rounded-2 overflow-hidden mb-2" style="aspect-ratio:16/10;background:#e2e8f0;">' + mediaThumb + '</div>' +
              '<div class="small fw-semibold text-truncate text-dark mb-1" title="' + f.path + '">' + f.name + '</div>' +
              '<div class="text-secondary mb-2" style="font-size:11px;">' + f.size + '</div>' +
              '<div class="d-flex gap-1 mt-auto">' +
                selectBtn + cropBtn +
                '<button type="button" class="btn btn-sm btn-outline-danger fm-del-btn" data-path="' + f.path + '" title="Delete"><i class="fa-regular fa-trash-can"></i></button>' +
              '</div>' +
            '</div>' +
          '</div>';
        }).join('');

        grid.querySelectorAll('.fm-pick-btn').forEach(function (b) {
          b.addEventListener('click', function () {
            if (activeCallback) {
              activeCallback(b.getAttribute('data-path'), b.getAttribute('data-url'));
            }
            bootstrap.Modal.getOrCreateInstance(modalEl).hide();
          });
        });

        grid.querySelectorAll('.fm-crop-existing-btn').forEach(function (b) {
          b.addEventListener('click', function () {
            window.openFileManagerCrop(b.getAttribute('data-path'), b.getAttribute('data-url'));
          });
        });

        grid.querySelectorAll('.fm-del-btn').forEach(function (b) {
          b.addEventListener('click', function () {
            window.deleteFmFile(b.getAttribute('data-path'), false);
          });
        });
      }

      function loadLibrary() {
        fetch("{{ route('admin.files.list') }}")
          .then(function (r) { return r.json(); })
          .then(function (res) {
            cachedFiles = res.files || [];
            renderLibrary();
          });
      }

      window.deleteFmFile = function (path, reloadPageGrid) {
        if (!confirm('Delete ' + path + '?')) return;
        fetch("{{ route('admin.files.destroy') }}", {
          method: 'DELETE',
          headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf },
          body: JSON.stringify({ path: path })
        }).then(function () {
          loadLibrary();
          if (reloadPageGrid && typeof window.renderPageFileManager === 'function') window.renderPageFileManager();
        });
      };

      window.openFileManager = function (opts) {
        opts = opts || {};
        activeCallback = typeof opts.onSelect === 'function' ? opts.onSelect : null;
        editingPath = null;
        overwriteBtn.classList.add('d-none');
        folderWrap.classList.remove('d-none');
        showTab(opts.tab === 'upload' ? 'upload' : 'library');
        loadLibrary();
        bootstrap.Modal.getOrCreateInstance(modalEl).show();
      };

      window.openFileManagerCrop = function (path, url) {
        editingPath = path;
        editingName = path.split('/').pop().replace(/\.[^.]+$/, '');
        overwriteBtn.classList.remove('d-none');
        folderWrap.classList.add('d-none');
        showTab('upload');
        bootstrap.Modal.getOrCreateInstance(modalEl).show();
        setTimeout(function () { initCropper(url); }, 220);
      };

      tabLibBtn.addEventListener('click', function () { showTab('library'); loadLibrary(); });
      tabUploadBtn.addEventListener('click', function () {
        editingPath = null;
        overwriteBtn.classList.add('d-none');
        folderWrap.classList.remove('d-none');
        showTab('upload');
      });

      document.querySelectorAll('.fm-folder-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
          document.querySelectorAll('.fm-folder-btn').forEach(function (b) {
            b.classList.remove('btn-warning', 'text-dark', 'fw-bold');
            b.classList.add('btn-outline-secondary', 'text-white');
          });
          btn.classList.add('btn-warning', 'text-dark', 'fw-bold');
          btn.classList.remove('btn-outline-secondary', 'text-white');
          renderLibrary();
        });
      });
      document.getElementById('fmSearchInput')?.addEventListener('input', renderLibrary);

      var batchList = document.getElementById('fmBatchList');
      var batchCount = document.getElementById('fmBatchCount');
      var batchNames = document.getElementById('fmBatchNames');
      var uploadBatchBtn = document.getElementById('fmUploadBatchBtn');

      dropZone.addEventListener('click', function () { fileInput.click(); });
      fileInput.addEventListener('change', function () {
        var files = fileInput.files;
        if (!files || !files.length) return;
        editingPath = null;
        overwriteBtn.classList.add('d-none');
        folderWrap.classList.remove('d-none');

        var f0 = files[0];
        var isSingleCroppableImage = files.length === 1 && /\.(jpe?g|png|webp)$/i.test(f0.name);
        if (isSingleCroppableImage) {
          batchList.classList.add('d-none');
          editingName = f0.name.replace(/\.[^.]+$/, '');
          var reader = new FileReader();
          reader.onload = function (ev) { initCropper(ev.target.result); };
          reader.readAsDataURL(f0);
        } else {
          if (cropper) { cropper.destroy(); cropper = null; }
          cropWrap.classList.add('d-none');
          saveNewBtn.disabled = true;
          batchList.classList.remove('d-none');
          batchCount.textContent = files.length + (files.length === 1 ? ' file ready' : ' files ready');
          batchNames.textContent = Array.from(files).map(function (x) { return x.name; }).join(', ');
        }
      });

      uploadBatchBtn?.addEventListener('click', function () {
        var files = fileInput.files;
        if (!files || !files.length) return;
        uploadBatchBtn.disabled = true;
        var fd = new FormData();
        Array.from(files).forEach(function (f) { fd.append('files[]', f); });
        fd.append('folder', document.getElementById('fmTargetFolder').value);

        fetch("{{ route('admin.files.upload.multiple') }}", {
          method: 'POST',
          headers: { 'X-CSRF-TOKEN': csrf },
          body: fd
        })
        .then(function (r) { return r.json(); })
        .then(function (res) {
          uploadBatchBtn.disabled = false;
          if (res.success) {
            batchList.classList.add('d-none');
            fileInput.value = '';
            if (typeof window.renderPageFileManager === 'function') window.renderPageFileManager();
            showTab('library');
            loadLibrary();
          }
        });
      });

      document.querySelectorAll('.fm-ratio-btn').forEach(function (b) {
        b.addEventListener('click', function () {
          document.querySelectorAll('.fm-ratio-btn').forEach(function (x) { x.classList.remove('active'); });
          b.classList.add('active');
          if (cropper) cropper.setAspectRatio(parseFloat(b.getAttribute('data-ratio')));
        });
      });
      document.getElementById('fmRotateLeft')?.addEventListener('click', function () { if (cropper) cropper.rotate(-90); });
      document.getElementById('fmRotateRight')?.addEventListener('click', function () { if (cropper) cropper.rotate(90); });
      document.getElementById('fmFlipX')?.addEventListener('click', function () {
        if (!cropper) return;
        flipScaleX = flipScaleX * -1;
        cropper.scaleX(flipScaleX);
      });
      document.getElementById('fmResetCrop')?.addEventListener('click', function () { if (cropper) cropper.reset(); });

      function submitCropped(mode) {
        if (!cropper) return;
        var canvas = cropper.getCroppedCanvas({ maxWidth: 1600, maxHeight: 1600 });
        if (!canvas) return;
        saveNewBtn.disabled = true;
        overwriteBtn.disabled = true;
        canvas.toBlob(function (blob) {
          var fd = new FormData();
          fd.append('file', blob, (editingName || 'cropped') + '.webp');
          var endpoint = "{{ route('admin.files.upload') }}";
          if (editingPath) {
            endpoint = "{{ route('admin.files.crop') }}";
            fd.append('path', editingPath);
            fd.append('mode', mode);
          } else {
            fd.append('folder', document.getElementById('fmTargetFolder').value);
            fd.append('filename', editingName);
          }
          fetch(endpoint, {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': csrf },
            body: fd
          })
          .then(function (r) { return r.json(); })
          .then(function (res) {
            saveNewBtn.disabled = false;
            overwriteBtn.disabled = false;
            if (res.success) {
              if (typeof window.renderPageFileManager === 'function') window.renderPageFileManager();
              if (activeCallback) {
                activeCallback(res.path, res.url);
                bootstrap.Modal.getOrCreateInstance(modalEl).hide();
              } else {
                showTab('library');
                loadLibrary();
              }
            }
          });
        }, 'image/webp', 0.88);
      }

      saveNewBtn.addEventListener('click', function () { submitCropped('copy'); });
      overwriteBtn.addEventListener('click', function () { submitCropped('overwrite'); });
    })();
  </script>
  @stack('scripts')
</body>
</html>
