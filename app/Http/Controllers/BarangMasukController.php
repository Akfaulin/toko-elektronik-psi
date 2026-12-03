<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\BarangMasuk;
use App\Models\DetailBarangMasuk;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BarangMasukController extends Controller
{
    public function create(Request $request)
    {
        $supplier = Supplier::orderBy('nama')->get();
        $barang = Barang::with('kategoriBarang')->orderBy('nama')->get();
        $riwayatMasuk = BarangMasuk::with(['supplier', 'detailBarangMasuk.barang'])
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->limit(8)
            ->get();

        $selectedBarangId = $request->integer('barang_id') ?: null;
        $selectedSupplierId = null;

        if ($selectedBarangId) {
            $lastDetail = DetailBarangMasuk::with('barangMasuk')
                ->where('barang_id', $selectedBarangId)
                ->orderByDesc('id')
                ->first();
            $selectedSupplierId = $lastDetail?->barangMasuk?->supplier_id;
        }

        return view('barang_masuk.create', compact(
            'supplier',
            'barang',
            'riwayatMasuk',
            'selectedBarangId',
            'selectedSupplierId'
        ));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'supplier_id' => ['required', 'exists:supplier,id'],
            'tanggal' => ['required', 'date'],
            'catatan' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.barang_id' => ['required', 'exists:barang,id'],
            'items.*.jumlah' => ['required', 'integer', 'min:1'],
            'items.*.harga_beli' => ['required', 'numeric', 'min:0'],
        ]);

        return DB::transaction(function () use ($data) {
            $bm = BarangMasuk::create([
                'supplier_id' => $data['supplier_id'],
                'pengguna_id' => Auth::id(),
                'tanggal' => $data['tanggal'],
                'total' => 0,
                'catatan' => $data['catatan'] ?? null,
            ]);

            $total = 0;
            foreach ($data['items'] as $item) {
                $subtotal = ((float) $item['harga_beli']) * (int) $item['jumlah'];
                DetailBarangMasuk::create([
                    'barang_masuk_id' => $bm->id,
                    'barang_id' => $item['barang_id'],
                    'jumlah' => (int) $item['jumlah'],
                    'harga_beli' => (float) $item['harga_beli'],
                    'subtotal' => $subtotal,
                ]);
                $barang = Barang::find($item['barang_id']);
                if ($barang) {
                    $barang->increment('stok', (int) $item['jumlah']);
                    if ((float) $item['harga_beli'] > 0) {
                        $barang->update(['harga_beli' => (float) $item['harga_beli']]);
                    }
                }
                $total += $subtotal;
            }
            $bm->update(['total' => $total]);

            return redirect()->route('barang-masuk.create')
                ->with('success', 'Stok barang masuk berhasil dicatat ke pengeluaran toko. Total pembelian: Rp ' . number_format($total, 0, ',', '.'));
        });
    }
}
