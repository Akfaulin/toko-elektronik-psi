@extends('layout')
@section('content')
<style>
    .struk-search-wrap {
        position: relative;
    }

    .struk-results {
        position: absolute;
        top: calc(100% + 4px);
        left: 0;
        right: 0;
        background: #ffffff;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        box-shadow: 0 10px 24px rgba(15, 23, 42, 0.14);
        max-height: 260px;
        overflow-y: auto;
        z-index: 1000;
        display: none;
        padding: 6px;
    }

    .struk-result-item {
        padding: 10px 12px;
        border-radius: 6px;
        cursor: pointer;
        transition: background-color 0.1s;
        border-bottom: 1px solid #f1f5f9;
    }

    .struk-result-item:last-child {
        border-bottom: none;
    }

    .struk-result-item:hover,
    .struk-result-item.active {
        background-color: #eff6ff;
    }

    .struk-result-empty {
        padding: 14px;
        text-align: center;
        color: var(--text-muted);
        font-size: 13px;
    }
</style>

<div class="page-header">
    <div>
        <h2>Catat Retur / Klaim Garansi</h2>
        <p class="page-subtitle">Ketik nomor struk, nama kasir, atau nama barang yang dibeli — hasil akan langsung muncul otomatis.</p>
    </div>
    <a class="btn btn-light" href="{{ route('retur.index') }}">Kembali ke Daftar Retur</a>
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
    <form method="post" action="{{ route('retur.store') }}" id="returForm">
        @csrf
        <div class="row">
            <div style="grid-column: 1 / -1;">
                <label for="strukSearchInput">1. Cari &amp; Pilih Nomor Struk Pembelian</label>
                <div class="struk-search-wrap">
                    <input
                        id="strukSearchInput"
                        type="text"
                        autocomplete="off"
                        placeholder="Ketik nomor struk (misal: TRX-20261202), nama kasir, atau nama barang..."
                        required>
                    <input type="hidden" id="penjualan_id" name="penjualan_id" value="{{ old('penjualan_id') }}">
                    <div id="strukResults" class="struk-results"></div>
                </div>
                <span class="help-text" id="selectedStrukHint">Klik kotak di atas atau mulai mengetik untuk mencari nota pembelian.</span>
            </div>

            <div style="grid-column: 1 / -1;">
                <label for="barang_id">2. Pilih Barang dari Struk</label>
                <select id="barang_id" name="barang_id" required onchange="onBarangChange()">
                    <option value="">-- Cari dan pilih nomor struk terlebih dahulu --</option>
                </select>
                <div id="garansiInfoBox" style="display: none; margin-top: 10px; padding: 12px 14px; border-radius: 8px; border: 1px solid var(--border); background: #f8fafc; font-size: 13px;"></div>
            </div>

            <div>
                <label for="jumlah">3. Jumlah Diretur</label>
                <input id="jumlah" type="number" name="jumlah" min="1" value="{{ old('jumlah', 1) }}" required oninput="updateEfekStok()">
                <span class="help-text" id="maxReturHint">Maksimal sesuai jumlah yang dibeli pada struk.</span>
            </div>

            <div>
                <label for="alasan">4. Alasan Pengembalian</label>
                <select id="alasan" name="alasan" required>
                    <option value="Klaim Garansi - Barang Mati / Tidak Berfungsi" {{ old('alasan') === 'Klaim Garansi - Barang Mati / Tidak Berfungsi' ? 'selected' : '' }}>Klaim Garansi - Barang Mati / Tidak Berfungsi</option>
                    <option value="Cacat Pabrik" {{ old('alasan') === 'Cacat Pabrik' ? 'selected' : '' }}>Cacat Pabrik</option>
                    <option value="Salah Beli / Tidak Cocok" {{ old('alasan') === 'Salah Beli / Tidak Cocok' ? 'selected' : '' }}>Salah Beli / Tidak Cocok</option>
                    <option value="Tukar Tipe / Watt Lain" {{ old('alasan') === 'Tukar Tipe / Watt Lain' ? 'selected' : '' }}>Tukar Tipe / Watt Lain</option>
                </select>
            </div>

            <div>
                <label for="tindakan">5. Penyelesaian</label>
                <select id="tindakan" name="tindakan" required onchange="updateEfekStok()">
                    <option value="tukar_baru" {{ old('tindakan', 'tukar_baru') === 'tukar_baru' ? 'selected' : '' }}>Tukar Barang Baru</option>
                    <option value="kembali_uang" {{ old('tindakan') === 'kembali_uang' ? 'selected' : '' }}>Kembalikan Uang (Refund)</option>
                </select>
            </div>

            <div>
                <label for="kondisi_barang">6. Kondisi Barang yang Dikembalikan</label>
                <select id="kondisi_barang" name="kondisi_barang" onchange="updateEfekStok()">
                    <option value="rusak" {{ old('kondisi_barang', 'rusak') === 'rusak' ? 'selected' : '' }}>Rusak / Tidak Bisa Dijual Lagi</option>
                    <option value="layak_jual" {{ old('kondisi_barang') === 'layak_jual' ? 'selected' : '' }}>Masih Bagus / Tersegel (Layak Jual)</option>
                </select>
                <span class="help-text" id="kondisiHint">Tukar baru otomatis memakai unit pengganti dari stok.</span>
            </div>

            <div style="grid-column: 1 / -1;">
                <div id="efekStokInfo" class="alert alert-info" style="margin: 0;">
                    Pilih struk dan barang untuk melihat pengaruh terhadap stok dan uang kembali.
                </div>
            </div>

            <div style="grid-column: 1 / -1;">
                <label for="catatan">Catatan Tambahan (Opsional)</label>
                <textarea id="catatan" name="catatan" rows="2" placeholder="Contoh: Lampu berkedip setelah 3 hari pemakaian, sudah dicek di konter">{{ old('catatan') }}</textarea>
            </div>
        </div>

        <div class="flex">
            <button class="btn" type="submit">Simpan Catatan Retur</button>
            <a class="btn btn-light" href="{{ route('retur.index') }}">Batal</a>
        </div>
    </form>
