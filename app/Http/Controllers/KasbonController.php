<?php

namespace App\Http\Controllers;

use App\Models\Kasbon;
use App\Models\Karyawan;
use Illuminate\Http\Request;

class KasbonController extends Controller
{
    public function index(Request $request)
    {
        $query = Kasbon::with('karyawan')->orderByDesc('tanggal');

        if ($request->filled('karyawan_id')) {
            $query->where('id_karyawan', $request->karyawan_id);
        }

        $kasbons = $query->paginate(15)->withQueryString();
        
        // Data karyawan untuk filter dropdown
        $karyawans = Karyawan::orderBy('nama')->get();

        return view('kasbon.index', compact('kasbons', 'karyawans'));
    }

    public function create()
    {
        $karyawans = Karyawan::where('status_aktif', true)->orderBy('nama')->get();
        return view('kasbon.create', compact('karyawans'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'id_karyawan' => 'required|exists:karyawans,id',
            'tanggal' => 'required|date',
            'nominal' => 'required|numeric|min:1',
            'keterangan' => 'nullable|string|max:255',
        ]);

        $data['sisa'] = $data['nominal']; // Sisa awal sama dengan nominal yang dipinjam

        Kasbon::create($data);

        return redirect()->route('kasbon.index')->with('success', 'Data kasbon karyawan berhasil ditambahkan.');
    }
}
