@extends('layout')
@section('content')
<div class="page-header">
    <div>
        <h2>Ubah Data Pengguna</h2>
        <p class="page-subtitle">Perbarui nama, email, password, peran, atau status keaktifan akun.</p>
    </div>
</div>

<div class="panel">
    <form method="post" action="{{ route('user.update', $user) }}">
        @csrf
        @method('PUT')
        <div class="row">
            <div>
                <label for="name">Nama Lengkap</label>
                <input id="name" name="name" value="{{ old('name', $user->name) }}" required>
                @error('name')
                <div class="alert alert-error" style="margin-top: 8px; padding: 8px;">{{ $message }}</div>
                @enderror
            </div>
            <div>
                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required>
                @error('email')
                <div class="alert alert-error" style="margin-top: 8px; padding: 8px;">{{ $message }}</div>
                @enderror
            </div>
            <div>
                <label for="password">Password Baru</label>
                <input id="password" type="password" name="password" placeholder="Kosongkan jika tidak ingin diubah">
                @error('password')
                <div class="alert alert-error" style="margin-top: 8px; padding: 8px;">{{ $message }}</div>
                @enderror
            </div>
            <div>
                <label for="peran">Peran Hak Akses</label>
                <select id="peran" name="peran" required>
                    <option value="">-- Pilih Peran --</option>
                    <option value="admin" {{ old('peran', $user->peran) === 'admin' ? 'selected' : '' }}>Admin</option>
                    <option value="kasir" {{ old('peran', $user->peran) === 'kasir' ? 'selected' : '' }}>Kasir</option>
                </select>
                @error('peran')
                <div class="alert alert-error" style="margin-top: 8px; padding: 8px;">{{ $message }}</div>
                @enderror
            </div>
            <div style="grid-column: 1 / -1;">
                <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                    <input type="checkbox" name="aktif" value="1" style="width: auto;" {{ old('aktif', $user->aktif) ? 'checked' : '' }}>
                    Akun Aktif
                </label>
            </div>
        </div>
        <div class="flex">
            <button class="btn" type="submit">Simpan Perubahan</button>
            <a href="{{ route('user.index') }}" class="btn btn-light">Batal</a>
        </div>
    </form>
</div>
@endsection
