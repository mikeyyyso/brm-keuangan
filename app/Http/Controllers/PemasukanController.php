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

        if ($request->filled('tanggal_dari') && $request->filled('tanggal_sampai')) {
            $query->whereBetween('tanggal', [$request->tanggal_dari, $request->tanggal_sampai]);
        } elseif ($request->filled('tanggal_dari')) {
            $query->whereDate('tanggal', '>=', $request->tanggal_dari);
        } elseif ($request->filled('tanggal_sampai')) {
            $query->whereDate('tanggal', '<=', $request->tanggal_sampai);
        } elseif ($request->filled('tanggal')) {
            $query->whereDate('tanggal', $request->tanggal);
        }

        if ($request->filled('kategori_filter')) {
            $kat = $request->kategori_filter;
            if ($kat === 'penjualan_lokal') {
                $query->where('kategori', 'penjualan')->where('jenis_penjualan', 'lokal');
            } elseif ($kat === 'penjualan_daerah') {
                $query->where('kategori', 'penjualan')->where('jenis_penjualan', 'daerah');
            } else {
                $query->where('kategori', $kat);
            }
        }

        $pemasukans = $query->paginate(15)->withQueryString();

        return view('pemasukan.index', compact('pemasukans'));
    }

    public function create()
    {
        $this->authorizePemilik();
        $daerahList = \App\Models\Tarif::where('kategori', 'perjalanan')->pluck('jenis');
        $karyawans = \App\Models\Karyawan::where('status_aktif', true)->orderBy('nama')->get();
        return view('pemasukan.create', compact('daerahList', 'karyawans'));
    }

    public function store(Request $request)
    {
        $this->authorizePemilik();

        $rules = [
            'tanggal' => 'required|date',
            'kategori' => 'required|in:penjualan,hibah,tambah_modal,pelunasan_kasbon',
            'nominal' => 'required|numeric|min:1',
        ];

        if ($request->kategori === 'penjualan') {
            $rules += [
                'jenis_penjualan' => 'required|in:lokal,daerah',
                'nama_pelanggan' => 'required|string|max:255',
                'kuantitas_kg' => 'required|numeric|min:0.01',
                'daerah_tujuan' => 'nullable|required_if:jenis_penjualan,daerah|string|max:255',
            ];
        } elseif ($request->kategori === 'pelunasan_kasbon') {
            $rules += [
                'id_karyawan' => 'required|exists:karyawans,id',
                'sumber_dana' => 'nullable|string|max:255',
                'keterangan' => 'nullable|string',
            ];
        } else {
            $rules += [
                'sumber_dana' => 'required|string|max:255',
                'keterangan' => 'nullable|string',
            ];
        }

        $data = $request->validate($rules);

        if ($request->kategori === 'penjualan') {
            $data['sumber_dana'] = null;
            $data['keterangan'] = null;
            $data['id_karyawan'] = null;
        } else {
            $data['jenis_penjualan'] = null;
            $data['nama_pelanggan'] = null;
            $data['kuantitas_kg'] = null;
            $data['daerah_tujuan'] = null;
            if ($request->kategori !== 'pelunasan_kasbon') {
                $data['id_karyawan'] = null;
            }
        }

        $data['id_user'] = auth()->id();
        $data['status'] = 'belum_diverifikasi';

        $pemasukan = Pemasukan::create($data);

        // Kirim notifikasi ke Bagian Keuangan
        $keuanganUsers = \App\Models\User::where('role', 'bagian_keuangan')->get();
        $nominalFormatted = number_format($pemasukan->nominal, 0, ',', '.');
        $kategoriNama = ucfirst(str_replace('_', ' ', $pemasukan->kategori));
        foreach ($keuanganUsers as $user) {
            \App\Models\Notifikasi::kirim(
                $user->id,
                "Pemasukan Baru Perlu Verifikasi",
                "Pemilik (" . auth()->user()->nama . ") menginput pemasukan kategori " . $kategoriNama . " sebesar Rp " . $nominalFormatted . ".",
                route('pemasukan.index', ['status' => 'belum_diverifikasi']),
                $pemasukan->id,
                'App\\Models\\Pemasukan'
            );
        }

        return redirect()->route('pemasukan.index')->with('success', 'Transaksi pemasukan berhasil disimpan, menunggu verifikasi Bagian Keuangan.');
    }

    public function edit(Pemasukan $pemasukan)
    {
        $this->authorizePemilik();
        abort_unless($pemasukan->id_user === auth()->id(), 403);
        abort_unless($pemasukan->status === 'perlu_diperbaiki', 403, 'Data ini tidak dapat diedit.');

        $daerahList = \App\Models\Tarif::where('kategori', 'perjalanan')->pluck('jenis');
        $karyawans = \App\Models\Karyawan::where('status_aktif', true)->orderBy('nama')->get();

        return view('pemasukan.edit', compact('pemasukan', 'daerahList', 'karyawans'));
    }

    public function update(Request $request, Pemasukan $pemasukan)
    {
        $this->authorizePemilik();
        abort_unless($pemasukan->id_user === auth()->id(), 403);
        abort_unless($pemasukan->status === 'perlu_diperbaiki', 403);

        $rules = [
            'tanggal' => 'required|date',
            'kategori' => 'required|in:penjualan,hibah,tambah_modal,pelunasan_kasbon',
            'nominal' => 'required|numeric|min:1',
        ];

        if ($request->kategori === 'penjualan') {
            $rules += [
                'jenis_penjualan' => 'required|in:lokal,daerah',
                'nama_pelanggan' => 'required|string|max:255',
                'kuantitas_kg' => 'required|numeric|min:0.01',
                'daerah_tujuan' => 'nullable|required_if:jenis_penjualan,daerah|string|max:255',
            ];
        } elseif ($request->kategori === 'pelunasan_kasbon') {
            $rules += [
                'id_karyawan' => 'required|exists:karyawans,id',
                'sumber_dana' => 'nullable|string|max:255',
                'keterangan' => 'nullable|string',
            ];
        } else {
            $rules += [
                'sumber_dana' => 'required|string|max:255',
                'keterangan' => 'nullable|string',
            ];
        }

        $data = $request->validate($rules);

        if ($request->kategori === 'penjualan') {
            $data['sumber_dana'] = null;
            $data['keterangan'] = null;
            $data['id_karyawan'] = null;
        } else {
            $data['jenis_penjualan'] = null;
            $data['nama_pelanggan'] = null;
            $data['kuantitas_kg'] = null;
            $data['daerah_tujuan'] = null;
            if ($request->kategori !== 'pelunasan_kasbon') {
                $data['id_karyawan'] = null;
            }
        }

        $data['status'] = 'belum_diverifikasi';
        $data['catatan_penolakan'] = null;

        $pemasukan->update($data);

        // Kirim notifikasi ke Bagian Keuangan
        $keuanganUsers = \App\Models\User::where('role', 'bagian_keuangan')->get();
        $nominalFormatted = number_format($pemasukan->nominal, 0, ',', '.');
        $kategoriNama = ucfirst(str_replace('_', ' ', $pemasukan->kategori));
        foreach ($keuanganUsers as $user) {
            \App\Models\Notifikasi::kirim(
                $user->id,
                "Pemasukan Direvisi & Perlu Verifikasi",
                "Pemilik (" . auth()->user()->nama . ") merevisi pemasukan " . $kategoriNama . " sebesar Rp " . $nominalFormatted . ".",
                route('pemasukan.index', ['status' => 'belum_diverifikasi']),
                $pemasukan->id,
                'App\\Models\\Pemasukan'
            );
        }

        return redirect()->route('pemasukan.index')->with('success', 'Transaksi berhasil diperbarui dan dikirim ulang untuk verifikasi.');
    }

    public function verifikasi(Pemasukan $pemasukan)
    {
        $this->authorizeKeuangan();
        $pemasukan->verifikasi();

        if ($pemasukan->kategori === 'pelunasan_kasbon' && $pemasukan->id_karyawan) {
            \App\Models\Kasbon::potongKasbon($pemasukan->id_karyawan, $pemasukan->nominal);
        }

        // Tandai notifikasi terkait yang ada di bagian keuangan sebagai sudah dibaca
        \App\Models\Notifikasi::where('id_user', auth()->id())
            ->where('related_id', $pemasukan->id)
            ->where('related_type', 'App\\Models\\Pemasukan')
            ->update(['is_read' => true]);

        return back()->with('success', 'Data pemasukan berhasil diverifikasi.');
    }

    public function tolak(Request $request, Pemasukan $pemasukan)
    {
        $this->authorizeKeuangan();

        $request->validate(['catatan_penolakan' => 'required|string|max:500']);
        $pemasukan->tolak($request->catatan_penolakan);

        // Tandai notifikasi revisi sebelumnya sebagai sudah dibaca (jika ada)
        \App\Models\Notifikasi::where('id_user', auth()->id())
            ->where('related_id', $pemasukan->id)
            ->where('related_type', 'App\\Models\\Pemasukan')
            ->update(['is_read' => true]);

        // Kirim notifikasi ke Pemilik
        $nominalFormatted = number_format($pemasukan->nominal, 0, ',', '.');
        \App\Models\Notifikasi::kirim(
            $pemasukan->id_user,
            "Transaksi Pemasukan Ditolak",
            "Transaksi pemasukan Anda senilai Rp " . $nominalFormatted . " ditolak dengan catatan: \"" . $request->catatan_penolakan . "\".",
            route('pemasukan.index', ['status' => 'perlu_diperbaiki']),
            $pemasukan->id,
            'App\\Models\\Pemasukan'
        );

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
