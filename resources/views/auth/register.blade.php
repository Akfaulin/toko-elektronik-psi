<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Akun - Sedulur Listrik</title>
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

        .reg-card {
            width: 100%;
            max-width: 460px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.08);
            padding: 34px 30px;
        }

        h1 {
            margin: 0 0 6px 0;
            font-size: 22px;
            font-weight: 700;
        }

        .sub {
            margin: 0 0 22px 0;
            font-size: 14px;
            color: #64748b;
        }

        .field {
            margin-bottom: 16px;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-size: 13px;
            font-weight: 600;
            color: #334155;
        }

        input,
        select {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 14px;
            font-family: inherit;
            color: #0f172a;
            background: #fff;
        }

        input:focus,
        select:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
        }

        .alert-error {
            background-color: #fef2f2;
            color: #991b1b;
            border: 1px solid #fecaca;
            border-left: 4px solid #dc2626;
            padding: 8px 12px;
            border-radius: 6px;
            font-size: 13px;
            margin-top: 6px;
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
            cursor: pointer;
            margin-top: 6px;
        }

        .btn-submit:hover {
            background-color: #1d4ed8;
        }

        .btn-link {
            display: block;
            text-align: center;
            margin-top: 14px;
            padding: 10px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            color: #334155;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
        }

        .btn-link:hover {
            background-color: #f8fafc;
        }
    </style>
</head>

<body>
    <div class="reg-card">
        <h1>Buat Akun Baru</h1>
        <p class="sub">Daftarkan akun Admin atau Kasir untuk Sedulur Listrik.</p>

        <form method="post" action="/register">
            @csrf
            <div class="field">
                <label for="name">Nama Lengkap</label>
                <input id="name" name="name" value="{{ old('name') }}" required placeholder="Masukkan nama lengkap">
                @error('name')
                <div class="alert-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="field">
                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required placeholder="Masukkan alamat email">
                @error('email')
                <div class="alert-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="field">
                <label for="password">Password</label>
                <input id="password" type="password" name="password" required placeholder="Minimal 6 karakter">
                @error('password')
                <div class="alert-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="field">
                <label for="peran">Peran Akun</label>
                <select id="peran" name="peran" required>
                    <option value="">-- Pilih Peran --</option>
                    <option value="kasir" {{ old('peran')==='kasir' ? 'selected' : '' }}>Kasir (Transaksi Penjualan)</option>
                    <option value="admin" {{ old('peran')==='admin' ? 'selected' : '' }}>Admin (Kelola Barang &amp; Laporan)</option>
                </select>
                @error('peran')
                <div class="alert-error">{{ $message }}</div>
                @enderror
            </div>

            @if($errors->any() && !$errors->has('name') && !$errors->has('email') && !$errors->has('password') && !$errors->has('peran'))
            <div class="alert-error" style="margin-bottom: 14px;">{{ $errors->first() }}</div>
            @endif

            <button class="btn-submit" type="submit">Daftar Akun</button>
        </form>

        <a href="{{ route('login') }}" class="btn-link">Kembali ke Halaman Masuk</a>
    </div>
</body>

</html>
