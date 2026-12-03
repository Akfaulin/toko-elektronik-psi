@extends('layout')
@section('content')
<div class="page-header">
    <div>
        <h2>Manajemen Pengguna</h2>
        <p class="page-subtitle">Atur akun Admin dan Kasir yang boleh mengakses sistem toko.</p>
    </div>
    <a class="btn" href="{{ route('user.create') }}">+ Tambah Pengguna</a>
</div>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

@if(session('error'))
<div class="alert alert-error">{{ session('error') }}</div>
@endif

<div class="table-responsive">
    <table>
        <thead>
            <tr>
                <th>Nama</th>
                <th>Email</th>
                <th>Peran</th>
                <th>Status Akun</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
            <tr>
                <td><strong>{{ $user->name }}</strong></td>
                <td>{{ $user->email }}</td>
                <td>
                    <span class="badge {{ $user->peran === 'admin' ? 'badge-primary' : 'badge-info' }}">
                        {{ ucfirst($user->peran) }}
                    </span>
                </td>
                <td>
                    <span class="badge {{ $user->aktif ? 'badge-success' : 'badge-danger' }}">
                        {{ $user->aktif ? 'Aktif' : 'Tidak Aktif' }}
                    </span>
                </td>
                <td>
                    <div class="flex" style="gap: 6px;">
                        <a href="{{ route('user.edit', $user->id) }}" class="btn btn-info btn-sm">Ubah</a>
                        @if($user->id !== auth()->id())
                        <form method="post" action="{{ route('user.destroy', $user->id) }}" style="margin:0;">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm js-delete" type="button" data-kind="Pengguna" data-name="{{ $user->name }}">Hapus</button>
                        </form>
                        @else
                        <span style="color: var(--text-muted); font-size: 13px; align-self: center;">Sedang login</span>
                        @endif
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div style="margin-top: 16px;">
    {{ $users->links() }}
</div>
@endsection
