<?php

namespace App\Http\Controllers;

use App\Models\Pengeluaran;
use App\Models\Tarif;
use Illuminate\Http\Request;

class PengeluaranController extends Controller
{
    public function index(Request $request)
    {
        $query = Pengeluaran::with(['user', 'tarif'])->orderByDesc('tanggal');

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        $pengeluarans = $query->paginate(15)->withQueryString();

        return view('pengeluaran.index', compact('pengeluarans'));
    }

    public function create()
    {
        $tarifPerjalanan = Tarif::where('kategori', 'perjalanan')->orderBy('jenis')->get();

        return view('pengeluaran.create', compact('tarifPerjalanan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'kategori' => 'required|in:bahan_baku,biaya_produksi,upah_sopir,operasional_lain',
        ]);

        $data = [
            'tanggal' => $request->tanggal,
            'kategori' => $request->kategori,
            'id_user' => auth()->id(),
        ];

        switch ($request->kategori) {
            case 'bahan_baku':
            case 'operasional_lain':
                $request->validate([
                    'nominal' => 'required|numeric|min:1',
                    'keterangan' => 'nullable|string|max:255',
                ]);
                $data['nominal'] = $request->nominal;
                $data['keterangan'] = $request->keterangan;
                break;

            case 'biaya_produksi':
                $request->validate([
                    'jenis_produksi' => 'required|in:giling,muat,bongkar',
                    'jumlah_kg' => 'required|numeric|min:0.01',
                ]);
                $hasil = Pengeluaran::hitungNominalProduksi($request->jenis_produksi, (float) $request->jumlah_kg);
                $data['jenis_produksi'] = $request->jenis_produksi;
                $data['jumlah_kg'] = $request->jumlah_kg;
                $data['nominal'] = $hasil['nominal'];
                $data['id_tarif'] = $hasil['id_tarif'];
                break;

            case 'upah_sopir':
                $request->validate(['jenis_perjalanan' => 'required|string']);
                $hasil = Pengeluaran::hitungNominalSopir($request->jenis_perjalanan);
                $data['jenis_perjalanan'] = $request->jenis_perjalanan;
                $data['nominal'] = $hasil['nominal'];
                $data['id_tarif'] = $hasil['id_tarif'];
                break;
        }

        Pengeluaran::create($data);

        return redirect()->route('pengeluaran.index')->with('success', 'Transaksi pengeluaran berhasil disimpan.');
    }
}
