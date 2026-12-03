@extends('layout')
@section('content')
<div class="page-header">
    <div>
        <h2>Stok Opname (Penyesuaian Stok)</h2>
        <p class="page-subtitle">Cocokkan jumlah stok di aplikasi dengan stok fisik di rak toko (misalnya saat ada barang pecah, rusak, atau salah hitung).</p>
    </div>
    <a class="btn btn-light" href="{{ route('barang.index') }}">Lihat Data Barang</a>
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
    <h3>Catat Penyesuaian Stok Fisik</h3>
    <form method="post" action="{{ route('stok-opname.store') }}">
        @csrf
        <div class="row">
            <div style="grid-column: span 2;">
                <label for="barang_id">Pilih Barang</label>
                <select id="barang_id" name="barang_id" required onchange="onOpnameBarangChange()">
                    <option value="">-- Pilih Barang yang Akan Disesuaikan --</option>
                    @foreach($barangList as $b)
                    <option value="{{ $b->id }}"
                        data-stok="{{ (int) $b->stok }}"
                        data-satuan="{{ $b->satuan ?? 'pcs' }}"
                        {{ (string) old('barang_id') === (string) $b->id ? 'selected' : '' }}>
                        {{ $b->kode }} — {{ $b->nama }} (Stok sistem: {{ $b->stok }} {{ $b->satuan ?? 'pcs' }})
                    </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="stok_sistem_view">Stok di Sistem Saat Ini</label>
                <input id="stok_sistem_view" type="text" value="-" readonly style="background-color: #f8fafc; font-weight: 700;">
            </div>

            <div>
                <label for="stok_fisik">Jumlah Stok Fisik di Rak</label>
                <input id="stok_fisik" type="number" name="stok_fisik" min="0" value="{{ old('stok_fisik') }}" required placeholder="Masukkan jumlah hasil hitung" oninput="hitungSelisihOpname()">
                <span class="help-text" id="selisihPreview">Selisih akan dihitung otomatis.</span>
            </div>

            <div>
                <label for="alasan">Alasan Penyesuaian</label>
                <select id="alasan" name="alasan" required>
                    <option value="Barang Rusak / Pecah" {{ old('alasan') === 'Barang Rusak / Pecah' ? 'selected' : '' }}>Barang Rusak / Pecah</option>
                    <option value="Salah Hitung / Stok Opname" {{ old('alasan') === 'Salah Hitung / Stok Opname' ? 'selected' : '' }}>Salah Hitung / Stok Opname</option>
                    <option value="Dipakai Keperluan Toko" {{ old('alasan') === 'Dipakai Keperluan Toko' ? 'selected' : '' }}>Dipakai Keperluan Toko</option>
                    <option value="Barang Hilang" {{ old('alasan') === 'Barang Hilang' ? 'selected' : '' }}>Barang Hilang</option>
                    <option value="Penyesuaian Lainnya" {{ old('alasan') === 'Penyesuaian Lainnya' ? 'selected' : '' }}>Penyesuaian Lainnya</option>
                </select>
            </div>

            <div style="grid-column: span 2;">
                <label for="catatan">Catatan Tambahan (Opsional)</label>
                <input id="catatan" type="text" name="catatan" value="{{ old('catatan') }}" placeholder="Contoh: 2 lampu pecah saat bongkar kardus di gudang">
            </div>
        </div>
        <button class="btn" type="submit">Simpan Penyesuaian Stok</button>
    </form>
</div>

