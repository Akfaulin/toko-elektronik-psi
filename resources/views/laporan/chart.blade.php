@extends('layout')
@section('content')
<style>
    .summary-cards {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 14px;
        margin: 16px 0 24px 0;
    }

    .summary-card {
        background: #f8fafc;
        border: 1px solid var(--border);
        border-radius: 10px;
        padding: 16px;
        border-top: 3px solid var(--primary);
    }

    .summary-card.green { border-top-color: #16a34a; }

    .summary-card-label {
        font-size: 13px;
        color: var(--text-muted);
        font-weight: 600;
    }

    .summary-card-val {
        font-size: 22px;
        font-weight: 700;
        color: var(--text-main);
        margin-top: 4px;
    }

    .analytics-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
    }

    .chart-panel {
        background: #fff;
        border: 1px solid var(--border);
        border-radius: 10px;
        padding: 20px;
    }

    .chart-panel h3 {
        margin: 0 0 4px 0;
        font-size: 16px;
    }

    .chart-panel p {
        margin: 0 0 14px 0;
        font-size: 13px;
        color: var(--text-muted);
    }

    .chart-area {
        position: relative;
        height: 290px;
        width: 100%;
    }

    @media (max-width: 900px) {
        .analytics-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="page-header">
    <div>
        <h2>Grafik Analisis Penjualan</h2>
        <p class="page-subtitle">Periode: <strong>{{ $bulanLabel }}</strong> &bull; Grafik mengikuti filter yang Anda pilih di halaman Laporan.</p>
    </div>
    <div class="flex">
        <a class="btn btn-light" href="{{ route('laporan.index', $filters) }}">Kembali ke Laporan</a>
        <a class="btn" href="{{ route('laporan.export', $filters) }}">Unduh PDF</a>
        <a class="btn btn-light" href="{{ route('laporan.export_excel', $filters) }}">Unduh Excel</a>
    </div>
</div>

<div class="summary-cards">
    <div class="summary-card green">
        <div class="summary-card-label">Total Omzet Bersih</div>
        <div class="summary-card-val">Rp {{ number_format($totalOmzet, 0, ',', '.') }}</div>
    </div>
    <div class="summary-card">
        <div class="summary-card-label">Jumlah Transaksi</div>
        <div class="summary-card-val">{{ $totalTransaksi }} nota</div>
    </div>
    <div class="summary-card">
        <div class="summary-card-label">Total Barang Terjual</div>
        <div class="summary-card-val">{{ $totalItemTerjual }} item</div>
    </div>
    <div class="summary-card green">
        <div class="summary-card-label">Rata-rata per Transaksi</div>
        <div class="summary-card-val">Rp {{ number_format($rataRataTransaksi, 0, ',', '.') }}</div>
    </div>
</div>

@if(count($labels) === 0)
<div class="panel text-center" style="padding: 48px; color: var(--text-muted);">
    Belum ada data penjualan yang sesuai dengan filter untuk ditampilkan dalam grafik.
</div>
@else
<div class="analytics-grid">
    <div class="chart-panel" style="grid-column: 1 / -1;">
        <h3>1. Tren Pemasukan Harian</h3>
        <p>Perubahan total penjualan (Rp) dan jumlah pembeli setiap tanggal pada periode terpilih.</p>
        <div class="chart-area">
            <canvas id="harianChart"></canvas>
        </div>
    </div>

    <div class="chart-panel">
        <div style="display: flex; justify-content: space-between; align-items: center; gap: 10px; flex-wrap: wrap;">
            <div>
                <h3>2. Perbandingan Produk Terjual</h3>
                <p>Urutan barang dari yang paling laku hingga paling jarang dibeli.</p>
            </div>
            <div class="flex" style="gap: 6px;">
                <button type="button" id="btnMetricQty" class="btn btn-sm" onclick="switchProdukMetric('qty')">Jumlah (Qty)</button>
                <button type="button" id="btnMetricRev" class="btn btn-sm btn-light" onclick="switchProdukMetric('rev')">Omzet (Rp)</button>
            </div>
        </div>
        <div class="chart-area" style="height: 340px;">
            <canvas id="terjualChart"></canvas>
        </div>
    </div>

    <div class="chart-panel">
        <h3>3. Kontribusi Pendapatan per Kategori</h3>
        <p>Persentase pemasukan berdasarkan kelompok kategori barang.</p>
        <div class="chart-area" style="height: 340px;">
            <canvas id="kategoriChart"></canvas>
        </div>
    </div>

    <div class="chart-panel">
        <h3>4. Kinerja Penjualan per Kasir</h3>
        <p>Total nilai penjualan yang ditangani oleh masing-masing kasir.</p>
        <div class="chart-area">
            <canvas id="kasirChart"></canvas>
        </div>
    </div>

    <div class="chart-panel">
        <h3>5. Metode Pembayaran</h3>
        <p>Perbandingan jumlah transaksi yang dibayar secara Tunai vs Non Tunai.</p>
        <div class="chart-area">
            <canvas id="metodeChart"></canvas>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    const formatRp = (val) => 'Rp ' + new Intl.NumberFormat('id-ID').format(val || 0);
    const palette = ['#2563eb', '#16a34a', '#d97706', '#0891b2', '#7c3aed', '#dc2626', '#475569'];

    // 1. Tren Harian
    new Chart(document.getElementById('harianChart'), {
        data: {
            labels: @json($harianLabels),
            datasets: [
                {
                    type: 'line',
                    label: 'Omzet (Rp)',
                    data: @json($harianOmzet),
                    borderColor: '#2563eb',
                    backgroundColor: 'rgba(37, 99, 235, 0.12)',
                    fill: true,
                    tension: 0.25,
                    borderWidth: 2.5,
                    yAxisID: 'y'
                },
                {
                    type: 'bar',
                    label: 'Transaksi',
                    data: @json($harianTrx),
                    backgroundColor: 'rgba(100, 116, 139, 0.35)',
                    borderRadius: 4,
                    yAxisID: 'y1'
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: { mode: 'index', intersect: false },
            scales: {
                y: {
                    position: 'left',
                    beginAtZero: true,
                    ticks: { callback: (v) => formatRp(v) }
                },
                y1: {
                    position: 'right',
                    beginAtZero: true,
                    grid: { drawOnChartArea: false },
                    ticks: { precision: 0 }
                }
            },
            plugins: {
                tooltip: {
                    callbacks: {
                        label: (ctx) => ctx.dataset.yAxisID === 'y'
                            ? `${ctx.dataset.label}: ${formatRp(ctx.parsed.y)}`
                            : `${ctx.dataset.label}: ${ctx.parsed.y} nota`
                    }
                }
            }
        }
    });

    // 2. Produk Terjual (toggle Qty / Omzet)
    const produkLabels = @json(array_slice($labels, 0, 12));
    const produkQty = @json(array_slice($dataQty, 0, 12));
    const produkRev = @json(array_slice($dataRevenue, 0, 12));
    let currentMetric = 'qty';

    const produkChart = new Chart(document.getElementById('terjualChart'), {
        type: 'bar',
        data: {
            labels: produkLabels,
            datasets: [{
                label: 'Qty Terjual',
                data: produkQty,
                backgroundColor: '#2563eb',
                borderRadius: 5
            }]
        },
        options: {
            indexAxis: 'y',
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                x: {
                    beginAtZero: true,
                    ticks: {
                        callback: (v) => currentMetric === 'rev' ? formatRp(v) : v
                    }
                }
            },
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: (ctx) => currentMetric === 'rev'
                            ? `Omzet: ${formatRp(ctx.parsed.x)}`
                            : `Terjual: ${ctx.parsed.x} item`
                    }
                }
            }
        }
    });

    function switchProdukMetric(metric) {
        currentMetric = metric;
        const btnQty = document.getElementById('btnMetricQty');
        const btnRev = document.getElementById('btnMetricRev');
        if (metric === 'rev') {
            produkChart.data.datasets[0].data = produkRev;
            produkChart.data.datasets[0].backgroundColor = '#16a34a';
            btnQty.className = 'btn btn-sm btn-light';
            btnRev.className = 'btn btn-sm';
        } else {
            produkChart.data.datasets[0].data = produkQty;
            produkChart.data.datasets[0].backgroundColor = '#2563eb';
            btnQty.className = 'btn btn-sm';
            btnRev.className = 'btn btn-sm btn-light';
        }
        produkChart.update();
    }

    // 3. Kategori
    new Chart(document.getElementById('kategoriChart'), {
        type: 'doughnut',
        data: {
            labels: @json($kategoriLabels),
            datasets: [{
                data: @json($kategoriRevenue),
                backgroundColor: palette,
                borderColor: '#ffffff',
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'bottom', labels: { boxWidth: 12 } },
                tooltip: {
                    callbacks: {
                        label: (ctx) => `${ctx.label}: ${formatRp(ctx.parsed)}`
                    }
                }
            }
        }
    });

    // 4. Kasir
    new Chart(document.getElementById('kasirChart'), {
        type: 'bar',
        data: {
            labels: @json($kasirLabels),
            datasets: [{
                label: 'Omzet Kasir',
                data: @json($kasirOmzet),
                backgroundColor: '#0891b2',
                borderRadius: 6,
                barThickness: 42
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { callback: (v) => formatRp(v) }
                }
            },
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: (ctx) => `Omzet: ${formatRp(ctx.parsed.y)}`
                    }
                }
            }
        }
    });

    // 5. Metode Pembayaran
    new Chart(document.getElementById('metodeChart'), {
        type: 'doughnut',
        data: {
            labels: ['Tunai', 'Non Tunai'],
            datasets: [{
                data: @json($metodeCounts),
                backgroundColor: ['#16a34a', '#2563eb'],
                borderColor: '#ffffff',
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'bottom' },
                tooltip: {
                    callbacks: {
                        label: (ctx) => `${ctx.label}: ${ctx.parsed} transaksi`
                    }
                }
            }
        }
    });
</script>
@endif
@endsection
