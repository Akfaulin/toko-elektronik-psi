@extends('layout')
@section('content')
<div class="page-header">
    <div>
        <h2>Tambah Pengguna Baru</h2>
        <p class="page-subtitle">Buat akun baru untuk staf kasir atau admin toko.</p>
    </div>
</div>

<div class="panel">
    <form method="post" action="{{ route('user.store') }}">
        @csrf
        <div class="row">
            <div>
                <label for="name">Nama Lengkap</label>
                <input id="name" name="name" value="{{ old('name') }}" required placeholder="Contoh: Budi">
                @error('name')
                <div class="alert alert-error" style="margin-top: 8px; padding: 8px;">{{ $message }}</div>
                @enderror
            </div>
            <div>
                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required placeholder="contoh: budi@gmail.com">
                @error('email')
                <div class="alert alert-error" style="margin-top: 8px; padding: 8px;">{{ $message }}</div>
                @enderror
            </div>
            <div>
                <label for="password">Password</label>
                <input id="password" type="password" name="password" required placeholder="Minimal 6 karakter">
                @error('password')
                <div class="alert alert-error" style="margin-top: 8px; padding: 8px;">{{ $message }}</div>
                @enderror
            </div>
            <div>
                <label for="peran">Peran Hak Akses</label>
                <select id="peran" name="peran" required>
                    <option value="">-- Pilih Peran --</option>
                    <option value="admin" {{ old('peran')==='admin' ? 'selected' : '' }}>Admin (Kelola Stok, Kategori &amp; Laporan)</option>
                    <option value="kasir" {{ old('peran')==='kasir' ? 'selected' : '' }}>Kasir (Transaksi Penjualan)</option>
                </select>
                @error('peran')
                <div class="alert alert-error" style="margin-top: 8px; padding: 8px;">{{ $message }}</div>
                @enderror
            </div>
            <div style="grid-column: 1 / -1;">
                <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                    <input type="checkbox" name="aktif" value="1" style="width: auto;" {{ old('aktif', true) ? 'checked' : '' }}>
                    Akun Aktif (dapat langsung digunakan untuk masuk)
                </label>
            </div>
        </div>
        <div class="flex">
            <button class="btn" type="submit">Simpan Pengguna</button>
            <a href="{{ route('user.index') }}" class="btn btn-light">Batal</a>
        </div>
    </form>
</div>
@endsection