<div class="panel">
    <div class="page-header" style="margin-bottom: 10px;">
        <div>
            <h3 style="margin: 0;">Riwayat Penyesuaian Stok</h3>
            <p class="page-subtitle">Jejak audit setiap perubahan stok fisik yang dicatat admin.</p>
        </div>
        <form method="get" action="{{ route('stok-opname.index') }}" class="flex" style="gap: 8px;">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari barang atau alasan..." style="width: 240px;">
            <button class="btn btn-sm" type="submit">Cari</button>
            @if(request('q'))
            <a href="{{ route('stok-opname.index') }}" class="btn btn-light btn-sm">Reset</a>
            @endif
        </form>
    </div>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Barang</th>
                    <th class="text-center">Stok Sistem</th>
                    <th class="text-center">Stok Fisik</th>
                    <th class="text-center">Selisih</th>
                    <th>Alasan &amp; Catatan</th>
                    <th>Petugas</th>
                </tr>
            </thead>
            <tbody>
                @forelse($riwayat as $row)
                <tr>
                    <td>{{ $row->tanggal?->format('d/m/Y H:i') }}</td>
                    <td>
                        <strong>{{ $row->barang->nama ?? '-' }}</strong>
                        <div style="font-size: 12px; color: var(--text-muted);">{{ $row->barang->kode ?? '-' }}</div>
                    </td>
                    <td class="text-center">{{ $row->stok_sistem }} {{ $row->barang->satuan ?? 'pcs' }}</td>
                    <td class="text-center"><strong>{{ $row->stok_fisik }} {{ $row->barang->satuan ?? 'pcs' }}</strong></td>
                    <td class="text-center">
                        @if($row->selisih > 0)
                        <span class="badge badge-success">+{{ $row->selisih }}</span>
                        @elseif($row->selisih < 0)
                        <span class="badge badge-danger">{{ $row->selisih }}</span>
                        @else
                        <span class="badge badge-info">0 (Sesuai)</span>
                        @endif
                    </td>
                    <td>
                        <div><strong>{{ $row->alasan }}</strong></div>
                        @if($row->catatan)
                        <div style="font-size: 12px; color: var(--text-muted);">{{ $row->catatan }}</div>
                        @endif
                    </td>
                    <td>{{ $row->pengguna->name ?? '-' }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center" style="padding: 32px; color: var(--text-muted);">Belum ada riwayat penyesuaian stok.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top: 14px;">
        {{ $riwayat->links() }}
    </div>
</div>

<script>
    let currentStokSistem = null;
    let currentSatuan = 'pcs';

    function onOpnameBarangChange() {
        const select = document.getElementById('barang_id');
        const opt = select.options[select.selectedIndex];
        const view = document.getElementById('stok_sistem_view');
        const fisikInput = document.getElementById('stok_fisik');

        if (!opt || !opt.value) {
            currentStokSistem = null;
            view.value = '-';
            hitungSelisihOpname();
            return;
        }

        currentStokSistem = parseInt(opt.getAttribute('data-stok') || '0');
        currentSatuan = opt.getAttribute('data-satuan') || 'pcs';
        view.value = currentStokSistem + ' ' + currentSatuan;
        if (fisikInput.value === '') {
            fisikInput.value = currentStokSistem;
        }
        hitungSelisihOpname();
    }

    function hitungSelisihOpname() {
        const el = document.getElementById('selisihPreview');
        const fisikVal = document.getElementById('stok_fisik').value;
        if (currentStokSistem === null || fisikVal === '') {
            el.textContent = 'Selisih akan dihitung otomatis.';
            el.style.color = 'var(--text-muted)';
            return;
        }

        const selisih = parseInt(fisikVal) - currentStokSistem;
        if (selisih > 0) {
            el.textContent = `Selisih: +${selisih} ${currentSatuan} (Stok bertambah)`;
            el.style.color = '#166534';
        } else if (selisih < 0) {
            el.textContent = `Selisih: ${selisih} ${currentSatuan} (Stok berkurang)`;
            el.style.color = '#dc2626';
        } else {
            el.textContent = 'Selisih: 0 (Stok fisik sama dengan sistem)';
            el.style.color = '#334155';
        }
    }

    document.addEventListener('DOMContentLoaded', onOpnameBarangChange);
</script>
@endsection
