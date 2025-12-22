@extends('layout')
@section('content')
<div class="flex" style="justify-content:space-between;align-items:center">
    <h2>📑 Laporan Penjualan</h2>
    <div class="flex" style="gap:8px;">
        <a class="btn btn-secondary" href="{{ route('laporan.chart', request()->all()) }}">📊 Chart</a>
        <a class="btn" href="{{ route('laporan.export', request()->all()) }}">⬇️ Export PDF</a>
        <a class="btn btn-info" href="{{ route('laporan.export_excel', request()->all()) }}">⬇️ Export Excel</a>
    </div>
</div>
<form method="get" action="{{ route('laporan.index') }}" style="margin: 16px 0; display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 12px; align-items: end;">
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
        <label>Kasir</label>
        <select name="kasir_id">
            <option value="">Semua</option>
            @foreach($kasirList as $k)
            <option value="{{ $k->id }}" {{ request('kasir_id')==$k->id ? 'selected' : '' }}>{{ $k->name }}</option>
            @endforeach
        </select>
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

@if($penjualan->count() > 0)
<table>
    <thead>
        <tr>
            <th>Tanggal</th>
            <th>Nomor Struk</th>
            <th>Kasir</th>
            <th>Total</th>
            <th>Metode</th>
        </tr>
    </thead>
    <tbody>
        @foreach($penjualan as $p)
        <tr>
            <td>{{ $p->tanggal->format('d/m/Y H:i') }}</td>
            <td><strong>{{ $p->nomor_struk }}</strong></td>
            <td>{{ $p->pengguna->name ?? 'User Dihapus' }}</td>
            <td><strong>Rp {{ number_format($p->total, 0, ',', '.') }}</strong></td>
            <td>
                <span class="badge {{ $p->metode_pembayaran === 'tunai' ? 'badge-success' : 'badge-primary' }}">
                    {{ $p->metode_pembayaran === 'tunai' ? 'Tunai' : 'Non Tunai' }}
                </span>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
<div style="margin-top: 16px;">
    {{ $penjualan->links() }}
</div>
@else
<div style="text-align: center; padding: 40px; color: #999;">Tidak ada data</div>
@endif
@endsection