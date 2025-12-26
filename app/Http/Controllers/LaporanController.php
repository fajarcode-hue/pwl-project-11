<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use Illuminate\Http\Request;
use Carbon\Carbon;

class LaporanController extends Controller
{
    public function index()
    {
        $pemasukan = Transaksi::whereHas('kategori', function ($q) {
            $q->where('nama_kategori', 'Gaji');
        })->sum('nominal');

        $pengeluaran = Transaksi::whereHas('kategori', function ($q) {
            $q->where('nama_kategori', '!=', 'Gaji');
        })->sum('nominal');

        $tabungan = $pemasukan - $pengeluaran;

        $mingguan = [];

        for ($i = 0; $i < 4; $i++) {
            $start = Carbon::now()->startOfMonth()->addWeeks($i);
            $end   = (clone $start)->endOfWeek();

            $total = Transaksi::whereHas('kategori', function ($q) {
                    $q->where('nama_kategori', '!=', 'Gaji');
                })
                ->whereBetween('tanggal', [$start, $end])
                ->sum('nominal');

            $mingguan[] = $total;
        }

        return view('laporan', compact(
            'pemasukan',
            'pengeluaran',
            'tabungan',
            'mingguan'
        ));
    }
}
