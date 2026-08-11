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

        $data = Pemasukan::whereBetween('tanggal', [$start, $end])
            ->where('status', 'terverifikasi')
            ->orderBy('tanggal')
            ->get();

        $total = $data->sum('nominal');

        return view('laporan.pemasukan', compact('data', 'total', 'start', 'end'));
    }

    public function pengeluaran(Request $request)
    {
        [$start, $end] = $this->range($request);

        $data = Pengeluaran::whereBetween('tanggal', [$start, $end])->orderBy('tanggal')->get();
        $totalPerKategori = $data->groupBy('kategori')->map->sum('nominal');
        $total = $data->sum('nominal');

        return view('laporan.pengeluaran', compact('data', 'total', 'totalPerKategori', 'start', 'end'));
    }

    public function penggajian(Request $request)
    {
        [$start, $end] = $this->range($request);

        $data = Penggajian::whereBetween('periode', [$start, $end])->orderBy('periode')->get();
        $total = $data->sum('nominal');

        return view('laporan.penggajian', compact('data', 'total', 'start', 'end'));
    }

    private function range(Request $request): array
    {
        $start = $request->get('start', now()->startOfMonth()->toDateString());
        $end = $request->get('end', now()->toDateString());

        return [$start, $end];
    }
}
