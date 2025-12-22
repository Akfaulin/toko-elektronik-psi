@extends('layout')
@section('content')
@auth
@if($role === 'admin')
<h2>Dashboard Admin</h2>
<p>Selamat datang, <strong>{{ Auth::user()->name }}</strong> (Admin)</p>

<div class="stats-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px; margin: 24px 0;">
    <div class="stat-card" style="background: linear-gradient(135deg, var(--space) 0%, var(--yin) 100%); padding: 24px; border-radius: 16px; box-shadow: 0 8px 20px rgba(25,35,56,0.15); color: #fff;">
        <div style="font-size: 36px; font-weight: bold; margin-bottom: 8px;">{{ $totalBarang }}</div>
        <div style="font-size: 14px; opacity: 0.9;">📦 Total Barang Aktif</div>
    </div>
    <div class="stat-card" style="background: linear-gradient(135deg, var(--space) 0%, var(--yin) 100%); padding: 24px; border-radius: 16px; box-shadow: 0 8px 20px rgba(25,35,56,0.15); color: #fff;">
        <div style="font-size: 36px; font-weight: bold; margin-bottom: 8px;">{{ $totalSupplier }}</div>
        <div style="font-size: 14px; opacity: 0.9;">🏢 Total Supplier</div>
    </div>
    <div class="stat-card" style="background: linear-gradient(135deg, var(--space) 0%, var(--yin) 100%); padding: 24px; border-radius: 16px; box-shadow: 0 8px 20px rgba(25,35,56,0.15); color: #fff;">
        <div style="font-size: 36px; font-weight: bold; margin-bottom: 8px;">{{ $totalTransaksi }}</div>
        <div style="font-size: 14px; opacity: 0.9;">🛒 Total Transaksi</div>
    </div>
    <div class="stat-card" style="background: linear-gradient(135deg, var(--yin) 0%, var(--jordy) 100%); padding: 24px; border-radius: 16px; box-shadow: 0 8px 20px rgba(25,35,56,0.15); color: #fff;">
        <div style="font-size: 28px; font-weight: bold; margin-bottom: 8px;">Rp {{ number_format($totalPenjualan, 0, ',', '.') }}</div>
        <div style="font-size: 14px; opacity: 0.9;">💰 Total Omzet</div>
    </div>
    <div class="stat-card" style="background: linear-gradient(135deg, var(--space) 0%, var(--yin) 100%); padding: 24px; border-radius: 16px; box-shadow: 0 8px 20px rgba(25,35,56,0.15); color: #fff;">
        <div style="font-size: 36px; font-weight: bold; margin-bottom: 8px;">{{ $stokMenipis }}</div>
        <div style="font-size: 14px; opacity: 0.9;">⚠️ Stok Menipis</div>
    </div>
    <div class="stat-card" style="background: linear-gradient(135deg, var(--lavender) 0%, #ffffff 100%); padding: 24px; border-radius: 16px; box-shadow: 0 8px 20px rgba(25,35,56,0.10); color: #0f1a2e;">
        <div style="font-size: 36px; font-weight: bold; margin-bottom: 8px;">{{ $transaksiHariIni }}</div>
        <div style="font-size: 14px; opacity: 0.8;">📅 Transaksi Hari Ini</div>
    </div>
    <div class="stat-card" style="background: linear-gradient(135deg, var(--lavender) 0%, #ffffff 100%); padding: 24px; border-radius: 16px; box-shadow: 0 8px 20px rgba(25,35,56,0.10); color: #0f1a2e;">
        <div style="font-size: 28px; font-weight: bold; margin-bottom: 8px;">Rp {{ number_format($omzetHariIni, 0, ',', '.') }}</div>
        <div style="font-size: 14px; opacity: 0.8;">💵 Omzet Hari Ini</div>
    </div>
    <div class="stat-card" style="background: linear-gradient(135deg, var(--lavender) 0%, #ffffff 100%); padding: 24px; border-radius: 16px; box-shadow: 0 8px 20px rgba(25,35,56,0.10); color: #0f1a2e;">
        <div style="font-size: 18px; font-weight: 700; margin-bottom: 6px;">{{ $terlarisNama ?? 'Tidak ada transaksi' }}</div>
        <div style="font-size: 14px; opacity: 0.8;">Barang Terlaris Hari Ini • Terjual {{ $terlarisQty }}</div>
    </div>
</div>

