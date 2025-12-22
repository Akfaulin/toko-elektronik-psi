@extends('layout')
@section('content')
<h2>Barang Masuk</h2>
<div style="margin: 12px 0; display:flex; gap:8px;">
    <a class="btn" href="{{ route('barang.create', ['from'=>'masuk']) }}">Tambah Barang Baru</a>
</div>
<form id="form-masuk" method="post" action="{{ route('barang-masuk.store') }}">
    @csrf
    <div class="row">
        <div>
            <label>Supplier</label>
            <select name="supplier_id">
                @foreach($supplier as $s)
                <option value="{{ $s->id }}">{{ $s->nama }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label>Tanggal</label>
            <input type="date" name="tanggal" value="{{ date('Y-m-d') }}">
        </div>
    </div>
    <table id="items">
        <thead>
            <tr>
                <th>Barang</th>
                <th>Jumlah</th>
                <th>Harga Beli</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>
                    <select name="items[0][barang_id]">
                        @foreach($barang as $b)
                        <option value="{{ $b->id }}">{{ $b->nama }}</option>
                        @endforeach
                    </select>
                </td>
                <td><input type="number" name="items[0][jumlah]" value="1"></td>
                <td><input type="number" step="0.01" name="items[0][harga_beli]" value="0"></td>
                <td><button type="button" class="btn btn-secondary" onclick="addRow()">Tambah Baris</button></td>
            </tr>
        </tbody>
    </table>
    <div style="margin-top:12px">
        <label>Catatan</label>
        <textarea name="catatan"></textarea>
    </div>
    <button class="btn" type="submit">Simpan</button>
</form>
<script>
    let idx = 1;

    function addRow() {
        const tbody = document.querySelector('#items tbody');
        const tr = document.createElement('tr');
        tr.innerHTML = `
<td><select name="items[${idx}][barang_id]">@foreach($barang as $b)<option value="{{ $b->id }}">{{ $b->nama }}</option>@endforeach</select></td>
<td><input type="number" name="items[${idx}][jumlah]" value="1"></td>
<td><input type="number" step="0.01" name="items[${idx}][harga_beli]" value="0"></td>
<td><button type="button" class="btn btn-danger" onclick="removeRow(this)">Hapus</button></td>`;
        tbody.appendChild(tr);
        idx++;
    }

    function removeRow(btn) {
        const tbody = document.querySelector('#items tbody');
        const tr = btn.closest('tr');
        if (tbody.rows.length > 1) {
            tr.remove();
        }
    }
</script>
@endsection