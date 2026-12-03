<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Penjualan;
use App\Models\ReturBarang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ReturController extends Controller
{
    public function index(Request $request)
    {
        $query = ReturBarang::with(['penjualan', 'barang', 'pengguna']);

        if ($request->filled('q')) {
            $q = trim($request->q);
            $query->where(function ($sub) use ($q) {
                $sub->whereHas('penjualan', fn ($p) => $p->where('nomor_struk', 'like', "%{$q}%"))
                    ->orWhereHas('barang', fn ($b) => $b->where('nama', 'like', "%{$q}%"))
                    ->orWhere('alasan', 'like', "%{$q}%");
            });
        }

        if ($request->filled('tindakan')) {
            $query->where('tindakan', $request->tindakan);
        }

        $retur = $query->orderByDesc('tanggal')->orderByDesc('id')->paginate(20)->appends($request->all());

        $totalRetur = ReturBarang::count();
        $totalTukarBaru = ReturBarang::where('tindakan', 'tukar_baru')->count();
        $totalKembaliUang = (float) ReturBarang::where('tindakan', 'kembali_uang')->sum('nominal_kembali');

        return view('retur.index', compact('retur', 'totalRetur', 'totalTukarBaru', 'totalKembaliUang'));
    }

    public function create(Request $request)
    {
        $penjualanList = Penjualan::with(['detailPenjualan.barang', 'pengguna', 'returBarang'])
            ->orderByDesc('tanggal')
            ->limit(200)
            ->get();

        $penjualanPayload = $penjualanList->mapWithKeys(function ($p) {
            $returPerBarang = $p->returBarang->groupBy('barang_id')->map(fn ($g) => (int) $g->sum('jumlah'));

            $items = $p->detailPenjualan->map(function ($d) use ($p, $returPerBarang) {
                $barang = $d->barang;
                $sudahRetur = $returPerBarang[$d->barang_id] ?? 0;
                $sisa = max(0, (int) $d->jumlah - $sudahRetur);
                $garansiHari = (int) ($barang->garansi_hari ?? 0);
                $garansiSampai = $garansiHari > 0 ? $p->tanggal->copy()->addDays($garansiHari) : null;
                $garansiAktif = $garansiSampai ? now()->lte($garansiSampai->endOfDay()) : false;

                return [
                    'barang_id' => $d->barang_id,
                    'nama' => $barang->nama ?? '-',
                    'kode' => $barang->kode ?? '-',
                    'satuan' => $barang->satuan ?? 'pcs',
                    'stok_toko' => (int) ($barang->stok ?? 0),
                    'qty_beli' => (int) $d->jumlah,
                    'sudah_retur' => $sudahRetur,
                    'sisa_bisa_retur' => $sisa,
                    'harga_jual' => (float) $d->harga_jual,
                    'garansi_label' => $barang->garansi_label ?? 'Tanpa Garansi',
                    'garansi_hari' => $garansiHari,
                    'garansi_sampai' => $garansiSampai ? $garansiSampai->format('d/m/Y') : null,
                    'garansi_aktif' => $garansiAktif,
                ];
            })->values();

            return [
                $p->id => [
                    'id' => $p->id,
                    'nomor_struk' => $p->nomor_struk,
                    'tanggal' => $p->tanggal->format('d/m/Y H:i'),
                    'kasir' => $p->pengguna->name ?? '-',
                    'total_bersih' => (float) (($p->total ?? 0) - ($p->diskon_total ?? 0)),
                    'items' => $items,
                ],
            ];
        });

        return view('retur.create', [
            'penjualanList' => $penjualanList,
            'penjualanPayload' => $penjualanPayload,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'penjualan_id' => ['required', 'exists:penjualan,id'],
            'barang_id' => ['required', 'exists:barang,id'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'alasan' => ['required', 'string', 'max:255'],
            'tindakan' => ['required', 'in:tukar_baru,kembali_uang'],
            'kondisi_barang' => ['required', 'in:rusak,layak_jual'],
            'catatan' => ['nullable', 'string'],
        ]);

        return DB::transaction(function () use ($data) {
            $penjualan = Penjualan::with(['detailPenjualan', 'returBarang'])->findOrFail($data['penjualan_id']);
            $detail = $penjualan->detailPenjualan->firstWhere('barang_id', (int) $data['barang_id']);

            if (!$detail) {
                return back()->withErrors(['barang_id' => 'Barang yang dipilih tidak ada di nomor struk tersebut.'])->withInput();
            }

            $sudahDiretur = (int) $penjualan->returBarang
                ->where('barang_id', (int) $data['barang_id'])
                ->sum('jumlah');
            $sisaBisaRetur = (int) $detail->jumlah - $sudahDiretur;

            if ((int) $data['jumlah'] > $sisaBisaRetur) {
                return back()->withErrors([
                    'jumlah' => "Jumlah retur melebihi sisa barang di struk (maksimal {$sisaBisaRetur}).",
                ])->withInput();
            }

            $barang = Barang::findOrFail($data['barang_id']);
            $nominalKembali = 0;

            if ($data['tindakan'] === 'tukar_baru') {
                if ($barang->stok < (int) $data['jumlah']) {
                    return back()->withErrors([
                        'jumlah' => "Stok {$barang->nama} tidak cukup untuk tukar baru (stok tersedia: {$barang->stok}).",
                    ])->withInput();
                }
                // Ambil unit pengganti dari rak toko
                $barang->decrement('stok', (int) $data['jumlah']);
            } else {
                $nominalKembali = (float) $detail->harga_jual * (int) $data['jumlah'];
                // Jika barang kembali dalam kondisi layak jual (misal salah beli & segel utuh), kembalikan ke stok
                if ($data['kondisi_barang'] === 'layak_jual') {
                    $barang->increment('stok', (int) $data['jumlah']);
                }
            }

            ReturBarang::create([
                'penjualan_id' => $penjualan->id,
                'barang_id' => $barang->id,
                'pengguna_id' => Auth::id(),
                'tanggal' => now(),
                'jumlah' => (int) $data['jumlah'],
                'alasan' => $data['alasan'],
                'tindakan' => $data['tindakan'],
                'kondisi_barang' => $data['kondisi_barang'],
                'nominal_kembali' => $nominalKembali,
                'catatan' => $data['catatan'] ?? null,
            ]);

            $pesan = $data['tindakan'] === 'tukar_baru'
                ? "Retur tukar baru untuk {$barang->nama} ({$data['jumlah']} {$barang->satuan}) berhasil dicatat. Stok toko otomatis disesuaikan."
                : "Retur pengembalian uang Rp " . number_format($nominalKembali, 0, ',', '.') . " untuk {$barang->nama} berhasil dicatat.";

            return redirect()->route('retur.index')->with('success', $pesan);
        });
    }
}
