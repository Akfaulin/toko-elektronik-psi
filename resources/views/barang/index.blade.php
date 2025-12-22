@extends('layout')
@section('content')
<div class="flex" style="justify-content:space-between;align-items:center">
    <h2>Data Barang</h2>
</div>
@if(session('success'))
<div class="alert alert-success">✓ {{ session('success') }}</div>
@endif
@if($errors->has('hapus'))
<div class="alert alert-error">{{ $errors->first('hapus') }}</div>
@endif
<form method="get" action="{{ route('barang.index') }}" style="margin: 16px 0; display: grid; grid-template-columns: 1fr 160px; gap: 12px; align-items: end;">
    <div>
        <label>Cari Nama</label>
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Nama">
    </div>
    <div>
        <button class="btn" type="submit">Cari</button>
    </div>
</form>
<table>
    <thead>
        <tr>
            <th>Kode</th>
            <th>Nama</th>
            <th>Kategori</th>
            <th>Stok</th>
            <th>Harga Jual</th>
            <th>Terakhir Masuk</th>
            <th>Terakhir Keluar</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($barang as $b)
        <tr>
            <td>{{ $b->kode }}</td>
            <td>{{ $b->nama }}</td>
            <td>{{ $b->kategori }}</td>
            <td>{{ $b->stok }}</td>
            <td>{{ number_format($b->harga_jual,0,',','.') }}</td>
            <td>
                @if($b->terakhir_masuk)
                {{ \Carbon\Carbon::parse($b->terakhir_masuk)->format('d/m/Y') }}
                @endif
                <a href="{{ route('barang.detail', ['id' => $b->id, 'tab' => 'masuk']) }}" class="badge badge-info" style="margin-left:6px;">Masuk</a>
            </td>
            <td>
                @if($b->terakhir_keluar)
                {{ \Carbon\Carbon::parse($b->terakhir_keluar)->format('d/m/Y') }}
                @endif
                <a href="{{ route('barang.detail', ['id' => $b->id, 'tab' => 'keluar']) }}" class="badge badge-info" style="margin-left:6px;">Keluar</a>
            </td>
            <td>
                <div class="flex" style="gap:8px;">
                    <a class="btn btn-info" href="{{ route('barang.edit', $b->id) }}" style="padding:6px 12px; font-size:12px;">✏️ Edit</a>
                    <form method="post" action="{{ route('barang.destroy', $b->id) }}">
                        @csrf
                        @method('DELETE')
                        <button type="button" class="btn btn-danger js-delete" data-kind="Barang" data-name="{{ $b->nama }}" style="padding:6px 12px; font-size:12px;">Hapus</button>
                    </form>
                </div>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
{{ $barang->links() }}
@endsection
