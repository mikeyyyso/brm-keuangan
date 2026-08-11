<?php

namespace App\Http\Controllers;

use App\Models\Pemasukan;
use Illuminate\Http\Request;

class PemasukanController extends Controller
{
    public function index(Request $request)
    {
        $query = Pemasukan::with('user')->orderByDesc('tanggal');

        // Pemilik cuma lihat data yang dia input sendiri.
        // Bagian Keuangan lihat semua (perlu verifikasi punya semua Pemilik).
        if (auth()->user()->isPemilik()) {
            $query->where('id_user', auth()->id());
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $pemasukans = $query->paginate(15)->withQueryString();

        return view('pemasukan.index', compact('pemasukans'));
    }

    public function create()
    {
        $this->authorizePemilik();
        return view('pemasukan.create');
    }

    public function store(Request $request)
    {
        $this->authorizePemilik();

        $data = $request->validate([
            'tanggal' => 'required|date',
            'jenis_penjualan' => 'required|in:lokal,daerah',
            'nama_pelanggan' => 'required|string|max:255',
            'kuantitas_kg' => 'required|numeric|min:0.01',
            'daerah_tujuan' => 'nullable|required_if:jenis_penjualan,daerah|string|max:255',
            'nominal' => 'required|numeric|min:1',
        ]);

        $data['id_user'] = auth()->id();
        $data['status'] = 'belum_diverifikasi';

        Pemasukan::create($data);

        return redirect()->route('pemasukan.index')->with('success', 'Transaksi pemasukan berhasil disimpan, menunggu verifikasi Bagian Keuangan.');
    }

    public function edit(Pemasukan $pemasukan)
    {
        $this->authorizePemilik();
        abort_unless($pemasukan->id_user === auth()->id(), 403);
        abort_unless($pemasukan->status === 'perlu_diperbaiki', 403, 'Data ini tidak dapat diedit.');

        return view('pemasukan.edit', compact('pemasukan'));
    }

    public function update(Request $request, Pemasukan $pemasukan)
    {
        $this->authorizePemilik();
        abort_unless($pemasukan->id_user === auth()->id(), 403);
        abort_unless($pemasukan->status === 'perlu_diperbaiki', 403);

        $data = $request->validate([
            'tanggal' => 'required|date',
            'jenis_penjualan' => 'required|in:lokal,daerah',
            'nama_pelanggan' => 'required|string|max:255',
            'kuantitas_kg' => 'required|numeric|min:0.01',
            'daerah_tujuan' => 'nullable|required_if:jenis_penjualan,daerah|string|max:255',
            'nominal' => 'required|numeric|min:1',
        ]);

        $data['status'] = 'belum_diverifikasi';
        $data['catatan_penolakan'] = null;

        $pemasukan->update($data);

        return redirect()->route('pemasukan.index')->with('success', 'Transaksi berhasil diperbarui dan dikirim ulang untuk verifikasi.');
    }

    public function verifikasi(Pemasukan $pemasukan)
    {
        $this->authorizeKeuangan();
        $pemasukan->verifikasi();

        return back()->with('success', 'Data pemasukan berhasil diverifikasi.');
    }

    public function tolak(Request $request, Pemasukan $pemasukan)
    {
        $this->authorizeKeuangan();

        $request->validate(['catatan_penolakan' => 'required|string|max:500']);
        $pemasukan->tolak($request->catatan_penolakan);

        return back()->with('success', 'Data dikembalikan ke Pemilik untuk diperbaiki.');
    }

    private function authorizePemilik(): void
    {
        abort_unless(auth()->user()->isPemilik(), 403);
    }

    private function authorizeKeuangan(): void
    {
        abort_unless(auth()->user()->isBagianKeuangan(), 403);
    }
}