<h3 style="margin-top: 30px;">Menu Utama</h3>
<div class="flex" style="flex-wrap: wrap; gap: 12px; margin-top: 16px;">
    <a class="btn" href="{{ route('barang.index') }}">📦 Kelola Barang</a>
    <a class="btn" href="{{ route('supplier.index') }}">🏢 Kelola Supplier</a>
    <a class="btn" href="{{ route('barang-masuk.create') }}">📥 Catat Barang Masuk</a>
    <a class="btn" href="{{ route('laporan.index') }}">� Laporan Penjualan</a>
    <a class="btn btn-secondary" href="{{ route('user.index') }}">👥 Manajemen User</a>
</div>

@if($transaksiTerbaru->count() > 0)
<h3 style="margin-top: 30px;">Transaksi Terbaru</h3>
<table style="margin-top: 16px;">
    <thead>
        <tr>
            <th>Tanggal</th>
            <th>Nomor Struk</th>
            <th>Kasir</th>
            <th>Total</th>
        </tr>
    </thead>
    <tbody>
        @foreach($transaksiTerbaru as $trx)
        <tr>
            <td>{{ $trx->tanggal->format('d/m/Y H:i') }}</td>
            <td>{{ $trx->nomor_struk }}</td>
            <td>{{ $trx->pengguna->name ?? 'User Dihapus' }}</td>
            <td>Rp {{ number_format($trx->total, 0, ',', '.') }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endif

@elseif($role === 'kasir')
<h2>Dashboard Kasir</h2>
<p>Selamat datang, <strong>{{ Auth::user()->name }}</strong> (Kasir)</p>

<div class="stats-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px; margin: 24px 0;">
    <div class="stat-card" style="background: linear-gradient(135deg, var(--space) 0%, var(--yin) 100%); padding: 24px; border-radius: 16px; box-shadow: 0 8px 20px rgba(25,35,56,0.15); color: #fff;">
        <div style="font-size: 36px; font-weight: bold; margin-bottom: 8px;">{{ $transaksiHariIni }}</div>
        <div style="font-size: 14px; opacity: 0.9;">📅 Transaksi Hari Ini</div>
    </div>
    <div class="stat-card" style="background: linear-gradient(135deg, var(--yin) 0%, var(--jordy) 100%); padding: 24px; border-radius: 16px; box-shadow: 0 8px 20px rgba(25,35,56,0.15); color: #fff;">
        <div style="font-size: 28px; font-weight: bold; margin-bottom: 8px;">Rp {{ number_format($omzetHariIni, 0, ',', '.') }}</div>
        <div style="font-size: 14px; opacity: 0.9;">💵 Omzet Hari Ini</div>
    </div>
    <div class="stat-card" style="background: linear-gradient(135deg, var(--space) 0%, var(--yin) 100%); padding: 24px; border-radius: 16px; box-shadow: 0 8px 20px rgba(25,35,56,0.15); color: #fff;">
        <div style="font-size: 36px; font-weight: bold; margin-bottom: 8px;">{{ $transaksiBulanIni }}</div>
        <div style="font-size: 14px; opacity: 0.9;">📆 Transaksi Bulan Ini</div>
    </div>
    <div class="stat-card" style="background: linear-gradient(135deg, var(--lavender) 0%, #ffffff 100%); padding: 24px; border-radius: 16px; box-shadow: 0 8px 20px rgba(25,35,56,0.10); color: #0f1a2e;">
        <div style="font-size: 28px; font-weight: bold; margin-bottom: 8px;">Rp {{ number_format($omzetBulanIni, 0, ',', '.') }}</div>
        <div style="font-size: 14px; opacity: 0.8;">💰 Omzet Bulan Ini</div>
    </div>
</div>

<h3 style="margin-top: 30px;">Menu Utama</h3>
<div class="flex" style="flex-wrap: wrap; gap: 12px; margin-top: 16px;">
    <a class="btn" href="{{ route('penjualan.create') }}" style="font-size: 18px; padding: 16px 24px;">💰 Mulai Transaksi Penjualan</a>
</div>

@if($transaksiTerbaru->count() > 0)
<h3 style="margin-top: 30px;">Transaksi Terbaru Saya</h3>
<table style="margin-top: 16px;">
    <thead>
        <tr>
            <th>Tanggal</th>
            <th>Nomor Struk</th>
            <th>Total</th>
        </tr>
    </thead>
    <tbody>
        @foreach($transaksiTerbaru as $trx)
        <tr>
            <td>{{ $trx->tanggal->format('d/m/Y H:i') }}</td>
            <td>{{ $trx->nomor_struk }}</td>
            <td>Rp {{ number_format($trx->total, 0, ',', '.') }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endif
@endif
@else
<p>Silakan login untuk mulai.</p>
@endauth
@endsection
