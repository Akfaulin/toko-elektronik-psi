<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\KategoriBarang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class BarangController extends Controller
{
    public function index(Request $request)
    {
        $query = Barang::query()
            ->with('kategoriBarang')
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
            $q = trim($request->q);
            $query->where(function ($sub) use ($q) {
                $sub->where('nama', 'like', "%{$q}%")
                    ->orWhere('kode', 'like', "%{$q}%")
                    ->orWhere('tipe', 'like', "%{$q}%")
                    ->orWhere('merk', 'like', "%{$q}%");
            });
        }

        if ($request->filled('kategori_id')) {
            $query->where('kategori_id', $request->kategori_id);
        }

        if ($request->filled('status_stok')) {
            if ($request->status_stok === 'habis') {
                $query->where('stok', '<=', 0);
            } elseif ($request->status_stok === 'menipis') {
                $query->where('aktif', true)
                    ->whereColumn('stok', '<=', 'stok_minimum');
            } elseif ($request->status_stok === 'aman') {
                $query->whereColumn('stok', '>', 'stok_minimum');
            }
        }

        $barang = $query->orderBy('nama')->paginate(20)->appends($request->all());
        $kategoriList = KategoriBarang::orderBy('nama')->get();

        return view('barang.index', compact('barang', 'kategoriList'));
    }

    public function create()
    {
        $kategoriList = KategoriBarang::where('aktif', true)->orderBy('nama')->get();
        return view('barang.create', compact('kategoriList'));
    }

    public function store(Request $request)
    {
        $data = $this->validateBarang($request);
        $data['aktif'] = true;

        Barang::create($data);

        $redirectTo = $request->input('from') === 'masuk'
            ? route('barang-masuk.create')
            : route('barang.index');

        return redirect($redirectTo)->with('success', 'Barang baru berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $barang = Barang::findOrFail($id);
        $kategoriList = KategoriBarang::orderBy('nama')->get();

        return view('barang.edit', compact('barang', 'kategoriList'));
    }

    public function update(Request $request, $id)
    {
        $barang = Barang::findOrFail($id);
        $data = $this->validateBarang($request, $barang->id);
        $data['aktif'] = $request->boolean('aktif', true);

        $barang->update($data);

        return redirect()->route('barang.index')->with('success', 'Data barang berhasil diperbarui.');
    }

    public function detail($id)
    {
        $barang = Barang::with('kategoriBarang')->findOrFail($id);
        $masuk = $barang->detailBarangMasuk()->with(['barangMasuk.supplier'])
            ->orderByDesc('id')->limit(50)->get();
        $keluar = $barang->detailPenjualan()->with(['penjualan'])
            ->orderByDesc('id')->limit(50)->get();
        $opname = $barang->penyesuaianStok()->with(['pengguna'])
            ->orderByDesc('tanggal')->orderByDesc('id')->limit(50)->get();
        $tab = request('tab');

        return view('barang.detail', compact('barang', 'masuk', 'keluar', 'opname', 'tab'));
    }

    public function destroy($id)
    {
        $barang = Barang::findOrFail($id);
        if ($barang->detailPenjualan()->exists() || $barang->detailBarangMasuk()->exists()) {
            return redirect()->route('barang.index')->withErrors([
                'hapus' => 'Barang tidak dapat dihapus karena memiliki riwayat transaksi atau barang masuk.',
            ]);
        }

        $barang->delete();

        return redirect()->route('barang.index')->with('success', 'Barang berhasil dihapus.');
    }

    private function validateBarang(Request $request, ?int $ignoreId = null): array
    {
        $kodeRule = $ignoreId
            ? Rule::unique('barang', 'kode')->ignore($ignoreId)
            : 'unique:barang,kode';

        $rules = [
            'kode' => ['required', 'string', 'max:50', $kodeRule],
            'nama' => ['required', 'string', 'max:255'],
            'kategori_id' => ['required', 'exists:kategori_barang,id'],
            'tipe' => ['nullable', 'string', 'max:100'],
            'merk' => ['nullable', 'string', 'max:100'],
            'stok_minimum' => ['nullable', 'integer', 'min:0'],
            'satuan' => ['required', 'string', 'max:50'],
            'harga_beli' => ['required', 'numeric', 'min:0'],
            'harga_jual' => ['required', 'numeric', 'min:0'],
            'garansi_hari' => ['nullable', 'integer', 'min:0', 'max:3650'],
            'deskripsi' => ['nullable', 'string'],
        ];

        // Stok hanya boleh diisi saat pendaftaran barang baru; perubahan stok selanjutnya lewat Stok Masuk / Opname / Kasir
        if ($ignoreId === null) {
            $rules['stok'] = ['required', 'integer', 'min:0'];
        }

        $data = $request->validate($rules);

        $kategori = KategoriBarang::find($data['kategori_id']);
        $data['kategori'] = $kategori?->nama;
        $data['stok_minimum'] = $data['stok_minimum'] ?? 5;
        $data['garansi_hari'] = (int) ($data['garansi_hari'] ?? 0);

        return $data;
    }
}
