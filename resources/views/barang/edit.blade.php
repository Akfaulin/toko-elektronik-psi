@extends('layout')
@section('content')
<div class="page-header">
    <div>
        <h2>Ubah Data Barang</h2>
        <p class="page-subtitle">Perbarui rincian produk, kategori, tipe, harga, atau batas peringatan stok.</p>
    </div>
</div>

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
    <form method="post" action="{{ route('barang.update', $barang->id) }}">
        @csrf
        @method('PUT')
        <div class="row">
            <div>
                <label for="kode">Kode Barang</label>
                <input id="kode" name="kode" value="{{ old('kode', $barang->kode) }}" required>
            </div>
            <div>
                <label for="nama">Nama Barang</label>
                <input id="nama" name="nama" value="{{ old('nama', $barang->nama) }}" required>
            </div>
            <div>
                <label for="kategori_id">Kategori Barang</label>
                <select id="kategori_id" name="kategori_id" required onchange="updateTipeHint()">
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($kategoriList as $kat)
                    <option value="{{ $kat->id }}" data-contoh="{{ $kat->contoh_tipe }}" {{ (string) old('kategori_id', $barang->kategori_id) === (string) $kat->id ? 'selected' : '' }}>
                        {{ $kat->nama }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="tipe">Tipe / Varian Barang</label>
                <input id="tipe" name="tipe" value="{{ old('tipe', $barang->tipe) }}" list="tipeSuggestions" placeholder="Contoh: LED Bulb / Kabel NYM">
                <datalist id="tipeSuggestions"></datalist>
                <span class="help-text" id="tipeHint">Pilih kategori untuk melihat saran tipe.</span>
            </div>
            <div>
                <label for="merk">Merk</label>
                <input id="merk" name="merk" value="{{ old('merk', $barang->merk) }}" placeholder="Contoh: Philips, Broco">
            </div>
            <div>
                <label for="satuan">Satuan Jual</label>
                <input id="satuan" name="satuan" value="{{ old('satuan', $barang->satuan ?? 'pcs') }}" list="satuanList" required>
                <datalist id="satuanList">
                    <option value="pcs">
                    <option value="unit">
                    <option value="meter">
                    <option value="roll">
                    <option value="set">
                    <option value="box">
                </datalist>
            </div>
            <div>
                <label for="stok">Stok Saat Ini (Terkunci)</label>
                <input id="stok" type="text" value="{{ $barang->stok }} {{ $barang->satuan ?? 'pcs' }}" disabled style="background-color: #f8fafc; color: #475569; font-weight: 700; cursor: not-allowed;">
                <span class="help-text">
                    Stok diubah melalui
                    <a href="{{ route('barang-masuk.create', ['barang_id' => $barang->id]) }}">Stok Masuk (Restok)</a>
                    atau
                    <a href="{{ route('stok-opname.index') }}">Stok Opname</a>.
                </span>
            </div>
            <div>
                <label for="stok_minimum">Batas Peringatan Stok Menipis</label>
                <input id="stok_minimum" type="number" name="stok_minimum" min="0" value="{{ old('stok_minimum', $barang->stok_minimum ?? 5) }}">
            </div>
            <div>
                <label for="harga_beli">Harga Beli / Modal (Rp)</label>
                <input id="harga_beli" type="number" step="1" min="0" name="harga_beli" value="{{ old('harga_beli', (float) $barang->harga_beli == (int) $barang->harga_beli ? (int) $barang->harga_beli : (float) $barang->harga_beli) }}" oninput="hitungMargin()" required>
            </div>
            <div>
                <label for="harga_jual">Harga Jual ke Pembeli (Rp)</label>
                <input id="harga_jual" type="number" step="1" min="0" name="harga_jual" value="{{ old('harga_jual', (float) $barang->harga_jual == (int) $barang->harga_jual ? (int) $barang->harga_jual : (float) $barang->harga_jual) }}" oninput="hitungMargin()" required>
                <span class="help-text" id="marginPreview">Perkiraan laba per item: Rp 0</span>
            </div>
            <div>
                <label for="garansi_hari">Masa Garansi Toko</label>
                <select id="garansi_hari" name="garansi_hari">
                    @php $garansiVal = (int) old('garansi_hari', $barang->garansi_hari ?? 0); @endphp
                    <option value="0" {{ $garansiVal === 0 ? 'selected' : '' }}>Tanpa Garansi</option>
                    <option value="7" {{ $garansiVal === 7 ? 'selected' : '' }}>7 Hari (1 Minggu)</option>
                    <option value="30" {{ $garansiVal === 30 ? 'selected' : '' }}>30 Hari (1 Bulan)</option>
                    <option value="90" {{ $garansiVal === 90 ? 'selected' : '' }}>90 Hari (3 Bulan)</option>
                    <option value="180" {{ $garansiVal === 180 ? 'selected' : '' }}>180 Hari (6 Bulan)</option>
                    <option value="365" {{ $garansiVal === 365 ? 'selected' : '' }}>365 Hari (1 Tahun)</option>
                </select>
                <span class="help-text">Masa garansi otomatis tercetak di struk pembeli.</span>
            </div>
            <div>
                <label for="aktif">Status Jual</label>
                <select id="aktif" name="aktif">
                    <option value="1" {{ old('aktif', $barang->aktif) ? 'selected' : '' }}>Aktif (Tampil di Kasir)</option>
                    <option value="0" {{ old('aktif', $barang->aktif) ? '' : 'selected' }}>Nonaktif (Disembunyikan)</option>
                </select>
            </div>
            <div style="grid-column: 1 / -1;">
                <label for="deskripsi">Keterangan Tambahan</label>
                <textarea id="deskripsi" name="deskripsi" rows="3">{{ old('deskripsi', $barang->deskripsi) }}</textarea>
            </div>
        </div>
        <div class="flex">
            <button class="btn" type="submit">Simpan Perubahan</button>
            <a class="btn btn-light" href="{{ route('barang.index') }}">Kembali</a>
        </div>
    </form>
</div>

<script>
    function updateTipeHint() {
        const select = document.getElementById('kategori_id');
        const opt = select.options[select.selectedIndex];
        const contoh = opt ? (opt.getAttribute('data-contoh') || '') : '';
        const datalist = document.getElementById('tipeSuggestions');
        const hint = document.getElementById('tipeHint');

        datalist.innerHTML = '';
        if (contoh) {
            hint.textContent = 'Contoh tipe: ' + contoh;
            contoh.split(',').forEach(t => {
                const option = document.createElement('option');
                option.value = t.trim();
                datalist.appendChild(option);
            });
        } else {
            hint.textContent = 'Contoh: LED Bulb, Kabel NYM, Saklar Tunggal, dll.';
        }
    }

    function hitungMargin() {
        const beli = parseFloat(document.getElementById('harga_beli').value || '0');
        const jual = parseFloat(document.getElementById('harga_jual').value || '0');
        const selisih = jual - beli;
        const el = document.getElementById('marginPreview');
        const formatted = new Intl.NumberFormat('id-ID').format(selisih);
        el.textContent = selisih >= 0
            ? 'Perkiraan laba per item: Rp ' + formatted
            : 'Perhatian: harga jual lebih rendah Rp ' + new Intl.NumberFormat('id-ID').format(Math.abs(selisih)) + ' dari modal';
        el.style.color = selisih >= 0 ? '#166534' : '#dc2626';
    }

    document.addEventListener('DOMContentLoaded', function() {
        updateTipeHint();
        hitungMargin();
    });
</script>
@endsection
