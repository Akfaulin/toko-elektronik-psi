<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Struk - {{ $penjualan->nomor_struk }}</title>
    <style>
        body {
            font-family: 'Courier New', monospace;
            font-size: 12px;
            width: 80mm;
            margin: 0;
            padding: 10px;
        }

        .header {
            text-align: center;
            margin-bottom: 15px;
            border-bottom: 1px dashed #000;
            padding-bottom: 10px;
        }

        .header h1 {
            margin: 0;
            font-size: 18px;
            font-weight: bold;
        }

        .header p {
            margin: 5px 0;
            font-size: 10px;
        }

        .info {
            margin: 10px 0;
            font-size: 11px;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            margin: 3px 0;
        }

        .items {
            margin: 15px 0;
            border-top: 1px dashed #000;
            border-bottom: 1px dashed #000;
            padding: 10px 0;
        }

        .item {
            margin: 8px 0;
        }

        .item-name {
            font-weight: bold;
            margin-bottom: 3px;
        }

        .item-detail {
            display: flex;
            justify-content: space-between;
            font-size: 10px;
            margin-left: 10px;
        }

        .total-section {
            margin-top: 10px;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            margin: 5px 0;
            font-size: 11px;
        }

        .total-final {
            font-weight: bold;
            font-size: 14px;
            border-top: 1px solid #000;
            padding-top: 5px;
            margin-top: 5px;
        }

        .footer {
            text-align: center;
            margin-top: 20px;
            padding-top: 10px;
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

    <div class="info">
        <div class="info-row">
            <span>Struk:</span>
            <span>{{ $penjualan->nomor_struk }}</span>
        </div>
        <div class="info-row">
            <span>Tanggal:</span>
            <span>{{ $penjualan->tanggal->format('d/m/Y H:i') }}</span>
        </div>
        <div class="info-row">
            <span>Kasir:</span>
            <span>{{ $penjualan->pengguna->name ?? '-' }}</span>
        </div>
    </div>

    <div class="items">
        @foreach($penjualan->detailPenjualan as $detail)
        <div class="item">
            <div class="item-name">{{ $detail->barang->nama }}</div>
            <div class="item-detail">
                <span>{{ $detail->jumlah }} x Rp {{ number_format($detail->harga_jual, 0, ',', '.') }}</span>
                <span>Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</span>
            </div>
            @if(($detail->barang->garansi_hari ?? 0) > 0)
            <div style="font-size: 9px; margin-left: 10px; margin-top: 2px;">
                Garansi: {{ $detail->barang->garansi_label }} (s/d {{ $penjualan->tanggal->copy()->addDays($detail->barang->garansi_hari)->format('d/m/Y') }})
            </div>
            @endif
        </div>
        @endforeach
    </div>

    <div class="total-section">
        <div class="total-row">
            <span>Subtotal:</span>
            <span>Rp {{ number_format($penjualan->total, 0, ',', '.') }}</span>
        </div>
        @if($penjualan->diskon_total > 0)
        <div class="total-row">
            <span>Diskon:</span>
            <span>- Rp {{ number_format($penjualan->diskon_total, 0, ',', '.') }}</span>
        </div>
        @endif
        <div class="total-row total-final">
            <span>TOTAL:</span>
            <span>Rp {{ number_format($penjualan->total - $penjualan->diskon_total, 0, ',', '.') }}</span>
        </div>
        <div class="total-row">
            <span>Bayar:</span>
            <span>Rp {{ number_format($penjualan->bayar, 0, ',', '.') }}</span>
        </div>
        <div class="total-row">
            <span>Kembalian:</span>
            <span>Rp {{ number_format($penjualan->kembalian, 0, ',', '.') }}</span>
        </div>
        <div class="total-row">
            <span>Metode:</span>
            <span>{{ $penjualan->metode_pembayaran === 'tunai' ? 'Tunai' : 'Non Tunai' }}</span>
        </div>
    </div>

    <div class="footer">
        <p>Terima kasih atas kunjungan Anda!</p>
        <p>Simpan struk ini sebagai bukti klaim garansi toko.</p>
    </div>
</body>

</html>