<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = User::orderBy('name')->paginate(20);
        return view('user.index', compact('users'));
    }

    public function create()
    {
        return view('user.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required','string','max:255'],
            'email' => ['required','email','unique:pengguna,email'],
            'password' => ['required','string','min:6'],
            'peran' => ['required','in:admin,kasir'],
            'aktif' => ['nullable','boolean']
        ]);
        
        $data['password'] = Hash::make($data['password']);
        $data['aktif'] = $request->has('aktif') ? true : false;
        
        User::create($data);
        return redirect()->route('user.index')->with('success', 'User berhasil ditambahkan');
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('user.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'name' => ['required','string','max:255'],
            'email' => ['required','email','unique:pengguna,email,' . $id . ',id'],
            'password' => ['nullable','string','min:6'],
            'peran' => ['required','in:admin,kasir'],
            'aktif' => ['nullable','boolean']
        ]);
        
        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }
        
        $data['aktif'] = $request->has('aktif') ? true : false;
        
        $user = User::findOrFail($id);

        if ($user->id === auth()->id() && ($data['peran'] !== 'admin' || !$data['aktif'])) {
            return back()->withErrors([
                'peran' => 'Anda tidak dapat menurunkan peran atau menonaktifkan akun yang sedang login.',
            ])->withInput();
        }

        $user->update($data);
        return redirect()->route('user.index')->with('success', 'User berhasil diupdate');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        
        // Jangan hapus user yang sedang login
        if ($user->id === auth()->id()) {
            return redirect()->route('user.index')->with('error', 'Tidak dapat menghapus user yang sedang login');
        }
        
        DB::transaction(function () use ($user) {
            DB::table('penjualan')
                ->where('pengguna_id', $user->id)
                ->update(['pengguna_id' => null]);

            DB::table('barang_masuk')
                ->where('pengguna_id', $user->id)
                ->update(['pengguna_id' => null]);

            DB::table('retur_barang')
                ->where('pengguna_id', $user->id)
                ->update(['pengguna_id' => null]);

            DB::table('penyesuaian_stok')
                ->where('pengguna_id', $user->id)
                ->update(['pengguna_id' => null]);

            DB::table('sessions')
                ->where('user_id', $user->id)
                ->delete();

            $user->delete();
        });

        return redirect()->route('user.index')->with('success', 'Pengguna berhasil dihapus. Riwayat transaksinya tetap tersimpan.');
    }
}
