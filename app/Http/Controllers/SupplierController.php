<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index()
    {
        $supplier = Supplier::withCount('barangMasuk')->orderBy('nama')->paginate(20);
        return view('supplier.index', compact('supplier'));
    }

    public function create()
    {
        return view('supplier.create');
    }

    public function store(Request $request)
    {
        $data = $this->validateSupplier($request);
        Supplier::create($data);

        return redirect()->route('supplier.index')->with('success', 'Data supplier berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $supplier = Supplier::findOrFail($id);
        return view('supplier.edit', compact('supplier'));
    }

    public function update(Request $request, $id)
    {
        $supplier = Supplier::findOrFail($id);
        $data = $this->validateSupplier($request);
        $supplier->update($data);

        return redirect()->route('supplier.index')->with('success', 'Data supplier berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $supplier = Supplier::findOrFail($id);

        if ($supplier->barangMasuk()->exists()) {
            return redirect()->route('supplier.index')
                ->withErrors(['hapus' => 'Supplier tidak dapat dihapus karena sudah memiliki riwayat barang masuk.']);
        }

        $supplier->delete();
        return redirect()->route('supplier.index')->with('success', 'Supplier berhasil dihapus.');
    }

    private function validateSupplier(Request $request): array
    {
        return $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'telepon' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email'],
            'kontak' => ['nullable', 'string', 'max:255'],
            'alamat' => ['nullable', 'string'],
            'keterangan' => ['nullable', 'string'],
        ]);
    }
}
