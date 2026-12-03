<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\KategoriBarang;
use App\Models\Penjualan;
use App\Models\Supplier;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        if ($user->isAdmin()) {
            return $this->adminDashboard($request);
        } elseif ($user->isKasir()) {
            return $this->kasirDashboard();
        }

        return redirect()->route('login');
    }

    private function adminDashboard(Request $request)
    {
        $days = in_array((int) $request->input('periode'), [7, 14, 30], true)
            ? (int) $request->input('periode')
            : 14;

        $today = Carbon::today();
        $startDate = $today->copy()->subDays($days - 1);

        $totalBarang = Barang::where('aktif', true)->count();
        $totalKategori = KategoriBarang::where('aktif', true)->count();
        $totalSupplier = Supplier::count();
        $totalTransaksi = Penjualan::count();
        $totalPenjualan = (float) Penjualan::sum(DB::raw('total - COALESCE(diskon_total, 0)'));

        // Estimasi Laba (Keuntungan) = Omzet Bersih - Modal (HPP)
        $totalModalKeseluruhan = $this->hitungTotalModal();
        $totalLabaKeseluruhan = $totalPenjualan - $totalModalKeseluruhan;

        $barangMenipisList = Barang::with('kategoriBarang')
            ->where('aktif', true)
            ->whereColumn('stok', '<=', 'stok_minimum')
            ->orderBy('stok')
            ->limit(6)
            ->get();
        $stokMenipis = Barang::where('aktif', true)
            ->whereColumn('stok', '<=', 'stok_minimum')
            ->count();

        $transaksiHariIni = Penjualan::whereDate('tanggal', $today)->count();
        $omzetHariIni = (float) Penjualan::whereDate('tanggal', $today)
            ->sum(DB::raw('total - COALESCE(diskon_total, 0)'));
        $modalHariIni = $this->hitungTotalModal($today, $today);
        $labaHariIni = $omzetHariIni - $modalHariIni;

        $terlarisHariIni = DB::table('detail_penjualan as dp')
            ->join('penjualan as p', 'p.id', '=', 'dp.penjualan_id')
            ->join('barang as b', 'b.id', '=', 'dp.barang_id')
            ->whereDate('p.tanggal', $today)
            ->select('b.nama', DB::raw('SUM(dp.jumlah) as qty'))
            ->groupBy('b.nama')
            ->orderByDesc('qty')
            ->limit(1)
            ->first();

        // Pemasukan (Omzet Penjualan Bersih) per hari
        $pemasukanRaw = DB::table('penjualan')
            ->whereDate('tanggal', '>=', $startDate)
            ->whereDate('tanggal', '<=', $today)
            ->select(
                DB::raw('DATE(tanggal) as tgl'),
                DB::raw('SUM(total - COALESCE(diskon_total, 0)) as pemasukan')
            )
            ->groupBy('tgl')
            ->orderBy('tgl')
            ->get()
            ->keyBy('tgl');

        // Pengeluaran (Pembelian Stok / Barang Masuk) per hari
        $pengeluaranRaw = DB::table('barang_masuk')
            ->whereDate('tanggal', '>=', $startDate)
            ->whereDate('tanggal', '<=', $today)
            ->select(
                DB::raw('DATE(tanggal) as tgl'),
                DB::raw('SUM(total) as pengeluaran')
            )
            ->groupBy('tgl')
            ->orderBy('tgl')
            ->get()
            ->keyBy('tgl');

        $chartTanggalLabels = [];
        $chartPemasukanHarian = [];
        $chartPengeluaranHarian = [];

        for ($i = 0; $i < $days; $i++) {
            $date = $startDate->copy()->addDays($i);
            $key = $date->toDateString();
            $chartTanggalLabels[] = $date->format('d M');
            $chartPemasukanHarian[] = isset($pemasukanRaw[$key]) ? (float) $pemasukanRaw[$key]->pemasukan : 0;
            $chartPengeluaranHarian[] = isset($pengeluaranRaw[$key]) ? (float) $pengeluaranRaw[$key]->pengeluaran : 0;
        }

        $totalPemasukanPeriode = array_sum($chartPemasukanHarian);
        $totalPengeluaranPeriode = array_sum($chartPengeluaranHarian);
        $modalPeriode = $this->hitungTotalModal($startDate, $today);
        $totalLabaPeriode = $totalPemasukanPeriode - $modalPeriode;
        $selisihPeriode = $totalPemasukanPeriode - $totalPengeluaranPeriode;

        $transaksiTerbaru = Penjualan::with(['pengguna', 'detailPenjualan.barang'])
            ->orderBy('tanggal', 'desc')
            ->limit(6)
            ->get();

        return view('dashboard', [
            'role' => 'admin',
            'periode' => $days,
            'totalBarang' => $totalBarang,
            'totalKategori' => $totalKategori,
            'totalSupplier' => $totalSupplier,
            'totalTransaksi' => $totalTransaksi,
            'totalPenjualan' => $totalPenjualan,
            'totalLabaKeseluruhan' => $totalLabaKeseluruhan,
            'stokMenipis' => $stokMenipis,
            'barangMenipisList' => $barangMenipisList,
            'transaksiHariIni' => $transaksiHariIni,
            'omzetHariIni' => $omzetHariIni,
            'labaHariIni' => $labaHariIni,
            'terlarisNama' => $terlarisHariIni->nama ?? null,
            'terlarisQty' => $terlarisHariIni->qty ?? 0,
            'transaksiTerbaru' => $transaksiTerbaru,
            'chartTanggalLabels' => $chartTanggalLabels,
            'chartPemasukanHarian' => $chartPemasukanHarian,
            'chartPengeluaranHarian' => $chartPengeluaranHarian,
            'totalPemasukanPeriode' => $totalPemasukanPeriode,
            'totalPengeluaranPeriode' => $totalPengeluaranPeriode,
            'totalLabaPeriode' => $totalLabaPeriode,
            'selisihPeriode' => $selisihPeriode,
        ]);
    }

    private function hitungTotalModal(?Carbon $dari = null, ?Carbon $sampai = null): float
    {
        $query = DB::table('detail_penjualan as dp')
            ->join('penjualan as p', 'p.id', '=', 'dp.penjualan_id')
            ->join('barang as b', 'b.id', '=', 'dp.barang_id');

        if ($dari) {
            $query->whereDate('p.tanggal', '>=', $dari);
        }
        if ($sampai) {
            $query->whereDate('p.tanggal', '<=', $sampai);
        }

        return (float) $query->sum(
            DB::raw('CASE WHEN dp.harga_beli > 0 THEN dp.harga_beli ELSE b.harga_beli END * dp.jumlah')
        );
    }

    private function kasirDashboard()
    {
        $userId = Auth::id();
        $today = Carbon::today();

        $transaksiHariIni = Penjualan::where('pengguna_id', $userId)
            ->whereDate('tanggal', $today)
            ->count();

        $omzetHariIni = (float) Penjualan::where('pengguna_id', $userId)
            ->whereDate('tanggal', $today)
            ->sum(DB::raw('total - COALESCE(diskon_total, 0)'));

        $transaksiBulanIni = Penjualan::where('pengguna_id', $userId)
            ->whereYear('tanggal', $today->year)
            ->whereMonth('tanggal', $today->month)
            ->count();

        $omzetBulanIni = (float) Penjualan::where('pengguna_id', $userId)
            ->whereYear('tanggal', $today->year)
            ->whereMonth('tanggal', $today->month)
            ->sum(DB::raw('total - COALESCE(diskon_total, 0)'));

        $transaksiTerbaru = Penjualan::where('pengguna_id', $userId)
            ->orderBy('tanggal', 'desc')
            ->limit(6)
            ->get();

        return view('dashboard', [
            'role' => 'kasir',
            'transaksiHariIni' => $transaksiHariIni,
            'omzetHariIni' => $omzetHariIni,
            'transaksiBulanIni' => $transaksiBulanIni,
            'omzetBulanIni' => $omzetBulanIni,
            'transaksiTerbaru' => $transaksiTerbaru,
        ]);
    }
}
