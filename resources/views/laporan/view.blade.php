<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Laporan Penjualan</title>
    <style>
        @media print {
            body {
                margin: 0;
                padding: 20px;
            }

            .no-print {
                display: none;
            }

            @page {
                size: A4 landscape;
                margin: 1cm;
            }
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            margin: 20px;
            background: #fff;
            color: #0f172a;
        }

        .print-actions {
            text-align: center;
            margin-bottom: 20px;
            padding: 15px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
        }

        .print-actions button,
        .print-actions a {
            padding: 10px 20px;
            margin: 0 6px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
        }

        .btn-print {
            background: #2563eb;
            color: #fff;
        }

        .btn-back {
            background: #475569;
            color: #fff;
        }

        .header {
            text-align: center;
            margin-bottom: 24px;
            border-bottom: 2px solid #000;
            padding-bottom: 12px;
        }

        .header h1 {
            margin: 0;
            font-size: 20px;
        }

        .header p {
            margin: 4px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 16px;
        }

        th,
        td {
            border: 1px solid #cbd5e1;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #f1f5f9;
            font-weight: bold;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .summary {
            margin-top: 24px;
            padding: 15px;
            background-color: #f8fafc;
            border: 1px solid #cbd5e1;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            margin: 6px 0;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <div class="print-actions no-print">
        <button class="btn-print" onclick="window.print()">Cetak Laporan</button>
        <a href="{{ route('laporan.index') }}" class="btn-back">Kembali</a>
    </div>

    <div class="header">
        <h1>LAPORAN PENJUALAN</h1>
        <p>SEDULUR LISTRIK</p>
        <p>Periode:
            @if($dari && $sampai)
            {{ \Carbon\Carbon::parse($dari)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($sampai)->format('d/m/Y') }}
            @else
            Semua Data
            @endif
        </p>
        <p>Tanggal Cetak: {{ isset($generatedAt) ? $generatedAt : date('d/m/Y H:i:s') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nomor Struk</th>
                <th>Tanggal</th>
                <th>Kasir</th>
                <th class="text-right">Subtotal</th>
                <th class="text-right">Diskon</th>
                <th class="text-right">Total</th>
                <th class="text-right">Bayar</th>
                <th class="text-right">Kembalian</th>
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
                <td>{{ $item->pengguna->name ?? 'User Dihapus' }}</td>
                <td class="text-right">Rp {{ number_format($item->total, 0, ',', '.') }}</td>
                <td class="text-right">Rp {{ number_format($item->diskon_total, 0, ',', '.') }}</td>
                <td class="text-right">Rp {{ number_format($item->total - $item->diskon_total, 0, ',', '.') }}</td>
                <td class="text-right">
                    @php
                    $bayarDisplay = $item->metode_pembayaran === 'tunai'
                    ? $item->bayar
                    : ($item->total - $item->diskon_total);
                    @endphp
                    Rp {{ number_format($bayarDisplay, 0, ',', '.') }}
                </td>
                <td class="text-right">
                    @php
                    $kembalianDisplay = $item->metode_pembayaran === 'tunai' ? $item->kembalian : 0;
                    @endphp
                    Rp {{ number_format($kembalianDisplay, 0, ',', '.') }}
                </td>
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
        </tbody>
    </table>

    @isset($produkRekap)
    <h3 style="margin-top: 20px;">Rekap Penjualan Produk</h3>
    <table>
        <thead>
            <tr>
                <th class="text-center">No</th>
                <th>Nama Produk</th>
                <th class="text-right">Qty Terjual</th>
                <th class="text-right">Total Pendapatan</th>
                <th class="text-right">Harga Rata</th>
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
            </tr>
            @endforeach
        </tbody>
    </table>
    @endisset

    <div class="summary">
        <div class="summary-row">
            <span>Total Transaksi:</span>
            <span>{{ $totalTransaksi }} transaksi</span>
        </div>
        <div class="summary-row">
            <span>Total Penjualan:</span>
            <span>Rp {{ number_format($totalPenjualan, 0, ',', '.') }}</span>
        </div>
        <div class="summary-row">
            <span>Total Diskon:</span>
            <span>Rp {{ number_format($totalDiskon, 0, ',', '.') }}</span>
        </div>
        <div class="summary-row">
            <span>Total Bayar:</span>
            <span>Rp {{ number_format($totalBayar, 0, ',', '.') }}</span>
        </div>
        @isset($totalLaba)
        <div class="summary-row">
            <span>Estimasi Keuntungan (Laba):</span>
            <span>Rp {{ number_format($totalLaba, 0, ',', '.') }}</span>
        </div>
        @endisset
    </div>
</body>

</html>
