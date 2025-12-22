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
        }

        .print-actions {
            text-align: center;
            margin-bottom: 20px;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 8px;
        }

        .print-actions button {
            padding: 12px 24px;
            margin: 0 8px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
        }

        .btn-print {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #fff;
        }

        .btn-back {
            background: #6c757d;
            color: #fff;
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
            margin-top: 20px;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
            font-weight: bold;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .summary {
            margin-top: 30px;
            padding: 15px;
            background-color: #f9f9f9;
            border: 1px solid #ddd;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            margin: 8px 0;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <div class="print-actions no-print">
        <button class="btn-print" onclick="window.print()">🖨️ Cetak Laporan</button>
        <a href="{{ route('dashboard') }}" class="btn-back" style="text-decoration: none; padding: 12px 24px; display: inline-block; border-radius: 8px; color: #fff;">🔙 Kembali</a>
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
    </div>
</body>

</html>