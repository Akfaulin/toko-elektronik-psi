@extends('layout')
@section('content')
<div class="page-header">
    <div>
        <h2>Kategori Barang</h2>
        <p class="page-subtitle">Kelompokkan produk toko (misalnya Lampu, Kabel, Saklar, MCB) agar barang dengan banyak tipe lebih mudah dicari.</p>
    </div>
    <a class="btn" href="{{ route('kategori.create') }}">+ Tambah Kategori</a>
</div>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif
@if($errors->has('hapus'))
<div class="alert alert-error">{{ $errors->first('hapus') }}</div>
@endif

<div class="table-responsive">
    <table>
        <thead>
            <tr>
                <th>Nama Kategori</th>
                <th>Contoh Tipe Produk</th>
                <th class="text-center">Jumlah Jenis Barang</th>
                <th class="text-center">Total Unit Stok</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($kategori as $kat)
            <tr>
                <td>
                    <strong>{{ $kat->nama }}</strong>
                    @if($kat->deskripsi)
                    <div style="font-size: 12px; color: var(--text-muted); margin-top: 2px;">{{ $kat->deskripsi }}</div>
                    @endif
                </td>
                <td style="font-size: 13px; color: #334155;">{{ $kat->contoh_tipe ?? '-' }}</td>
                <td class="text-center">
                    <a href="{{ route('barang.index', ['kategori_id' => $kat->id]) }}" class="badge badge-primary">
                        {{ $kat->barang_count }} produk
                    </a>
                </td>
                <td class="text-center">{{ (int) ($kat->total_stok ?? 0) }}</td>
                <td>
                    <span class="badge {{ $kat->aktif ? 'badge-success' : 'badge-danger' }}">
                        {{ $kat->aktif ? 'Aktif' : 'Nonaktif' }}
                    </span>
                </td>
                <td>
                    <div class="flex" style="gap: 6px;">
                        <a href="{{ route('kategori.edit', $kat->id) }}" class="btn btn-info btn-sm">Ubah</a>
                        <form method="post" action="{{ route('kategori.destroy', $kat->id) }}" style="margin:0;">
                            @csrf
                            @method('DELETE')
                            <button type="button" class="btn btn-danger btn-sm js-delete" data-kind="Kategori" data-name="{{ $kat->nama }}">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center" style="padding: 32px; color: var(--text-muted);">Belum ada kategori barang.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div style="margin-top: 16px;">
    {{ $kategori->links() }}
</div>
@endsection
