@extends('layout')
@section('content')
<style>
    .form-label {
        display: block;
        min-height: 40px;
    }
</style>
<h2>Edit User</h2>
<div class="panel">
    <form method="post" action="{{ route('user.update', $user) }}">
        @csrf
        @method('PUT')
        <div class="row" style="grid-template-columns: repeat(4, 1fr); gap: 16px; align-items: end;">
            <div>
                <label class="form-label">Nama</label>
                <input name="name" value="{{ old('name', $user->name) }}" required>
                @error('name')
                <div class="alert alert-error" style="margin-top: 8px; padding: 8px;">{{ $message }}</div>
                @enderror
            </div>
            <div>
                <label class="form-label">Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required>
                @error('email')
                <div class="alert alert-error" style="margin-top: 8px; padding: 8px;">{{ $message }}</div>
                @enderror
            </div>
            <div>
                <label class="form-label">Password (kosongkan jika tidak ingin mengubah)</label>
                <input type="password" name="password">
                @error('password')
                <div class="alert alert-error" style="margin-top: 8px; padding: 8px;">{{ $message }}</div>
                @enderror
            </div>
            <div>
                <label class="form-label">Role</label>
                <select name="peran" required>
                    <option value="">Pilih Role</option>
                    <option value="admin" {{ old('peran', $user->peran) === 'admin' ? 'selected' : '' }}>Admin</option>
                    <option value="kasir" {{ old('peran', $user->peran) === 'kasir' ? 'selected' : '' }}>Kasir</option>
                </select>
                @error('peran')
                <div class="alert alert-error" style="margin-top: 8px; padding: 8px;">{{ $message }}</div>
                @enderror
            </div>
            <div style="grid-column: 1 / -1; display: flex; align-items: center; gap: 12px;">
                <label style="display: flex; align-items: center; gap: 8px;">
                    <input type="checkbox" name="aktif" value="1" {{ old('aktif', $user->aktif) ? 'checked' : '' }}>
                    Aktif
                </label>
            </div>
        </div>
        <div style="margin-top: 12px; display: flex; gap: 8px;">
            <button class="btn" type="submit">Update</button>
            <a href="{{ route('user.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection