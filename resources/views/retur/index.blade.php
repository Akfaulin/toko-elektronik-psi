@extends('layout')
@section('content')
<div class="page-header">
    <div>
        <h2>Retur &amp; Klaim Garansi</h2>
        <p class="page-subtitle">Catat pengembalian atau penukaran barang rusak/klaim garansi dari pembeli agar stok toko tetap akurat.</p>
    </div>
    <a class="btn" href="{{ route('retur.create') }}">+ Catat Retur / Garansi</a>
</div>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 12px; margin-bottom: 18px;">
    <div style="background: #f8fafc; border: 1px solid var(--border); border-left: 4px solid #2563eb; border-radius: 8px; padding: 14px 16px;">
        <div style="font-size: 12px; color: var(--text-muted); font-weight: 600;">Total Catatan Retur</div>
        <div style="font-size: 22px; font-weight: 700; margin-top: 4px;">{{ $totalRetur }} kasus</div>
    </div>
    <div style="background: #f8fafc; border: 1px solid var(--border); border-left: 4px solid #0891b2; border-radius: 8px; padding: 14px 16px;">
        <div style="font-size: 12px; color: var(--text-muted); font-weight: 600;">Tukar Unit Baru</div>
        <div style="font-size: 22px; font-weight: 700; margin-top: 4px;">{{ $totalTukarBaru }} kasus</div>
    </div>
    <div style="background: #f8fafc; border: 1px solid var(--border); border-left: 4px solid #d97706; border-radius: 8px; padding: 14px 16px;">
        <div style="font-size: 12px; color: var(--text-muted); font-weight: 600;">Total Pengembalian Uang</div>
        <div style="font-size: 22px; font-weight: 700; margin-top: 4px;">Rp {{ number_format($totalKembaliUang, 0, ',', '.') }}</div>
    </div>
</div>

<form method="get" action="{{ route('retur.index') }}" class="filter-box">
    <div style="display: grid; grid-template-columns: 2fr 1fr auto; gap: 12px; align-items: end;">
        <div>
            <label for="q">Cari Struk / Barang / Alasan</label>
            <input id="q" type="text" name="q" value="{{ request('q') }}" placeholder="Ketik nomor struk atau nama barang">
        </div>
        <div>
            <label for="tindakan">Jenis Penyelesaian</label>
            <select id="tindakan" name="tindakan">
                <option value="">Semua</option>
                <option value="tukar_baru" {{ request('tindakan') === 'tukar_baru' ? 'selected' : '' }}>Tukar Barang Baru</option>
                <option value="kembali_uang" {{ request('tindakan') === 'kembali_uang' ? 'selected' : '' }}>Kembali Uang</option>
            </select>
        </div>
        <div class="flex" style="gap: 8px;">
            <button class="btn" type="submit">Cari</button>
            @if(request()->hasAny(['q', 'tindakan']))
            <a href="{{ route('retur.index') }}" class="btn btn-light">Reset</a>
            @endif
        </div>
    </div>
</form>

<div class="table-responsive">
    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Nomor Struk</th>
                <th>Barang</th>
                <th class="text-center">Jumlah</th>
                <th>Alasan &amp; Catatan</th>
                <th>Penyelesaian</th>
                <th>Kondisi</th>
                <th class="text-right">Uang Kembali</th>
            </tr>
        </thead>
        <tbody>
            @forelse($retur as $r)
            <tr>
                <td>{{ $r->tanggal?->format('d/m/Y H:i') }}</td>
                <td>
                    <strong>{{ $r->penjualan->nomor_struk ?? '-' }}</strong>
                    <div style="font-size: 12px; color: var(--text-muted);">Petugas: {{ $r->pengguna->name ?? '-' }}</div>
                </td>
                <td>
                    <strong>{{ $r->barang->nama ?? '-' }}</strong>
                    @if($r->barang && $r->barang->garansi_hari > 0)
                    <div style="font-size: 12px; color: #1d4ed8;">Garansi {{ $r->barang->garansi_label }}</div>
                    @endif
                </td>
                <td class="text-center"><strong>{{ $r->jumlah }}</strong> {{ $r->barang->satuan ?? 'pcs' }}</td>
                <td>
                    <div>{{ $r->alasan }}</div>
                    @if($r->catatan)
                    <div style="font-size: 12px; color: var(--text-muted); margin-top: 2px;">{{ $r->catatan }}</div>
                    @endif
                </td>
                <td>
                    <span class="badge {{ $r->tindakan === 'tukar_baru' ? 'badge-primary' : 'badge-warning' }}">
                        {{ $r->tindakan === 'tukar_baru' ? 'Tukar Baru' : 'Kembali Uang' }}
                    </span>
                </td>
                <td>
                    <span class="badge {{ $r->kondisi_barang === 'layak_jual' ? 'badge-success' : 'badge-danger' }}">
                        {{ $r->kondisi_barang === 'layak_jual' ? 'Layak Jual' : 'Rusak' }}
                    </span>
                </td>
                <td class="text-right">
                    {{ $r->nominal_kembali > 0 ? 'Rp ' . number_format($r->nominal_kembali, 0, ',', '.') : '-' }}
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="text-center" style="padding: 36px; color: var(--text-muted);">
                    Belum ada catatan retur atau klaim garansi.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div style="margin-top: 16px;">
    {{ $retur->links() }}
</div>
@endsection
