<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $errors = $this->validateFilters($request);
        if ($errors) {
            return back()->withErrors($errors)->withInput();
        }
        $query = Penjualan::with(['pengguna', 'detailPenjualan.barang']);

        if ($request->filled('q')) {
            $query->where('nomor_struk', 'like', "%{$request->q}%");
        }
        if ($request->filled('dari')) {
            $query->whereDate('tanggal', '>=', $request->dari);
        }
        if ($request->filled('sampai')) {
            $query->whereDate('tanggal', '<=', $request->sampai);
        }
        if ($request->filled('kasir_id')) {
            $query->where('pengguna_id', $request->kasir_id);
        }
        if ($request->filled('metode')) {
            $query->where('metode_pembayaran', $request->metode);
        }

        $penjualan = $query->orderBy('tanggal', 'desc')->paginate(20)->appends($request->all());

        return view('laporan.index', [
            'penjualan' => $penjualan,
            'kasirList' => \App\Models\User::where('peran', 'kasir')->orderBy('name')->get(),
        ]);
    }

    public function export(Request $request)
    {
        $errors = $this->validateFilters($request);
        if ($errors) {
            return back()->withErrors($errors)->withInput();
        }
        $query = Penjualan::with(['pengguna', 'detailPenjualan.barang']);

        // Filter cari nomor struk
        if ($request->filled('q')) {
            $query->where('nomor_struk', 'like', "%{$request->q}%");
        }
        // Filter tanggal
        if ($request->filled('dari')) {
            $query->whereDate('tanggal', '>=', $request->dari);
        }

        if ($request->filled('sampai')) {
            $query->whereDate('tanggal', '<=', $request->sampai);
        }

        // Filter kasir
        if ($request->filled('kasir_id')) {
            $query->where('pengguna_id', $request->kasir_id);
        }
        // Filter metode
        if ($request->filled('metode')) {
            $query->where('metode_pembayaran', $request->metode);
        }

        $penjualan = $query->orderBy('tanggal', 'desc')->get();

        // Hitung summary
        $totalTransaksi = $penjualan->count();
        $totalPenjualan = $penjualan->sum('total');
        $totalDiskon = $penjualan->sum('diskon_total');
        $totalBayar = $penjualan->sum(function ($p) {
            $totalSetelahDiskon = ($p->total ?? 0) - ($p->diskon_total ?? 0);
            if ($p->metode_pembayaran === 'tunai') {
                $bayarTunaiBersih = ($p->bayar ?? 0) - ($p->kembalian ?? 0);
                return max(0, $bayarTunaiBersih);
            }
            return $totalSetelahDiskon;
        });
        $totalFinal = $penjualan->sum(function ($p) {
            return ($p->total ?? 0) - ($p->diskon_total ?? 0);
        });

        // Rekap per produk
        $produkMap = [];
        foreach ($penjualan as $p) {
            foreach ($p->detailPenjualan as $d) {
                $nama = $d->barang->nama ?? '-';
                if (!isset($produkMap[$nama])) {
                    $produkMap[$nama] = ['nama' => $nama, 'qty' => 0, 'revenue' => 0];
                }
                $produkMap[$nama]['qty'] += (int) $d->jumlah;
                $produkMap[$nama]['revenue'] += (float) $d->subtotal;
            }
        }
        $produkRekap = array_values(array_map(function ($row) use ($totalFinal) {
            $row['avg'] = $row['qty'] > 0 ? $row['revenue'] / $row['qty'] : 0;
            $row['percent'] = $totalFinal > 0 ? ($row['revenue'] / $totalFinal) * 100 : 0;
            return $row;
        }, $produkMap));
        usort($produkRekap, function ($a, $b) {
            return $b['revenue'] <=> $a['revenue'];
        });
        $totalItemTerjual = array_reduce($produkRekap, function ($carry, $r) {
            return $carry + ($r['qty'] ?? 0);
        }, 0);

        // Label bulan
        $bulanLabel = null;
        if ($request->filled('dari')) {
            $bulanLabel = \Carbon\Carbon::parse($request->dari)->translatedFormat('F Y');
        } elseif ($request->filled('sampai')) {
            $bulanLabel = \Carbon\Carbon::parse($request->sampai)->translatedFormat('F Y');
        } else {
            $bulanLabel = now()->translatedFormat('F Y');
        }

        $data = [
            'penjualan' => $penjualan,
            'totalTransaksi' => $totalTransaksi,
            'totalPenjualan' => $totalPenjualan,
            'totalDiskon' => $totalDiskon,
            'totalBayar' => $totalBayar,
            'totalFinal' => $totalFinal,
            'produkRekap' => $produkRekap,
            'totalItemTerjual' => $totalItemTerjual,
            'bulanLabel' => $bulanLabel,
            'dari' => $request->dari ?? null,
            'sampai' => $request->sampai ?? null,
            'generatedAt' => now()->setTimezone('Asia/Jakarta')->format('d/m/Y H:i:s'),
            'detail' => 'full',
        ];

        Log::info('Export PDF laporan', [
            'user_id' => auth()->id(),
            'filters' => $request->all(),
            'count' => $totalTransaksi,
            'generatedAt' => $data['generatedAt'],
        ]);

        // Coba gunakan DomPDF jika tersedia
        if (class_exists('\Barryvdh\DomPDF\Facade\Pdf')) {
            try {
                $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('laporan.penjualan', $data)
                    ->setPaper('a4', 'landscape');
                return $pdf->download('laporan-penjualan-' . date('Y-m-d') . '.pdf');
            } catch (\Exception $e) {
                // Fallback ke view HTML untuk print browser
                return view('laporan.view', $data);
            }
        }

        // Fallback: tampilkan view HTML untuk print browser
        return view('laporan.view', $data);
    }

    public function exportExcel(Request $request)
    {
        $errors = $this->validateFilters($request);
        if ($errors) {
            return back()->withErrors($errors)->withInput();
        }
        $query = Penjualan::with(['pengguna', 'detailPenjualan.barang']);
        if ($request->filled('q')) {
            $query->where('nomor_struk', 'like', "%{$request->q}%");
        }
        if ($request->filled('dari')) {
            $query->whereDate('tanggal', '>=', $request->dari);
        }
        if ($request->filled('sampai')) {
            $query->whereDate('tanggal', '<=', $request->sampai);
        }
        if ($request->filled('kasir_id')) {
            $query->where('pengguna_id', $request->kasir_id);
        }
        if ($request->filled('metode')) {
            $query->where('metode_pembayaran', $request->metode);
        }
        $penjualan = $query->orderBy('tanggal', 'desc')->get();
        // Rekap excel sama seperti PDF
        $totalFinal = $penjualan->sum(function ($p) {
            return ($p->total ?? 0) - ($p->diskon_total ?? 0);
        });
        $produkMap = [];
        foreach ($penjualan as $p) {
            foreach ($p->detailPenjualan as $d) {
                $nama = $d->barang->nama ?? '-';
                if (!isset($produkMap[$nama])) {
                    $produkMap[$nama] = ['nama' => $nama, 'qty' => 0, 'revenue' => 0];
                }
                $produkMap[$nama]['qty'] += (int) $d->jumlah;
                $produkMap[$nama]['revenue'] += (float) $d->subtotal;
            }
        }
        $produkRekap = array_values(array_map(function ($row) use ($totalFinal) {
            $row['avg'] = $row['qty'] > 0 ? $row['revenue'] / $row['qty'] : 0;
            $row['percent'] = $totalFinal > 0 ? ($row['revenue'] / $totalFinal) * 100 : 0;
            return $row;
        }, $produkMap));
        usort($produkRekap, function ($a, $b) {
            return $b['revenue'] <=> $a['revenue'];
        });
        $totalItemTerjual = array_reduce($produkRekap, function ($carry, $r) {
            return $carry + ($r['qty'] ?? 0);
        }, 0);
        $bulanLabel = null;
        if ($request->filled('dari')) {
            $bulanLabel = \Carbon\Carbon::parse($request->dari)->translatedFormat('F Y');
        } elseif ($request->filled('sampai')) {
            $bulanLabel = \Carbon\Carbon::parse($request->sampai)->translatedFormat('F Y');
        } else {
            $bulanLabel = now()->translatedFormat('F Y');
        }
        $totalPenjualanExcel = $penjualan->sum('total');
        $totalDiskonExcel = $penjualan->sum('diskon_total');
        $totalBayarExcel = $penjualan->sum(function ($p) {
            $totalSetelahDiskon = ($p->total ?? 0) - ($p->diskon_total ?? 0);
            if ($p->metode_pembayaran === 'tunai') {
                $bayarTunaiBersih = ($p->bayar ?? 0) - ($p->kembalian ?? 0);
                return max(0, $bayarTunaiBersih);
            }
            return $totalSetelahDiskon;
        });
        $data = [
            'penjualan' => $penjualan,
            'totalTransaksi' => $penjualan->count(),
            'dari' => $request->dari ?? null,
            'sampai' => $request->sampai ?? null,
            'generatedAt' => now()->setTimezone('Asia/Jakarta')->format('d/m/Y H:i:s'),
            'totalFinal' => $totalFinal,
            'produkRekap' => $produkRekap,
            'totalItemTerjual' => $totalItemTerjual,
            'totalPenjualan' => $totalPenjualanExcel,
            'totalDiskon' => $totalDiskonExcel,
            'totalBayar' => $totalBayarExcel,
            'bulanLabel' => $bulanLabel,
        ];
        $filename = 'laporan-penjualan-' . date('Y-m-d') . '.xls';
        Log::info('Export Excel laporan', [
            'user_id' => auth()->id(),
            'filters' => $request->all(),
            'count' => $penjualan->count(),
            'generatedAt' => $data['generatedAt'],
        ]);
        return response()->view('laporan.excel', $data, 200, [
            'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    public function chart(Request $request)
    {
        $errors = $this->validateFilters($request);
        if ($errors) {
            return back()->withErrors($errors)->withInput();
        }
        $query = Penjualan::with(['detailPenjualan.barang']);
        if ($request->filled('q')) {
            $query->where('nomor_struk', 'like', "%{$request->q}%");
        }
        if ($request->filled('dari')) {
            $query->whereDate('tanggal', '>=', $request->dari);
        }
        if ($request->filled('sampai')) {
            $query->whereDate('tanggal', '<=', $request->sampai);
        }
        if ($request->filled('kasir_id')) {
            $query->where('pengguna_id', $request->kasir_id);
        }
        if ($request->filled('metode')) {
            $query->where('metode_pembayaran', $request->metode);
        }
        $penjualan = $query->orderBy('tanggal', 'desc')->get();

        $produkMap = [];
        foreach ($penjualan as $p) {
            foreach ($p->detailPenjualan as $d) {
                $nama = $d->barang->nama ?? '-';
                if (!isset($produkMap[$nama])) {
                    $produkMap[$nama] = ['nama' => $nama, 'qty' => 0];
                }
                $produkMap[$nama]['qty'] += (int) $d->jumlah;
            }
        }
        $produkRekap = array_values($produkMap);
        usort($produkRekap, function ($a, $b) {
            return $b['qty'] <=> $a['qty'];
        });
        $labels = array_map(function ($r) {
            return $r['nama'];
        }, $produkRekap);
        $dataQty = array_map(function ($r) {
            return (int) $r['qty'];
        }, $produkRekap);

        $totalItemTerjual = array_reduce($produkRekap, function ($carry, $r) {
            return $carry + ($r['qty'] ?? 0);
        }, 0);

        $bulanLabel = null;
        if ($request->filled('dari')) {
            $bulanLabel = \Carbon\Carbon::parse($request->dari)->translatedFormat('F Y');
        } elseif ($request->filled('sampai')) {
            $bulanLabel = \Carbon\Carbon::parse($request->sampai)->translatedFormat('F Y');
        } else {
            $bulanLabel = now()->translatedFormat('F Y');
        }

        return view('laporan.chart', [
            'labels' => $labels,
            'dataQty' => $dataQty,
            'totalItemTerjual' => $totalItemTerjual,
            'bulanLabel' => $bulanLabel,
            'filters' => $request->all(),
        ]);
    }

    private function validateFilters(Request $request): array|null
    {
        $v = Validator::make($request->all(), [
            'dari' => ['nullable', 'date'],
            'sampai' => ['nullable', 'date'],
            'kasir_id' => ['nullable', 'integer', 'exists:pengguna,id'],
            'metode' => ['nullable', 'in:tunai,non_tunai'],
            'detail' => ['nullable', 'in:basic,full'],
        ]);
        $errors = $v->errors()->toArray();
        if ($request->filled('dari') && $request->filled('sampai')) {
            if (strtotime($request->dari) > strtotime($request->sampai)) {
                $errors['range'] = ['Tanggal mulai tidak boleh lebih besar dari tanggal sampai'];
            }
        }
        return empty($errors) ? null : $errors;
    }
}
