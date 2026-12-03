@extends('layout')
@section('content')
<div class="page-header">
    <div>
        <h2>Catat Stok Barang Masuk</h2>
        <p class="page-subtitle">Gunakan halaman ini saat kulakan atau menerima pengiriman barang dari supplier. Stok barang akan otomatis bertambah.</p>
    </div>
    <a class="btn btn-light" href="{{ route('barang.create', ['from' => 'masuk']) }}">+ Daftarkan Barang Baru</a>
</div>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

@if($errors->any())
<div class="alert alert-error">
    <ul style="margin: 0; padding-left: 20px;">
        @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="panel">
    <form id="form-masuk" method="post" action="{{ route('barang-masuk.store') }}">
        @csrf
        <div class="row">
            <div>
                <label for="supplier_id">Pilih Supplier</label>
                <select id="supplier_id" name="supplier_id" required>
                    @foreach($supplier as $s)
                    <option value="{{ $s->id }}" {{ (string) old('supplier_id', $selectedSupplierId ?? '') === (string) $s->id ? 'selected' : '' }}>{{ $s->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="tanggal">Tanggal Terima</label>
                <input id="tanggal" type="date" name="tanggal" value="{{ old('tanggal', date('Y-m-d')) }}" required>
            </div>
        </div>

        <div class="table-responsive">
            <table id="items">
                <thead>
                    <tr>
                        <th style="width: 42%;">Barang (Kategori &amp; Tipe)</th>
                        <th style="width: 14%;">Jumlah</th>
                        <th style="width: 20%;">Harga Beli Satuan (Rp)</th>
                        <th style="width: 16%;" class="text-right">Subtotal</th>
                        <th style="width: 8%;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            <select name="items[0][barang_id]" class="barang-select" onchange="onBarangChange(this)" required>
                                <option value="">-- Pilih Barang --</option>
                                @foreach($barang as $b)
                                <option value="{{ $b->id }}" data-harga="{{ (float) $b->harga_beli }}" {{ (string) old('items.0.barang_id', $selectedBarangId ?? '') === (string) $b->id ? 'selected' : '' }}>
                                    {{ $b->nama }} ({{ $b->kategoriBarang->nama ?? $b->kategori ?? '-' }}{{ $b->tipe ? ' - ' . $b->tipe : '' }})
                                </option>
                                @endforeach
                            </select>
                        </td>
                        <td><input type="number" name="items[0][jumlah]" class="jumlah-input" value="1" min="1" oninput="recalcMasuk()" required></td>
                        <td><input type="number" step="100" min="0" name="items[0][harga_beli]" class="harga-input" value="0" oninput="recalcMasuk()" required></td>
                        <td class="text-right"><strong class="row-subtotal">Rp 0</strong></td>
                        <td><button type="button" class="btn btn-light btn-sm" onclick="addRow()">+ Baris</button></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-top: 14px; padding: 12px 16px; background: #f8fafc; border: 1px solid var(--border); border-radius: 8px;">
            <button type="button" class="btn btn-light btn-sm" onclick="addRow()">+ Tambah Baris Barang</button>
            <div style="font-size: 16px;">
                Total Pembelian: <strong id="grandTotalMasuk" style="font-size: 20px; color: var(--primary);">Rp 0</strong>
            </div>
        </div>

        <div style="margin-top: 16px;">
            <label for="catatan">Catatan Pengiriman (Opsional)</label>
            <textarea id="catatan" name="catatan" rows="2" placeholder="Contoh: Nomor surat jalan atau catatan kondisi barang">{{ old('catatan') }}</textarea>
        </div>

        <div style="margin-top: 16px;">
            <button class="btn" type="submit">Simpan Stok Masuk</button>
        </div>
    </form>
</div>

@if($riwayatMasuk->count() > 0)
<div class="panel">
    <h3>Riwayat Pencatatan Stok Masuk Terbaru</h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Supplier</th>
                    <th>Rincian Barang</th>
                    <th>Catatan</th>
                    <th class="text-right">Total Nilai</th>
                </tr>
            </thead>
            <tbody>
                @foreach($riwayatMasuk as $rm)
                <tr>
                    <td>{{ $rm->tanggal?->format('d/m/Y') }}</td>
                    <td><strong>{{ $rm->supplier->nama ?? '-' }}</strong></td>
                    <td style="font-size: 13px;">
                        {{ $rm->detailBarangMasuk->map(fn($d) => ($d->barang->nama ?? '-') . ' (' . $d->jumlah . ')')->implode(', ') }}
                    </td>
                    <td style="font-size: 13px; color: var(--text-muted);">{{ $rm->catatan ?? '-' }}</td>
                    <td class="text-right"><strong>Rp {{ number_format($rm->total, 0, ',', '.') }}</strong></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif

<script>
    let idx = 1;
    const optionsHtml = `
        <option value="">-- Pilih Barang --</option>
        @foreach($barang as $b)
        <option value="{{ $b->id }}" data-harga="{{ (float) $b->harga_beli }}">{{ addslashes($b->nama) }} ({{ addslashes($b->kategoriBarang->nama ?? $b->kategori ?? '-') }}{{ $b->tipe ? ' - ' . addslashes($b->tipe) : '' }})</option>
        @endforeach
    `;

    function addRow() {
        const tbody = document.querySelector('#items tbody');
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td><select name="items[${idx}][barang_id]" class="barang-select" onchange="onBarangChange(this)" required>${optionsHtml}</select></td>
            <td><input type="number" name="items[${idx}][jumlah]" class="jumlah-input" value="1" min="1" oninput="recalcMasuk()" required></td>
            <td><input type="number" step="100" min="0" name="items[${idx}][harga_beli]" class="harga-input" value="0" oninput="recalcMasuk()" required></td>
            <td class="text-right"><strong class="row-subtotal">Rp 0</strong></td>
            <td><button type="button" class="btn btn-danger btn-sm" onclick="removeRow(this)">Hapus</button></td>
        `;
        tbody.appendChild(tr);
        idx++;
    }

    function removeRow(btn) {
        const tbody = document.querySelector('#items tbody');
        const tr = btn.closest('tr');
        if (tbody.rows.length > 1) {
            tr.remove();
            recalcMasuk();
        }
    }

    function onBarangChange(select) {
        const tr = select.closest('tr');
        const opt = select.options[select.selectedIndex];
        const harga = parseFloat(opt?.getAttribute('data-harga') || '0');
        tr.querySelector('.harga-input').value = harga;
        recalcMasuk();
    }

    function recalcMasuk() {
        let grandTotal = 0;
        document.querySelectorAll('#items tbody tr').forEach(tr => {
            const qty = parseInt(tr.querySelector('.jumlah-input').value || '0');
            const harga = parseFloat(tr.querySelector('.harga-input').value || '0');
            const sub = qty * harga;
            grandTotal += sub;
            tr.querySelector('.row-subtotal').textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(sub);
        });
        document.getElementById('grandTotalMasuk').textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(grandTotal);
    }

    document.addEventListener('DOMContentLoaded', function() {
        const firstSelect = document.querySelector('#items tbody tr .barang-select');
        if (firstSelect && firstSelect.value) {
            onBarangChange(firstSelect);
        } else {
            recalcMasuk();
        }
    });
</script>
@endsection
