<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use Illuminate\Http\Request;

class StrukController extends Controller
{
    public function print($id)
    {
        $penjualan = Penjualan::with(['detailPenjualan.barang', 'pengguna'])->findOrFail($id);

        // Coba gunakan DomPDF jika tersedia
        if (class_exists('\Barryvdh\DomPDF\Facade\Pdf')) {
            try {
                $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('struk.print', compact('penjualan'));
                return $pdf->stream('struk-' . $penjualan->nomor_struk . '.pdf');
            } catch (\Exception $e) {
                // Fallback ke view HTML untuk print browser
                return view('struk.view', compact('penjualan'));
            }
        }

        // Fallback: tampilkan view HTML untuk print browser
        return view('struk.view', compact('penjualan'));
    }

    public function download($id)
    {
        $penjualan = Penjualan::with(['detailPenjualan.barang', 'pengguna'])->findOrFail($id);

        // Coba gunakan DomPDF jika tersedia
        if (class_exists('\Barryvdh\DomPDF\Facade\Pdf')) {
            try {
                $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('struk.print', compact('penjualan'));
                return $pdf->download('struk-' . $penjualan->nomor_struk . '.pdf');
            } catch (\Exception $e) {
                // Fallback: redirect ke print view
                return redirect()->route('struk.print', $id);
            }
        }

        // Fallback: redirect ke print view
        return redirect()->route('struk.print', $id);
    }
}
