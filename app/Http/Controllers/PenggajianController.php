<?php

namespace App\Http\Controllers;

use App\Models\Penggajian;
use App\Models\Pengeluaran;
use App\Models\Karyawan;
use App\Models\Kasbon;
use App\Models\DetailPenggajian;
use Illuminate\Http\Request;

class PenggajianController extends Controller
{
    public function index(Request $request)
    {
        $bulan = $request->get('bulan', date('Y-m'));

        $query = Penggajian::with('user');

        if ($bulan) {
            $query->where('periode', 'like', $bulan . '%');
        }

        if ($request->has('status')) {
            $query->where('status', $request->get('status'));
        }

        // Kelompokkan penggajian berdasarkan periode agar tampil per tanggal
        $penggajians = $query->orderByDesc('periode')
            ->get()
            ->groupBy('periode');

        return view('penggajian.index', compact('penggajians', 'bulan'));
    }

    public function create(Request $request)
    {
        $periode = $request->get('periode', now()->toDateString());
        $tipe = $request->get('tipe', 'harian');

        // Cari total biaya produksi & upah sopir
        $totalProduksi = Pengeluaran::where('tanggal', $periode)->where('kategori', 'biaya_produksi')->sum('nominal');
        $totalSopir = Pengeluaran::where('tanggal', $periode)->where('kategori', 'upah_sopir')->sum('nominal');
        
        $sudahDiprosesHarian = Penggajian::where('periode', $periode)->whereIn('kategori', ['produksi', 'sopir'])->exists();
        $bulanTahun = date('Y-m', strtotime($periode));
        $sudahDiprosesBulanan = Penggajian::where('periode', 'like', $bulanTahun . '%')->where('kategori', 'kepala_gudang')->exists();

        // Load data karyawan aktif untuk form proses
        $karyawanProduksi = Karyawan::where('jenis', 'produksi')->where('status_aktif', true)->orderBy('nama')->get();
        $karyawanGudang = Karyawan::where('jenis', 'kepala_gudang')->where('status_aktif', true)->orderBy('nama')->get();

        // Cari sopir yang melakukan perjalanan hari ini
        $driversWithTrips = Pengeluaran::where('tanggal', $periode)
            ->where('kategori', 'upah_sopir')
            ->whereNotNull('id_karyawan')
            ->with('karyawan')
            ->get();

        $driverWages = [];
        foreach ($driversWithTrips as $trip) {
            $driverId = $trip->id_karyawan;
            if (!isset($driverWages[$driverId])) {
                $driverWages[$driverId] = [
                    'karyawan' => $trip->karyawan,
                    'total_upah' => 0
                ];
            }
            $driverWages[$driverId]['total_upah'] += (float) $trip->nominal;
        }

        return view('penggajian.create', compact(
            'periode', 'tipe', 'totalProduksi', 'totalSopir', 'sudahDiprosesHarian', 'sudahDiprosesBulanan',
            'karyawanProduksi', 'karyawanGudang', 'driverWages'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'periode' => 'required|date',
            'tipe_penggajian' => 'required|in:harian,bulanan',
            'karyawan_produksi' => 'nullable|array',
            'karyawan_produksi.*' => 'exists:karyawans,id',
            'karyawan_kepala_gudang' => 'nullable|array',
            'karyawan_kepala_gudang.*' => 'exists:karyawans,id',
        ]);

        $periode = $request->periode;

        // Cek apakah sudah diproses untuk tipe ini
        $sudahAda = false;
        if ($request->tipe_penggajian === 'harian') {
            $sudahAda = Penggajian::where('periode', $periode)->whereIn('kategori', ['produksi', 'sopir'])->exists();
        } else {
            // Bulanan, mungkin pakai Y-m
            $bulan = date('Y-m', strtotime($periode));
            $sudahAda = Penggajian::where('periode', 'like', $bulan . '%')->where('kategori', 'kepala_gudang')->exists();
        }

        if ($sudahAda) {
            return back()->withErrors(['periode' => 'Penggajian untuk periode/tanggal ini sudah diproses sebelumnya.']);
        }

        if ($request->tipe_penggajian === 'harian') {
            // 1. PROSES KARYAWAN PRODUKSI
        $totalProduksi = (float) Pengeluaran::where('tanggal', $periode)->where('kategori', 'biaya_produksi')->sum('nominal');
        $produksiIds = $request->input('karyawan_produksi', []);
        $countProduksi = count($produksiIds);
        $nominalPerOrang = $countProduksi > 0 ? $totalProduksi / $countProduksi : 0;

        $penggajianProduksi = Penggajian::create([
            'periode' => $periode,
            'kategori' => 'produksi',
            'jumlah_karyawan_bekerja' => $countProduksi,
            'nominal_per_orang' => $nominalPerOrang,
            'nominal' => $totalProduksi,
            'status' => 'diproses', // Awal status adalah diproses
            'id_user' => auth()->id(),
        ]);

        foreach ($produksiIds as $id) {
            $totalKasbon = (float) Kasbon::where('id_karyawan', $id)->sum('sisa');
            $potongan = min($nominalPerOrang, $totalKasbon);
            $bersih = $nominalPerOrang - $potongan;

            if ($potongan > 0) {
                Kasbon::potongKasbon($id, $potongan);
            }

            DetailPenggajian::create([
                'id_penggajian' => $penggajianProduksi->id,
                'id_karyawan' => $id,
                'nominal_kotor' => $nominalPerOrang,
                'potongan_kasbon' => $potongan,
                'nominal_bersih' => $bersih,
            ]);
        }

        // 2. PROSES SOPIR
        $driversWithTrips = Pengeluaran::where('tanggal', $periode)
            ->where('kategori', 'upah_sopir')
            ->whereNotNull('id_karyawan')
            ->get();

        $driverWages = [];
        foreach ($driversWithTrips as $trip) {
            $driverId = $trip->id_karyawan;
            if (!isset($driverWages[$driverId])) {
                $driverWages[$driverId] = 0;
            }
            $driverWages[$driverId] += (float) $trip->nominal;
        }

        $totalSopir = array_sum($driverWages);

        $penggajianSopir = Penggajian::create([
            'periode' => $periode,
            'kategori' => 'sopir',
            'jumlah_karyawan_bekerja' => count($driverWages),
            'nominal_per_orang' => null,
            'nominal' => $totalSopir,
            'status' => 'diproses',
            'id_user' => auth()->id(),
        ]);

        foreach ($driverWages as $driverId => $nominalKotor) {
            $totalKasbon = (float) Kasbon::where('id_karyawan', $driverId)->sum('sisa');
            $potongan = min($nominalKotor, $totalKasbon);
            $bersih = $nominalKotor - $potongan;

            if ($potongan > 0) {
                Kasbon::potongKasbon($driverId, $potongan);
            }

            DetailPenggajian::create([
                'id_penggajian' => $penggajianSopir->id,
                'id_karyawan' => $driverId,
                'nominal_kotor' => $nominalKotor,
                'potongan_kasbon' => $potongan,
                'nominal_bersih' => $bersih,
            ]);
        }

        } else {
            // 3. PROSES KEPALA GUDANG
            $gudangIds = $request->input('karyawan_kepala_gudang', []);
            $gudangWages = [];
            foreach ($gudangIds as $id) {
                $emp = Karyawan::findOrFail($id);
                $gudangWages[$id] = (float) $emp->gaji_tetap;
            }

            $totalGudang = array_sum($gudangWages);

            $penggajianGudang = Penggajian::create([
                'periode' => $periode,
                'kategori' => 'kepala_gudang',
                'jumlah_karyawan_bekerja' => count($gudangWages),
                'nominal_per_orang' => null,
                'nominal' => $totalGudang,
                'status' => 'diproses',
                'id_user' => auth()->id(),
            ]);

            foreach ($gudangWages as $id => $nominalKotor) {
                $totalKasbon = (float) Kasbon::where('id_karyawan', $id)->sum('sisa');
                $potongan = min($nominalKotor, $totalKasbon);
                $bersih = $nominalKotor - $potongan;

                if ($potongan > 0) {
                    Kasbon::potongKasbon($id, $potongan);
                }

                DetailPenggajian::create([
                    'id_penggajian' => $penggajianGudang->id,
                    'id_karyawan' => $id,
                    'nominal_kotor' => $nominalKotor,
                    'potongan_kasbon' => $potongan,
                    'nominal_bersih' => $bersih,
                ]);
            }
        }

        return redirect()->route('penggajian.slip', ['periode' => $periode])->with('success', "Penggajian tanggal {$periode} berhasil diproses dengan status Diproses.");
    }

    public function konfirmasi($periode)
    {
        Penggajian::where('periode', $periode)
            ->where('status', 'diproses')
            ->update(['status' => 'telah_dibayarkan']);

        return back()->with('success', "Penggajian tanggal {$periode} berhasil dikonfirmasi dan berstatus Telah Dibayarkan.");
    }

    public function slip($periode)
    {
        $penggajians = Penggajian::where('periode', $periode)->get();
        if ($penggajians->isEmpty()) {
            abort(404, "Data penggajian tidak ditemukan.");
        }

        $penggajianIds = $penggajians->pluck('id');
        $details = DetailPenggajian::whereIn('id_penggajian', $penggajianIds)
            ->with(['karyawan', 'penggajian'])
            ->get();

        return view('penggajian.slip', compact('periode', 'details'));
    }
}
