<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BarangController extends Controller
{
    public function index(Request $request)
    {
        $query = Barang::query()
            ->select('barang.*')
            ->addSelect([
                'terakhir_masuk' => DB::raw('(
                    select max(bm.tanggal)
                    from detail_barang_masuk dbm
                    join barang_masuk bm on bm.id = dbm.barang_masuk_id
                    where dbm.barang_id = barang.id
                )'),
            ])
            ->addSelect([
                'terakhir_keluar' => DB::raw('(
                    select max(p.tanggal)
                    from detail_penjualan dp
                    join penjualan p on p.id = dp.penjualan_id
                    where dp.barang_id = barang.id
                )'),
            ]);

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where('nama', 'like', "%$q%");
        }

        $barang = $query->orderBy('nama')->paginate(20)->appends($request->all());
        return view('barang.index', compact('barang'));
    }

    public function create()
    {
        return view('barang.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kode' => ['required', 'string', 'max:50', 'unique:barang,kode'],
            'nama' => ['required', 'string', 'max:255'],
            'kategori' => ['nullable', 'string', 'max:100'],
            'stok' => ['required', 'integer', 'min:0'],
            'satuan' => ['nullable', 'string', 'max:50'],
            'harga_beli' => ['required', 'numeric', 'min:0'],
            'harga_jual' => ['required', 'numeric', 'min:0'],
            'deskripsi' => ['nullable', 'string']
        ]);
        $data['aktif'] = true;
        Barang::create($data);
        return redirect()->route('barang.index');
    }

    public function edit($id)
    {
        $barang = Barang::findOrFail($id);
        return view('barang.edit', compact('barang'));
    }

    public function update(Request $request, $id)
    {
        $barang = Barang::findOrFail($id);
        $data = $request->validate([
            'kode' => ['required', 'string', 'max:50', Rule::unique('barang', 'kode')->ignore($barang->id)],
            'nama' => ['required', 'string', 'max:255'],
            'kategori' => ['nullable', 'string', 'max:100'],
            'stok' => ['required', 'integer', 'min:0'],
            'satuan' => ['nullable', 'string', 'max:50'],
            'harga_beli' => ['required', 'numeric', 'min:0'],
            'harga_jual' => ['required', 'numeric', 'min:0'],
            'deskripsi' => ['nullable', 'string'],
            'aktif' => ['nullable', 'boolean']
        ]);
        $barang->update($data);
        return redirect()->route('barang.index');
    }

    public function detail($id)
    {
        $barang = Barang::findOrFail($id);
        $masuk = $barang->detailBarangMasuk()->with(['barangMasuk.supplier'])
            ->orderByDesc('id')->limit(50)->get();
        $keluar = $barang->detailPenjualan()->with(['penjualan'])
            ->orderByDesc('id')->limit(50)->get();
        $tab = request('tab');
        return view('barang.detail', compact('barang', 'masuk', 'keluar', 'tab'));
    }

    public function destroy($id)
    {
        $barang = Barang::findOrFail($id);
        if ($barang->detailPenjualan()->exists() || $barang->detailBarangMasuk()->exists()) {
            return redirect()->route('barang.index')->withErrors(['hapus' => 'Barang tidak dapat dihapus karena memiliki riwayat transaksi atau barang masuk.']);
        }
        $barang->delete();
        return redirect()->route('barang.index')->with('success', 'Barang berhasil dihapus');
    }
}
