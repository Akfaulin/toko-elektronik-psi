@extends('layout')
@section('content')
<div class="page-header">
    <div>
        <h2>Transaksi Kasir</h2>
        <p class="page-subtitle">Pilih kategori (opsional) lalu ketik nama, tipe, atau kode barang yang dibeli pelanggan.</p>
    </div>
    <a href="{{ route('penjualan.riwayat') }}" class="btn btn-light">Lihat Riwayat Struk</a>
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

<form method="post" action="{{ route('penjualan.store') }}" id="penjualanForm">
    @csrf
    <div class="panel">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-bottom: 12px;">
            <h3 style="margin: 0;">Daftar Belanja Pelanggan</h3>
            <div style="min-width: 240px;">
                <select id="filterKategoriKasir" style="padding: 8px 10px; font-size: 13px;">
                    <option value="">Tampilkan Semua Kategori Barang</option>
                    @foreach($kategoriList as $kat)
                    <option value="{{ $kat->id }}">{{ $kat->nama }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="table-responsive">
            <table id="items">
                <thead>
                    <tr>
                        <th style="width: 46%;">Cari &amp; Pilih Barang</th>
                        <th style="width: 16%;">Harga Satuan</th>
                        <th style="width: 14%;">Jumlah</th>
                        <th style="width: 16%;" class="text-right">Subtotal</th>
                        <th style="width: 8%;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            <div class="autocomplete">
                                <input type="text" class="barang-input" placeholder="Ketik nama / kode / tipe barang..." required>
                                <input type="hidden" name="items[0][barang_id]" class="barang-id">
                                <div class="autocomplete-list"></div>
                            </div>
                        </td>
                        <td><span class="harga-display">Rp 0</span></td>
                        <td>
                            <input type="number" name="items[0][jumlah]" class="jumlah-input" value="1" min="1" oninput="calcTotal()" required>
                        </td>
                        <td class="text-right"><strong class="subtotal-display">Rp 0</strong></td>
                        <td>
                            <button type="button" class="btn btn-light btn-sm" onclick="addRow()">+ Baris</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <button type="button" class="btn btn-light btn-sm" onclick="addRow()" style="margin-top: 12px;">+ Tambah Barang Lain</button>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px;">
        <div class="panel">
            <h3>Pembayaran</h3>
            <div style="margin-bottom: 14px;">
                <label>Total Belanja Awal</label>
                <div id="total" style="font-size: 26px; font-weight: 700; color: var(--text-main);">
                    Rp <span>0</span>
                </div>
            </div>

            <div style="margin-bottom: 10px; display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                <div>
                    <label for="diskon_tipe">Jenis Diskon</label>
                    <select id="diskon_tipe" name="diskon_tipe" onchange="updateDiskonInputAttrs(); calcTotal()">
                        <option value="nominal">Potongan Harga (Rp)</option>
                        <option value="persen">Persentase (%)</option>
                    </select>
                </div>
                <div>
                    <label for="diskon_nilai">Nilai Diskon</label>
                    <input type="number" id="diskon_nilai" name="diskon_nilai" value="0" min="0" step="1" oninput="calcTotal()">
                </div>
            </div>

            <div style="margin-bottom: 14px;">
                <small id="diskon-info" style="display:block; padding:8px 12px; border:1px solid var(--border); border-radius:8px; background:#f8fafc; color:#334155;">Diskon: Rp 0</small>
            </div>

            <div style="margin-bottom: 16px; padding: 12px; background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 8px;">
                <div style="font-size: 13px; color: #166534; font-weight: 600;">Total yang Harus Dibayar</div>
                <div id="total-setelah-diskon" style="font-size: 26px; font-weight: 700; color: #15803d;">Rp <span>0</span></div>
            </div>

            <div style="margin-bottom: 14px;">
                <label for="metode_pembayaran">Metode Pembayaran</label>
                <select name="metode_pembayaran" id="metode_pembayaran" onchange="toggleBayar()" required>
                    <option value="tunai">Tunai (Uang Cash)</option>
                    <option value="non_tunai">Non Tunai (QRIS / Transfer)</option>
                </select>
            </div>

            <div style="margin-bottom: 12px;" id="bayar-container">
                <label for="bayar">Uang Diterima dari Pembeli (Rp)</label>
                <input type="number" name="bayar" id="bayar" value="0" min="0" step="1" oninput="calcKembalian()" required>
                <div class="flex" style="margin-top: 8px; gap: 6px;">
                    <button type="button" class="btn btn-light btn-sm" onclick="setUangPas()">Uang Pas</button>
                    <button type="button" class="btn btn-light btn-sm" onclick="setBayarNominal(50000)">50 rb</button>
                    <button type="button" class="btn btn-light btn-sm" onclick="setBayarNominal(100000)">100 rb</button>
                    <button type="button" class="btn btn-light btn-sm" onclick="setBayarNominal(200000)">200 rb</button>
                </div>
            </div>

            <div id="kembalian-container" style="display: block; padding: 10px 12px; background: #f8fafc; border: 1px solid var(--border); border-radius: 8px;">
                <div style="font-size: 13px; color: var(--text-muted); font-weight: 600;">Kembalian Pembeli</div>
                <div id="kembalian" style="font-size: 22px; font-weight: 700; color: #16a34a;">
                    <span>Rp 0</span>
                </div>
            </div>
        </div>

        <div class="panel" style="display: flex; flex-direction: column; justify-content: space-between;">
            <div>
                <h3>Ringkasan Nota</h3>
                <div style="display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #f1f5f9;">
                    <span style="color: var(--text-muted);">Total Barang</span>
                    <strong id="total-item">0 item</strong>
                </div>
                <div style="display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #f1f5f9;">
                    <span style="color: var(--text-muted);">Total Belanja</span>
                    <strong id="total-ringkasan">Rp 0</strong>
                </div>
                <div style="display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #f1f5f9;">
                    <span style="color: var(--text-muted);">Metode Bayar</span>
                    <strong id="metode-ringkasan">Tunai</strong>
                </div>
            </div>

            <div style="margin-top: 24px;">
                <button class="btn" type="submit" style="width: 100%; padding: 14px; font-size: 16px;">
                    Simpan &amp; Selesaikan Transaksi
                </button>
                <a href="{{ route('penjualan.riwayat') }}" class="btn btn-light" style="width: 100%; margin-top: 10px;">
                    Lihat Riwayat Transaksi
                </a>
            </div>
        </div>
    </div>
</form>

<script>
    let idx = 1;
    const ALL_BARANG = @json($barang);

    function labelBarang(b) {
        const stok = parseInt(b.stok || 0);
        const satuan = b.satuan || 'pcs';
        const kat = (b.kategori_barang && b.kategori_barang.nama) ? b.kategori_barang.nama : (b.kategori || '');
        const detail = [kat, b.tipe, b.merk].filter(Boolean).join(' • ');
        return `${b.nama}${detail ? ' (' + detail + ')' : ''} — Stok: ${stok} ${satuan}`;
    }

    function filterBarang(term) {
        const t = (term || '').toLowerCase();
        const selectedKat = document.getElementById('filterKategoriKasir')?.value || '';
        return ALL_BARANG.filter(b => {
            if (selectedKat && String(b.kategori_id || '') !== String(selectedKat)) {
                return false;
            }
            const text = [b.nama, b.kode, b.tipe, b.merk, b.kategori].filter(Boolean).join(' ').toLowerCase();
            return t ? (text.includes(t) || labelBarang(b).toLowerCase().includes(t)) : true;
        });
    }

    function setupAutocompleteForRow(tr) {
        const input = tr.querySelector('.barang-input');
        const list = tr.querySelector('.autocomplete-list');
        const hiddenId = tr.querySelector('.barang-id');
        let items = [];
        let selIndex = -1;
        let onScroll, onResize;

        function positionList() {
            const rect = input.getBoundingClientRect();
            const viewportHeight = window.innerHeight || document.documentElement.clientHeight;
            list.style.width = Math.max(rect.width, 320) + 'px';
            list.style.left = rect.left + 'px';
            list.style.display = 'block';
            const listHeight = Math.min(list.scrollHeight, 240);
            const spaceBelow = viewportHeight - rect.bottom;
            list.style.top = (spaceBelow < listHeight + 16)
                ? (rect.top - listHeight - 4) + 'px'
                : (rect.bottom + 4) + 'px';
        }

        function render(term) {
            items = filterBarang(term);
            if (items.length === 0) {
                list.innerHTML = '<div class="autocomplete-empty">Barang tidak ditemukan</div>';
                positionList();
                selIndex = -1;
                return;
            }
            list.innerHTML = items.map(b => {
                const harga = parseFloat(b.harga_jual || 0);
                const stok = parseInt(b.stok || 0);
                const satuan = b.satuan || 'pcs';
                const kat = (b.kategori_barang && b.kategori_barang.nama) ? b.kategori_barang.nama : (b.kategori || '');
                const sub = [b.kode, kat, b.tipe, b.merk].filter(Boolean).join(' • ');
                const habis = stok <= 0;
                return `<div class="autocomplete-item ${habis ? 'out-of-stock' : ''}" data-id="${b.id}" data-harga="${harga}" data-stok="${stok}" data-label="${labelBarang(b).replace(/"/g, '&quot;')}">
                    <div style="font-weight:600; color:${habis ? '#94a3b8' : '#0f172a'};">${b.nama}${habis ? ' (Stok Habis)' : ''}</div>
                    <div style="font-size:12px; color:${habis ? '#dc2626' : '#64748b'};">${sub} &bull; Rp ${new Intl.NumberFormat('id-ID').format(harga)} &bull; Stok: ${stok} ${satuan}</div>
                </div>`;
            }).join('');
            positionList();
            selIndex = -1;
        }

        function selectElement(el) {
            if (parseInt(el.dataset.stok || '0') <= 0) {
                alert('Stok barang ini sedang habis dan belum bisa dipilih.');
                return;
            }
            input.value = el.dataset.label || el.textContent;
            hiddenId.value = el.dataset.id || '';
            tr.dataset.harga = el.dataset.harga || '0';
            tr.dataset.stok = el.dataset.stok || '0';
            list.style.display = 'none';
            updatePriceForRow(tr);
        }

        function selectByInputValue() {
            const term = input.value;
            const eq = ALL_BARANG.find(b => labelBarang(b).toLowerCase() === term.toLowerCase());
            const chosen = eq || filterBarang(term)[0] || null;
            if (chosen) {
                hiddenId.value = chosen.id;
                input.value = labelBarang(chosen);
                tr.dataset.harga = String(parseFloat(chosen.harga_jual || 0));
                tr.dataset.stok = String(parseInt(chosen.stok || 0));
                updatePriceForRow(tr);
            }
        }

        input.addEventListener('input', function(e) {
            hiddenId.value = '';
            tr.dataset.harga = '0';
            tr.dataset.stok = '0';
            render(e.target.value);
        });

        input.addEventListener('focus', function(e) {
            render(e.target.value);
            onScroll = () => positionList();
            onResize = () => positionList();
            window.addEventListener('scroll', onScroll, { passive: true });
            window.addEventListener('resize', onResize, { passive: true });
        });

        list.addEventListener('mousedown', function(e) {
            const item = e.target.closest('.autocomplete-item');
            if (item) selectElement(item);
        });

        input.addEventListener('keydown', function(e) {
            const children = Array.from(list.querySelectorAll('.autocomplete-item'));
            if (e.key === 'ArrowDown' && children.length > 0) {
                e.preventDefault();
                selIndex = Math.min(children.length - 1, selIndex + 1);
                children.forEach(c => c.classList.remove('active'));
                children[selIndex].classList.add('active');
                children[selIndex].scrollIntoView({ block: 'nearest' });
            } else if (e.key === 'ArrowUp' && children.length > 0) {
                e.preventDefault();
                selIndex = Math.max(0, selIndex - 1);
                children.forEach(c => c.classList.remove('active'));
                children[selIndex].classList.add('active');
                children[selIndex].scrollIntoView({ block: 'nearest' });
            } else if (e.key === 'Enter') {
                e.preventDefault();
                if (selIndex >= 0 && children[selIndex]) {
                    selectElement(children[selIndex]);
                } else {
                    selectByInputValue();
                }
            } else if (e.key === 'Escape') {
                list.style.display = 'none';
            }
        });

        input.addEventListener('blur', function() {
            setTimeout(() => {
                if (!hiddenId.value && input.value) {
                    selectByInputValue();
                }
                list.style.display = 'none';
                window.removeEventListener('scroll', onScroll || (() => {}));
                window.removeEventListener('resize', onResize || (() => {}));
            }, 150);
        });
    }

    function addRow() {
        const tbody = document.querySelector('#items tbody');
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td>
                <div class="autocomplete">
                    <input type="text" class="barang-input" placeholder="Ketik nama / kode / tipe barang..." required>
                    <input type="hidden" name="items[${idx}][barang_id]" class="barang-id">
                    <div class="autocomplete-list"></div>
                </div>
            </td>
            <td><span class="harga-display">Rp 0</span></td>
            <td>
                <input type="number" name="items[${idx}][jumlah]" class="jumlah-input" value="1" min="1" oninput="calcTotal()" required>
            </td>
            <td class="text-right"><strong class="subtotal-display">Rp 0</strong></td>
            <td>
                <button type="button" class="btn btn-danger btn-sm" onclick="removeRow(this)">Hapus</button>
            </td>
        `;
        tbody.appendChild(tr);
        setupAutocompleteForRow(tr);
        idx++;
        calcTotal();
    }

    function removeRow(btn) {
        const tr = btn.closest('tr');
        if (document.querySelectorAll('#items tbody tr').length > 1) {
            tr.remove();
            calcTotal();
        } else {
            alert('Minimal harus ada 1 barang dalam transaksi.');
        }
    }

    function updatePriceForRow(tr) {
        const harga = parseFloat(tr.dataset.harga || '0');
        const stok = parseInt(tr.dataset.stok || '0');
        const jumlahInput = tr.querySelector('.jumlah-input');
        tr.querySelector('.harga-display').textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(harga);

        if (parseInt(jumlahInput.value || '1') > stok && stok > 0) {
            jumlahInput.value = stok;
            alert('Jumlah melebihi stok tersedia (' + stok + ').');
        }
        jumlahInput.max = Math.max(1, stok);

        if (!tr.querySelector('.barang-id').value) {
            tr.querySelector('.subtotal-display').textContent = 'Rp 0';
        }
        calcTotal();
    }

    function getTotalSetelahDiskon() {
        return parseFloat(document.querySelector('#total-setelah-diskon span').textContent.replace(/\./g, '')) || 0;
    }

    function setUangPas() {
        document.getElementById('bayar').value = getTotalSetelahDiskon();
        calcKembalian();
    }

    function setBayarNominal(val) {
        document.getElementById('bayar').value = val;
        calcKembalian();
    }

    function calcTotal() {
        let total = 0;
        let totalItem = 0;

        document.querySelectorAll('#items tbody tr').forEach(tr => {
            const jumlahInput = tr.querySelector('.jumlah-input');
            const subtotalDisplay = tr.querySelector('.subtotal-display');
            const barangId = tr.querySelector('.barang-id').value;

            if (barangId) {
                const harga = parseFloat(tr.dataset.harga || '0');
                const qty = parseInt(jumlahInput.value || '0');
                const subtotal = harga * qty;
                subtotalDisplay.textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(subtotal);
                total += subtotal;
                totalItem += qty;
            }
        });

        document.querySelector('#total span').textContent = new Intl.NumberFormat('id-ID').format(total);
        document.querySelector('#total-ringkasan').textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(total);

        const tipe = document.getElementById('diskon_tipe')?.value || 'nominal';
        const nilaiRaw = parseFloat(document.getElementById('diskon_nilai')?.value || '0');
        let diskon = 0;
        if (tipe === 'persen') {
            diskon = Math.floor((total * Math.max(0, Math.min(100, nilaiRaw))) / 100);
        } else {
            diskon = Math.max(0, Math.min(total, nilaiRaw));
        }
        document.getElementById('diskon-info').textContent = 'Potongan Diskon: Rp ' + new Intl.NumberFormat('id-ID').format(diskon);

        const totalSetelahDiskon = Math.max(0, total - diskon);
        document.querySelector('#total-setelah-diskon span').textContent = new Intl.NumberFormat('id-ID').format(totalSetelahDiskon);
        document.querySelector('#total-item').textContent = totalItem + ' item';

        calcKembalian();
    }

    function toggleBayar() {
        const metode = document.getElementById('metode_pembayaran').value;
        const bayarContainer = document.getElementById('bayar-container');
        const kembalianContainer = document.getElementById('kembalian-container');
        const bayarInput = document.getElementById('bayar');

        if (metode === 'tunai') {
            bayarContainer.style.display = 'block';
            kembalianContainer.style.display = 'block';
            bayarInput.required = true;
            calcKembalian();
        } else {
            bayarContainer.style.display = 'none';
            kembalianContainer.style.display = 'none';
            bayarInput.required = false;
            bayarInput.value = 0;
        }
        document.getElementById('metode-ringkasan').textContent = metode === 'tunai' ? 'Tunai' : 'Non Tunai';
    }

    function calcKembalian() {
        const totalSetelahDiskon = getTotalSetelahDiskon();
        const bayar = parseFloat(document.getElementById('bayar').value) || 0;
        const metode = document.getElementById('metode_pembayaran').value;

        if (metode === 'tunai') {
            const kembalian = bayar - totalSetelahDiskon;
            const span = document.querySelector('#kembalian span');
            const wrapper = document.getElementById('kembalian');
            if (kembalian < 0) {
                span.textContent = 'Kurang Rp ' + new Intl.NumberFormat('id-ID').format(Math.abs(kembalian));
                wrapper.style.color = '#dc2626';
            } else {
                span.textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(kembalian);
                wrapper.style.color = '#16a34a';
            }
        }
    }

    function updateDiskonInputAttrs() {
        const tipe = document.getElementById('diskon_tipe')?.value || 'nominal';
        const input = document.getElementById('diskon_nilai');
        if (!input) return;
        if (tipe === 'persen') {
            input.step = '1';
            input.max = '100';
        } else {
            input.step = '1';
            input.removeAttribute('max');
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        const totalSpan = document.querySelector('#total span');
        const bayarInput = document.getElementById('bayar');
        updateDiskonInputAttrs();

        const observer = new MutationObserver(function() {
            if (document.getElementById('metode_pembayaran').value === 'tunai') {
                const total = getTotalSetelahDiskon();
                if (parseFloat(bayarInput.value) === 0 || parseFloat(bayarInput.value) < total) {
                    bayarInput.value = total;
                    calcKembalian();
                }
            }
        });

        observer.observe(totalSpan, { childList: true, characterData: true, subtree: true });

        calcTotal();
        setupAutocompleteForRow(document.querySelector('#items tbody tr'));

        document.getElementById('penjualanForm').addEventListener('submit', function() {
            document.querySelectorAll('#items tbody tr').forEach(tr => {
                const hiddenId = tr.querySelector('.barang-id');
                const input = tr.querySelector('.barang-input');
                if (!hiddenId.value && input && input.value) {
                    const chosen = filterBarang(input.value).find(b => parseInt(b.stok || 0) > 0);
                    if (chosen) {
                        hiddenId.value = chosen.id;
                        tr.dataset.harga = String(parseFloat(chosen.harga_jual || 0));
                        tr.dataset.stok = String(parseInt(chosen.stok || 0));
                    }
                }
            });
        });
    });
</script>
<style>
    .autocomplete {
        position: relative;
    }

    .autocomplete-list {
        position: fixed;
        background: #ffffff;
        color: var(--text-main);
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        box-shadow: 0 10px 24px rgba(15, 23, 42, 0.14);
        max-height: 240px;
        overflow-y: auto;
        z-index: 10000;
        display: none;
        padding: 6px;
    }

    .autocomplete-item {
        padding: 9px 10px;
        cursor: pointer;
        border-radius: 6px;
        transition: background-color 0.1s;
    }

    .autocomplete-item:hover,
    .autocomplete-item.active {
        background-color: #eff6ff;
    }

    .autocomplete-empty {
        padding: 12px;
        color: var(--text-muted);
        text-align: center;
        font-size: 13px;
    }

    .barang-input {
        width: 100%;
    }
</style>
@endsection
