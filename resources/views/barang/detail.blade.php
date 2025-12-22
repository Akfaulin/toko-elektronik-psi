@extends('layout')
@section('content')
<h2>Detail Riwayat Barang: {{ $barang->nama }}</h2>

@php $selected = $tab ?? null; @endphp

@if($selected === 'masuk')
<div style="max-width: 900px; margin: 0 auto; background:#fff; padding:20px; border-radius:8px; border:2px solid #e0e0e0;">
    <h3 style="margin-top:0;">📥 Riwayat Masuk</h3>
    @if($masuk->count() > 0)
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
                <td class="text-right">{{ $m->jumlah }}</td>
                <td class="text-right">Rp {{ number_format($m->harga_beli,0,',','.') }}</td>
                <td class="text-right">Rp {{ number_format($m->subtotal,0,',','.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @else
    <p style="color:#666;">Belum ada data masuk.</p>
    @endif
</div>
@elseif($selected === 'keluar')
<div style="max-width: 900px; margin: 0 auto; background:#fff; padding:20px; border-radius:8px; border:2px solid #e0e0e0;">
    <h3 style="margin-top:0;">📤 Riwayat Keluar</h3>
    @if($keluar->count() > 0)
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
                <td>{{ $k->penjualan->nomor_struk }}</td>
                <td class="text-right">{{ $k->jumlah }}</td>
                <td class="text-right">Rp {{ number_format($k->harga_jual,0,',','.') }}</td>
                <td class="text-right">Rp {{ number_format($k->subtotal,0,',','.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @else
    <p style="color:#666;">Belum ada data keluar.</p>
    @endif
</div>
@else
<div style="display:grid; grid-template-columns: 1fr 1fr; gap:20px;">
    <div style="background:#fff; padding:20px; border-radius:8px; border:2px solid #e0e0e0;">
        <h3 style="margin-top:0;">📥 Riwayat Masuk</h3>
        @if($masuk->count() > 0)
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
                    <td class="text-right">{{ $m->jumlah }}</td>
                    <td class="text-right">Rp {{ number_format($m->harga_beli,0,',','.') }}</td>
                    <td class="text-right">Rp {{ number_format($m->subtotal,0,',','.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <p style="color:#666;">Belum ada data masuk.</p>
        @endif
    </div>
    <div style="background:#fff; padding:20px; border-radius:8px; border:2px solid #e0e0e0;">
        <h3 style="margin-top:0;">📤 Riwayat Keluar</h3>
        @if($keluar->count() > 0)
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
                    <td>{{ $k->penjualan->nomor_struk }}</td>
                    <td class="text-right">{{ $k->jumlah }}</td>
                    <td class="text-right">Rp {{ number_format($k->harga_jual,0,',','.') }}</td>
                    <td class="text-right">Rp {{ number_format($k->subtotal,0,',','.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <p style="color:#666;">Belum ada data keluar.</p>
        @endif
    </div>
</div>
@endif

<div style="margin-top:16px;">
    <a class="btn btn-secondary" href="{{ route('barang.index') }}">← Kembali</a>

</div>
@endsection