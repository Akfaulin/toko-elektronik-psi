<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sedulur Listrik</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <style>
        :root {
            --oxford: #192338;
            --space: #1E2E4F;
            --yin: #31487A;
            --jordy: #8FB3E2;
            --lavender: #D9E1F1;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            background: linear-gradient(135deg, var(--oxford) 0%, var(--lavender) 100%);
            min-height: 100vh;
        }

        header {
            background: linear-gradient(135deg, var(--space) 0%, var(--yin) 100%);
            color: #fff;
            padding: 16px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        header .logo {
            font-size: 20px;
            font-weight: bold;
        }

        .nav {
            display: flex;
            align-items: center;
            gap: 16px;
            flex-wrap: nowrap;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            white-space: nowrap;
        }

        .nav a {
            color: #fff;
            text-decoration: none;
            padding: 8px 16px;
            border-radius: 6px;
            transition: background 0.3s;
            font-size: 14px;
            flex: 0 0 auto;
        }

        .nav form {
            margin: 0;
            flex: 0 0 auto;
        }

        .nav button {
            flex: 0 0 auto;
        }

        .nav a:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        .nav a.active {
            background: var(--jordy);
            color: #0f1a2e;
        }

        /* indicator removed; background color alone shows active link */

        a {
            color: #667eea;
            text-decoration: none;
        }

        .wrap {
            max-width: 1200px;
            margin: 24px auto;
            background: #fff;
            padding: 24px;
            border-radius: 16px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
            border: 1px solid var(--lavender);
        }

        input,
        select,
        button,
        textarea {
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            width: 100%;
            font-size: 14px;
            transition: border-color 0.3s, box-shadow 0.3s;
            background-color: #fff;
        }

        input:focus,
        select:focus,
        textarea:focus {
            outline: none;
            border-color: var(--jordy);
            box-shadow: 0 0 0 4px rgba(143, 179, 226, 0.25);
        }

        form .row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 16px;
            margin-bottom: 16px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 16px;
            background: #fff;
            border-radius: 8px;
            overflow: hidden;
        }

        tbody tr:nth-child(even) {
            background: #f7f9fc;
        }

        tbody tr:hover {
            background: #eef3fb;
        }

        th {
            background: linear-gradient(135deg, var(--space) 0%, var(--yin) 100%);
            color: #fff;
            padding: 14px;
            text-align: left;
            font-weight: 600;
        }

        td {
            border-bottom: 1px solid #f0f0f0;
            padding: 12px 14px;
        }

        tr:hover {
            background: #f8f9fa;
        }

        .btn {
            background: linear-gradient(135deg, var(--yin) 0%, var(--jordy) 100%);
            color: #fff;
            border: none;
            padding: 12px 24px;
            border-radius: 10px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            transition: transform 0.2s, box-shadow 0.2s;
            display: inline-block;
            text-align: center;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(49, 72, 122, 0.35);
        }

        .btn-secondary {
            background: var(--space);
        }

        .btn-success {
            background: #28a745;
        }

        .btn-danger {
            background: #dc3545;
        }

        .btn-warning {
            background: #ffc107;
            color: #000;
        }

        .btn-info {
            background: var(--jordy);
            color: #0f1a2e;
        }

        .btn-space {
            background: var(--space);
        }

        .btn-space:hover {
            box-shadow: 0 6px 16px rgba(25, 35, 56, 0.25);
        }

        .btn.btn-pill {
            background: var(--space);
            border-radius: 16px;
            display: block;
            width: 100%;
        }

        .btn.btn-pill:hover {
            box-shadow: 0 6px 16px rgba(25, 35, 56, 0.25);
        }

        .btn-light {
            background: #ffffff;
            color: #0f1a2e;
            border: 1px solid var(--lavender);
        }

        .btn-light:hover {
            box-shadow: 0 4px 12px rgba(25, 35, 56, 0.10);
        }

        .flex {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        h2 {
            color: #333;
            margin-top: 0;
            font-size: 28px;
        }

        h3 {
            color: #555;
            margin-top: 24px;
            font-size: 20px;
        }

        label {
            display: block;
            margin-bottom: 6px;
            color: #555;
            font-weight: 500;
            font-size: 14px;
        }

        .alert {
            padding: 14px 18px;
            border-radius: 8px;
            margin: 16px 0;
            font-size: 14px;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border-left: 4px solid #28a745;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border-left: 4px solid #dc3545;
        }

        .badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
        }

        .badge-primary {
            background: var(--yin);
            color: #fff;
        }

        .badge-success {
            background: #28a745;
            color: #fff;
        }

        .badge-danger {
            background: #dc3545;
            color: #fff;
        }

        .badge-warning {
            background: #ffc107;
            color: #000;
        }

        .badge-info {
            background: var(--jordy);
            color: #0f1a2e;
        }

        @media (max-width: 768px) {
            .wrap {
                margin: 12px;
                padding: 16px;
            }

            header {
                flex-direction: column;
                gap: 12px;
            }

            .nav {
                flex-direction: column;
                width: 100%;
            }

            .nav a {
                width: 100%;
                text-align: center;
            }
        }

        .panel {
            background: #fff;
            padding: 20px;
            border-radius: 16px;
            border: 1px solid var(--lavender);
            box-shadow: 0 10px 28px rgba(25, 35, 56, 0.12);
            margin-bottom: 20px;
        }

        .panel h3 {
            margin-top: 0;
            color: var(--space);
        }

        .panel-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 12px;
        }

        .modal-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.35);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            padding: 16px;
        }

        .modal-card {
            background: #fff;
            border-radius: 12px;
            width: 100%;
            max-width: 460px;
            box-shadow: 0 14px 28px rgba(0, 0, 0, 0.25);
            border: 1px solid var(--lavender);
            overflow: hidden;
        }

        .modal-header {
            background: linear-gradient(135deg, var(--space) 0%, var(--yin) 100%);
            color: #fff;
            padding: 14px 18px;
            font-weight: 600;
        }

        .modal-body {
            padding: 18px;
            color: #333;
        }

        .modal-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            padding: 14px 18px;
            background: #f7f9fc;
            border-top: 1px solid var(--lavender);
        }
    </style>
