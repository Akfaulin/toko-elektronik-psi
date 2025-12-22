<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Barang;
use App\Models\Supplier;
use App\Models\Penjualan;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        if ($user->isAdmin()) {
            return $this->adminDashboard();
        } elseif ($user->isKasir()) {
            return $this->kasirDashboard();
        }
        
        return redirect()->route('login');
    }
    
    private function adminDashboard()
    {
        $totalBarang = Barang::where('aktif', true)->count();
        $totalSupplier = Supplier::count();
        $totalTransaksi = Penjualan::count();
        $totalPenjualan = Penjualan::sum('total');
        $stokMenipis = Barang::where('aktif', true)->where('stok', '<', 10)->count();
        
        // Statistik hari ini
        $transaksiHariIni = Penjualan::whereDate('tanggal', Carbon::today())->count();
        $omzetHariIni = Penjualan::whereDate('tanggal', Carbon::today())
            ->sum(DB::raw('total - COALESCE(diskon_total,0)'));
        $terlarisHariIni = DB::table('detail_penjualan as dp')
            ->join('penjualan as p', 'p.id', '=', 'dp.penjualan_id')
            ->join('barang as b', 'b.id', '=', 'dp.barang_id')
            ->whereDate('p.tanggal', Carbon::today())
            ->select('b.nama', DB::raw('SUM(dp.jumlah) as qty'))
            ->groupBy('b.nama')
            ->orderByDesc('qty')
            ->limit(1)
            ->first();
        
        // Transaksi terbaru
        $transaksiTerbaru = Penjualan::with('pengguna')
            ->orderBy('tanggal', 'desc')
            ->limit(5)
            ->get();
        
        return view('dashboard', [
            'role' => 'admin',
            'totalBarang' => $totalBarang,
            'totalSupplier' => $totalSupplier,
            'totalTransaksi' => $totalTransaksi,
            'totalPenjualan' => $totalPenjualan,
            'stokMenipis' => $stokMenipis,
            'transaksiHariIni' => $transaksiHariIni,
            'omzetHariIni' => $omzetHariIni,
            'terlarisNama' => $terlarisHariIni->nama ?? null,
            'terlarisQty' => $terlarisHariIni->qty ?? 0,
            'transaksiTerbaru' => $transaksiTerbaru,
        ]);
    }
    
    private function kasirDashboard()
    {
        $userId = Auth::id();
        $today = Carbon::today();
        
        $transaksiHariIni = Penjualan::where('pengguna_id', $userId)
            ->whereDate('tanggal', $today)
            ->count();
        
        $omzetHariIni = Penjualan::where('pengguna_id', $userId)
            ->whereDate('tanggal', $today)
            ->sum(DB::raw('total - COALESCE(diskon_total,0)'));
        
        $transaksiBulanIni = Penjualan::where('pengguna_id', $userId)
            ->whereYear('tanggal', $today->year)
            ->whereMonth('tanggal', $today->month)
            ->count();
        
        $omzetBulanIni = Penjualan::where('pengguna_id', $userId)
            ->whereYear('tanggal', $today->year)
            ->whereMonth('tanggal', $today->month)
            ->sum(DB::raw('total - COALESCE(diskon_total,0)'));
        
        // Transaksi terbaru kasir
        $transaksiTerbaru = Penjualan::where('pengguna_id', $userId)
            ->orderBy('tanggal', 'desc')
            ->limit(5)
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
