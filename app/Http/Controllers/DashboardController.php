<?php

namespace App\Http\Controllers;

use App\Models\Pemasukan;
use App\Models\Pengeluaran;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Hitung perbandingan Pemasukan vs Pengeluaran per bulan selama 6 bulan terakhir
        $labels = [];
        $incomeData = [];
        $expenseData = [];

        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $year = $date->year;
            $month = $date->month;

            $labels[] = $date->translatedFormat('F Y'); // Format Bahasa Indonesia seperti "Agustus 2026"

            // Pemasukan: Hanya yang berstatus TERVERIFIKASI
            $income = Pemasukan::whereYear('tanggal', $year)
                ->whereMonth('tanggal', $month)
                ->where('status', 'terverifikasi')
                ->sum('nominal');

            // Pengeluaran: Seluruh transaksi pengeluaran
            $expense = Pengeluaran::whereYear('tanggal', $year)
                ->whereMonth('tanggal', $month)
                ->sum('nominal');

            $incomeData[] = (float) $income;
            $expenseData[] = (float) $expense;
        }

        $unconfirmedPayrollCount = \App\Models\Penggajian::where('status', 'diproses')->count();
        $unverifiedIncomeCount = Pemasukan::where('status', 'belum_diverifikasi')->count();
        $needsFixIncomeCount = Pemasukan::where('status', 'perlu_diperbaiki')->count();

        return view('dashboard', compact(
            'labels', 'incomeData', 'expenseData',
            'unconfirmedPayrollCount', 'unverifiedIncomeCount', 'needsFixIncomeCount'
        ));
    }
}
