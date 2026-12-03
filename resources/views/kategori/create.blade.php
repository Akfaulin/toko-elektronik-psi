@extends('layout')
@section('content')
<div class="page-header">
    <div>
        <h2>Tambah Kategori Barang</h2>
        <p class="page-subtitle">Buat kelompok barang baru agar stok dan laporan penjualan terstruktur.</p>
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
    <form method="post" action="{{ route('kategori.store') }}">
        @csrf
        <div class="row">
            <div>
                <label for="nama">Nama Kategori</label>
                <input id="nama" name="nama" value="{{ old('nama') }}" required placeholder="Contoh: Lampu &amp; Penerangan">
            </div>
            <div>
                <label for="contoh_tipe">Contoh Tipe dalam Kategori Ini</label>
                <input id="contoh_tipe" name="contoh_tipe" value="{{ old('contoh_tipe') }}" placeholder="Contoh: LED Bulb, Downlight, Lampu Sorot">
                <span class="help-text">Membantu kasir/admin memahami jenis produk di kategori ini.</span>
            </div>
            <div style="grid-column: 1 / -1;">
                <label for="deskripsi">Keterangan Singkat</label>
                <textarea id="deskripsi" name="deskripsi" rows="3" placeholder="Jelaskan secara singkat barang apa saja yang masuk kategori ini">{{ old('deskripsi') }}</textarea>
            </div>
            <div>
                <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                    <input type="checkbox" name="aktif" value="1" style="width: auto;" {{ old('aktif', true) ? 'checked' : '' }}>
                    Kategori Aktif
                </label>
            </div>
        </div>
        <div class="flex">
            <button class="btn" type="submit">Simpan Kategori</button>
            <a class="btn btn-light" href="{{ route('kategori.index') }}">Batal</a>
        </div>
    </form>
</div>
@endsection
