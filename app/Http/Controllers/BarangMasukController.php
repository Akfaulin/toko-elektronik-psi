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
    public function create()
    {
        $supplier = Supplier::orderBy('nama')->get();
        $barang = Barang::orderBy('nama')->get();
        return view('barang_masuk.create', compact('supplier','barang'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'supplier_id' => ['required','exists:supplier,id'],
            'tanggal' => ['required','date'],
            'catatan' => ['nullable','string'],
            'items' => ['required','array','min:1'],
            'items.*.barang_id' => ['required','exists:barang,id'],
            'items.*.jumlah' => ['required','integer','min:1'],
            'items.*.harga_beli' => ['required','numeric','min:0']
        ]);

        return DB::transaction(function () use ($data) {
            $bm = BarangMasuk::create([
                'supplier_id' => $data['supplier_id'],
                'pengguna_id' => Auth::id(),
                'tanggal' => $data['tanggal'],
                'total' => 0,
                'catatan' => $data['catatan'] ?? null
            ]);
            $total = 0;
            foreach ($data['items'] as $item) {
                $subtotal = ((float) $item['harga_beli']) * (int) $item['jumlah'];
                DetailBarangMasuk::create([
                    'barang_masuk_id' => $bm->id,
                    'barang_id' => $item['barang_id'],
                    'jumlah' => (int) $item['jumlah'],
                    'harga_beli' => (float) $item['harga_beli'],
                    'subtotal' => $subtotal
                ]);
                Barang::where('id', $item['barang_id'])->increment('stok', (int) $item['jumlah']);
                $total += $subtotal;
            }
            $bm->update(['total' => $total]);
            return redirect()->route('barang-masuk.create');
        });
    }
}

