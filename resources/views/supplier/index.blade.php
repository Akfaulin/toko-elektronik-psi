@extends('layout')
@section('content')
<div class="flex" style="justify-content:space-between;align-items:center">
    <h2>Data Supplier</h2>
    <a class="btn" href="{{ route('supplier.create') }}">Tambah Supplier</a>
</div>
<table>
    <thead>
        <tr>
            <th>Nama</th><th>Telepon</th><th>Email</th><th>Alamat</th>
        </tr>
    </thead>
    <tbody>
    @foreach($supplier as $s)
        <tr>
            <td>{{ $s->nama }}</td>
            <td>{{ $s->telepon }}</td>
            <td>{{ $s->email }}</td>
            <td>{{ $s->alamat }}</td>
        </tr>
    @endforeach
    </tbody>
    </table>
{{ $supplier->links() }}
@endsection

