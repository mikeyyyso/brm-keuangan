<?php

namespace App\Http\Controllers;

use App\Models\Pengeluaran;
use App\Models\Tarif;
use App\Models\Karyawan;
use Illuminate\Http\Request;

class PengeluaranController extends Controller
{
    public function index(Request $request)
    {
        $query = Pengeluaran::with(['user', 'tarif', 'karyawan'])->orderByDesc('tanggal');

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        if ($request->filled('tanggal_dari') && $request->filled('tanggal_sampai')) {
            $query->whereBetween('tanggal', [$request->tanggal_dari, $request->tanggal_sampai]);
        } elseif ($request->filled('tanggal_dari')) {
            $query->whereDate('tanggal', '>=', $request->tanggal_dari);
        } elseif ($request->filled('tanggal_sampai')) {
            $query->whereDate('tanggal', '<=', $request->tanggal_sampai);
        } elseif ($request->filled('tanggal')) {
            $query->whereDate('tanggal', $request->tanggal);
        }

        $pengeluarans = $query->paginate(15)->withQueryString();

        return view('pengeluaran.index', compact('pengeluarans'));
    }

    public function create()
    {
        $tarifPerjalanan = Tarif::where('kategori', 'perjalanan')->orderBy('jenis')->get();
        $tarifProduksi = Tarif::where('kategori', 'produksi')->get()->keyBy('jenis');
        
        // Ambil daftar karyawan berjenis sopir yang aktif
        $sopirList = Karyawan::where('jenis', 'sopir')->where('status_aktif', true)->orderBy('nama')->get();
        // Ambil semua karyawan untuk kasbon
        $karyawanList = Karyawan::where('status_aktif', true)->orderBy('nama')->get();

        return view('pengeluaran.create', compact('tarifPerjalanan', 'tarifProduksi', 'sopirList', 'karyawanList'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'kategori' => 'required|in:bahan_baku,biaya_produksi,upah_sopir,operasional_lain,kasbon',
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
                $request->validate([
                    'jenis_perjalanan' => 'required|string',
                    'id_karyawan' => 'required|exists:karyawans,id', // Harus memilih sopir
                ]);
                $hasil = Pengeluaran::hitungNominalSopir($request->jenis_perjalanan);
                $data['jenis_perjalanan'] = $request->jenis_perjalanan;
                $data['id_karyawan'] = $request->id_karyawan;
                $data['nominal'] = $hasil['nominal'];
                $data['id_tarif'] = $hasil['id_tarif'];
                break;

            case 'kasbon':
                $request->validate([
                    'id_karyawan' => 'required|exists:karyawans,id',
                    'nominal' => 'required|numeric|min:1',
                    'keterangan' => 'nullable|string|max:255',
                ]);
                $data['id_karyawan'] = $request->id_karyawan;
                $data['nominal'] = $request->nominal;
                $data['keterangan'] = $request->keterangan;
                break;
        }

        Pengeluaran::create($data);

        // Jika kategori kasbon, catat juga ke tabel kasbons
        if ($request->kategori === 'kasbon') {
            \App\Models\Kasbon::create([
                'id_karyawan' => $request->id_karyawan,
                'tanggal' => $request->tanggal,
                'nominal' => $request->nominal,
                'sisa' => $request->nominal,
                'keterangan' => $request->keterangan,
            ]);
        }

        return redirect()->route('pengeluaran.index')->with('success', 'Transaksi pengeluaran berhasil disimpan.');
    }
}
