<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\PenyesuaianStok;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class StokOpnameController extends Controller
{
    public function index(Request $request)
    {
        $barangList = Barang::with('kategoriBarang')->orderBy('nama')->get();

        $query = PenyesuaianStok::with(['barang.kategoriBarang', 'pengguna']);
        if ($request->filled('q')) {
            $q = trim($request->q);
            $query->where(function ($sub) use ($q) {
                $sub->whereHas('barang', fn ($b) => $b->where('nama', 'like', "%{$q}%")->orWhere('kode', 'like', "%{$q}%"))
                    ->orWhere('alasan', 'like', "%{$q}%");
            });
        }

        $riwayat = $query->orderByDesc('tanggal')->orderByDesc('id')->paginate(15)->appends($request->all());

        return view('stok_opname.index', compact('barangList', 'riwayat'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'barang_id' => ['required', 'exists:barang,id'],
            'stok_fisik' => ['required', 'integer', 'min:0'],
            'alasan' => ['required', 'string', 'max:255'],
            'catatan' => ['nullable', 'string'],
        ]);

        return DB::transaction(function () use ($data) {
            $barang = Barang::findOrFail($data['barang_id']);
            $stokSistem = (int) $barang->stok;
            $stokFisik = (int) $data['stok_fisik'];
            $selisih = $stokFisik - $stokSistem;

            PenyesuaianStok::create([
                'barang_id' => $barang->id,
                'pengguna_id' => Auth::id(),
                'tanggal' => now(),
                'stok_sistem' => $stokSistem,
                'stok_fisik' => $stokFisik,
                'selisih' => $selisih,
                'alasan' => $data['alasan'],
                'catatan' => $data['catatan'] ?? null,
            ]);

            $barang->update(['stok' => $stokFisik]);

            $selisihText = $selisih > 0 ? "+{$selisih}" : (string) $selisih;
            return redirect()->route('stok-opname.index')->with(
                'success',
                "Stok {$barang->nama} berhasil disesuaikan dari {$stokSistem} menjadi {$stokFisik} {$barang->satuan} (selisih: {$selisihText})."
            );
        });
    }
}
