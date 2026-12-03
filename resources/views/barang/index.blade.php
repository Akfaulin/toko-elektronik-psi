@extends('layout')
@section('content')
<div class="page-header">
    <div>
        <h2>Data Barang Toko</h2>
        <p class="page-subtitle">Kelola daftar produk, kategori, tipe, harga beli/jual, dan pantau ketersediaan stok.</p>
    </div>
    <div class="flex">
        <a class="btn btn-light" href="{{ route('kategori.index') }}">Kelola Kategori</a>
        <a class="btn" href="{{ route('barang.create') }}">+ Tambah Barang Baru</a>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif
@if($errors->has('hapus'))
<div class="alert alert-error">{{ $errors->first('hapus') }}</div>
@endif

<form method="get" action="{{ route('barang.index') }}" class="filter-box">
    <div style="display: grid; grid-template-columns: 2fr 1.2fr 1fr auto; gap: 12px; align-items: end;">
        <div>
            <label for="q">Cari Barang</label>
            <input id="q" type="text" name="q" value="{{ request('q') }}" placeholder="Ketik nama, kode, merk, atau tipe (mis: LED, NYM, Philips)">
        </div>
        <div>
            <label for="kategori_id">Kategori</label>
            <select id="kategori_id" name="kategori_id">
                <option value="">Semua Kategori</option>
                @foreach($kategoriList as $kat)
                <option value="{{ $kat->id }}" {{ (string) request('kategori_id') === (string) $kat->id ? 'selected' : '' }}>
                    {{ $kat->nama }}
                </option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="status_stok">Kondisi Stok</label>
            <select id="status_stok" name="status_stok">
                <option value="">Semua Kondisi</option>
                <option value="menipis" {{ request('status_stok') === 'menipis' ? 'selected' : '' }}>Perlu Restok (Menipis / Habis)</option>
                <option value="habis" {{ request('status_stok') === 'habis' ? 'selected' : '' }}>Stok Habis</option>
                <option value="aman" {{ request('status_stok') === 'aman' ? 'selected' : '' }}>Stok Aman</option>
            </select>
        </div>
        <div class="flex" style="gap: 8px;">
            <button class="btn" type="submit">Cari</button>
            @if(request()->hasAny(['q', 'kategori_id', 'status_stok']))
            <a href="{{ route('barang.index') }}" class="btn btn-light">Reset</a>
            @endif
        </div>
    </div>
</form>

<div class="table-responsive">
    <table>
        <thead>
            <tr>
                <th>Kode</th>
                <th>Nama Barang &amp; Merk</th>
                <th>Kategori &amp; Tipe</th>
                <th class="text-center">Stok</th>
                <th class="text-right">Harga Beli</th>
                <th class="text-right">Harga Jual</th>
                <th>Riwayat Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($barang as $b)
            @php
                $isHabis = $b->stok <= 0;
                $isMenipis = !$isHabis && $b->stok <= ($b->stok_minimum ?? 5);
            @endphp
            <tr>
                <td><strong>{{ $b->kode }}</strong></td>
                <td>
                    <strong>{{ $b->nama }}</strong>
                    @if(!$b->aktif)
                    <span class="badge badge-danger" style="margin-left: 4px;">Nonaktif</span>
                    @endif
                    @if($b->merk || ($b->garansi_hari ?? 0) > 0)
                    <div style="font-size: 12px; color: var(--text-muted); margin-top: 2px;">
                        @if($b->merk)Merk: {{ $b->merk }}@endif
                        @if($b->merk && ($b->garansi_hari ?? 0) > 0) &bull; @endif
                        @if(($b->garansi_hari ?? 0) > 0)<span style="color:#1d4ed8; font-weight:600;">Garansi {{ $b->garansi_label }}</span>@endif
                    </div>
                    @endif
                </td>
                <td>
                    <span class="badge badge-info">{{ $b->kategoriBarang->nama ?? $b->kategori ?? '-' }}</span>
                    @if($b->tipe)
                    <div style="font-size: 12px; color: var(--text-muted); margin-top: 4px;">Tipe: {{ $b->tipe }}</div>
                    @endif
                </td>
                <td class="text-center">
                    <div>
                        <strong>{{ $b->stok }}</strong> {{ $b->satuan ?? 'pcs' }}
                    </div>
                    <div style="margin-top: 3px;">
                        @if($isHabis)
                        <span class="badge badge-danger">Habis</span>
                        @elseif($isMenipis)
                        <span class="badge badge-warning">Menipis</span>
                        @else
                        <span class="badge badge-success">Aman</span>
                        @endif
                    </div>
                </td>
                <td class="text-right">Rp {{ number_format($b->harga_beli, 0, ',', '.') }}</td>
                <td class="text-right"><strong>Rp {{ number_format($b->harga_jual, 0, ',', '.') }}</strong></td>
                <td>
                    <div style="display: flex; flex-direction: column; gap: 4px;">
                        <a href="{{ route('barang.detail', ['id' => $b->id, 'tab' => 'masuk']) }}" class="badge badge-primary">
                            Masuk{{ $b->terakhir_masuk ? ': ' . \Carbon\Carbon::parse($b->terakhir_masuk)->format('d/m/y') : '' }}
                        </a>
                        <a href="{{ route('barang.detail', ['id' => $b->id, 'tab' => 'keluar']) }}" class="badge badge-info">
                            Keluar{{ $b->terakhir_keluar ? ': ' . \Carbon\Carbon::parse($b->terakhir_keluar)->format('d/m/y') : '' }}
                        </a>
                    </div>
                </td>
                <td>
                    <div class="flex" style="gap: 6px; flex-wrap: nowrap;">
                        <a class="btn btn-info btn-sm" href="{{ route('barang.edit', $b->id) }}">Ubah</a>
                        <form method="post" action="{{ route('barang.destroy', $b->id) }}" style="margin:0;">
                            @csrf
                            @method('DELETE')
                            <button type="button" class="btn btn-danger btn-sm js-delete" data-kind="Barang" data-name="{{ $b->nama }}">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="text-center" style="padding: 36px; color: var(--text-muted);">
                    Tidak ada barang yang sesuai dengan pencarian.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div style="margin-top: 16px;">
    {{ $barang->links() }}
</div>
@endsection
