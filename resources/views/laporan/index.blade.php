@extends('layout')
@section('content')
<div class="page-header">
    <div>
        <h2>Laporan Penjualan</h2>
        <p class="page-subtitle">Saring data transaksi penjualan, lihat grafik analisis, atau unduh laporan PDF dan Excel.</p>
    </div>
    <div class="flex">
        <a class="btn" href="{{ route('laporan.chart', request()->all()) }}">Lihat Grafik Analisis</a>
        <a class="btn btn-light" href="{{ route('laporan.export', request()->all()) }}">Unduh PDF</a>
        <a class="btn btn-light" href="{{ route('laporan.export_excel', request()->all()) }}">Unduh Excel</a>
    </div>
</div>

@if($errors->any())
<div class="alert alert-error">
    {{ $errors->first() }}
</div>
@endif

<form method="get" action="{{ route('laporan.index') }}" class="filter-box">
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
            <label for="kasir_id">Kasir</label>
            <select id="kasir_id" name="kasir_id">
                <option value="">Semua Kasir</option>
                @foreach($kasirList as $k)
                <option value="{{ $k->id }}" {{ request('kasir_id')==$k->id ? 'selected' : '' }}>{{ $k->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="metode">Metode Pembayaran</label>
            <select id="metode" name="metode">
                <option value="">Semua Metode</option>
                <option value="tunai" {{ request('metode')==='tunai' ? 'selected' : '' }}>Tunai</option>
                <option value="non_tunai" {{ request('metode')==='non_tunai' ? 'selected' : '' }}>Non Tunai</option>
            </select>
        </div>
        <div class="flex" style="gap: 8px;">
            <button class="btn" type="submit">Terapkan Filter</button>
            @if(request()->hasAny(['q', 'dari', 'sampai', 'kasir_id', 'metode']))
            <a href="{{ route('laporan.index') }}" class="btn btn-light">Reset</a>
            @endif
        </div>
    </div>
</form>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 12px; margin: 16px 0;">
    <div style="background: #f8fafc; border: 1px solid var(--border); border-left: 4px solid #2563eb; border-radius: 8px; padding: 14px 16px;">
        <div style="font-size: 12px; color: var(--text-muted); font-weight: 600;">Total Omzet Bersih</div>
        <div style="font-size: 20px; font-weight: 700; color: var(--text-main); margin-top: 4px;">Rp {{ number_format($ringkasanOmzet, 0, ',', '.') }}</div>
    </div>
    <div style="background: #f8fafc; border: 1px solid var(--border); border-left: 4px solid #64748b; border-radius: 8px; padding: 14px 16px;">
        <div style="font-size: 12px; color: var(--text-muted); font-weight: 600;">Total Modal Barang (HPP)</div>
        <div style="font-size: 20px; font-weight: 700; color: var(--text-main); margin-top: 4px;">Rp {{ number_format($ringkasanModal, 0, ',', '.') }}</div>
    </div>
    <div style="background: #f0fdf4; border: 1px solid #bbf7d0; border-left: 4px solid #16a34a; border-radius: 8px; padding: 14px 16px;">
        <div style="font-size: 12px; color: #166534; font-weight: 600;">Estimasi Keuntungan (Laba)</div>
        <div style="font-size: 20px; font-weight: 700; color: #15803d; margin-top: 4px;">
            Rp {{ number_format($ringkasanLaba, 0, ',', '.') }}
            <span style="font-size: 12px; font-weight: 600; color: #166534;">({{ number_format($ringkasanMargin, 1, ',', '.') }}%)</span>
        </div>
    </div>
    @if(($ringkasanRetur ?? 0) > 0)
    <div style="background: #fffbeb; border: 1px solid #fde68a; border-left: 4px solid #d97706; border-radius: 8px; padding: 14px 16px;">
        <div style="font-size: 12px; color: #92400e; font-weight: 600;">Retur Kembali Uang</div>
        <div style="font-size: 20px; font-weight: 700; color: #b45309; margin-top: 4px;">
            Rp {{ number_format($ringkasanRetur, 0, ',', '.') }}
        </div>
    </div>
    @endif
</div>

@if($penjualan->count() > 0)
<div class="table-responsive">
    <table>
        <thead>
            <tr>
                <th>Tanggal &amp; Jam</th>
                <th>Nomor Struk</th>
                <th>Kasir</th>
                <th class="text-right">Total</th>
                <th class="text-right">Diskon</th>
                <th class="text-right">Total Bersih</th>
                <th class="text-right">Est. Untung</th>
                <th>Metode</th>
                <th>Struk</th>
            </tr>
        </thead>
        <tbody>
            @foreach($penjualan as $p)
            @php $laba = $p->hitungLaba(); @endphp
            <tr>
                <td>{{ $p->tanggal->format('d/m/Y H:i') }}</td>
                <td><strong>{{ $p->nomor_struk }}</strong></td>
                <td>{{ $p->pengguna->name ?? 'User Dihapus' }}</td>
                <td class="text-right">Rp {{ number_format($p->total, 0, ',', '.') }}</td>
                <td class="text-right">Rp {{ number_format($p->diskon_total ?? 0, 0, ',', '.') }}</td>
                <td class="text-right"><strong>Rp {{ number_format($p->total - ($p->diskon_total ?? 0), 0, ',', '.') }}</strong></td>
                <td class="text-right" style="color: {{ $laba >= 0 ? '#166534' : '#dc2626' }}; font-weight: 600;">
                    Rp {{ number_format($laba, 0, ',', '.') }}
                </td>
                <td>
                    <span class="badge {{ $p->metode_pembayaran === 'tunai' ? 'badge-success' : 'badge-primary' }}">
                        {{ $p->metode_pembayaran === 'tunai' ? 'Tunai' : 'Non Tunai' }}
                    </span>
                </td>
                <td>
                    <a href="{{ route('struk.print', $p->id) }}" class="btn btn-info btn-sm" target="_blank">Lihat Struk</a>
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
    Tidak ada transaksi yang cocok dengan filter yang dipilih.
</div>
@endif
@endsection
