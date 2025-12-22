@extends('layout')
@section('content')
<div class="flex" style="justify-content:space-between;align-items:center">
    <h2>📊 Chart Barang Terjual</h2>
    <div class="flex" style="gap:8px;">
        <a class="btn" href="{{ route('laporan.index', $filters) }}">⬅️ Kembali</a>
        <a class="btn" href="{{ route('laporan.export', $filters) }}">⬇️ Export PDF</a>
        <a class="btn btn-info" href="{{ route('laporan.export_excel', $filters) }}">⬇️ Export Excel</a>
    </div>
    </div>

<div style="margin: 16px 0;">
    <p><strong>Total Item Terjual:</strong> {{ $totalItemTerjual }}</p>
    <p><strong>Periode:</strong> {{ $bulanLabel }}</p>
</div>

@if(count($labels) === 0)
    <div style="text-align: center; padding: 40px; color: #999;">Tidak ada data</div>
@else
    <div style="background: #fff; padding: 16px; border-radius: 8px;">
        <canvas id="terjualChart" height="120"></canvas>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script>
        const labels = @json($labels);
        const dataQty = @json($dataQty);
        const ctx = document.getElementById('terjualChart');
        const chart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels,
                datasets: [{
                    label: 'Qty Terjual',
                    data: dataQty,
                    backgroundColor: 'rgba(54, 162, 235, 0.6)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0
                        }
                    }
                },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: (ctx) => `Terjual: ${ctx.parsed.y}`
                        }
                    }
                }
            }
        });
    </script>
@endif
@endsection
