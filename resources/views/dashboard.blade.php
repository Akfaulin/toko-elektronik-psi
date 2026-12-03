@extends('layout')
@section('content')
@auth
@if($role === 'admin')
<style>
    .kpi-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 16px;
        margin: 16px 0 24px 0;
    }

    .kpi-card {
        background: #ffffff;
        border: 1px solid var(--border);
        border-radius: 10px;
        padding: 18px 20px;
        border-top: 4px solid var(--primary);
    }

    .kpi-card.green { border-top-color: #16a34a; }
    .kpi-card.red { border-top-color: #dc2626; }
    .kpi-card.slate { border-top-color: #475569; }

    .kpi-label {
        font-size: 13px;
        color: var(--text-muted);
        font-weight: 600;
        margin-bottom: 6px;
    }

    .kpi-value {
        font-size: 26px;
        font-weight: 700;
        color: var(--text-main);
        line-height: 1.2;
    }

    .kpi-sub {
        margin-top: 6px;
        font-size: 12px;
        color: var(--text-muted);
    }

    .periode-summary {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 12px;
        margin: 14px 0 18px 0;
    }

    .periode-box {
        background: #f8fafc;
        border: 1px solid var(--border);
        border-radius: 8px;
        padding: 12px 16px;
    }

    .periode-box-label {
        font-size: 12px;
        color: var(--text-muted);
        font-weight: 600;
    }

    .periode-box-val {
        font-size: 18px;
        font-weight: 700;
        margin-top: 4px;
    }

    .chart-box {
        position: relative;
        height: 320px;
        width: 100%;
    }
</style>

<div class="page-header">
    <div>
        <h2>Ringkasan Toko</h2>
        <p class="page-subtitle">Halo, <strong>{{ Auth::user()->name }}</strong>. Pantau pemasukan, pengeluaran stok, dan kondisi barang toko Anda.</p>
    </div>
    <div class="flex">
        <a class="btn" href="{{ route('barang.create') }}">+ Tambah Barang</a>
        <a class="btn btn-light" href="{{ route('barang-masuk.create') }}">Catat Stok Masuk</a>
        <a class="btn btn-light" href="{{ route('laporan.index') }}">Buka Laporan</a>
    </div>
</div>

<div class="kpi-grid">
    <div class="kpi-card green">
        <div class="kpi-label">Omzet Hari Ini</div>
        <div class="kpi-value">Rp {{ number_format($omzetHariIni, 0, ',', '.') }}</div>
        <div class="kpi-sub">{{ $transaksiHariIni }} transaksi &bull; Est. untung: <strong style="color:#166534;">Rp {{ number_format($labaHariIni, 0, ',', '.') }}</strong></div>
    </div>
    <div class="kpi-card">
        <div class="kpi-label">Produk Paling Laku Hari Ini</div>
        <div class="kpi-value" style="font-size: 19px; margin-top: 4px;">{{ $terlarisNama ?? 'Belum ada transaksi' }}</div>
        <div class="kpi-sub">{{ $terlarisQty > 0 ? 'Terjual ' . $terlarisQty . ' item hari ini' : 'Menunggu transaksi masuk hari ini' }}</div>
    </div>
    <div class="kpi-card green">
        <div class="kpi-label">Total Omzet Keseluruhan</div>
        <div class="kpi-value">Rp {{ number_format($totalPenjualan, 0, ',', '.') }}</div>
        <div class="kpi-sub">{{ $totalTransaksi }} transaksi &bull; Est. untung: <strong style="color:#166534;">Rp {{ number_format($totalLabaKeseluruhan, 0, ',', '.') }}</strong></div>
    </div>
    <div class="kpi-card {{ $stokMenipis > 0 ? 'red' : 'slate' }}">
        <div class="kpi-label">Barang Stok Menipis / Habis</div>
        <div class="kpi-value">{{ $stokMenipis }}</div>
        <div class="kpi-sub">
            <a href="{{ route('barang.index', ['status_stok' => 'menipis']) }}">Lihat barang perlu diisi ulang</a>
        </div>
    </div>
    <div class="kpi-card slate">
        <div class="kpi-label">Total Produk Aktif</div>
        <div class="kpi-value">{{ $totalBarang }}</div>
        <div class="kpi-sub">Tersebar di {{ $totalKategori }} kategori barang</div>
    </div>
    <div class="kpi-card slate">
        <div class="kpi-label">Mitra Supplier</div>
        <div class="kpi-value">{{ $totalSupplier }}</div>
        <div class="kpi-sub"><a href="{{ route('supplier.index') }}">Kelola data supplier</a></div>
    </div>
</div>

<div class="panel">
    <div class="page-header" style="margin-bottom: 6px;">
        <div>
            <h3 style="margin: 0;">Grafik Tren Omzet (Pemasukan &amp; Pengeluaran)</h3>
            <p class="page-subtitle">Perbandingan uang masuk dari penjualan kasir vs pengeluaran kulakan barang dalam {{ $periode }} hari terakhir.</p>
        </div>
        <div class="flex" style="align-items: center; gap: 6px;">
            <span style="font-size: 13px; color: var(--text-muted); font-weight: 600;">Periode:</span>
            <a href="{{ route('dashboard', ['periode' => 7]) }}" class="btn btn-sm {{ $periode === 7 ? '' : 'btn-light' }}">7 Hari</a>
            <a href="{{ route('dashboard', ['periode' => 14]) }}" class="btn btn-sm {{ $periode === 14 ? '' : 'btn-light' }}">14 Hari</a>
            <a href="{{ route('dashboard', ['periode' => 30]) }}" class="btn btn-sm {{ $periode === 30 ? '' : 'btn-light' }}">30 Hari</a>
        </div>
    </div>

    <div class="periode-summary">
        <div class="periode-box" style="border-left: 4px solid #16a34a;">
            <div class="periode-box-label">Pemasukan Penjualan ({{ $periode }} Hari)</div>
            <div class="periode-box-val" style="color: #166534;">Rp {{ number_format($totalPemasukanPeriode, 0, ',', '.') }}</div>
        </div>
        <div class="periode-box" style="border-left: 4px solid #0891b2;">
            <div class="periode-box-label">Estimasi Keuntungan ({{ $periode }} Hari)</div>
            <div class="periode-box-val" style="color: #0e7490;">Rp {{ number_format($totalLabaPeriode, 0, ',', '.') }}</div>
        </div>
        <div class="periode-box" style="border-left: 4px solid #dc2626;">
            <div class="periode-box-label">Pengeluaran Stok Masuk ({{ $periode }} Hari)</div>
            <div class="periode-box-val" style="color: #991b1b;">Rp {{ number_format($totalPengeluaranPeriode, 0, ',', '.') }}</div>
        </div>
        <div class="periode-box" style="border-left: 4px solid #2563eb;">
            <div class="periode-box-label">Selisih Arus Kas ({{ $periode }} Hari)</div>
            <div class="periode-box-val" style="color: {{ $selisihPeriode >= 0 ? '#1d4ed8' : '#b91c1c' }};">
                {{ $selisihPeriode >= 0 ? '+' : '-' }} Rp {{ number_format(abs($selisihPeriode), 0, ',', '.') }}
            </div>
        </div>
    </div>

    <div class="chart-box">
        <canvas id="omzetTrendChart"></canvas>
    </div>
</div>

@if($barangMenipisList->count() > 0)
<div class="panel">
    <div class="page-header" style="margin-bottom: 8px;">
        <div>
            <h3 style="margin: 0; color: #991b1b;">Perlu Segera Kulakan (Stok Menipis)</h3>
            <p class="page-subtitle">Barang berikut jumlah stoknya sudah mencapai batas minimum.</p>
        </div>
        <a href="{{ route('barang-masuk.create') }}" class="btn btn-sm">Catat Barang Masuk</a>
    </div>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama Barang</th>
                    <th>Kategori &amp; Tipe</th>
                    <th class="text-center">Sisa Stok</th>
                    <th class="text-center">Batas Minimum</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($barangMenipisList as $bm)
                <tr>
                    <td><strong>{{ $bm->kode }}</strong></td>
                    <td>
                        {{ $bm->nama }}
                        @if($bm->merk)
                        <div style="font-size: 12px; color: var(--text-muted);">Merk: {{ $bm->merk }}</div>
                        @endif
                    </td>
                    <td>
                        <span class="badge badge-info">{{ $bm->kategoriBarang->nama ?? $bm->kategori ?? '-' }}</span>
                        @if($bm->tipe)
                        <div style="font-size: 12px; color: var(--text-muted); margin-top: 3px;">Tipe: {{ $bm->tipe }}</div>
                        @endif
                    </td>
                    <td class="text-center">
                        <span class="badge {{ $bm->stok <= 0 ? 'badge-danger' : 'badge-warning' }}">
                            {{ $bm->stok }} {{ $bm->satuan ?? 'pcs' }}
                        </span>
                    </td>
                    <td class="text-center">{{ $bm->stok_minimum }} {{ $bm->satuan ?? 'pcs' }}</td>
                    <td>
                        <a href="{{ route('barang.edit', $bm->id) }}" class="btn btn-info btn-sm">Ubah / Cek</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif

@if($transaksiTerbaru->count() > 0)
<div class="panel">
    <div class="page-header" style="margin-bottom: 8px;">
        <div>
            <h3 style="margin: 0;">Transaksi Penjualan Terbaru</h3>
            <p class="page-subtitle">6 nota penjualan terakhir yang tercatat oleh kasir.</p>
        </div>
        <a href="{{ route('laporan.index') }}" class="btn btn-light btn-sm">Lihat Semua Transaksi</a>
    </div>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Tanggal &amp; Jam</th>
                    <th>Nomor Struk</th>
                    <th>Kasir</th>
                    <th>Metode</th>
                    <th class="text-right">Total Tagihan</th>
                    <th class="text-right">Est. Untung</th>
                </tr>
            </thead>
            <tbody>
                @foreach($transaksiTerbaru as $trx)
                @php $labaTrx = $trx->hitungLaba(); @endphp
                <tr>
                    <td>{{ $trx->tanggal->format('d/m/Y H:i') }}</td>
                    <td><strong>{{ $trx->nomor_struk }}</strong></td>
                    <td>{{ $trx->pengguna->name ?? 'User Dihapus' }}</td>
                    <td>
                        <span class="badge {{ $trx->metode_pembayaran === 'tunai' ? 'badge-success' : 'badge-primary' }}">
                            {{ $trx->metode_pembayaran === 'tunai' ? 'Tunai' : 'Non Tunai' }}
                        </span>
                    </td>
                    <td class="text-right"><strong>Rp {{ number_format($trx->total - ($trx->diskon_total ?? 0), 0, ',', '.') }}</strong></td>
                    <td class="text-right" style="color: {{ $labaTrx >= 0 ? '#166534' : '#dc2626' }}; font-weight: 600;">
                        Rp {{ number_format($labaTrx, 0, ',', '.') }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    (function() {
        const formatRp = (val) => 'Rp ' + new Intl.NumberFormat('id-ID').format(val || 0);

        new Chart(document.getElementById('omzetTrendChart'), {
            type: 'line',
            data: {
                labels: @json($chartTanggalLabels),
                datasets: [
                    {
                        label: 'Pemasukan (Penjualan)',
                        data: @json($chartPemasukanHarian),
                        borderColor: '#16a34a',
                        backgroundColor: 'rgba(22, 163, 74, 0.12)',
                        fill: true,
                        tension: 0.3,
                        borderWidth: 2.5,
                        pointRadius: 4,
                        pointBackgroundColor: '#16a34a'
                    },
                    {
                        label: 'Pengeluaran (Stok Masuk)',
                        data: @json($chartPengeluaranHarian),
                        borderColor: '#dc2626',
                        backgroundColor: 'rgba(220, 38, 38, 0.08)',
                        fill: true,
                        tension: 0.3,
                        borderWidth: 2.5,
                        pointRadius: 4,
                        pointBackgroundColor: '#dc2626'
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: (v) => v >= 1000000 ? 'Rp ' + (v / 1000000).toFixed(1) + ' jt' : formatRp(v)
                        }
                    }
                },
                plugins: {
                    legend: {
                        position: 'top',
                        labels: { boxWidth: 14, font: { size: 13 } }
                    },
                    tooltip: {
                        callbacks: {
                            label: (ctx) => `${ctx.dataset.label}: ${formatRp(ctx.parsed.y)}`
                        }
                    }
                }
            }
        });
    })();
</script>

@elseif($role === 'kasir')
<style>
    .kpi-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 16px;
        margin: 20px 0;
    }

    .kpi-card {
        background: #ffffff;
        border: 1px solid var(--border);
        border-radius: 10px;
        padding: 18px 20px;
        border-top: 4px solid var(--primary);
    }

    .kpi-card.green { border-top-color: #16a34a; }

    .kpi-label {
        font-size: 13px;
        color: var(--text-muted);
        font-weight: 600;
        margin-bottom: 6px;
    }

    .kpi-value {
        font-size: 26px;
        font-weight: 700;
        color: var(--text-main);
    }
</style>

<div class="page-header">
    <div>
        <h2>Ringkasan Kasir</h2>
        <p class="page-subtitle">Selamat bertugas, <strong>{{ Auth::user()->name }}</strong>. Mulai transaksi baru atau cek riwayat struk di bawah.</p>
    </div>
    <div class="flex">
        <a class="btn" href="{{ route('penjualan.create') }}" style="padding: 12px 22px; font-size: 15px;">Buka Kasir (Transaksi Baru)</a>
        <a class="btn btn-light" href="{{ route('penjualan.riwayat') }}">Lihat Riwayat Struk</a>
    </div>
</div>

<div class="kpi-grid">
    <div class="kpi-card">
        <div class="kpi-label">Transaksi Saya Hari Ini</div>
        <div class="kpi-value">{{ $transaksiHariIni }}</div>
    </div>
    <div class="kpi-card green">
        <div class="kpi-label">Omzet Saya Hari Ini</div>
        <div class="kpi-value">Rp {{ number_format($omzetHariIni, 0, ',', '.') }}</div>
    </div>
    <div class="kpi-card">
        <div class="kpi-label">Transaksi Bulan Ini</div>
        <div class="kpi-value">{{ $transaksiBulanIni }}</div>
    </div>
    <div class="kpi-card green">
        <div class="kpi-label">Omzet Bulan Ini</div>
        <div class="kpi-value">Rp {{ number_format($omzetBulanIni, 0, ',', '.') }}</div>
    </div>
</div>

@if($transaksiTerbaru->count() > 0)
<div class="panel">
    <div class="page-header" style="margin-bottom: 8px;">
        <div>
            <h3 style="margin: 0;">Transaksi Terbaru Saya</h3>
            <p class="page-subtitle">Daftar penjualan terakhir yang Anda proses.</p>
        </div>
        <a href="{{ route('penjualan.riwayat') }}" class="btn btn-light btn-sm">Semua Riwayat</a>
    </div>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Tanggal &amp; Jam</th>
                    <th>Nomor Struk</th>
                    <th>Metode</th>
                    <th class="text-right">Total Tagihan</th>
                    <th>Struk</th>
                </tr>
            </thead>
            <tbody>
                @foreach($transaksiTerbaru as $trx)
                <tr>
                    <td>{{ $trx->tanggal->format('d/m/Y H:i') }}</td>
                    <td><strong>{{ $trx->nomor_struk }}</strong></td>
                    <td>
                        <span class="badge {{ $trx->metode_pembayaran === 'tunai' ? 'badge-success' : 'badge-primary' }}">
                            {{ $trx->metode_pembayaran === 'tunai' ? 'Tunai' : 'Non Tunai' }}
                        </span>
                    </td>
                    <td class="text-right"><strong>Rp {{ number_format($trx->total - ($trx->diskon_total ?? 0), 0, ',', '.') }}</strong></td>
                    <td>
                        <a href="{{ route('struk.print', $trx->id) }}" class="btn btn-info btn-sm" target="_blank">Lihat Struk</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif
@endif
@else
<p>Silakan masuk untuk mulai menggunakan sistem.</p>
@endauth
@endsection
