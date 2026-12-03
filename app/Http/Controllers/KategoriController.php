<?php

namespace App\Http\Controllers;

use App\Models\KategoriBarang;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KategoriController extends Controller
{
    public function index()
    {
        $kategori = KategoriBarang::withCount('barang')
            ->withSum('barang as total_stok', 'stok')
            ->orderBy('nama')
            ->paginate(20);

        return view('kategori.index', compact('kategori'));
    }

    public function create()
    {
        return view('kategori.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100', 'unique:kategori_barang,nama'],
            'contoh_tipe' => ['nullable', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
            'aktif' => ['nullable', 'boolean'],
        ]);

        $data['aktif'] = $request->boolean('aktif', true);
        KategoriBarang::create($data);

        return redirect()->route('kategori.index')->with('success', 'Kategori barang berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $kategori = KategoriBarang::findOrFail($id);
        return view('kategori.edit', compact('kategori'));
    }

    public function update(Request $request, $id)
    {
        $kategori = KategoriBarang::findOrFail($id);

        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100', Rule::unique('kategori_barang', 'nama')->ignore($kategori->id)],
            'contoh_tipe' => ['nullable', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
            'aktif' => ['nullable', 'boolean'],
        ]);

        $data['aktif'] = $request->boolean('aktif');
        $kategori->update($data);

        // Sinkronkan nama kategori pada tabel barang agar tetap konsisten
        $kategori->barang()->update(['kategori' => $kategori->nama]);

        return redirect()->route('kategori.index')->with('success', 'Kategori barang berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $kategori = KategoriBarang::findOrFail($id);

        if ($kategori->barang()->exists()) {
            return redirect()->route('kategori.index')
                ->withErrors(['hapus' => 'Kategori tidak dapat dihapus karena masih digunakan oleh data barang.']);
        }

        $kategori->delete();
        return redirect()->route('kategori.index')->with('success', 'Kategori barang berhasil dihapus.');
    }
}
