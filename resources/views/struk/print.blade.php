<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Struk - {{ $penjualan->nomor_struk }}</title>
    <style>
        body {
            font-family: 'Courier New', monospace;
            font-size: 11px;
            width: 74mm;
            margin: 0 auto;
            padding: 8px;
            color: #000;
        }

        .header {
            text-align: center;
            margin-bottom: 10px;
            border-bottom: 1px dashed #000;
            padding-bottom: 8px;
        }

        .header h1 {
            margin: 0;
            font-size: 16px;
            font-weight: bold;
        }

        .header p {
            margin: 3px 0;
            font-size: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        td {
            padding: 2px 0;
            vertical-align: top;
        }

        .right {
            text-align: right;
        }

        .items {
            margin: 8px 0;
            border-top: 1px dashed #000;
            border-bottom: 1px dashed #000;
            padding: 6px 0;
        }

        .item-block {
            margin-bottom: 6px;
        }

        .item-name {
            font-weight: bold;
        }

        .item-sub {
            font-size: 10px;
            padding-left: 6px;
        }

        .garansi-note {
            font-size: 9px;
            padding-left: 6px;
        }

        .total-final td {
            font-weight: bold;
            font-size: 13px;
            border-top: 1px solid #000;
            padding-top: 5px;
        }

        .footer {
            text-align: center;
            margin-top: 14px;
            padding-top: 8px;
            border-top: 1px dashed #000;
            font-size: 10px;
        }
    </style>
</head>

<body>
    <div class="header">
        <h1>SEDULUR LISTRIK</h1>
        <p>Jl. Urip Sumoharjo No.26 Kota Kediri</p>
        <p>Telp: 0354683283</p>
    </div>

    <table style="font-size: 11px; margin-bottom: 6px;">
        <tr>
            <td>Struk</td>
            <td class="right">{{ $penjualan->nomor_struk }}</td>
        </tr>
        <tr>
            <td>Tanggal</td>
            <td class="right">{{ $penjualan->tanggal->format('d/m/Y H:i') }}</td>
        </tr>
        <tr>
            <td>Kasir</td>
            <td class="right">{{ $penjualan->pengguna->name ?? '-' }}</td>
        </tr>
    </table>

    <div class="items">
        @foreach($penjualan->detailPenjualan as $detail)
        <div class="item-block">
            <div class="item-name">{{ $detail->barang->nama }}</div>
            <table>
                <tr>
                    <td class="item-sub">{{ $detail->jumlah }} x Rp {{ number_format($detail->harga_jual, 0, ',', '.') }}</td>
                    <td class="item-sub right">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                </tr>
            </table>
            @if(($detail->barang->garansi_hari ?? 0) > 0)
            <div class="garansi-note">
                Garansi: {{ $detail->barang->garansi_label }} (s/d {{ $penjualan->tanggal->copy()->addDays($detail->barang->garansi_hari)->format('d/m/Y') }})
            </div>
            @endif
        </div>
        @endforeach
    </div>

    <table style="font-size: 11px;">
        <tr>
            <td>Subtotal</td>
            <td class="right">Rp {{ number_format($penjualan->total, 0, ',', '.') }}</td>
        </tr>
        @if($penjualan->diskon_total > 0)
        <tr>
            <td>Diskon</td>
            <td class="right">- Rp {{ number_format($penjualan->diskon_total, 0, ',', '.') }}</td>
        </tr>
        @endif
        <tr class="total-final">
            <td>TOTAL</td>
            <td class="right">Rp {{ number_format($penjualan->total - $penjualan->diskon_total, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td>Bayar</td>
            <td class="right">Rp {{ number_format($penjualan->bayar, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td>Kembalian</td>
            <td class="right">Rp {{ number_format($penjualan->kembalian, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td>Metode</td>
            <td class="right">{{ $penjualan->metode_pembayaran === 'tunai' ? 'Tunai' : 'Non Tunai' }}</td>
        </tr>
    </table>

    <div class="footer">
        <p>Terima kasih atas kunjungan Anda!</p>
        <p>Simpan struk ini sebagai bukti klaim garansi toko.</p>
    </div>
</body>

</html>
