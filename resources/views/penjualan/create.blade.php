@extends('layout')
@section('content')
<h2>💰 Transaksi Penjualan</h2>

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
        <h3 style="margin-top: 0; color: #555;">📦 Daftar Barang</h3>
        <table id="items" style="background: #fff;">
            <thead>
                <tr>
                    <th style="width: 50%;">Barang</th>
                    <th style="width: 20%;">Harga</th>
                    <th style="width: 15%;">Jumlah</th>
                    <th style="width: 15%;">Subtotal</th>
                    <th style="width: 10%;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        <div class="autocomplete">
                            <input type="text" class="barang-input" placeholder="-- Pilih Barang --" required>
                            <input type="hidden" name="items[0][barang_id]" class="barang-id">
                            <div class="autocomplete-list"></div>
                        </div>
                    </td>
                    <td>
                        <span class="harga-display">Rp 0</span>
                    </td>
                    <td>
                        <input type="number" name="items[0][jumlah]" class="jumlah-input" value="1" min="1" oninput="calcTotal()" required>
                    </td>
                    <td>
                        <span class="subtotal-display">Rp 0</span>
                    </td>
                    <td>
                        <button type="button" class="btn btn-light" onclick="addRow()" style="padding: 6px 12px; font-size: 12px;">➕</button>
                    </td>
                </tr>
            </tbody>
        </table>
        <button type="button" class="btn btn-space" onclick="addRow()" style="margin-top: 12px;">➕ Tambah Barang</button>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
        <div class="panel">
            <h3 style="margin-top: 0; color: #555;">💵 Pembayaran</h3>
            <div style="margin-bottom: 16px;">
                <label>Total Belanja</label>
                <div id="total" style="font-size: 32px; font-weight: bold; color: #667eea; margin-top: 8px;">
                    Rp <span>0</span>
                </div>
            </div>
            <div style="margin-bottom: 8px; display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; align-items: start;">
                <div>
                    <label>Jenis Diskon</label>
                    <select id="diskon_tipe" name="diskon_tipe" onchange="updateDiskonInputAttrs(); calcTotal()">
                        <option value="nominal">Nominal</option>
                        <option value="persen">Persen (%)</option>
                    </select>
                </div>
                <div>
                    <label>Diskon</label>
                    <input type="number" id="diskon_nilai" name="diskon_nilai" value="0" min="0" step="1" oninput="calcTotal()">
                </div>
            </div>
            <div style="margin-bottom: 16px;">
                <small id="diskon-info" style="display:block; padding:8px 10px; border:1px solid var(--lavender); border-radius:10px; background:#f8fbff; color:#31487A;">Diskon: Rp 0</small>
            </div>
            <div style="margin-bottom: 8px;">
                <strong>Total Setelah Diskon</strong>
                <div id="total-setelah-diskon" style="font-size: 24px; font-weight: bold; color: #28a745; margin-top: 6px;">Rp <span>0</span></div>
            </div>
            <div style="margin-bottom: 16px;">
                <label>Metode Pembayaran</label>
                <select name="metode_pembayaran" id="metode_pembayaran" onchange="toggleBayar()" required>
                    <option value="tunai">💵 Tunai</option>
                    <option value="non_tunai">💳 Non Tunai</option>
                </select>
            </div>
            <div style="margin-bottom: 16px;" id="bayar-container">
                <label>Jumlah Bayar</label>
                <input type="number" name="bayar" id="bayar" value="0" min="0" step="1000" oninput="calcKembalian()" required>
            </div>
            <div id="kembalian-container" style="display: none;">
                <label>Kembalian</label>
                <div id="kembalian" style="font-size: 24px; font-weight: bold; color: #28a745; margin-top: 8px;">
                    Rp <span>0</span>
                </div>
            </div>
        </div>

        <div class="panel">
            <h3 style="margin-top: 0; color: #555;">📋 Ringkasan</h3>
            <div style="margin-bottom: 12px;">
                <strong>Total Item:</strong> <span id="total-item">0</span>
            </div>
            <div style="margin-bottom: 12px;">
                <strong>Total Belanja:</strong> <span id="total-ringkasan">Rp 0</span>
            </div>
            <div style="margin-bottom: 12px;">
                <strong>Metode:</strong> <span id="metode-ringkasan">Tunai</span>
            </div>
            <div style="margin-top: 20px;">
                <button class="btn" type="submit" style="width: 100%; padding: 16px; font-size: 16px;">
                    ✅ Simpan Transaksi
                </button>
                <a href="{{ route('penjualan.riwayat') }}" class="btn btn-secondary" style="width: 100%; margin-top: 12px; padding: 12px;">
                    📋 Lihat Riwayat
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
        return `${b.nama} - Stok: ${stok}`;
    }

    function filterBarang(term) {
        const t = (term || '').toLowerCase();
        return ALL_BARANG.filter(b => {
            const text = ((b.nama || '') + ' ' + (b.kode || '')).toLowerCase();
            const lbl = labelBarang(b).toLowerCase();
            return t ? (text.includes(t) || lbl.includes(t)) : true;
        });
    }

    function setupAutocompleteForRow(tr) {
        const input = tr.querySelector('.barang-input');
        const list = tr.querySelector('.autocomplete-list');
        const container = tr.querySelector('.autocomplete');
        const hiddenId = tr.querySelector('.barang-id');
        let items = [];
        let selIndex = -1;
        let onScroll;
        let onResize;

        function positionList() {
            const rect = input.getBoundingClientRect();
            const viewportHeight = window.innerHeight || document.documentElement.clientHeight;
            list.style.width = rect.width + 'px';
            list.style.left = rect.left + 'px';
            list.style.display = 'block';
            const listHeight = Math.min(list.scrollHeight, 220);
            const spaceBelow = viewportHeight - rect.bottom;
            if (spaceBelow < listHeight + 16) {
                list.style.top = (rect.top - listHeight - 6) + 'px';
            } else {
                list.style.top = (rect.bottom + 6) + 'px';
            }
        }

        function render(term) {
            items = filterBarang(term);
            if (items.length === 0) {
                list.innerHTML = `<div class="autocomplete-empty">Tidak ada hasil</div>`;
                positionList();
                selIndex = -1;
                return;
            }
            list.innerHTML = items.map((b, i) => {
                const harga = parseFloat(b.harga_jual || 0);
                const stok = parseInt(b.stok || 0);
                return `<div class="autocomplete-item" data-id="${b.id}" data-harga="${harga}" data-stok="${stok}">${labelBarang(b)}</div>`;
            }).join('');
            positionList();
            selIndex = -1;
        }

        function selectElement(el) {
            const id = el.dataset.id;
            const harga = parseFloat(el.dataset.harga || 0);
            const stok = parseInt(el.dataset.stok || 0);
            input.value = el.textContent;
            hiddenId.value = id || '';
            tr.dataset.harga = String(harga);
            tr.dataset.stok = String(stok);
            list.style.display = 'none';
            updatePriceForRow(tr);
        }

        function selectByInputValue() {
            const term = input.value;
            const eq = ALL_BARANG.find(b => labelBarang(b).toLowerCase() === term.toLowerCase());
            const t = term.toLowerCase();
            const contains = eq ? eq : ALL_BARANG.find(b => (((b.nama || '') + ' ' + (b.kode || '') + ' stok ' + (b.stok || 0)).toLowerCase()).includes(t) || labelBarang(b).toLowerCase().includes(t));
            const chosen = contains || null;
            if (chosen) {
                const temp = document.createElement('div');
                temp.className = 'autocomplete-item';
                temp.dataset.id = chosen.id;
                temp.dataset.harga = String(parseFloat(chosen.harga_jual || 0));
                temp.dataset.stok = String(parseInt(chosen.stok || 0));
                temp.textContent = labelBarang(chosen);
                selectElement(temp);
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
            window.addEventListener('scroll', onScroll, {
                passive: true
            });
            window.addEventListener('resize', onResize, {
                passive: true
            });
        });

        list.addEventListener('mousedown', function(e) {
            const item = e.target.closest('.autocomplete-item');
            if (item) {
                selectElement(item);
            }
        });

        input.addEventListener('keydown', function(e) {
            const children = Array.from(list.querySelectorAll('.autocomplete-item'));
            if (e.key === 'ArrowDown') {
                e.preventDefault();
                if (children.length > 0) {
                    selIndex = Math.min(children.length - 1, selIndex + 1);
                    children.forEach(c => c.classList.remove('active'));
                    children[selIndex].classList.add('active');
                    children[selIndex].scrollIntoView({
                        block: 'nearest'
                    });
                }
            } else if (e.key === 'ArrowUp') {
                e.preventDefault();
                if (children.length > 0) {
                    selIndex = Math.max(0, selIndex - 1);
                    children.forEach(c => c.classList.remove('active'));
                    children[selIndex].classList.add('active');
                    children[selIndex].scrollIntoView({
                        block: 'nearest'
                    });
                }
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
                <input type="text" class="barang-input" placeholder="-- Pilih Barang --" required>
                <input type="hidden" name="items[${idx}][barang_id]" class="barang-id">
                <div class="autocomplete-list"></div>
            </div>
        </td>
        <td><span class="harga-display">Rp 0</span></td>
        <td>
            <input type="number" name="items[${idx}][jumlah]" class="jumlah-input" value="1" min="1" oninput="calcTotal()" required>
        </td>
        <td><span class="subtotal-display">Rp 0</span></td>
        <td>
            <button type="button" class="btn btn-danger" onclick="removeRow(this)" style="padding: 6px 12px; font-size: 12px;">🗑️</button>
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
            alert('Minimal harus ada 1 barang');
        }
    }

    function updatePriceForRow(tr) {
        const harga = parseFloat(tr.dataset.harga || '0');
        const stok = parseInt(tr.dataset.stok || '0');
        const jumlahInput = tr.querySelector('.jumlah-input');
        const hargaDisplay = tr.querySelector('.harga-display');
        const subtotalDisplay = tr.querySelector('.subtotal-display');

        hargaDisplay.textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(harga);

        if (jumlahInput.value > stok && stok > 0) {
            jumlahInput.value = stok;
            alert('Jumlah melebihi stok tersedia!');
        }
        jumlahInput.max = Math.max(1, stok);

        if (!tr.querySelector('.barang-id').value) {
            subtotalDisplay.textContent = 'Rp 0';
        }

        calcTotal();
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
            const persen = Math.max(0, Math.min(100, nilaiRaw));
            diskon = Math.floor((total * persen) / 100);
        } else {
            diskon = Math.max(0, Math.min(total, nilaiRaw));
        }
        document.getElementById('diskon-info').textContent = 'Diskon: Rp ' + new Intl.NumberFormat('id-ID').format(diskon);

        const totalSetelahDiskon = Math.max(0, total - diskon);
        document.querySelector('#total-setelah-diskon span').textContent = new Intl.NumberFormat('id-ID').format(totalSetelahDiskon);
        document.querySelector('#total-item').textContent = totalItem;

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
        const totalSetelahDiskon = parseFloat(document.querySelector('#total-setelah-diskon span').textContent.replace(/\./g, '')) || 0;
        const bayar = parseFloat(document.getElementById('bayar').value) || 0;
        const metode = document.getElementById('metode_pembayaran').value;

        if (metode === 'tunai') {
            const kembalian = bayar - totalSetelahDiskon;
            document.querySelector('#kembalian span').textContent = new Intl.NumberFormat('id-ID').format(Math.max(0, kembalian));

            if (kembalian < 0) {
                document.querySelector('#kembalian span').style.color = '#dc3545';
            } else {
                document.querySelector('#kembalian span').style.color = '#28a745';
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
            input.step = '100';
            input.removeAttribute('max');
        }
    }

    // Set default bayar = total saat total berubah
    document.addEventListener('DOMContentLoaded', function() {
        const totalSpan = document.querySelector('#total span');
        const bayarInput = document.getElementById('bayar');
        updateDiskonInputAttrs();

        const observer = new MutationObserver(function() {
            if (document.getElementById('metode_pembayaran').value === 'tunai') {
                const total = parseFloat(document.querySelector('#total-setelah-diskon span').textContent.replace(/\./g, '')) || 0;
                if (parseFloat(bayarInput.value) === 0 || parseFloat(bayarInput.value) < total) {
                    bayarInput.value = total;
                    calcKembalian();
                }
            }
        });

        observer.observe(totalSpan, {
            childList: true,
            characterData: true,
            subtree: true
        });

        calcTotal();
        setupAutocompleteForRow(document.querySelector('#items tbody tr'));

        const form = document.getElementById('penjualanForm');
        form.addEventListener('submit', function(e) {
            document.querySelectorAll('#items tbody tr').forEach(tr => {
                const hiddenId = tr.querySelector('.barang-id');
                const input = tr.querySelector('.barang-input');
                if (!hiddenId.value && input && input.value) {
                    const term = input.value;
                    const matchExact = filterBarang(term).find(b => labelBarang(b) === term);
                    const chosen = matchExact || filterBarang(term)[0];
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
        top: 100%;
        left: 0;
        right: 0;
        background: linear-gradient(180deg, #2d2d2d, #1f1f1f);
        color: #fff;
        border-radius: 12px;
        border: 1px solid rgba(255, 255, 255, .08);
        box-shadow: 0 14px 28px rgba(0, 0, 0, .18);
        max-height: 220px;
        overflow-y: auto;
        z-index: 10000;
        display: none;
        margin-top: 6px;
        padding: 8px;
    }

    .autocomplete-item {
        padding: 10px 12px;
        cursor: pointer;
        font-weight: 600;
        border-radius: 10px;
        transition: background .15s ease, transform .08s ease;
        letter-spacing: .2px;
    }

    .autocomplete-item:hover,
    .autocomplete-item.active {
        background: #3b3b3b;
        transform: translateY(-1px);
    }

    .autocomplete-empty {
        padding: 12px;
        color: #cfcfcf;
        text-align: center;
    }

    .barang-input {
        width: 100%;
    }
</style>
@endsection