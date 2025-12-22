@extends('layout')
@section('content')
<div class="flex" style="justify-content:space-between;align-items:center">
    <h2>📋 Riwayat Transaksi</h2>
    <a class="btn" href="{{ route('penjualan.create') }}">➕ Transaksi Baru</a>
</div>
<form method="get" action="{{ route('penjualan.riwayat') }}" style="margin: 16px 0; display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 12px; align-items: end;">
    <div>
        <label>Cari Nomor Struk</label>
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Mis: TRX-XXXX">
    </div>
    <div>
        <label>Dari</label>
        <input type="date" name="dari" value="{{ request('dari') }}">
    </div>
    <div>
        <label>Sampai</label>
        <input type="date" name="sampai" value="{{ request('sampai') }}">
    </div>
    <div>
        <label>Metode</label>
        <select name="metode">
            <option value="">Semua</option>
            <option value="tunai" {{ request('metode')==='tunai' ? 'selected' : '' }}>Tunai</option>
            <option value="non_tunai" {{ request('metode')==='non_tunai' ? 'selected' : '' }}>Non Tunai</option>
        </select>
    </div>
    <div>
        <button class="btn" type="submit">Filter</button>
    </div>
</form>

@if(session('success'))
<div class="alert alert-success">
    ✓ {{ session('success') }}
</div>
@endif

@if($penjualan->count() > 0)
<table>
    <thead>
        <tr>
            <th>Tanggal</th>
            <th>Nomor Struk</th>
            <th>Total</th>
            <th>Metode Pembayaran</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($penjualan as $p)
        <tr>
            <td>{{ $p->tanggal->format('d/m/Y H:i') }}</td>
            <td><strong>{{ $p->nomor_struk }}</strong></td>
            <td><strong>Rp {{ number_format($p->total, 0, ',', '.') }}</strong></td>
            <td>
                <span class="badge badge-info">{{ $p->metode_pembayaran === 'tunai' ? 'Tunai' : 'Non Tunai' }}</span>
            </td>
            <td>
                <a href="{{ route('struk.download', $p->id) }}" class="btn btn-info" style="padding: 8px 16px; font-size: 13px;">
                    📥 Download
                </a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
<div style="margin-top: 16px;">
    {{ $penjualan->links() }}
</div>
@else
<div style="text-align: center; padding: 40px; color: #999;">
    <p style="font-size: 18px;">Belum ada transaksi</p>
    <a href="{{ route('penjualan.create') }}" class="btn" style="margin-top: 16px;">Buat Transaksi Pertama</a>
</div>
@endif
@endsection