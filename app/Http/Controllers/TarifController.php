<?php

namespace App\Http\Controllers;

use App\Models\Tarif;
use Illuminate\Http\Request;

class TarifController extends Controller
{
    public function index()
    {
        $tarifs = Tarif::orderBy('kategori')->orderBy('jenis')->get();

        return view('tarif.index', compact('tarifs'));
    }

    public function edit(Tarif $tarif)
    {
        return view('tarif.edit', compact('tarif'));
    }

    public function update(Request $request, Tarif $tarif)
    {
        $request->validate(['nominal_tarif' => 'required|numeric|min:0']);

        $tarif->update(['nominal_tarif' => $request->nominal_tarif]);

        return redirect()->route('tarif.index')->with('success', 'Tarif berhasil diperbarui. Transaksi lama tidak terpengaruh, hanya transaksi baru yang memakai tarif ini.');
    }
}