</head>

<body>
    <header>
        <div class="logo">⚡ Sedulur Listrik</div>
        <div class="nav">
            @auth
            @if(Auth::user()->isAdmin())
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a>
            <a href="{{ route('barang.index') }}" class="{{ (request()->routeIs('barang.*') && request('from') !== 'masuk') ? 'active' : '' }}">Barang</a>
            <a href="{{ route('supplier.index') }}" class="{{ request()->routeIs('supplier.*') ? 'active' : '' }}">Supplier</a>
            <a href="{{ route('barang-masuk.create') }}" class="{{ (request()->routeIs('barang-masuk.*') || (request()->routeIs('barang.create') && request('from')==='masuk')) ? 'active' : '' }}">Barang Masuk</a>
            <a href="{{ route('laporan.index') }}" class="{{ request()->routeIs('laporan.*') ? 'active' : '' }}">Laporan</a>
            <a href="{{ route('user.index') }}" class="{{ request()->routeIs('user.*') ? 'active' : '' }}">User</a>
            @elseif(Auth::user()->isKasir())
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a>
            <a href="{{ route('penjualan.create') }}" class="{{ request()->routeIs('penjualan.create') ? 'active' : '' }}">Penjualan</a>
            <a href="{{ route('penjualan.riwayat') }}" class="{{ request()->routeIs('penjualan.riwayat') ? 'active' : '' }}">Riwayat</a>
            @endif
            <span style="color: #fff; margin: 0 12px;">|</span>
            <span style="color: #fff; margin-right: 12px;">{{ Auth::user()->name }} ({{ ucfirst(Auth::user()->peran) }})</span>
            <form method="post" action="{{ route('logout') }}" style="display:inline">
                @csrf
                <button class="btn btn-secondary" type="submit">Logout</button>
            </form>
            @endauth
            @guest
            <a href="{{ route('login') }}">Login</a>
            @endguest
        </div>
    </header>
    <div class="wrap">
        @yield('content')
    </div>
    <div id="confirmModal" class="modal-backdrop">
        <div class="modal-card">
            <div class="modal-header">Konfirmasi Hapus</div>
            <div class="modal-body">
                <p id="confirmMessage"></p>
            </div>
            <div class="modal-actions">
                <button class="btn btn-secondary" id="cancelDelete">Batal</button>
                <button class="btn btn-danger" id="confirmDelete">Hapus</button>
            </div>
        </div>
    </div>
    <script>
        (function() {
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
                    const kind = t.getAttribute('data-kind') || 'Item';
                    const name = t.getAttribute('data-name') || '';
                    open(`Hapus ${kind}${name ? ' ' + name : ''}? Tindakan ini tidak bisa dibatalkan.`, form);
                }
            });
            btnCancel.addEventListener('click', function() {
                close();
            });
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