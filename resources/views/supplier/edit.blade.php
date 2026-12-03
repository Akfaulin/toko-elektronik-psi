@extends('layout')
@section('content')
<div class="page-header">
    <div>
        <h2>Ubah Data Supplier</h2>
        <p class="page-subtitle">Perbarui nomor kontak, alamat, atau catatan supplier.</p>
    </div>
</div>

@if($errors->any())
<div class="alert alert-error">
    <ul style="margin: 0; padding-left: 20px;">
        @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="panel">
    <form method="post" action="{{ route('supplier.update', $supplier->id) }}">
        @csrf
        @method('PUT')
        <div class="row">
            <div>
                <label for="nama">Nama Supplier / Perusahaan</label>
                <input id="nama" name="nama" value="{{ old('nama', $supplier->nama) }}" required>
            </div>
            <div>
                <label for="telepon">Nomor Telepon</label>
                <input id="telepon" name="telepon" value="{{ old('telepon', $supplier->telepon) }}">
            </div>
            <div>
                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email', $supplier->email) }}">
            </div>
            <div>
                <label for="kontak">Nama Kontak / Sales</label>
                <input id="kontak" name="kontak" value="{{ old('kontak', $supplier->kontak) }}">
            </div>
            <div style="grid-column: 1 / -1;">
                <label for="alamat">Alamat Lengkap</label>
                <textarea id="alamat" name="alamat" rows="2">{{ old('alamat', $supplier->alamat) }}</textarea>
            </div>
            <div style="grid-column: 1 / -1;">
                <label for="keterangan">Keterangan</label>
                <textarea id="keterangan" name="keterangan" rows="2">{{ old('keterangan', $supplier->keterangan) }}</textarea>
            </div>
        </div>
        <div class="flex">
            <button class="btn" type="submit">Simpan Perubahan</button>
            <a class="btn btn-light" href="{{ route('supplier.index') }}">Kembali</a>
        </div>
    </form>
</div>
@endsection
