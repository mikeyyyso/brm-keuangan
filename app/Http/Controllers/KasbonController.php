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


}
