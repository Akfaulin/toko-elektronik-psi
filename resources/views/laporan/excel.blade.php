<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <style>
        table {
            border-collapse: collapse;
            width: 100%;
        }

        th,
        td {
            border: 1px solid #999;
            padding: 6px;
            font-family: Arial, sans-serif;
            font-size: 11px;
        }

        th {
            background: #e9f0fb;
            font-weight: bold;
        }

        thead th {
            text-align: center;
        }

        tbody tr:nth-child(even) {
            background: #f9fbff;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        caption {
            text-align: left;
            font-weight: bold;
            margin-bottom: 8px;
        }
    </style>
</head>

<body>
    <table style="margin-bottom:12px;">
        <caption>Ringkasan Bulan</caption>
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
                <td class="text-right">{{ $totalItemTerjual }}</td>
            </tr>
        </tbody>
    </table>
    <table>
        <caption>SEDULUR LISTRIK — Laporan Bulanan {{ $bulanLabel }} — Dicetak: {{ $generatedAt }}</caption>
        <thead>
            <tr>
                <th class="text-center">No</th>
                <th>ID</th>
                <th>Tanggal</th>
                <th>Kasir</th>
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
                <td>{{ $item->pengguna->name ?? 'User Dihapus' }}</td>
                <td class="text-right">Rp {{ number_format(($item->total - $item->diskon_total), 0, ',', '.') }}</td>
                <td>{{ $item->metode_pembayaran === 'tunai' ? 'Tunai' : 'Non Tunai' }}</td>
                <td>
                    @php
                    $detailList = $item->detailPenjualan->map(function($d){
                    return e(($d->barang->nama ?? '-') . ' (' . $d->jumlah . ')');
                    })->implode('<br>');
                    @endphp
                    {!! $detailList !!}
                </td>
            </tr>
            @endforeach
            <tr>
                <td colspan="4" class="text-right"><strong>TOTAL</strong></td>
                <td class="text-right"><strong>Rp {{ number_format($totalFinal, 0, ',', '.') }}</strong></td>
                <td></td>
                <td></td>
            </tr>
        </tbody>
    </table>
    <table style="margin-top:12px;">
        <caption>Rekap Penjualan Produk</caption>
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
    <table style="margin-top:12px;">
        <caption>Ringkasan Akhir</caption>
        <tbody>
            <tr>
                <td style="font-weight:bold;">Total Transaksi:</td>
                <td class="text-right">{{ $totalTransaksi }} transaksi</td>
            </tr>
            <tr>
                <td style="font-weight:bold;">Total Penjualan:</td>
                <td class="text-right">Rp {{ number_format($totalPenjualan, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td style="font-weight:bold;">Total Diskon:</td>
                <td class="text-right">Rp {{ number_format($totalDiskon, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td style="font-weight:bold;">Total Bayar:</td>
                <td class="text-right">Rp {{ number_format($totalBayar, 0, ',', '.') }}</td>
            </tr>
            @isset($totalLaba)
            <tr>
                <td style="font-weight:bold;">Estimasi Keuntungan (Laba):</td>
                <td class="text-right">Rp {{ number_format($totalLaba, 0, ',', '.') }}</td>
            </tr>
            @endisset
            @if(isset($totalReturRefund) && $totalReturRefund > 0)
            <tr>
                <td style="font-weight:bold;">Total Retur (Kembali Uang):</td>
                <td class="text-right">Rp {{ number_format($totalReturRefund, 0, ',', '.') }}</td>
            </tr>
            @endif
        </tbody>
    </table>
</body>