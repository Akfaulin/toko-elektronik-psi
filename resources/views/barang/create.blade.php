@extends('layout')
@section('content')
<h2>Tambah Barang</h2>
<form method="post" action="{{ route('barang.store') }}">
    @csrf
    <div class="row">
        <div>
            <label>Kode</label>
            <input name="kode" value="{{ old('kode') }}">
        </div>
        <div>
            <label>Nama</label>
            <input name="nama" value="{{ old('nama') }}">
        </div>
        <div>
            <label>Kategori</label>
            <input name="kategori" value="{{ old('kategori') }}">
        </div>
        <div>
            <label>Stok</label>
            <input type="number" name="stok" value="{{ old('stok',0) }}">
        </div>
        <div>
            <label>Satuan</label>
            <input name="satuan" value="{{ old('satuan') }}">
        </div>
        <div>
            <label>Harga Beli</label>
            <input type="number" step="0.01" name="harga_beli" value="{{ old('harga_beli',0) }}">
        </div>
        <div>
            <label>Harga Jual</label>
            <input type="number" step="0.01" name="harga_jual" value="{{ old('harga_jual',0) }}">
        </div>
        <div style="grid-column:1/-1">
            <label>Deskripsi</label>
            <textarea name="deskripsi">{{ old('deskripsi') }}</textarea>
        </div>
    </div>
    <div style="margin-top:12px; display:flex; gap:8px;">
        <button class="btn" type="submit">Simpan</button>
        <a class="btn btn-secondary" href="{{ route('barang-masuk.create') }}">Kembali</a>
    </div>
</form>
@endsection
