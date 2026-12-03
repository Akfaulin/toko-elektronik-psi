<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use Illuminate\Support\Facades\Auth;

class StrukController extends Controller
{
    public function print($id)
    {
        $penjualan = $this->findAuthorizedPenjualan($id);

        if (class_exists('\Barryvdh\DomPDF\Facade\Pdf')) {
            try {
                $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('struk.print', compact('penjualan'));
                return $pdf->stream('struk-' . $penjualan->nomor_struk . '.pdf');
            } catch (\Exception $e) {
                return view('struk.view', compact('penjualan'));
            }
        }

        return view('struk.view', compact('penjualan'));
    }

    public function download($id)
    {
        $penjualan = $this->findAuthorizedPenjualan($id);

        if (class_exists('\Barryvdh\DomPDF\Facade\Pdf')) {
            try {
                $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('struk.print', compact('penjualan'));
                return $pdf->download('struk-' . $penjualan->nomor_struk . '.pdf');
            } catch (\Exception $e) {
                return redirect()->route('struk.print', $id);
            }
        }

        return redirect()->route('struk.print', $id);
    }

    private function findAuthorizedPenjualan($id): Penjualan
    {
        $penjualan = Penjualan::with(['detailPenjualan.barang', 'pengguna'])->findOrFail($id);
        $user = Auth::user();

        if (!$user->isAdmin() && (int) $penjualan->pengguna_id !== (int) $user->id) {
            abort(403, 'Akses ditolak. Anda hanya dapat melihat struk transaksi Anda sendiri.');
        }

        return $penjualan;
    }
}
