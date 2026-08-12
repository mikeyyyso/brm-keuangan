<?php

namespace App\Http\Controllers;

use App\Models\Pemasukan;
use App\Models\Pengeluaran;
use App\Models\Penggajian;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function pemasukan(Request $request)
    {
        [$start, $end] = $this->range($request);

        $query = Pemasukan::whereBetween('tanggal', [$start, $end])
            ->where('status', 'terverifikasi')
            ->orderBy('tanggal');

        if ($request->filled('kategori')) {
            $kat = $request->kategori;
            if ($kat === 'penjualan_lokal') {
                $query->where('kategori', 'penjualan')->where('jenis_penjualan', 'lokal');
            } elseif ($kat === 'penjualan_daerah') {
                $query->where('kategori', 'penjualan')->where('jenis_penjualan', 'daerah');
            } else {
                $query->where('kategori', $kat);
            }
        }

        $data = $query->get();

        $total = $data->sum('nominal');

        return view('laporan.pemasukan', compact('data', 'total', 'start', 'end'));
    }

    public function pengeluaran(Request $request)
    {
        [$start, $end] = $this->range($request);

        $query = Pengeluaran::whereBetween('tanggal', [$start, $end])->with(['karyawan', 'tarif'])->orderBy('tanggal');
        
        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        $data = $query->get();
        $totalPerKategori = $data->groupBy('kategori')->map->sum('nominal');
        $total = $data->sum('nominal');

        return view('laporan.pengeluaran', compact('data', 'total', 'totalPerKategori', 'start', 'end'));
    }

    public function penggajian(Request $request)
    {
        [$start, $end] = $this->range($request);

        // Ambil data penggajian beserta detail karyawan yang digaji
        $data = Penggajian::whereBetween('periode', [$start, $end])
            ->with('details.karyawan')
            ->orderBy('periode')
            ->get();
            
        $total = $data->sum('nominal');

        return view('laporan.penggajian', compact('data', 'total', 'start', 'end'));
    }

    private function range(Request $request): array
    {
        $start = $request->get('start', now()->startOfMonth()->toDateString());
        $end = $request->get('end', now()->toDateString());

        if (strlen($start) === 7) {
            $start = $start . '-01';
        }
        if (strlen($end) === 7) {
            $end = \Carbon\Carbon::parse($end . '-01')->endOfMonth()->toDateString();
        }

        return [$start, $end];
    }
}
