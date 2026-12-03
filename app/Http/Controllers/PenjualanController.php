<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\DetailPenjualan;
use App\Models\KategoriBarang;
use App\Models\Penjualan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PenjualanController extends Controller
{
    public function create()
    {
        $barang = Barang::with('kategoriBarang')
            ->where('aktif', true)
            ->orderBy('nama')
            ->get();
        $kategoriList = KategoriBarang::where('aktif', true)->orderBy('nama')->get();

        return view('penjualan.create', compact('barang', 'kategoriList'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.barang_id' => ['required', 'exists:barang,id'],
            'items.*.jumlah' => ['required', 'integer', 'min:1'],
            'bayar' => ['nullable', 'numeric', 'min:0', 'required_if:metode_pembayaran,tunai'],
            'metode_pembayaran' => ['required', 'in:tunai,non_tunai'],
            'diskon_tipe' => ['nullable', 'in:nominal,persen'],
            'diskon_nilai' => ['nullable', 'numeric', 'min:0'],
        ]);

        return DB::transaction(function () use ($data) {
            // Gabungkan jumlah per barang_id agar baris duplikat tidak lolos validasi stok
            $qtyPerBarang = [];
            foreach ($data['items'] as $item) {
                $id = (int) $item['barang_id'];
                $qtyPerBarang[$id] = ($qtyPerBarang[$id] ?? 0) + (int) $item['jumlah'];
            }

            $barangMap = Barang::whereIn('id', array_keys($qtyPerBarang))
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            foreach ($qtyPerBarang as $barangId => $totalQty) {
                $b = $barangMap[$barangId] ?? null;
                if (!$b || !$b->aktif) {
                    return back()->withErrors(['items' => 'Barang yang dipilih sudah tidak aktif.'])->withInput();
                }
                if ($b->stok < $totalQty) {
                    return back()->withErrors([
                        'items' => 'Stok ' . $b->nama . ' tidak mencukupi (diminta ' . $totalQty . ', tersedia ' . $b->stok . ' ' . ($b->satuan ?? 'pcs') . ').',
                    ])->withInput();
                }
            }

            $nomor = 'TRX-' . date('Ymd') . '-' . Str::upper(Str::random(4));
            $total = 0;

            foreach ($qtyPerBarang as $barangId => $totalQty) {
                $b = $barangMap[$barangId];
                $total += $b->harga_jual * $totalQty;
            }

            $diskonTotal = 0;
            if (isset($data['diskon_nilai'])) {
                $nilai = (float) $data['diskon_nilai'];
                $tipe = $data['diskon_tipe'] ?? 'nominal';
                if ($tipe === 'persen') {
                    $persen = max(0, min(100, $nilai));
                    $diskonTotal = floor(($total * $persen) / 100);
                } else {
                    $diskonTotal = max(0, min($total, $nilai));
                }
            }

            $totalSetelahDiskon = $total - $diskonTotal;
            $bayar = $data['metode_pembayaran'] === 'tunai'
                ? (float) ($data['bayar'] ?? 0)
                : (float) $totalSetelahDiskon;
            $kembalian = $data['metode_pembayaran'] === 'tunai'
                ? ($bayar - $totalSetelahDiskon)
                : 0;

            if ($kembalian < 0 && $data['metode_pembayaran'] === 'tunai') {
                return back()->withErrors(['bayar' => 'Jumlah bayar kurang dari total pembayaran.'])->withInput();
            }

            $penjualan = Penjualan::create([
                'pengguna_id' => Auth::id(),
                'tanggal' => now(),
                'nomor_struk' => $nomor,
                'total' => $total,
                'diskon_total' => $diskonTotal,
                'bayar' => $bayar,
                'kembalian' => max(0, $kembalian),
                'metode_pembayaran' => $data['metode_pembayaran'],
            ]);

            foreach ($qtyPerBarang as $barangId => $totalQty) {
                $b = $barangMap[$barangId];
                $harga = $b->harga_jual;
                $subtotal = $harga * $totalQty;
                DetailPenjualan::create([
                    'penjualan_id' => $penjualan->id,
                    'barang_id' => $b->id,
                    'jumlah' => $totalQty,
                    'harga_jual' => $harga,
                    'harga_beli' => $b->harga_beli,
                    'diskon_item' => 0,
                    'subtotal' => $subtotal,
                ]);
                $b->decrement('stok', $totalQty);
            }

            return redirect()->route('penjualan.riwayat')
                ->with('success', 'Transaksi berhasil disimpan! Nomor struk: ' . $nomor)
                ->with('last_trx_id', $penjualan->id);
        });
    }

    public function riwayat(Request $request)
    {
        $query = Penjualan::where('pengguna_id', Auth::id());

        if ($request->filled('q')) {
            $query->where('nomor_struk', 'like', "%{$request->q}%");
        }
        if ($request->filled('dari')) {
            $query->whereDate('tanggal', '>=', $request->dari);
        }
        if ($request->filled('sampai')) {
            $query->whereDate('tanggal', '<=', $request->sampai);
        }
        if ($request->filled('metode')) {
            $query->where('metode_pembayaran', $request->metode);
        }

        $penjualan = $query->orderBy('tanggal', 'desc')->paginate(20)->appends($request->all());
        return view('penjualan.riwayat', compact('penjualan'));
    }
}
