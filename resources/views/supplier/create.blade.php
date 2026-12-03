@extends('layout')
@section('content')
<div class="page-header">
    <div>
        <h2>Tambah Supplier Baru</h2>
        <p class="page-subtitle">Daftarkan data pemasok atau distributor barang baru.</p>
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
    <form method="post" action="{{ route('supplier.store') }}">
        @csrf
        <div class="row">
            <div>
                <label for="nama">Nama Supplier / Perusahaan</label>
                <input id="nama" name="nama" value="{{ old('nama') }}" required placeholder="Contoh: PT Sumber Cahaya Elektrindo">
            </div>
            <div>
                <label for="telepon">Nomor Telepon</label>
                <input id="telepon" name="telepon" value="{{ old('telepon') }}" placeholder="Contoh: 031-5552100">
            </div>
            <div>
                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="Contoh: sales@supplier.co.id">
            </div>
            <div>
                <label for="kontak">Nama Kontak / Sales</label>
                <input id="kontak" name="kontak" value="{{ old('kontak') }}" placeholder="Contoh: Pak Hendra">
            </div>
            <div style="grid-column: 1 / -1;">
                <label for="alamat">Alamat Lengkap</label>
                <textarea id="alamat" name="alamat" rows="2">{{ old('alamat') }}</textarea>
            </div>
            <div style="grid-column: 1 / -1;">
                <label for="keterangan">Keterangan (Barang yang Dipasok)</label>
                <textarea id="keterangan" name="keterangan" rows="2">{{ old('keterangan') }}</textarea>
            </div>
        </div>
        <div class="flex">
            <button class="btn" type="submit">Simpan Supplier</button>
            <a class="btn btn-light" href="{{ route('supplier.index') }}">Batal</a>
        </div>
    </form>
</div>
@endsection
