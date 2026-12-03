<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sedulur Listrik - Sistem Kasir &amp; Stok</title>
    <style>
        :root {
            --bg-page: #f1f5f9;
            --bg-card: #ffffff;
            --sidebar-bg: #1e293b;
            --sidebar-hover: #334155;
            --primary: #2563eb;
            --primary-hover: #1d4ed8;
            --secondary: #475569;
            --secondary-hover: #334155;
            --success: #16a34a;
            --danger: #dc2626;
            --warning: #d97706;
            --text-main: #0f172a;
            --text-muted: #64748b;
            --border: #e2e8f0;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', system-ui, -apple-system, BlinkMacSystemFont, sans-serif;
            margin: 0;
            background-color: var(--bg-page);
            color: var(--text-main);
            min-height: 100vh;
            line-height: 1.5;
        }

        .app-shell {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 252px;
            flex-shrink: 0;
            background-color: var(--sidebar-bg);
            color: #f8fafc;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: sticky;
            top: 0;
            height: 100vh;
            border-right: 1px solid #0f172a;
            z-index: 1000;
        }

        .sidebar-top {
            display: flex;
            flex-direction: column;
            overflow-y: auto;
            padding: 18px 14px;
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 6px 10px 18px 10px;
            margin-bottom: 12px;
            border-bottom: 1px solid #334155;
            color: #ffffff;
            text-decoration: none;
        }

        .brand-mark {
            width: 36px;
            height: 36px;
            border-radius: 9px;
            background-color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .brand-name {
            font-size: 16px;
            font-weight: 700;
            line-height: 1.2;
        }

        .brand-desc {
            font-size: 11px;
            color: #94a3b8;
            display: block;
            margin-top: 2px;
        }

        .nav-section-label {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.06em;
            color: #64748b;
            padding: 10px 12px 6px 12px;
            text-transform: uppercase;
        }

        .sidebar-nav {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .sidebar-nav a {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #cbd5e1;
            text-decoration: none;
            padding: 10px 12px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 500;
            transition: background-color 0.15s, color 0.15s;
        }

        .sidebar-nav a svg {
            width: 18px;
            height: 18px;
            flex-shrink: 0;
            opacity: 0.85;
        }

        .sidebar-nav a:hover {
            background-color: var(--sidebar-hover);
            color: #ffffff;
        }

        .sidebar-nav a.active {
            background-color: var(--primary);
            color: #ffffff;
            font-weight: 600;
        }

        .sidebar-nav a.active svg {
            opacity: 1;
        }

        .sidebar-footer {
            padding: 14px;
            border-top: 1px solid #334155;
            background-color: #162032;
        }

        .user-box {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            margin-bottom: 10px;
        }

        .user-meta {
            min-width: 0;
        }

        .user-name {
            font-size: 14px;
            font-weight: 600;
            color: #f8fafc;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .user-role {
            font-size: 11px;
            color: #94a3b8;
        }

        .btn-logout {
            background-color: #334155;
            color: #f8fafc;
            border: 1px solid #475569;
            padding: 8px 12px;
            font-size: 13px;
            font-weight: 600;
            border-radius: 8px;
            width: 100%;
            cursor: pointer;
            transition: background-color 0.15s;
        }

        .btn-logout:hover {
            background-color: #475569;
        }

        .main-area {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
        }

        .mobile-topbar {
            display: none;
            background-color: var(--sidebar-bg);
            color: #fff;
            padding: 12px 16px;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid #0f172a;
        }

        .mobile-menu-btn {
            width: auto;
            padding: 7px 12px;
            background-color: #334155;
            color: #fff;
            border: 1px solid #475569;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }

        .sidebar-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.5);
            z-index: 999;
        }

        .wrap {
            width: 100%;
            max-width: 1240px;
            margin: 24px auto;
            padding: 0 24px;
        }

        .page-surface {
            background: var(--bg-card);
            padding: 26px;
            border-radius: 12px;
            border: 1px solid var(--border);
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.05);
        }

        a {
            color: var(--primary);
            text-decoration: none;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 16px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        .page-subtitle {
            margin: 4px 0 0 0;
            color: var(--text-muted);
            font-size: 14px;
        }

        input,
        select,
        button,
        textarea {
            padding: 10px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            width: 100%;
            font-size: 14px;
            font-family: inherit;
            color: var(--text-main);
            background-color: #fff;
            transition: border-color 0.15s, box-shadow 0.15s;
        }

        input:focus,
        select:focus,
        textarea:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
        }

        form .row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
            gap: 16px;
            margin-bottom: 16px;
        }

        .table-responsive {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 12px;
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 8px;
            overflow: hidden;
        }

        th {
            background-color: #f8fafc;
            color: #334155;
            padding: 12px 14px;
            text-align: left;
            font-weight: 600;
            font-size: 13px;
            border-bottom: 2px solid var(--border);
            white-space: nowrap;
        }

        td {
            border-bottom: 1px solid #f1f5f9;
            padding: 12px 14px;
            font-size: 14px;
            vertical-align: middle;
        }

        tbody tr:hover {
            background-color: #f8fafc;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .btn {
            background-color: var(--primary);
            color: #fff;
            border: 1px solid transparent;
            padding: 10px 18px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            transition: background-color 0.15s;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            width: auto;
            text-decoration: none;
            white-space: nowrap;
        }

        .btn:hover {
            background-color: var(--primary-hover);
        }

        .btn-sm {
            padding: 6px 12px;
            font-size: 13px;
        }

        .btn-secondary {
            background-color: var(--secondary);
            color: #fff;
        }

        .btn-secondary:hover {
            background-color: var(--secondary-hover);
        }

        .btn-success {
            background-color: var(--success);
            color: #fff;
        }

        .btn-success:hover {
            background-color: #15803d;
        }

        .btn-danger {
            background-color: var(--danger);
            color: #fff;
        }

        .btn-danger:hover {
            background-color: #b91c1c;
        }

        .btn-warning {
            background-color: #fef3c7;
            color: #92400e;
            border-color: #fde68a;
        }

        .btn-warning:hover {
            background-color: #fde68a;
        }

        .btn-info {
            background-color: #eff6ff;
            color: #1d4ed8;
            border-color: #bfdbfe;
        }

        .btn-info:hover {
            background-color: #dbeafe;
        }

        .btn-light {
            background-color: #ffffff;
            color: var(--text-main);
            border: 1px solid #cbd5e1;
        }

        .btn-light:hover {
            background-color: #f8fafc;
        }

        .flex {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        h2 {
            color: var(--text-main);
            margin: 0;
            font-size: 24px;
            font-weight: 700;
        }

        h3 {
            color: var(--text-main);
            margin-top: 24px;
            margin-bottom: 12px;
            font-size: 17px;
            font-weight: 600;
        }

        label {
            display: block;
            margin-bottom: 6px;
            color: #334155;
            font-weight: 600;
            font-size: 13px;
        }

        .help-text {
            display: block;
            margin-top: 4px;
            font-size: 12px;
            color: var(--text-muted);
        }

        .alert {
            padding: 12px 16px;
            border-radius: 8px;
            margin: 14px 0;
            font-size: 14px;
        }

        .alert-success {
            background-color: #f0fdf4;
            color: #166534;
            border: 1px solid #bbf7d0;
            border-left: 4px solid #16a34a;
        }

        .alert-error {
            background-color: #fef2f2;
            color: #991b1b;
            border: 1px solid #fecaca;
            border-left: 4px solid #dc2626;
        }

        .alert-info {
            background-color: #eff6ff;
            color: #1e40af;
            border: 1px solid #bfdbfe;
            border-left: 4px solid #2563eb;
        }

        .badge {
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
            white-space: nowrap;
        }

        .badge-primary {
            background-color: #dbeafe;
            color: #1e40af;
        }

        .badge-success {
            background-color: #dcfce7;
            color: #166534;
        }

        .badge-danger {
            background-color: #fee2e2;
            color: #991b1b;
        }

        .badge-warning {
            background-color: #fef3c7;
            color: #92400e;
        }

        .badge-info {
            background-color: #f1f5f9;
            color: #334155;
        }

        .panel {
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            border: 1px solid var(--border);
            margin-bottom: 20px;
        }

        .panel h3 {
            margin-top: 0;
            color: var(--text-main);
        }

        .filter-box {
            background-color: #f8fafc;
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 16px;
            margin: 16px 0;
        }

        nav[aria-label="Pagination Navigation"] {
            margin-top: 16px;
        }

        nav[aria-label="Pagination Navigation"] svg {
            width: 16px;
            height: 16px;
            display: inline-block;
            vertical-align: middle;
        }

        .pagination {
            display: flex;
            list-style: none;
            padding: 0;
            margin: 16px 0 0 0;
            gap: 6px;
            flex-wrap: wrap;
        }

        .pagination li a,
        .pagination li span {
            display: inline-block;
            padding: 6px 12px;
            border: 1px solid var(--border);
            border-radius: 6px;
            font-size: 13px;
            color: var(--text-main);
            background: #fff;
        }

        .pagination li.active span {
            background-color: var(--primary);
            color: #fff;
            border-color: var(--primary);
        }

        .modal-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.45);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            padding: 16px;
        }

        .modal-card {
            background: #fff;
            border-radius: 10px;
            width: 100%;
            max-width: 440px;
            box-shadow: 0 20px 30px rgba(15, 23, 42, 0.2);
            border: 1px solid var(--border);
            overflow: hidden;
        }

        .modal-header {
            background-color: #1e293b;
            color: #fff;
            padding: 14px 18px;
            font-weight: 600;
        }

        .modal-body {
            padding: 18px;
            color: var(--text-main);
        }

        .modal-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            padding: 12px 18px;
            background: #f8fafc;
            border-top: 1px solid var(--border);
        }

        @media (max-width: 920px) {
            .sidebar {
                position: fixed;
                left: -265px;
                top: 0;
                bottom: 0;
                transition: left 0.2s ease;
            }

            .sidebar.open {
                left: 0;
            }

            .sidebar-backdrop.open {
                display: block;
            }

            .mobile-topbar {
                display: flex;
            }

            .wrap {
                margin: 14px auto;
                padding: 0 12px;
            }

            .page-surface {
                padding: 16px;
            }
        }
    </style>
