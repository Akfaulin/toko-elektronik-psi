@extends('layout')
@section('content')
<h2>Tambah Supplier</h2>

@if($errors->any())
<div class="alert alert-error">
    <ul style="margin: 0; padding-left: 20px;">
        @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<form method="post" action="{{ route('supplier.store') }}">
    @csrf
    <div class="row" style="display:grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 12px;">
        <div>
            <label>Nama</label>
            <input name="nama" value="{{ old('nama') }}" required>
        </div>
        <div>
            <label>Telepon</label>
            <input name="telepon" value="{{ old('telepon') }}">
        </div>
        <div>
            <label>Email</label>
            <input type="email" name="email" value="{{ old('email') }}">
        </div>
        <div>
            <label>Kontak</label>
            <input name="kontak" value="{{ old('kontak') }}">
        </div>
        <div style="grid-column:1/-1">
            <label>Alamat</label>
            <textarea name="alamat" rows="3">{{ old('alamat') }}</textarea>
        </div>
        <div style="grid-column:1/-1">
            <label>Keterangan</label>
            <textarea name="keterangan" rows="3">{{ old('keterangan') }}</textarea>
        </div>
    </div>
    <div style="margin-top:12px; display:flex; gap:8px;">
        <button class="btn" type="submit">Simpan</button>
        <a class="btn btn-secondary" href="{{ route('supplier.index') }}">Kembali</a>
    </div>
</form>
@endsection