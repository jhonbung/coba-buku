<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
  <title>@yield('title', 'Admin Portal — BIANCA VEANA')</title>
  <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,600;0,700;1,600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ file_exists(public_path('css/style.css')) ? filemtime(public_path('css/style.css')) : time() }}">
  <style>
    :root {
      --admin-navy-deep: #0B1424;
      --admin-navy-surface: #111E33;
      --admin-navy-border: rgba(198, 161, 107, 0.25);
      --admin-gold: #C6A16B;
      --admin-gold-light: #EBD4B2;
      --admin-bg: #F8F9FC;
      --admin-text-main: #0F172A;
      --admin-text-muted: #64748B;
      --admin-border-subtle: #E2E8F0;
      --font-body: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
      --font-display: 'Playfair Display', Georgia, serif;
      --sidebar-width: 255px;
    }

    * {
      box-sizing: border-box;
    }

    body {
      background-color: var(--admin-bg);
      color: var(--admin-text-main);
      font-family: var(--font-body);
      min-height: 100vh;
      margin: 0;
      -webkit-font-smoothing: antialiased;
    }

    .admin-layout {
      display: flex;
      min-height: 100vh;
      width: 100%;
    }

    /* LEFT SIDEBAR */
    .admin-sidebar {
      width: var(--sidebar-width);
      min-width: var(--sidebar-width);
      background: var(--admin-navy-deep);
      border-right: 1px solid var(--admin-navy-border);
      color: #F8FAFC;
      display: flex;
      flex-direction: column;
      position: sticky;
      top: 0;
      height: 100vh;
      z-index: 1000;
      box-shadow: 4px 0 24px rgba(5, 11, 20, 0.35);
      transition: transform 0.25s ease;
    }

    /* Sidebar Brand */
    .admin-sidebar-brand {
      padding: 22px 20px 18px;
      display: flex;
      align-items: center;
      gap: 12px;
      border-bottom: 1px solid rgba(255, 255, 255, 0.08);
      text-decoration: none;
      background: rgba(0, 0, 0, 0.15);
    }

    .admin-logo-mark {
      width: 38px;
      height: 38px;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
    }

    .admin-logo-mark img {
      width: 100%;
      height: 100%;
      object-fit: contain;
      filter: drop-shadow(0 2px 6px rgba(198, 161, 107, 0.4));
    }

    .admin-brand-name {
      font-family: var(--font-display);
      font-size: 1.15rem;
      font-weight: 700;
      letter-spacing: 2.5px;
      color: #FFFFFF;
      line-height: 1.1;
      margin: 0;
    }

    .admin-scope-badge {
      display: inline-flex;
      align-items: center;
      gap: 5px;
      font-size: 0.62rem;
      letter-spacing: 1.5px;
      text-transform: uppercase;
      font-weight: 700;
      color: var(--admin-gold);
      margin-top: 3px;
    }

    /* Sidebar Nav Links */
    .admin-sidebar-nav {
      flex: 1;
      padding: 16px 12px;
      overflow-y: auto;
      display: flex;
      flex-direction: column;
      gap: 4px;
    }

    .admin-nav-section-title {
      font-size: 0.68rem;
      letter-spacing: 1.5px;
      text-transform: uppercase;
      font-weight: 700;
      color: #64748B;
      padding: 12px 14px 4px;
    }

    .admin-nav-link {
      display: flex;
      align-items: center;
      gap: 12px;
      padding: 10px 16px;
      border-radius: 8px;
      font-size: 0.86rem;
      font-weight: 600;
      color: #94A3B8;
      text-decoration: none;
      transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
      border: 1px solid transparent;
    }

    .admin-nav-link i {
      font-size: 0.95rem;
      width: 20px;
      text-align: center;
      color: #64748B;
      transition: color 0.2s ease;
    }

    .admin-nav-link:hover {
      color: #FFFFFF;
      background: rgba(255, 255, 255, 0.06);
    }

    .admin-nav-link:hover i {
      color: var(--admin-gold);
    }

    .admin-nav-link.active {
      color: #FFFFFF;
      background: var(--admin-navy-surface);
      border-color: var(--admin-navy-border);
      box-shadow: 0 4px 14px rgba(0, 0, 0, 0.25);
      border-left: 3.5px solid var(--admin-gold);
    }

    .admin-nav-link.active i {
      color: var(--admin-gold);
    }

    /* Sidebar Footer / User section */
    .admin-sidebar-footer {
      padding: 16px;
      border-top: 1px solid rgba(255, 255, 255, 0.08);
      background: rgba(0, 0, 0, 0.2);
      display: flex;
      flex-direction: column;
      gap: 10px;
    }

    .admin-user-card {
      display: flex;
      align-items: center;
      gap: 10px;
      background: rgba(255, 255, 255, 0.05);
      border: 1px solid rgba(255, 255, 255, 0.08);
      padding: 8px 12px;
      border-radius: 8px;
      font-size: 0.8rem;
    }

    .admin-user-avatar {
      width: 32px;
      height: 32px;
      border-radius: 50%;
      background: var(--admin-gold);
      color: var(--admin-navy-deep);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 0.8rem;
      font-weight: 700;
      flex-shrink: 0;
    }

    .admin-user-name {
      font-weight: 600;
      color: #F1F5F9;
      display: block;
      line-height: 1.2;
    }

    .admin-user-role {
      font-size: 0.68rem;
      color: var(--admin-gold);
    }

    .btn-logout-styled {
      background: rgba(239, 68, 68, 0.1);
      border: 1px solid rgba(239, 68, 68, 0.25);
      color: #FCA5A5;
      padding: 8px 14px;
      border-radius: 6px;
      font-size: 0.78rem;
      font-weight: 600;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 6px;
      transition: all 0.2s ease;
      width: 100%;
    }

    .btn-logout-styled:hover {
      background: #EF4444;
      color: #FFFFFF;
      border-color: #EF4444;
    }

    /* MAIN AREA */
    .admin-main-area {
      flex: 1;
      display: flex;
      flex-direction: column;
      min-width: 0;
      background-color: var(--admin-bg);
    }

    /* TOPBAR */
    .admin-topbar {
      height: 64px;
      background: #FFFFFF;
      border-bottom: 1px solid var(--admin-border-subtle);
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 0 36px;
      position: sticky;
      top: 0;
      z-index: 900;
      box-shadow: 0 1px 3px rgba(0, 0, 0, 0.03);
    }

    .btn-sidebar-toggle {
      display: none;
      background: none;
      border: 1px solid #CBD5E1;
      padding: 6px 10px;
      border-radius: 6px;
      color: #334155;
      cursor: pointer;
      font-size: 1rem;
    }

    .btn-view-store {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      font-size: 0.78rem;
      font-weight: 600;
      color: #1E40AF;
      padding: 7px 14px;
      border-radius: 6px;
      background: #EFF6FF;
      border: 1px solid #BFDBFE;
      text-decoration: none;
      transition: all 0.2s ease;
    }

    .btn-view-store:hover {
      background: #DBEAFE;
      color: #1D4ED8;
      transform: translateY(-1px);
    }

    /* Content Area */
    .admin-workspace {
      flex: 1;
      padding: 32px 0 60px;
    }

    .admin-container {
      max-width: 1440px;
      margin: 0 auto;
      padding: 0 36px;
      box-sizing: border-box;
    }

    /* Enhanced Card & Table Styles */
    .admin-card {
      background: #FFFFFF;
      border: 1px solid var(--admin-border-subtle);
      border-radius: 12px;
      box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04), 0 4px 12px rgba(15, 23, 42, 0.03);
      overflow: hidden;
    }

    .admin-table {
      width: 100%;
      border-collapse: collapse;
      font-size: 0.88rem;
      text-align: left;
    }

    .admin-table th {
      background: #F8FAFC;
      color: #475569;
      font-weight: 600;
      font-size: 0.75rem;
      letter-spacing: 0.5px;
      text-transform: uppercase;
      padding: 14px 20px;
      border-bottom: 1px solid var(--admin-border-subtle);
    }

    .admin-table td {
      padding: 16px 20px;
      border-bottom: 1px solid #F1F5F9;
      vertical-align: middle;
      color: #1E293B;
    }

    .admin-table tr:last-child td {
      border-bottom: none;
    }

    .admin-table tr:hover td {
      background-color: #FAFBFD;
    }

    .admin-footer-bar {
      background: #FFFFFF;
      border-top: 1px solid var(--admin-border-subtle);
      color: #64748B;
      font-size: 0.78rem;
      padding: 18px 36px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    /* Responsive Styles for Tablet & Mobile */
    .admin-sidebar-backdrop {
      display: none;
      position: fixed;
      inset: 0;
      background: rgba(11, 20, 36, 0.65);
      backdrop-filter: blur(4px);
      -webkit-backdrop-filter: blur(4px);
      z-index: 998;
      opacity: 0;
      transition: opacity 0.3s ease;
    }

    .btn-sidebar-close {
      display: none;
      background: rgba(255, 255, 255, 0.1);
      border: 1px solid rgba(255, 255, 255, 0.2);
      color: #FFFFFF;
      width: 32px;
      height: 32px;
      border-radius: 50%;
      align-items: center;
      justify-content: center;
      font-size: 0.95rem;
      cursor: pointer;
      transition: all 0.2s ease;
    }
    .btn-sidebar-close:active {
      background: rgba(255, 255, 255, 0.25);
    }

    /* Responsive Grids */
    .admin-stats-grid {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 20px;
      margin-bottom: 32px;
    }

    .admin-category-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
      gap: 20px;
    }

    .orders-revenue-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
      gap: 16px;
      margin-bottom: 24px;
    }

    .ebook-hub-grid {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 24px;
    }

    .admin-split-layout {
      display: grid;
      grid-template-columns: 1.3fr 0.7fr;
      gap: 32px;
      align-items: start;
    }

    .admin-video-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(380px, 1fr));
      gap: 24px;
    }

    .form-row-2col {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 16px;
      margin-bottom: 16px;
    }

    .form-row-3col {
      display: grid;
      grid-template-columns: 1fr 1fr 1fr;
      gap: 14px;
    }

    @media (max-width: 1024px) {
      .btn-sidebar-toggle {
        display: inline-flex;
        align-items: center;
        justify-content: center;
      }
      .admin-sidebar {
        position: fixed;
        left: -280px;
        top: 0;
        bottom: 0;
        z-index: 999;
        box-shadow: 0 0 35px rgba(0, 0, 0, 0.45);
        transition: left 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        width: 270px;
      }
      .admin-sidebar.show {
        left: 0;
      }
      .admin-sidebar-backdrop.show {
        display: block;
        opacity: 1;
      }
      .btn-sidebar-close {
        display: flex;
      }
      .admin-container {
        padding: 0 20px 40px;
      }
      .admin-topbar {
        padding: 0 20px;
      }
      .admin-stats-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 16px;
      }
      .admin-category-grid {
        grid-template-columns: 1fr;
        gap: 16px;
      }
      .ebook-hub-grid {
        grid-template-columns: 1fr !important;
        gap: 16px !important;
      }
      .admin-split-layout {
        grid-template-columns: 1fr !important;
        gap: 24px !important;
      }
    }

    @media (max-width: 768px) {
      .admin-topbar {
        padding: 0 12px;
        height: 56px;
      }
      .admin-breadcrumb-wrap {
        max-width: 140px;
        overflow: hidden;
      }
      .admin-breadcrumb-prefix {
        display: none !important;
      }
      .admin-breadcrumb-title {
        font-size: 0.8rem !important;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        display: block;
      }
      .admin-live-clock {
        display: none !important;
      }
      .btn-view-store {
        padding: 6px 10px !important;
        font-size: 0.72rem !important;
      }
      .btn-view-store-text {
        display: none;
      }
      .admin-container {
        padding: 0 12px 36px;
      }
      .admin-card {
        padding: 16px !important;
      }
      .admin-footer-bar {
        padding: 16px 12px;
        flex-direction: column;
        gap: 8px;
        text-align: center;
      }
    }

    @media (max-width: 640px) {
      .admin-stats-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 10px;
        margin-bottom: 24px;
      }
      .admin-stats-grid .admin-card {
        padding: 12px 14px !important;
        border-radius: 10px;
      }
      .admin-stats-grid .stat-value {
        font-size: 1.25rem !important;
        line-height: 1.2 !important;
      }
      .admin-stats-grid .stat-label {
        font-size: 0.68rem !important;
        letter-spacing: 0 !important;
      }
      .admin-stats-grid .stat-icon {
        width: 32px !important;
        height: 32px !important;
        font-size: 0.85rem !important;
      }
      .admin-stats-grid .stat-subtitle {
        font-size: 0.68rem !important;
        margin-top: 4px !important;
      }
      .orders-revenue-grid {
        grid-template-columns: 1fr;
        gap: 12px;
      }
      .admin-card [style*="grid-template-columns: 1fr 1fr"],
      .admin-card [style*="grid-template-columns: repeat(2, 1fr)"],
      .admin-card [style*="grid-template-columns: repeat(3, 1fr)"],
      .admin-card [style*="grid-template-columns: 1.3fr 0.7fr"] {
        grid-template-columns: 1fr !important;
        gap: 14px !important;
      }
      .admin-video-grid {
        grid-template-columns: 1fr !important;
        gap: 18px !important;
      }
      .form-row-2col,
      .form-row-3col {
        grid-template-columns: 1fr !important;
        gap: 12px !important;
      }
    }

    @media (max-width: 380px) {
      .admin-stats-grid {
        grid-template-columns: 1fr;
      }
    }
  </style>
  @stack('styles')