</div>

<script>
    const PENJUALAN_MAP = @json($penjualanPayload);
    const PENJUALAN_LIST = Object.values(PENJUALAN_MAP);
    const OLD_BARANG_ID = @json(old('barang_id'));
    let selectedItem = null;
    let activeResultIndex = -1;

    const searchInput = document.getElementById('strukSearchInput');
    const hiddenPenjualanId = document.getElementById('penjualan_id');
    const resultsBox = document.getElementById('strukResults');
    const selectedHint = document.getElementById('selectedStrukHint');

    function formatStrukLabel(trx) {
        return `${trx.nomor_struk} — ${trx.tanggal} (Kasir: ${trx.kasir})`;
    }

    function filterStruk(term) {
        const t = (term || '').trim().toLowerCase();
        if (!t) {
            return PENJUALAN_LIST.slice(0, 20);
        }
        return PENJUALAN_LIST.filter(trx => {
            const itemNames = (trx.items || []).map(i => i.nama + ' ' + i.kode).join(' ');
            const haystack = `${trx.nomor_struk} ${trx.tanggal} ${trx.kasir} ${itemNames}`.toLowerCase();
            return haystack.includes(t);
        }).slice(0, 25);
    }

    function renderStrukResults(term) {
        const matches = filterStruk(term);
        activeResultIndex = -1;

        if (matches.length === 0) {
            resultsBox.innerHTML = '<div class="struk-result-empty">Nomor struk tidak ditemukan. Coba ketik sebagian nomor struk atau nama barang.</div>';
            resultsBox.style.display = 'block';
            return;
        }

        resultsBox.innerHTML = matches.map(trx => {
            const totalRp = new Intl.NumberFormat('id-ID').format(trx.total_bersih || 0);
            const barangRingkas = (trx.items || []).map(i => `${i.nama} (${i.qty_beli})`).join(', ');
            return `
                <div class="struk-result-item" data-id="${trx.id}">
                    <div style="display:flex; justify-content:space-between; gap:8px; flex-wrap:wrap;">
                        <strong style="color:#0f172a;">${trx.nomor_struk}</strong>
                        <span style="font-size:12px; color:#64748b;">${trx.tanggal} &bull; Kasir: ${trx.kasir} &bull; <strong>Rp ${totalRp}</strong></span>
                    </div>
                    <div style="font-size:12px; color:#475569; margin-top:3px;">${barangRingkas}</div>
                </div>
            `;
        }).join('');

        resultsBox.style.display = 'block';
    }

    function selectStrukById(id) {
        const trx = PENJUALAN_MAP[id];
        if (!trx) return;
        hiddenPenjualanId.value = trx.id;
        searchInput.value = formatStrukLabel(trx);
        selectedHint.textContent = `Struk terpilih: ${trx.nomor_struk} (${trx.tanggal})`;
        selectedHint.style.color = '#166534';
        resultsBox.style.display = 'none';
        populateBarangFromStruk(trx.id);
    }

    function populateBarangFromStruk(penjualanId) {
        const barangSelect = document.getElementById('barang_id');
        const infoBox = document.getElementById('garansiInfoBox');

        barangSelect.innerHTML = '';
        infoBox.style.display = 'none';
        selectedItem = null;

        if (!penjualanId || !PENJUALAN_MAP[penjualanId]) {
            barangSelect.innerHTML = '<option value="">-- Cari dan pilih nomor struk terlebih dahulu --</option>';
            updateEfekStok();
            return;
        }

        const trx = PENJUALAN_MAP[penjualanId];
        barangSelect.innerHTML = '<option value="">-- Pilih Barang yang Diretur --</option>';
        trx.items.forEach(item => {
            const opt = document.createElement('option');
            opt.value = item.barang_id;
            const disabled = item.sisa_bisa_retur <= 0;
            opt.disabled = disabled;
            opt.textContent = `${item.nama} (Beli: ${item.qty_beli} ${item.satuan}, Sisa bisa retur: ${item.sisa_bisa_retur})${disabled ? ' [Sudah Diretur Semua]' : ''}`;
            if (OLD_BARANG_ID && String(OLD_BARANG_ID) === String(item.barang_id) && !disabled) {
                opt.selected = true;
            }
            barangSelect.appendChild(opt);
        });

        // Jika hanya ada 1 barang yang bisa diretur, pilih otomatis
        const availableOpts = Array.from(barangSelect.options).filter(o => o.value && !o.disabled);
        if (!barangSelect.value && availableOpts.length === 1) {
            availableOpts[0].selected = true;
        }

        onBarangChange();
    }

    function onBarangChange() {
        const penjualanId = hiddenPenjualanId.value;
        const barangId = document.getElementById('barang_id').value;
        const infoBox = document.getElementById('garansiInfoBox');
        const jumlahInput = document.getElementById('jumlah');
        const maxHint = document.getElementById('maxReturHint');

        selectedItem = null;
        if (!penjualanId || !barangId || !PENJUALAN_MAP[penjualanId]) {
            infoBox.style.display = 'none';
            updateEfekStok();
            return;
        }

        selectedItem = PENJUALAN_MAP[penjualanId].items.find(i => String(i.barang_id) === String(barangId)) || null;
        if (!selectedItem) {
            infoBox.style.display = 'none';
            updateEfekStok();
            return;
        }

        jumlahInput.max = Math.max(1, selectedItem.sisa_bisa_retur);
        if (parseInt(jumlahInput.value || '1') > selectedItem.sisa_bisa_retur) {
            jumlahInput.value = selectedItem.sisa_bisa_retur;
        }
        maxHint.textContent = `Maksimal retur: ${selectedItem.sisa_bisa_retur} ${selectedItem.satuan} (Stok rak saat ini: ${selectedItem.stok_toko} ${selectedItem.satuan}).`;

        let statusBadge = '<span class="badge badge-info">Tanpa Garansi</span>';
        if (selectedItem.garansi_hari > 0) {
            statusBadge = selectedItem.garansi_aktif
                ? `<span class="badge badge-success">Garansi Aktif (${selectedItem.garansi_label} — s/d ${selectedItem.garansi_sampai})</span>`
                : `<span class="badge badge-danger">Garansi Habis (Berakhir ${selectedItem.garansi_sampai})</span>`;
        }

        infoBox.innerHTML = `
            <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:8px;">
                <div>
                    <strong>${selectedItem.nama}</strong> (${selectedItem.kode}) &bull;
                    Harga saat beli: <strong>Rp ${new Intl.NumberFormat('id-ID').format(selectedItem.harga_jual)}</strong>
                </div>
                <div>${statusBadge}</div>
            </div>
        `;
        infoBox.style.display = 'block';
        updateEfekStok();
    }

    function updateEfekStok() {
        const box = document.getElementById('efekStokInfo');
        const tindakan = document.getElementById('tindakan').value;
        const kondisiSelect = document.getElementById('kondisi_barang');
        const kondisiHint = document.getElementById('kondisiHint');
        const qty = parseInt(document.getElementById('jumlah').value || '1');

        if (tindakan === 'tukar_baru') {
            kondisiSelect.value = 'rusak';
            kondisiSelect.disabled = true;
            if (kondisiHint) kondisiHint.textContent = 'Untuk Tukar Baru, barang lama dicatat rusak/ditukar dan stok berkurang 1 unit pengganti.';
        } else {
            kondisiSelect.disabled = false;
            if (kondisiHint) kondisiHint.textContent = 'Pilih "Layak Jual" jika segel masih utuh agar stok rak otomatis bertambah kembali.';
        }

        const kondisi = kondisiSelect.value;

        if (!selectedItem) {
            box.textContent = 'Pilih struk dan barang untuk melihat pengaruh terhadap stok dan uang kembali.';
            return;
        }

        if (tindakan === 'tukar_baru') {
            box.textContent = `Tukar Barang Baru: Stok "${selectedItem.nama}" di rak akan berkurang ${qty} ${selectedItem.satuan} untuk unit pengganti pembeli. Tidak ada pengembalian uang.`;
        } else {
            const refund = new Intl.NumberFormat('id-ID').format(selectedItem.harga_jual * qty);
            if (kondisi === 'layak_jual') {
                box.textContent = `Kembalikan Uang Rp ${refund}: Karena barang masih layak jual, stok "${selectedItem.nama}" akan otomatis bertambah +${qty} ${selectedItem.satuan}.`;
            } else {
                box.textContent = `Kembalikan Uang Rp ${refund}: Karena barang rusak, stok rak tidak berubah (barang rusak dipisahkan).`;
            }
        }
    }

    searchInput.addEventListener('focus', function() {
        renderStrukResults(searchInput.value);
    });

    searchInput.addEventListener('input', function() {
        hiddenPenjualanId.value = '';
        selectedHint.textContent = 'Pilih salah satu struk dari daftar yang muncul.';
        selectedHint.style.color = 'var(--text-muted)';
        populateBarangFromStruk(null);
        renderStrukResults(searchInput.value);
    });

    resultsBox.addEventListener('mousedown', function(e) {
        const item = e.target.closest('.struk-result-item');
        if (item) {
            selectStrukById(item.getAttribute('data-id'));
        }
    });

    searchInput.addEventListener('keydown', function(e) {
        const items = Array.from(resultsBox.querySelectorAll('.struk-result-item'));
        if (e.key === 'ArrowDown' && items.length > 0) {
            e.preventDefault();
            activeResultIndex = Math.min(items.length - 1, activeResultIndex + 1);
            items.forEach(el => el.classList.remove('active'));
            items[activeResultIndex].classList.add('active');
            items[activeResultIndex].scrollIntoView({ block: 'nearest' });
        } else if (e.key === 'ArrowUp' && items.length > 0) {
            e.preventDefault();
            activeResultIndex = Math.max(0, activeResultIndex - 1);
            items.forEach(el => el.classList.remove('active'));
            items[activeResultIndex].classList.add('active');
            items[activeResultIndex].scrollIntoView({ block: 'nearest' });
        } else if (e.key === 'Enter') {
            if (resultsBox.style.display === 'block' && items.length > 0) {
                e.preventDefault();
                const chosen = activeResultIndex >= 0 ? items[activeResultIndex] : items[0];
                selectStrukById(chosen.getAttribute('data-id'));
            }
        } else if (e.key === 'Escape') {
            resultsBox.style.display = 'none';
        }
    });

    searchInput.addEventListener('blur', function() {
        setTimeout(() => {
            if (!hiddenPenjualanId.value && searchInput.value.trim() !== '') {
                const matches = filterStruk(searchInput.value);
                if (matches.length === 1) {
                    selectStrukById(matches[0].id);
                }
            }
            resultsBox.style.display = 'none';
        }, 160);
    });

    document.getElementById('returForm').addEventListener('submit', function(e) {
        if (!hiddenPenjualanId.value) {
            e.preventDefault();
            alert('Silakan pilih nomor struk dari daftar pencarian terlebih dahulu.');
            searchInput.focus();
        }
    });

    document.addEventListener('DOMContentLoaded', function() {
        if (hiddenPenjualanId.value && PENJUALAN_MAP[hiddenPenjualanId.value]) {
            selectStrukById(hiddenPenjualanId.value);
        }
    });
</script>
@endsection
