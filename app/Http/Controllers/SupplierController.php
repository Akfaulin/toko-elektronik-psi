<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index()
    {
        $supplier = Supplier::orderBy('nama')->paginate(20);
        return view('supplier.index', compact('supplier'));
    }

    public function create()
    {
        return view('supplier.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => ['required','string','max:255'],
            'telepon' => ['nullable','string','max:50'],
            'email' => ['nullable','email'],
            'kontak' => ['nullable','string','max:255'],
            'alamat' => ['nullable','string'],
            'keterangan' => ['nullable','string']
        ]);
        Supplier::create($data);
        return redirect()->route('supplier.index');
    }
}

