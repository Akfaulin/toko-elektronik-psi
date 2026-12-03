<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Laporan Penjualan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            margin: 20px;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #000;
            padding-bottom: 15px;
        }

        .header h1 {
            margin: 0;
            font-size: 20px;
        }

        .header p {
            margin: 5px 0;
        }

        .info {
            margin: 20px 0;
        }

        .info-row {
            margin: 5px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #f0f0f0;
            font-weight: bold;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .summary {
            margin-top: 20px;
            padding: 15px;
            background-color: #f9f9f9;
            border: 1px solid #000;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            margin: 8px 0;
            font-size: 12px;
        }

        .summary-total {
            font-weight: bold;
            font-size: 14px;
            border-top: 2px solid #000;
            padding-top: 10px;
            margin-top: 10px;
        }
    </style>
</head>

<body>
    <div class="header">
        <h1>Laporan Bulanan {{ $bulanLabel }}</h1>
        <p>SEDULUR LISTRIK - Laporan Penjualan</p>
        <p>Dicetak: {{ $generatedAt }}</p>
    </div>
    <table style="width:100%; margin-top:0;">
        <tr>
            <td style="width:55%; vertical-align:top; padding-right:12px;">
                <h3 style="margin:0 0 6px 0;">Grafik Produk Terlaris</h3>
                <div style="border:1px solid #000; padding:10px;">
                    @php
                    $topCharts = collect($produkRekap ?? [])->slice(0,5);
                    $maxPercent = max(1, (int) ceil(($topCharts->max('percent') ?? 0)));
                    @endphp
                    @if($topCharts->count() === 0)
                    <p style="margin:6px 0; font-size:12px;">Tidak ada data untuk periode ini.</p>
                    @else
                    @foreach($topCharts as $row)
                    @php
                    $pct = max(1, min(100, round($row['percent'], 1)));
                    @endphp
                    <table style="width:100%; border-collapse:collapse; margin:4px 0;">
                        <tr>
                            <td style="width:38%; font-size:11px; border:none; padding:2px 4px 2px 0;">{{ $row['nama'] }}</td>
                            <td style="border:none; padding:2px 6px;">
                                <div style="background:#eee; height:10px; width:100%;">
                                    <div style="width:{{ $pct }}%; height:10px; background:#4a90e2;"></div>
                                </div>
                            </td>
                            <td style="width:55px; text-align:right; font-size:11px; border:none; padding:2px 0;">{{ number_format($pct, 1, ',', '.') }}%</td>
                        </tr>
                    </table>
                    @endforeach
                    @endif
                </div>
            </td>
            <td style="width:45%; vertical-align:top;">
                <h3 style="margin:0 0 6px 0;">Ringkasan Bulan</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Bulan</th>
                            <th class="text-center">Total Transaksi</th>
                            <th class="text-right">Total Pendapatan</th>
                            <th class="text-right">Total Item Terjual</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>{{ $bulanLabel }}</td>
                            <td class="text-center">{{ $totalTransaksi }}</td>
                            <td class="text-right">Rp {{ number_format($totalFinal, 0, ',', '.') }}</td>
                            <td class="text-right">{{ number_format($totalItemTerjual, 0, ',', '.') }}</td>
                        </tr>
                    </tbody>
                </table>
            </td>
        </tr>
    </table>

    <h3 style="margin-top:10px;">Detail Transaksi ({{ $totalTransaksi }} transaksi)</h3>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>ID</th>
                <th>Tanggal</th>
                <th>Kasir</th>
                <th class="text-right">Subtotal</th>
                <th class="text-right">Diskon</th>
                <th class="text-right">Total</th>
                <th>Metode</th>
                <th>Detail Item</th>
            </tr>
        </thead>
        <tbody>
            @foreach($penjualan as $index => $item)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ $item->nomor_struk }}</td>
                <td>{{ $item->tanggal->format('d/m/Y H:i') }}</td>
                <td>{{ $item->pengguna->name ?? '-' }}</td>
                <td class="text-right">Rp {{ number_format($item->total, 0, ',', '.') }}</td>
                <td class="text-right">Rp {{ number_format($item->diskon_total, 0, ',', '.') }}</td>
                <td class="text-right">Rp {{ number_format($item->total - $item->diskon_total, 0, ',', '.') }}</td>
                <td class="text-center">{{ $item->metode_pembayaran === 'tunai' ? 'Tunai' : 'Non Tunai' }}</td>
                <td>
                    @php
                    $detailList = $item->detailPenjualan->map(function($d){
                    return ($d->barang->nama ?? '-') . ' (' . $d->jumlah . ')';
                    })->implode(', ');
                    @endphp
                    {{ $detailList }}
                </td>
            </tr>
            @endforeach
            <tr>
                <td colspan="6" class="text-right"><strong>TOTAL OMZET BERSIH</strong></td>
                <td class="text-right"><strong>Rp {{ number_format($totalFinal, 0, ',', '.') }}</strong></td>
                <td colspan="2"></td>
            </tr>
            @isset($totalLaba)
            <tr>
                <td colspan="6" class="text-right"><strong>ESTIMASI KEUNTUNGAN (LABA)</strong></td>
                <td class="text-right"><strong>Rp {{ number_format($totalLaba, 0, ',', '.') }}</strong></td>
                <td colspan="2"></td>
            </tr>
            @endisset
            @if(isset($totalReturRefund) && $totalReturRefund > 0)
            <tr>
                <td colspan="6" class="text-right"><strong>RETUR KEMBALI UANG</strong></td>
                <td class="text-right"><strong>- Rp {{ number_format($totalReturRefund, 0, ',', '.') }}</strong></td>
                <td colspan="2"></td>
            </tr>
            @endif
        </tbody>
    </table>

    <h3 style="margin-top:10px;">Rekap Penjualan Produk</h3>
    <table>
        <thead>
            <tr>
                <th class="text-center">No</th>
                <th>Nama Produk</th>
                <th class="text-right">Qty Terjual</th>
                <th class="text-right">Total Pendapatan</th>
                <th class="text-right">Harga Rata</th>
                <th class="text-right">%</th>
            </tr>
        </thead>
        <tbody>
            @foreach($produkRekap as $i => $pr)
            <tr>
                <td class="text-center">{{ $i + 1 }}</td>
                <td>{{ $pr['nama'] }}</td>
                <td class="text-right">{{ $pr['qty'] }}</td>
                <td class="text-right">Rp {{ number_format($pr['revenue'], 0, ',', '.') }}</td>
                <td class="text-right">Rp {{ number_format($pr['avg'], 0, ',', '.') }}</td>
                <td class="text-right">{{ number_format($pr['percent'], 1, ',', '.') }}%</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>