</head>
<body>

  <!-- ADMIN SIDEBAR BACKDROP ON MOBILE -->
  <div class="admin-sidebar-backdrop" id="adminSidebarBackdrop" onclick="toggleAdminSidebar()"></div>

  <div class="admin-layout">

    <!-- LEFT SIDEBAR -->
    <aside class="admin-sidebar" id="adminSidebar">
      
      <!-- Brand Header -->
      <div style="display: flex; align-items: center; justify-content: space-between; padding-right: 14px;">
        <a href="{{ route('admin.index') }}" class="admin-sidebar-brand" style="flex: 1;">
          <div class="admin-logo-mark">
            <img src="{{ asset('images/logo.png') }}" alt="Bianca Veana Logo">
          </div>
          <div class="admin-title-wrap">
            <h1 class="admin-brand-name">BIANCA VEANA</h1>
            <span class="admin-scope-badge">
              <i class="fa-solid fa-shield-halved"></i> CONTROL CENTER
            </span>
          </div>
        </a>
        <button type="button" class="btn-sidebar-close" onclick="toggleAdminSidebar()" title="Tutup Menu">
          <i class="fa-solid fa-xmark"></i>
        </button>
      </div>

      <!-- Vertical Sidebar Nav Menu -->
      <nav class="admin-sidebar-nav">
        <div class="admin-nav-section-title">Menu Utama</div>

        <a href="{{ route('admin.index') }}" class="admin-nav-link {{ request()->routeIs('admin.index') ? 'active' : '' }}">
          <i class="fa-solid fa-chart-line"></i>
          <span>Ringkasan Toko</span>
        </a>

        @php
          $routeProdCat = isset($product) ? $product->category : request('category');
          $isNovelActive = request()->routeIs('admin.novels*')
            || ((request()->routeIs('admin.products.create') || request()->routeIs('admin.products.edit')) && ($routeProdCat === 'novel' || empty($routeProdCat)));
          $isMerchActive = request()->routeIs('admin.merchandise*')
            || ((request()->routeIs('admin.products.create') || request()->routeIs('admin.products.edit')) && $routeProdCat === 'merchandise');
          $isBundleActive = request()->routeIs('admin.bundles*')
            || ((request()->routeIs('admin.products.create') || request()->routeIs('admin.products.edit')) && $routeProdCat === 'bundle');
        @endphp

        <a href="{{ route('admin.novels.index') }}" class="admin-nav-link {{ $isNovelActive ? 'active' : '' }}">
          <i class="fa-solid fa-book-open"></i>
          <span>Novel Cetak</span>
        </a>

        <a href="{{ route('admin.merchandise.index') }}" class="admin-nav-link {{ $isMerchActive ? 'active' : '' }}">
          <i class="fa-solid fa-gem"></i>
          <span>Merchandise</span>
        </a>

        <a href="{{ route('admin.bundles.index') }}" class="admin-nav-link {{ $isBundleActive ? 'active' : '' }}">
          <i class="fa-solid fa-boxes-packing"></i>
          <span>Paket Bundle</span>
        </a>

        <a href="{{ route('admin.ebook_parts.hub') }}" class="admin-nav-link {{ request()->routeIs('admin.ebook_parts*') || request()->routeIs('admin.products.parts*') ? 'active' : '' }}">
          <i class="fa-solid fa-book-bookmark"></i>
          <span>Serial E-Book</span>
        </a>

        <a href="{{ route('admin.orders') }}" class="admin-nav-link {{ request()->routeIs('admin.orders*') ? 'active' : '' }}">
          <i class="fa-solid fa-receipt"></i>
          <span>Pesanan</span>
        </a>

        <a href="{{ route('admin.coupons.index') }}" class="admin-nav-link {{ request()->routeIs('admin.coupons*') ? 'active' : '' }}">
          <i class="fa-solid fa-ticket"></i>
          <span>Kupon & Diskon</span>
        </a>

        <a href="{{ route('admin.customers.index') }}" class="admin-nav-link {{ request()->routeIs('admin.customers*') ? 'active' : '' }}">
          <i class="fa-solid fa-users"></i>
          <span>Customer</span>
        </a>

        <a href="{{ route('admin.reviews.index') }}" class="admin-nav-link {{ request()->routeIs('admin.reviews*') ? 'active' : '' }}">
          <i class="fa-solid fa-star"></i>
          <span>Ulasan & Rating</span>
        </a>

        <a href="{{ route('admin.chat.index') }}" class="admin-nav-link {{ request()->routeIs('admin.chat*') ? 'active' : '' }}">
          <i class="fa-solid fa-comments"></i>
          <span>Live Chat</span>
        </a>

        <a href="{{ route('admin.videos') }}" class="admin-nav-link {{ request()->routeIs('admin.videos*') ? 'active' : '' }}">
          <i class="fa-solid fa-film"></i>
          <span>Video Teaser</span>
        </a>

        <a href="{{ route('admin.author.edit') }}" class="admin-nav-link {{ request()->routeIs('admin.author*') ? 'active' : '' }}">
          <i class="fa-solid fa-feather-pointed"></i>
          <span>Halaman Penulis</span>
        </a>

        <div class="admin-nav-section-title" style="margin-top: 10px;">Akses Toko</div>

        <a href="{{ route('home') }}" target="_blank" class="admin-nav-link" style="color: #93C5FD;">
          <i class="fa-solid fa-arrow-up-right-from-square" style="color: #60A5FA;"></i>
          <span>Lihat Website Toko</span>
        </a>
      </nav>

      <!-- Sidebar User Profile & Logout -->
      @if(Auth::guard('admin')->check())
        <div class="admin-sidebar-footer">
          <div class="admin-user-card">
            <div class="admin-user-avatar">
              {{ strtoupper(substr(Auth::guard('admin')->user()->name, 0, 1)) }}
            </div>
            <div style="overflow: hidden;">
              <span class="admin-user-name">{{ Auth::guard('admin')->user()->name }}</span>
              <span class="admin-user-role"><i class="fa-solid fa-circle-check"></i> Admin Resmi</span>
            </div>
          </div>

          <form action="{{ route('admin.logout') }}" method="POST" style="margin: 0;">
            @csrf
            <button type="submit" class="btn-logout-styled" title="Keluar dari Panel Admin">
              <i class="fa-solid fa-arrow-right-from-bracket"></i> Keluar
            </button>
          </form>
        </div>
      @endif

    </aside>

    <!-- MAIN AREA (Header + Content + Footer) -->
    <div class="admin-main-area">

      <!-- TOPBAR -->
      <header class="admin-topbar">
        <div style="display: flex; align-items: center; gap: 12px; min-width: 0;">
          <button type="button" class="btn-sidebar-toggle" onclick="toggleAdminSidebar()" title="Toggle Menu">
            <i class="fa-solid fa-bars"></i>
          </button>
          <div class="admin-breadcrumb-wrap" style="display: flex; align-items: center; gap: 8px; font-size: 0.85rem; color: #475569; min-width: 0;">
            <i class="fa-solid fa-house admin-breadcrumb-prefix" style="color: var(--admin-gold); font-size: 0.8rem;"></i>
            <span class="admin-breadcrumb-prefix">Control Center</span>
            <span class="admin-breadcrumb-prefix" style="color: #CBD5E1;">/</span>
            <strong class="admin-breadcrumb-title" style="color: #0F172A;">@yield('title', 'Dashboard')</strong>
          </div>
        </div>

        <div style="display: flex; align-items: center; gap: 12px; flex-shrink: 0;">
          <!-- Live Real-Time Clock WIB -->
          <div class="admin-live-clock" style="display: flex; align-items: center; gap: 8px; background: #F1F5F9; border: 1px solid #CBD5E1; padding: 6px 14px; border-radius: 20px; font-size: 0.78rem; color: #1E293B;" title="Waktu Sinkron Server Indonesia (WIB)">
            <span style="width: 7px; height: 7px; border-radius: 50%; background: #10B981; box-shadow: 0 0 8px #10B981; display: inline-block;"></span>
            <i class="fa-regular fa-clock" style="color: var(--admin-gold);"></i>
            <span id="globalAdminWibClock" style="font-family: monospace; font-size: 0.82rem; font-weight: 700; color: #0F172A;">--:--:-- WIB</span>
          </div>

          <a href="{{ route('home') }}" target="_blank" class="btn-view-store" title="Buka Toko Customer">
            <i class="fa-solid fa-arrow-up-right-from-square"></i>
            <span class="btn-view-store-text">Toko Customer</span>
          </a>
        </div>
      </header>

      <!-- FLASH MESSAGES -->
      @if(session('success'))
        <div style="background: #ECFDF5; border-bottom: 1px solid #A7F3D0; color: #065F46; padding: 12px 36px; font-size: 0.88rem; display: flex; align-items: center; gap: 8px;">
          <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
        </div>
      @endif

      @if(session('warning'))
        <div style="background: #FFFBEB; border-bottom: 1px solid #FDE68A; color: #92400E; padding: 12px 36px; font-size: 0.88rem; display: flex; align-items: center; gap: 8px;">
          <i class="fa-solid fa-triangle-exclamation"></i> {{ session('warning') }}
        </div>
      @endif

      <!-- MAIN WORKSPACE -->
      <main class="admin-workspace">
        @yield('content')
      </main>

      <footer class="admin-footer-bar">
        <div>
          &copy; 2026 <strong>Bianca Veana Universe</strong> — Official Bookstore Management System.
        </div>
        <div style="display: flex; gap: 18px; color: #94A3B8;">
          <span>Versi: 2.5 Sidebar Edition</span>
          <span>Database: Terhubung</span>
        </div>
      </footer>

    </div>

  </div>

  <script>
    function updateGlobalAdminClock() {
      const el = document.getElementById('globalAdminWibClock');
      if (!el) return;
      const now = new Date();
      const timeStr = now.toLocaleTimeString('id-ID', { timeZone: 'Asia/Jakarta', hour12: false });
      el.textContent = timeStr + ' WIB';
    }
    setInterval(updateGlobalAdminClock, 1000);
    updateGlobalAdminClock();

    function toggleAdminSidebar() {
      const s = document.getElementById('adminSidebar');
      const b = document.getElementById('adminSidebarBackdrop');
      if (s) {
        const isOpen = s.classList.toggle('show');
        if (b) {
          if (isOpen) b.classList.add('show');
          else b.classList.remove('show');
        }
      }
    }
  </script>
  @stack('scripts')
</body>
</html>
