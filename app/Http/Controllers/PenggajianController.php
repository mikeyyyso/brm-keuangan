<?php

namespace App\Http\Controllers;

use App\Models\Penggajian;
use App\Models\Pengeluaran;
use Illuminate\Http\Request;

class PenggajianController extends Controller
{
    public function index()
    {
        $penggajians = Penggajian::with('user')->orderByDesc('periode')->paginate(15);

        return view('penggajian.index', compact('penggajians'));
    }

    public function create(Request $request)
    {
        $periode = $request->get('periode', now()->toDateString());

        $totalProduksi = Pengeluaran::where('tanggal', $periode)->where('kategori', 'biaya_produksi')->sum('nominal');
        $totalSopir = Pengeluaran::where('tanggal', $periode)->where('kategori', 'upah_sopir')->sum('nominal');
        $sudahDiproses = Penggajian::where('periode', $periode)->exists();

        return view('penggajian.create', compact('periode', 'totalProduksi', 'totalSopir', 'sudahDiproses'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'periode' => 'required|date',
            'jumlah_karyawan_bekerja' => 'required|integer|min:1',
        ]);

        $periode = $request->periode;

        if (Penggajian::where('periode', $periode)->exists()) {
            return back()->withErrors(['periode' => 'Penggajian untuk tanggal ini sudah diproses sebelumnya.']);
        }

        $produksi = Penggajian::hitungUpahProduksi($periode, (int) $request->jumlah_karyawan_bekerja);
        $sopir = Penggajian::hitungUpahSopir($periode);

        Penggajian::create([
            'periode' => $periode,
            'kategori' => 'produksi',
            'jumlah_karyawan_bekerja' => $request->jumlah_karyawan_bekerja,
            'nominal_per_orang' => $produksi['nominal_per_orang'],
            'nominal' => $produksi['nominal'],
            'status' => 'telah_dibayarkan',
            'id_user' => auth()->id(),
        ]);

        Penggajian::create([
            'periode' => $periode,
            'kategori' => 'sopir',
            'jumlah_karyawan_bekerja' => null,
            'nominal_per_orang' => null,
            'nominal' => $sopir,
            'status' => 'telah_dibayarkan',
            'id_user' => auth()->id(),
        ]);

        return redirect()->route('penggajian.index')->with('success', "Penggajian tanggal {$periode} berhasil diproses.");
    }
}
