@extends('layout')
@section('content')
<div class="page-header">
    <div>
        <h2>Ubah Kategori Barang</h2>
        <p class="page-subtitle">Perbarui informasi kategori. Nama kategori pada daftar barang akan otomatis menyesuaikan.</p>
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
    <form method="post" action="{{ route('kategori.update', $kategori->id) }}">
        @csrf
        @method('PUT')
        <div class="row">
            <div>
                <label for="nama">Nama Kategori</label>
                <input id="nama" name="nama" value="{{ old('nama', $kategori->nama) }}" required>
            </div>
            <div>
                <label for="contoh_tipe">Contoh Tipe dalam Kategori Ini</label>
                <input id="contoh_tipe" name="contoh_tipe" value="{{ old('contoh_tipe', $kategori->contoh_tipe) }}">
            </div>
            <div style="grid-column: 1 / -1;">
                <label for="deskripsi">Keterangan Singkat</label>
                <textarea id="deskripsi" name="deskripsi" rows="3">{{ old('deskripsi', $kategori->deskripsi) }}</textarea>
            </div>
            <div>
                <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                    <input type="checkbox" name="aktif" value="1" style="width: auto;" {{ old('aktif', $kategori->aktif) ? 'checked' : '' }}>
                    Kategori Aktif
                </label>
            </div>
        </div>
        <div class="flex">
            <button class="btn" type="submit">Simpan Perubahan</button>
            <a class="btn btn-light" href="{{ route('kategori.index') }}">Kembali</a>
        </div>
    </form>
</div>
@endsection
