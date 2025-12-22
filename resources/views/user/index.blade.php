@extends('layout')
@section('content')
<div class="flex" style="justify-content:space-between;align-items:center">
    <h2>Manajemen User</h2>
    <a class="btn" href="{{ route('user.create') }}">Tambah User</a>
</div>

@if(session('success'))
    <div class="alert alert-success">
        ✓ {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="alert alert-error">
        ✗ {{ session('error') }}
    </div>
@endif

<table>
    <thead>
        <tr>
            <th>Nama</th>
            <th>Email</th>
            <th>Role</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
    @foreach($users as $user)
        <tr>
            <td>{{ $user->name }}</td>
            <td>{{ $user->email }}</td>
            <td>
                <span class="badge {{ $user->peran === 'admin' ? 'badge-primary' : 'badge-success' }}">
                    {{ ucfirst($user->peran) }}
                </span>
            </td>
            <td>
                <span class="badge {{ $user->aktif ? 'badge-success' : 'badge-danger' }}">
                    {{ $user->aktif ? 'Aktif' : 'Tidak Aktif' }}
                </span>
            </td>
            <td>
                <div class="flex" style="gap: 8px;">
                    <a href="{{ route('user.edit', $user->id) }}" class="btn btn-warning" style="padding: 8px 16px; font-size: 13px;">✏️ Edit</a>
                    @if($user->id !== auth()->id())
                        <form method="post" action="{{ route('user.destroy', $user->id) }}" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger js-delete" type="button" data-kind="User" data-name="{{ $user->name }}" style="padding: 8px 16px; font-size: 13px;">Hapus</button>
                        </form>
                    @else
                        <span style="color: #999; font-size: 13px;">User aktif</span>
                    @endif
                </div>
            </td>
        </tr>
    @endforeach
    </tbody>
</table>
{{ $users->links() }}
@endsection
