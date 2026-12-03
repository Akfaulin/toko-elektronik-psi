<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use App\Models\ReturBarang;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        if ($errors = $this->validateFilters($request)) {
            return back()->withErrors($errors)->withInput();
        }

        $query = $this->applyPenjualanFilters(
            Penjualan::with(['pengguna', 'detailPenjualan.barang']),
            $request
        );

        // Hitung ringkasan omzet, modal, dan estimasi laba sesuai filter aktif
        $allFiltered = (clone $query)->get();
        $ringkasanOmzet = (float) $allFiltered->sum(fn ($p) => (float) ($p->total ?? 0) - (float) ($p->diskon_total ?? 0));
        $ringkasanModal = (float) $allFiltered->sum(fn ($p) => $p->hitungModal());
        $ringkasanLaba = $ringkasanOmzet - $ringkasanModal;
        $ringkasanMargin = $ringkasanOmzet > 0 ? ($ringkasanLaba / $ringkasanOmzet) * 100 : 0;
        $ringkasanRetur = $this->hitungTotalReturRefund($request);

        $penjualan = $query->orderBy('tanggal', 'desc')->paginate(20)->appends($request->all());

        return view('laporan.index', [
            'penjualan' => $penjualan,
            'kasirList' => User::where('peran', 'kasir')->orderBy('name')->get(),
            'ringkasanOmzet' => $ringkasanOmzet,
            'ringkasanModal' => $ringkasanModal,
            'ringkasanLaba' => $ringkasanLaba,
            'ringkasanMargin' => $ringkasanMargin,
            'ringkasanRetur' => $ringkasanRetur,
        ]);
    }

    public function export(Request $request)
    {
        if ($errors = $this->validateFilters($request)) {
            return back()->withErrors($errors)->withInput();
        }

        $data = $this->buildReportData($request);
        $data['detail'] = 'full';

        Log::info('Export PDF laporan', [
            'user_id' => auth()->id(),
            'filters' => $request->all(),
            'count' => $data['totalTransaksi'],
            'generatedAt' => $data['generatedAt'],
        ]);

        if (class_exists('\Barryvdh\DomPDF\Facade\Pdf')) {
            try {
                $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('laporan.penjualan', $data)
                    ->setPaper('a4', 'landscape');
                return $pdf->download('laporan-penjualan-' . date('Y-m-d') . '.pdf');
            } catch (\Exception $e) {
                return view('laporan.view', $data);
            }
        }

        return view('laporan.view', $data);
    }

    public function exportExcel(Request $request)
    {
        if ($errors = $this->validateFilters($request)) {
            return back()->withErrors($errors)->withInput();
        }

        $data = $this->buildReportData($request);
        $filename = 'laporan-penjualan-' . date('Y-m-d') . '.xls';

        Log::info('Export Excel laporan', [
            'user_id' => auth()->id(),
            'filters' => $request->all(),
            'count' => $data['totalTransaksi'],
            'generatedAt' => $data['generatedAt'],
        ]);

        return response()->view('laporan.excel', $data, 200, [
            'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    public function chart(Request $request)
    {
        if ($errors = $this->validateFilters($request)) {
            return back()->withErrors($errors)->withInput();
        }

        $penjualan = $this->applyPenjualanFilters(
            Penjualan::with(['pengguna', 'detailPenjualan.barang.kategoriBarang']),
            $request
        )->orderBy('tanggal', 'asc')->get();

        $totalTransaksi = $penjualan->count();
        $totalOmzet = $penjualan->sum(fn ($p) => (float) ($p->total - ($p->diskon_total ?? 0)));
        $rataRataTransaksi = $totalTransaksi > 0 ? $totalOmzet / $totalTransaksi : 0;

        $produkMap = [];
        $kategoriMap = [];
        $harianMap = [];
        $kasirMap = [];
        $metodeMap = ['Tunai' => 0, 'Non Tunai' => 0];

        foreach ($penjualan as $p) {
            $netTotal = (float) ($p->total - ($p->diskon_total ?? 0));
            $tglKey = $p->tanggal->format('Y-m-d');
            if (!isset($harianMap[$tglKey])) {
                $harianMap[$tglKey] = [
                    'label' => $p->tanggal->format('d M'),
                    'omzet' => 0,
                    'trx' => 0,
                ];
            }
            $harianMap[$tglKey]['omzet'] += $netTotal;
            $harianMap[$tglKey]['trx'] += 1;

            $kasirNama = $p->pengguna->name ?? 'Tanpa Kasir';
            if (!isset($kasirMap[$kasirNama])) {
                $kasirMap[$kasirNama] = ['nama' => $kasirNama, 'omzet' => 0, 'trx' => 0];
            }
            $kasirMap[$kasirNama]['omzet'] += $netTotal;
            $kasirMap[$kasirNama]['trx'] += 1;

            if ($p->metode_pembayaran === 'tunai') {
                $metodeMap['Tunai'] += 1;
            } else {
                $metodeMap['Non Tunai'] += 1;
            }

            foreach ($p->detailPenjualan as $d) {
                $nama = $d->barang->nama ?? '-';
                $katNama = $d->barang->kategoriBarang->nama ?? $d->barang->kategori ?? 'Lainnya';

                if (!isset($produkMap[$nama])) {
                    $produkMap[$nama] = ['nama' => $nama, 'qty' => 0, 'revenue' => 0];
                }
                $produkMap[$nama]['qty'] += (int) $d->jumlah;
                $produkMap[$nama]['revenue'] += (float) $d->subtotal;

                if (!isset($kategoriMap[$katNama])) {
                    $kategoriMap[$katNama] = ['nama' => $katNama, 'qty' => 0, 'revenue' => 0];
                }
                $kategoriMap[$katNama]['qty'] += (int) $d->jumlah;
                $kategoriMap[$katNama]['revenue'] += (float) $d->subtotal;
            }
        }

        $produkRekap = array_values($produkMap);
        usort($produkRekap, fn ($a, $b) => $b['qty'] <=> $a['qty']);

        $kategoriRekap = array_values($kategoriMap);
        usort($kategoriRekap, fn ($a, $b) => $b['revenue'] <=> $a['revenue']);

        $kasirRekap = array_values($kasirMap);
        usort($kasirRekap, fn ($a, $b) => $b['omzet'] <=> $a['omzet']);

        ksort($harianMap);

        $totalItemTerjual = array_sum(array_column($produkRekap, 'qty'));

        return view('laporan.chart', [
            'labels' => array_column($produkRekap, 'nama'),
            'dataQty' => array_map('intval', array_column($produkRekap, 'qty')),
            'dataRevenue' => array_map('floatval', array_column($produkRekap, 'revenue')),
            'harianLabels' => array_column($harianMap, 'label'),
            'harianOmzet' => array_map('floatval', array_column($harianMap, 'omzet')),
            'harianTrx' => array_map('intval', array_column($harianMap, 'trx')),
            'kategoriLabels' => array_column($kategoriRekap, 'nama'),
            'kategoriRevenue' => array_map('floatval', array_column($kategoriRekap, 'revenue')),
            'kategoriQty' => array_map('intval', array_column($kategoriRekap, 'qty')),
            'kasirLabels' => array_column($kasirRekap, 'nama'),
            'kasirOmzet' => array_map('floatval', array_column($kasirRekap, 'omzet')),
            'kasirTrx' => array_map('intval', array_column($kasirRekap, 'trx')),
            'metodeCounts' => array_values($metodeMap),
            'totalItemTerjual' => $totalItemTerjual,
            'totalTransaksi' => $totalTransaksi,
            'totalOmzet' => $totalOmzet,
            'rataRataTransaksi' => $rataRataTransaksi,
            'bulanLabel' => $this->resolvePeriodLabel($request),
            'filters' => $request->all(),
        ]);
    }

    private function applyPenjualanFilters($query, Request $request)
    {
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

        return $query;
    }

    private function buildReportData(Request $request): array
    {
        $penjualan = $this->applyPenjualanFilters(
            Penjualan::with(['pengguna', 'detailPenjualan.barang']),
            $request
        )->orderBy('tanggal', 'desc')->get();

        $totalTransaksi = $penjualan->count();
        $totalPenjualan = $penjualan->sum('total');
        $totalDiskon = $penjualan->sum('diskon_total');
        $totalFinal = $penjualan->sum(fn ($p) => ($p->total ?? 0) - ($p->diskon_total ?? 0));
        $totalModal = $penjualan->sum(fn ($p) => $p->hitungModal());
        $totalLaba = $totalFinal - $totalModal;
        $totalBayar = $penjualan->sum(function ($p) {
            $totalSetelahDiskon = ($p->total ?? 0) - ($p->diskon_total ?? 0);
            if ($p->metode_pembayaran === 'tunai') {
                return max(0, ($p->bayar ?? 0) - ($p->kembalian ?? 0));
            }
            return $totalSetelahDiskon;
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
        usort($produkRekap, fn ($a, $b) => $b['revenue'] <=> $a['revenue']);

        $totalItemTerjual = array_sum(array_column($produkRekap, 'qty'));

        return [
            'penjualan' => $penjualan,
            'totalTransaksi' => $totalTransaksi,
            'totalPenjualan' => $totalPenjualan,
            'totalDiskon' => $totalDiskon,
            'totalBayar' => $totalBayar,
            'totalFinal' => $totalFinal,
            'totalModal' => $totalModal,
            'totalLaba' => $totalLaba,
            'totalReturRefund' => $this->hitungTotalReturRefund($request),
            'produkRekap' => $produkRekap,
            'totalItemTerjual' => $totalItemTerjual,
            'bulanLabel' => $this->resolvePeriodLabel($request),
            'dari' => $request->dari ?? null,
            'sampai' => $request->sampai ?? null,
            'generatedAt' => now()->setTimezone('Asia/Jakarta')->format('d/m/Y H:i:s'),
        ];
    }

    private function hitungTotalReturRefund(Request $request): float
    {
        $returQuery = ReturBarang::where('tindakan', 'kembali_uang');
        if ($request->filled('dari')) {
            $returQuery->whereDate('tanggal', '>=', $request->dari);
        }
        if ($request->filled('sampai')) {
            $returQuery->whereDate('tanggal', '<=', $request->sampai);
        }
        return (float) $returQuery->sum('nominal_kembali');
    }

    private function resolvePeriodLabel(Request $request): string
    {
        if ($request->filled('dari')) {
            return Carbon::parse($request->dari)->translatedFormat('F Y');
        }
        if ($request->filled('sampai')) {
            return Carbon::parse($request->sampai)->translatedFormat('F Y');
        }
        return now()->translatedFormat('F Y');
    }

    private function validateFilters(Request $request): ?array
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
