@extends('layout')
@section('content')
<div class="page-header">
    <div>
        <h2>Data Supplier</h2>
        <p class="page-subtitle">Daftar distributor dan pemasok barang toko Sedulur Listrik.</p>
    </div>
    <a class="btn" href="{{ route('supplier.create') }}">+ Tambah Supplier</a>
</div>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif
@if($errors->has('hapus'))
<div class="alert alert-error">{{ $errors->first('hapus') }}</div>
@endif

<div class="table-responsive">
    <table>
        <thead>
            <tr>
                <th>Nama Supplier</th>
                <th>Telepon &amp; Kontak</th>
                <th>Email</th>
                <th>Alamat</th>
                <th class="text-center">Riwayat Pasokan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($supplier as $s)
            <tr>
                <td>
                    <strong>{{ $s->nama }}</strong>
                    @if($s->keterangan)
                    <div style="font-size: 12px; color: var(--text-muted); margin-top: 2px;">{{ $s->keterangan }}</div>
                    @endif
                </td>
                <td>
                    <div>{{ $s->telepon ?? '-' }}</div>
                    @if($s->kontak)
                    <div style="font-size: 12px; color: var(--text-muted);">PIC: {{ $s->kontak }}</div>
                    @endif
                </td>
                <td>{{ $s->email ?? '-' }}</td>
                <td>{{ $s->alamat ?? '-' }}</td>
                <td class="text-center">
                    <span class="badge badge-info">{{ $s->barang_masuk_count }} kali</span>
                </td>
                <td>
                    <div class="flex" style="gap: 6px;">
                        <a href="{{ route('supplier.edit', $s->id) }}" class="btn btn-info btn-sm">Ubah</a>
                        <form method="post" action="{{ route('supplier.destroy', $s->id) }}" style="margin:0;">
                            @csrf
                            @method('DELETE')
                            <button type="button" class="btn btn-danger btn-sm js-delete" data-kind="Supplier" data-name="{{ $s->nama }}">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center" style="padding: 32px; color: var(--text-muted);">Belum ada data supplier.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div style="margin-top: 16px;">
    {{ $supplier->links() }}
</div>
@endsection