</head>

<body>
    <div class="app-shell">
        <div id="sidebarBackdrop" class="sidebar-backdrop"></div>
        <aside id="appSidebar" class="sidebar">
            <div class="sidebar-top">
                <a href="{{ route('dashboard') }}" class="sidebar-brand">
                    <div class="brand-mark">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M9 18h6" />
                            <path d="M10 22h4" />
                            <path d="M12 2a7 7 0 0 0-4 12.7c.7.6 1 1.3 1 2.3h6c0-1 .3-1.7 1-2.3A7 7 0 0 0 12 2z" />
                        </svg>
                    </div>
                    <div>
                        <div class="brand-name">Sedulur Listrik</div>
                        <span class="brand-desc">Sistem Kasir &amp; Stok</span>
                    </div>
                </a>

                @auth
                <nav class="sidebar-nav">
                    @if(Auth::user()->isAdmin())
                    <div class="nav-section-label">Menu Utama</div>
                    <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="9" rx="1"/><rect x="14" y="3" width="7" height="5" rx="1"/><rect x="14" y="12" width="7" height="9" rx="1"/><rect x="3" y="16" width="7" height="5" rx="1"/></svg>
                        <span>Ringkasan</span>
                    </a>
                    <a href="{{ route('barang.index') }}" class="{{ (request()->routeIs('barang.*') && request('from') !== 'masuk') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>
                        <span>Data Barang</span>
                    </a>
                    <a href="{{ route('kategori.index') }}" class="{{ request()->routeIs('kategori.*') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/></svg>
                        <span>Kategori Barang</span>
                    </a>
                    <a href="{{ route('barang-masuk.create') }}" class="{{ (request()->routeIs('barang-masuk.*') || (request()->routeIs('barang.create') && request('from')==='masuk')) ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3v12"/><path d="m8 11 4 4 4-4"/><path d="M8 5H4a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-4"/></svg>
                        <span>Stok Masuk</span>
                    </a>
                    <a href="{{ route('stok-opname.index') }}" class="{{ request()->routeIs('stok-opname.*') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                        <span>Stok Opname</span>
                    </a>
                    <a href="{{ route('retur.index') }}" class="{{ request()->routeIs('retur.*') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 1 0 2.13-9.36L1 10"/></svg>
                        <span>Retur &amp; Garansi</span>
                    </a>

                    <div class="nav-section-label">Mitra &amp; Laporan</div>
                    <a href="{{ route('supplier.index') }}" class="{{ request()->routeIs('supplier.*') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
                        <span>Supplier</span>
                    </a>
                    <a href="{{ route('laporan.index') }}" class="{{ request()->routeIs('laporan.*') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                        <span>Laporan</span>
                    </a>
                    <a href="{{ route('user.index') }}" class="{{ request()->routeIs('user.*') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                        <span>Pengguna</span>
                    </a>
                    @elseif(Auth::user()->isKasir())
                    <div class="nav-section-label">Menu Kasir</div>
                    <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="9" rx="1"/><rect x="14" y="3" width="7" height="5" rx="1"/><rect x="14" y="12" width="7" height="9" rx="1"/><rect x="3" y="16" width="7" height="5" rx="1"/></svg>
                        <span>Ringkasan</span>
                    </a>
                    <a href="{{ route('penjualan.create') }}" class="{{ request()->routeIs('penjualan.create') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
                        <span>Kasir (Transaksi)</span>
                    </a>
                    <a href="{{ route('penjualan.riwayat') }}" class="{{ request()->routeIs('penjualan.riwayat') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                        <span>Riwayat Struk</span>
                    </a>
                    @endif
                </nav>
                @endauth
            </div>

            @auth
            <div class="sidebar-footer">
                <div class="user-box">
                    <div class="user-meta">
                        <div class="user-name">{{ Auth::user()->name }}</div>
                        <div class="user-role">Peran: {{ ucfirst(Auth::user()->peran) }}</div>
                    </div>
                </div>
                <form method="post" action="{{ route('logout') }}" style="margin:0;">
                    @csrf
                    <button class="btn-logout" type="submit">Keluar Akun</button>
                </form>
            </div>
            @endauth
        </aside>

        <div class="main-area">
            <div class="mobile-topbar">
                <span style="font-weight:700; font-size:16px;">Sedulur Listrik</span>
                <button type="button" id="mobileMenuToggle" class="mobile-menu-btn">Menu</button>
            </div>
            <main class="wrap">
                <div class="page-surface">
                    @yield('content')
                </div>
            </main>
        </div>
    </div>

    <div id="confirmModal" class="modal-backdrop">
        <div class="modal-card">
            <div class="modal-header">Konfirmasi Hapus</div>
            <div class="modal-body">
                <p id="confirmMessage" style="margin:0;"></p>
            </div>
            <div class="modal-actions">
                <button class="btn btn-light" type="button" id="cancelDelete">Batal</button>
                <button class="btn btn-danger" type="button" id="confirmDelete">Ya, Hapus</button>
            </div>
        </div>
    </div>

    <script>
        (function() {
            const sidebar = document.getElementById('appSidebar');
            const backdrop = document.getElementById('sidebarBackdrop');
            const toggle = document.getElementById('mobileMenuToggle');

            if (toggle && sidebar && backdrop) {
                toggle.addEventListener('click', function() {
                    sidebar.classList.toggle('open');
                    backdrop.classList.toggle('open');
                });
                backdrop.addEventListener('click', function() {
                    sidebar.classList.remove('open');
                    backdrop.classList.remove('open');
                });
            }

            const modal = document.getElementById('confirmModal');
            const msg = document.getElementById('confirmMessage');
            const btnCancel = document.getElementById('cancelDelete');
            const btnConfirm = document.getElementById('confirmDelete');
            let pendingForm = null;

            function open(message, form) {
                msg.textContent = message;
                pendingForm = form;
                modal.style.display = 'flex';
            }

            function close() {
                modal.style.display = 'none';
                pendingForm = null;
            }

            document.addEventListener('click', function(e) {
                const t = e.target.closest('.js-delete');
                if (t) {
                    e.preventDefault();
                    const form = t.closest('form');
                    const kind = t.getAttribute('data-kind') || 'Data';
                    const name = t.getAttribute('data-name') || '';
                    open(`Apakah Anda yakin ingin menghapus ${kind}${name ? ' "' + name + '"' : ''}? Tindakan ini tidak dapat dibatalkan.`, form);
                }
            });

            btnCancel.addEventListener('click', close);
            btnConfirm.addEventListener('click', function() {
                if (pendingForm) pendingForm.submit();
                close();
            });
            modal.addEventListener('click', function(e) {
                if (e.target === modal) close();
            });
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') close();
            });
        })();
    </script>
</body>

</html>
