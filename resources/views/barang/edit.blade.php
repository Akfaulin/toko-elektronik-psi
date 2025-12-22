@extends('layout')
@section('content')
<h2>Edit Barang</h2>

@if($errors->any())
<div class="alert alert-error">
    <ul style="margin: 0; padding-left: 20px;">
        @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<form method="post" action="{{ route('barang.update', $barang->id) }}">
    @csrf
    @method('PUT')
    <div class="row" style="display:grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 12px;">
        <div>
            <label>Kode</label>
            <input name="kode" value="{{ old('kode', $barang->kode) }}" required>
        </div>
        <div>
            <label>Nama</label>
            <input name="nama" value="{{ old('nama', $barang->nama) }}" required>
        </div>
        <div>
            <label>Kategori</label>
            <input name="kategori" value="{{ old('kategori', $barang->kategori) }}">
        </div>
        <div>
            <label>Stok</label>
            <input type="number" name="stok" value="{{ old('stok', $barang->stok) }}">
        </div>
        <div>
            <label>Satuan</label>
            <input name="satuan" value="{{ old('satuan', $barang->satuan) }}">
        </div>
        <div>
            <label>Harga Beli</label>
            <input type="number" step="0.01" name="harga_beli" value="{{ old('harga_beli', $barang->harga_beli) }}">
        </div>
        <div>
            <label>Harga Jual</label>
            <input type="number" step="0.01" name="harga_jual" value="{{ old('harga_jual', $barang->harga_jual) }}">
        </div>
        <div style="grid-column:1/-1">
            <label>Deskripsi</label>
            <textarea name="deskripsi">{{ old('deskripsi', $barang->deskripsi) }}</textarea>
        </div>
        <div>
            <label>Status</label>
            <select name="aktif">
                <option value="1" {{ old('aktif', $barang->aktif) ? 'selected' : '' }}>Aktif</option>
                <option value="0" {{ old('aktif', $barang->aktif) ? '' : 'selected' }}>Nonaktif</option>
            </select>
        </div>
    </div>
    <div style="margin-top:12px; display:flex; gap:8px;">
        <button class="btn" type="submit">Simpan</button>
        <a class="btn btn-secondary" href="{{ route('barang.index') }}">Kembali</a>
    </div>
</form>
@endsection