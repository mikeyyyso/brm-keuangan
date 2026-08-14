<?php

namespace App\Http\Controllers;

use App\Models\Karyawan;
use Illuminate\Http\Request;

class KaryawanController extends Controller
{
    public function index(Request $request)
    {
        $query = Karyawan::query();

        if ($request->filled('q')) {
            $query->where('nama', 'like', '%' . $request->q . '%');
        }

        $karyawans = $query->orderByRaw("FIELD(jenis, 'kepala_gudang', 'produksi', 'sopir')")
                           ->orderBy('nama')
                           ->paginate(15)
                           ->withQueryString();
        return view('karyawan.index', compact('karyawans'));
    }

    public function create()
    {
        return view('karyawan.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:255',
            'jenis' => 'required|in:produksi,sopir,kepala_gudang',
            'gaji_tetap' => 'nullable|required_if:jenis,kepala_gudang|numeric|min:0',
            'status_aktif' => 'required|boolean',
        ]);

        if ($data['jenis'] !== 'kepala_gudang') {
            $data['gaji_tetap'] = null;
        }

        Karyawan::create($data);

        return redirect()->route('karyawan.index')->with('success', 'Data karyawan berhasil ditambahkan.');
    }

    public function edit(Karyawan $karyawan)
    {
        return view('karyawan.edit', compact('karyawan'));
    }

    public function update(Request $request, Karyawan $karyawan)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:255',
            'jenis' => 'required|in:produksi,sopir,kepala_gudang',
            'gaji_tetap' => 'nullable|required_if:jenis,kepala_gudang|numeric|min:0',
            'status_aktif' => 'required|boolean',
        ]);

        if ($data['jenis'] !== 'kepala_gudang') {
            $data['gaji_tetap'] = null;
        }

        $karyawan->update($data);

        return redirect()->route('karyawan.index')->with('success', 'Data karyawan berhasil diperbarui.');
    }
}
