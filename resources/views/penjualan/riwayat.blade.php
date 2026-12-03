@extends('layout')
@section('content')
<div class="page-header">
    <div>
        <h2>Riwayat Transaksi Saya</h2>
        <p class="page-subtitle">Daftar penjualan yang pernah Anda proses. Klik Lihat Struk atau Unduh PDF untuk mencetak nota.</p>
    </div>
    <a class="btn" href="{{ route('penjualan.create') }}">+ Transaksi Baru</a>
</div>

<form method="get" action="{{ route('penjualan.riwayat') }}" class="filter-box">
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(170px, 1fr)); gap: 12px; align-items: end;">
        <div>
            <label for="q">Cari Nomor Struk</label>
            <input id="q" type="text" name="q" value="{{ request('q') }}" placeholder="Contoh: TRX-20261202">
        </div>
        <div>
            <label for="dari">Dari Tanggal</label>
            <input id="dari" type="date" name="dari" value="{{ request('dari') }}">
        </div>
        <div>
            <label for="sampai">Sampai Tanggal</label>
            <input id="sampai" type="date" name="sampai" value="{{ request('sampai') }}">
        </div>
        <div>
            <label for="metode">Metode</label>
            <select id="metode" name="metode">
                <option value="">Semua Metode</option>
                <option value="tunai" {{ request('metode')==='tunai' ? 'selected' : '' }}>Tunai</option>
                <option value="non_tunai" {{ request('metode')==='non_tunai' ? 'selected' : '' }}>Non Tunai</option>
            </select>
        </div>
        <div class="flex" style="gap: 8px;">
            <button class="btn" type="submit">Cari</button>
            @if(request()->hasAny(['q', 'dari', 'sampai', 'metode']))
            <a href="{{ route('penjualan.riwayat') }}" class="btn btn-light">Reset</a>
            @endif
        </div>
    </div>
</form>

@if(session('success'))
<div class="alert alert-success" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
    <span>{{ session('success') }}</span>
    @if(session('last_trx_id'))
    <a href="{{ route('struk.print', session('last_trx_id')) }}" class="btn btn-sm" target="_blank">Lihat / Cetak Struk</a>
    @endif
</div>
@endif

@if($penjualan->count() > 0)
<div class="table-responsive">
    <table>
        <thead>
            <tr>
                <th>Tanggal &amp; Jam</th>
                <th>Nomor Struk</th>
                <th class="text-right">Total Tagihan</th>
                <th>Metode Pembayaran</th>
                <th>Struk</th>
            </tr>
        </thead>
        <tbody>
            @foreach($penjualan as $p)
            <tr>
                <td>{{ $p->tanggal->format('d/m/Y H:i') }}</td>
                <td><strong>{{ $p->nomor_struk }}</strong></td>
                <td class="text-right"><strong>Rp {{ number_format($p->total - ($p->diskon_total ?? 0), 0, ',', '.') }}</strong></td>
                <td>
                    <span class="badge {{ $p->metode_pembayaran === 'tunai' ? 'badge-success' : 'badge-primary' }}">
                        {{ $p->metode_pembayaran === 'tunai' ? 'Tunai' : 'Non Tunai' }}
                    </span>
                </td>
                <td>
                    <div class="flex" style="gap: 6px;">
                        <a href="{{ route('struk.print', $p->id) }}" class="btn btn-info btn-sm" target="_blank">Lihat Struk</a>
                        <a href="{{ route('struk.download', $p->id) }}" class="btn btn-light btn-sm">Unduh PDF</a>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div style="margin-top: 16px;">
    {{ $penjualan->links() }}
</div>
@else
<div style="text-align: center; padding: 40px; color: var(--text-muted);">
    <p style="font-size: 16px;">Belum ada transaksi yang tercatat.</p>
    <a href="{{ route('penjualan.create') }}" class="btn" style="margin-top: 10px;">Buat Transaksi Pertama</a>
</div>
@endif
@endsection
