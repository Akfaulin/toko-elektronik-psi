<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk - Sedulur Listrik</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Segoe UI', system-ui, -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: #f1f5f9;
            color: #0f172a;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            line-height: 1.5;
        }

        .auth-shell {
            width: 100%;
            max-width: 860px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.08);
            overflow: hidden;
            display: grid;
            grid-template-columns: 1fr 1.15fr;
        }

        .auth-brand {
            background-color: #1e293b;
            color: #ffffff;
            padding: 40px 34px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .brand-head {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-icon {
            width: 42px;
            height: 42px;
            border-radius: 10px;
            background-color: #2563eb;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .brand-title {
            font-size: 20px;
            font-weight: 700;
            margin: 0;
            line-height: 1.2;
        }

        .brand-sub {
            font-size: 13px;
            color: #94a3b8;
            margin: 2px 0 0 0;
        }

        .brand-copy {
            margin: 32px 0;
        }

        .brand-copy h2 {
            font-size: 22px;
            font-weight: 700;
            margin: 0 0 10px 0;
            color: #f8fafc;
        }

        .brand-copy p {
            margin: 0 0 20px 0;
            font-size: 14px;
            color: #cbd5e1;
        }

        .feature-list {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            flex-direction: column;
            gap: 10px;
            font-size: 13px;
            color: #e2e8f0;
        }

        .feature-list li {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .feature-dot {
            width: 7px;
            height: 7px;
            border-radius: 999px;
            background-color: #60a5fa;
            flex-shrink: 0;
        }

        .brand-foot {
            font-size: 12px;
            color: #94a3b8;
            border-top: 1px solid #334155;
            padding-top: 16px;
        }

        .auth-form-wrap {
            padding: 44px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .mobile-brand {
            display: none;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
        }

        .auth-form-wrap h1 {
            margin: 0 0 6px 0;
            font-size: 24px;
            font-weight: 700;
            color: #0f172a;
        }

        .form-subtitle {
            margin: 0 0 26px 0;
            font-size: 14px;
            color: #64748b;
        }

        .field {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-size: 13px;
            font-weight: 600;
            color: #334155;
        }

        input {
            width: 100%;
            padding: 11px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 14px;
            font-family: inherit;
            color: #0f172a;
            background-color: #ffffff;
            transition: border-color 0.15s, box-shadow 0.15s;
        }

        input:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
        }

        input::placeholder {
            color: #94a3b8;
        }

        .password-wrap {
            position: relative;
        }

        .password-wrap input {
            padding-right: 76px;
        }

        .toggle-pw {
            position: absolute;
            right: 8px;
            top: 50%;
            transform: translateY(-50%);
            background: transparent;
            border: none;
            color: #475569;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            padding: 4px 8px;
            border-radius: 6px;
            font-family: inherit;
        }

        .toggle-pw:hover {
            background-color: #f1f5f9;
            color: #0f172a;
        }

        .alert-error {
            background-color: #fef2f2;
            color: #991b1b;
            border: 1px solid #fecaca;
            border-left: 4px solid #dc2626;
            padding: 10px 14px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 18px;
        }

        .btn-submit {
            width: 100%;
            padding: 12px 16px;
            border: none;
            border-radius: 8px;
            background-color: #2563eb;
            color: #ffffff;
            font-size: 15px;
            font-weight: 600;
            font-family: inherit;
            cursor: pointer;
            transition: background-color 0.15s;
            margin-top: 6px;
        }

        .btn-submit:hover {
            background-color: #1d4ed8;
        }

        @media (max-width: 760px) {
            .auth-shell {
                grid-template-columns: 1fr;
                max-width: 440px;
            }

            .auth-brand {
                display: none;
            }

            .mobile-brand {
                display: flex;
            }

            .auth-form-wrap {
                padding: 32px 24px;
            }
        }
    </style>
</head>

<body>
    <div class="auth-shell">
        <div class="auth-brand">
            <div>
                <div class="brand-head">
                    <div class="brand-icon">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M9 18h6" />
                            <path d="M10 22h4" />
                            <path d="M12 2a7 7 0 0 0-4 12.7c.7.6 1 1.3 1 2.3h6c0-1 .3-1.7 1-2.3A7 7 0 0 0 12 2z" />
                        </svg>
                    </div>
                    <div>
                        <p class="brand-title">Sedulur Listrik</p>
                        <p class="brand-sub">Sistem Kasir &amp; Stok Toko</p>
                    </div>
                </div>

                <div class="brand-copy">
                    <h2>Kelola Toko Lebih Rapi</h2>
                    <p>Satu aplikasi untuk mencatat transaksi kasir, stok barang, supplier, hingga laporan keuangan toko.</p>
                    <ul class="feature-list">
                        <li><span class="feature-dot"></span><span>Transaksi kasir cepat dan cetak struk otomatis</span></li>
                        <li><span class="feature-dot"></span><span>Pengelompokan kategori dan tipe barang lengkap</span></li>
                        <li><span class="feature-dot"></span><span>Pantau tren pemasukan dan pengeluaran harian</span></li>
                    </ul>
                </div>
            </div>

            <div class="brand-foot">
                Toko Elektronik Sedulur Listrik &bull; Kota Kediri
            </div>
        </div>

        <div class="auth-form-wrap">
            <div class="mobile-brand">
                <div class="brand-icon" style="width:36px; height:36px;">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M9 18h6" />
                        <path d="M10 22h4" />
                        <path d="M12 2a7 7 0 0 0-4 12.7c.7.6 1 1.3 1 2.3h6c0-1 .3-1.7 1-2.3A7 7 0 0 0 12 2z" />
                    </svg>
                </div>
                <div>
                    <div style="font-weight:700; font-size:17px;">Sedulur Listrik</div>
                    <div style="font-size:12px; color:#64748b;">Sistem Kasir &amp; Stok Toko</div>
                </div>
            </div>

            <h1>Masuk ke Akun</h1>
            <p class="form-subtitle">Silakan masukkan email dan password Anda untuk memulai.</p>

            <form method="post" action="/login">
                @csrf
                <div class="field">
                    <label for="email">Email</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        autocomplete="email"
                        placeholder="Masukkan alamat email">
                </div>

                <div class="field">
                    <label for="password">Password</label>
                    <div class="password-wrap">
                        <input
                            id="password"
                            type="password"
                            name="password"
                            required
                            autocomplete="current-password"
                            placeholder="Masukkan password">
                        <button type="button" class="toggle-pw" id="togglePw">Lihat</button>
                    </div>
                </div>

                @if($errors->any())
                <div class="alert-error">
                    {{ $errors->first() }}
                </div>
                @endif

                <button class="btn-submit" type="submit">Masuk</button>
            </form>
        </div>
    </div>

    <script>
        (function() {
            const btn = document.getElementById('togglePw');
            const input = document.getElementById('password');
            if (btn && input) {
                btn.addEventListener('click', function() {
                    const isHidden = input.type === 'password';
                    input.type = isHidden ? 'text' : 'password';
                    btn.textContent = isHidden ? 'Sembunyi' : 'Lihat';
                });
            }
        })();
    </script>
</body>

</html>
