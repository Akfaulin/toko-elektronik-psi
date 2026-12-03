@extends('layout')
@section('content')
<div class="page-header">
    <div>
        <h2>Riwayat Stok: {{ $barang->nama }}</h2>
        <p class="page-subtitle">
            Kode: <strong>{{ $barang->kode }}</strong> &bull;
            Kategori: <strong>{{ $barang->kategoriBarang->nama ?? $barang->kategori ?? '-' }}</strong>
            @if($barang->tipe) &bull; Tipe: <strong>{{ $barang->tipe }}</strong>@endif
            &bull; Sisa Stok: <strong>{{ $barang->stok }} {{ $barang->satuan ?? 'pcs' }}</strong>
            @if(($barang->garansi_hari ?? 0) > 0) &bull; Garansi: <strong>{{ $barang->garansi_label }}</strong>@endif
        </p>
    </div>
    <a class="btn btn-light" href="{{ route('barang.index') }}">Kembali ke Data Barang</a>
</div>

@php $selected = $tab ?? null; @endphp

<div class="flex" style="margin-bottom: 16px;">
    <a href="{{ route('barang.detail', ['id' => $barang->id]) }}" class="btn btn-sm {{ !$selected ? '' : 'btn-light' }}">Tampilkan Semua</a>
    <a href="{{ route('barang.detail', ['id' => $barang->id, 'tab' => 'masuk']) }}" class="btn btn-sm {{ $selected === 'masuk' ? '' : 'btn-light' }}">Riwayat Barang Masuk</a>
    <a href="{{ route('barang.detail', ['id' => $barang->id, 'tab' => 'keluar']) }}" class="btn btn-sm {{ $selected === 'keluar' ? '' : 'btn-light' }}">Riwayat Terjual</a>
    <a href="{{ route('barang.detail', ['id' => $barang->id, 'tab' => 'opname']) }}" class="btn btn-sm {{ $selected === 'opname' ? '' : 'btn-light' }}">Penyesuaian Stok</a>
</div>

@if($selected === 'masuk')
<div class="panel">
    <h3>Riwayat Barang Masuk (Dari Supplier)</h3>
    @if($masuk->count() > 0)
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Supplier</th>
                    <th class="text-right">Jumlah</th>
                    <th class="text-right">Harga Beli</th>
                    <th class="text-right">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($masuk as $m)
                <tr>
                    <td>{{ $m->barangMasuk->tanggal?->format('d/m/Y') }}</td>
                    <td>{{ $m->barangMasuk->supplier->nama ?? '-' }}</td>
                    <td class="text-right">{{ $m->jumlah }} {{ $barang->satuan ?? 'pcs' }}</td>
                    <td class="text-right">Rp {{ number_format($m->harga_beli, 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($m->subtotal, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @else
    <p style="color: var(--text-muted);">Belum ada data barang masuk untuk produk ini.</p>
    @endif
</div>
@elseif($selected === 'keluar')
<div class="panel">
    <h3>Riwayat Barang Keluar (Penjualan Kasir)</h3>
    @if($keluar->count() > 0)
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Nomor Struk</th>
                    <th class="text-right">Jumlah</th>
                    <th class="text-right">Harga Jual</th>
                    <th class="text-right">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($keluar as $k)
                <tr>
                    <td>{{ $k->penjualan->tanggal?->format('d/m/Y H:i') }}</td>
                    <td><strong>{{ $k->penjualan->nomor_struk }}</strong></td>
                    <td class="text-right">{{ $k->jumlah }} {{ $barang->satuan ?? 'pcs' }}</td>
                    <td class="text-right">Rp {{ number_format($k->harga_jual, 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($k->subtotal, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @else
    <p style="color: var(--text-muted);">Belum ada data penjualan untuk produk ini.</p>
    @endif
</div>
@elseif($selected === 'opname')
<div class="panel">
    <h3>Riwayat Penyesuaian Stok (Stok Opname)</h3>
    @if(isset($opname) && $opname->count() > 0)
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th class="text-center">Stok Sistem</th>
                    <th class="text-center">Stok Fisik</th>
                    <th class="text-center">Selisih</th>
                    <th>Alasan</th>
                    <th>Petugas</th>
                </tr>
            </thead>
            <tbody>
                @foreach($opname as $o)
                <tr>
                    <td>{{ $o->tanggal?->format('d/m/Y H:i') }}</td>
                    <td class="text-center">{{ $o->stok_sistem }}</td>
                    <td class="text-center"><strong>{{ $o->stok_fisik }}</strong></td>
                    <td class="text-center">
                        <span class="badge {{ $o->selisih > 0 ? 'badge-success' : ($o->selisih < 0 ? 'badge-danger' : 'badge-info') }}">
                            {{ $o->selisih > 0 ? '+' . $o->selisih : $o->selisih }}
                        </span>
                    </td>
                    <td>{{ $o->alasan }}{{ $o->catatan ? ' — ' . $o->catatan : '' }}</td>
                    <td>{{ $o->pengguna->name ?? '-' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @else
    <p style="color: var(--text-muted);">Belum ada penyesuaian stok untuk barang ini.</p>
    @endif
</div>
@else
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(360px, 1fr)); gap: 20px;">
    <div class="panel">
        <h3>Riwayat Barang Masuk</h3>
        @if($masuk->count() > 0)
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Supplier</th>
                        <th class="text-right">Jumlah</th>
                        <th class="text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($masuk as $m)
                    <tr>
                        <td>{{ $m->barangMasuk->tanggal?->format('d/m/Y') }}</td>
                        <td>{{ $m->barangMasuk->supplier->nama ?? '-' }}</td>
                        <td class="text-right">{{ $m->jumlah }}</td>
                        <td class="text-right">Rp {{ number_format($m->subtotal, 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <p style="color: var(--text-muted);">Belum ada data masuk.</p>
        @endif
    </div>
    <div class="panel">
        <h3>Riwayat Barang Keluar (Terjual)</h3>
        @if($keluar->count() > 0)
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Nomor Struk</th>
                        <th class="text-right">Jumlah</th>
                        <th class="text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($keluar as $k)
                    <tr>
                        <td>{{ $k->penjualan->tanggal?->format('d/m/Y H:i') }}</td>
                        <td>{{ $k->penjualan->nomor_struk }}</td>
                        <td class="text-right">{{ $k->jumlah }}</td>
                        <td class="text-right">Rp {{ number_format($k->subtotal, 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <p style="color: var(--text-muted);">Belum ada data keluar.</p>
        @endif
    </div>
</div>
@endif
@endsection
