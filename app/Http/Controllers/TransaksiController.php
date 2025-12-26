<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Transaksi;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
   public function index(Request $request)
   {
      $query = Transaksi::with('kategori');

      if ($request->filled('search')) {
         $query->where('keterangan', 'like', '%' . $request->search . '%');
      }

      $transaksi = $query
         ->orderBy('tanggal', 'desc')
         ->paginate(10)
         ->withQueryString();

      $totalPemasukan = Transaksi::whereHas('kategori', function ($q) {
         $q->where('nama_kategori', 'Gaji');
      })->sum('nominal');

      $totalPengeluaran = Transaksi::whereHas('kategori', function ($q) {
         $q->where('nama_kategori', '!=', 'Gaji');
      })->sum('nominal');

      $saldo = $totalPemasukan - $totalPengeluaran;

      return view('transaksi.index', [
         'dataTransaksi' => $transaksi,
         'pemasukan' => $totalPemasukan,
         'pengeluaran' => $totalPengeluaran,
         'saldo' => $saldo
      ]);
   }

   public function create()
   {
      $kategoris = Kategori::all();
      return view('transaksi.create', compact('kategoris'));
   }

   public function store(Request $request)
    {
        $validated = $request->validate([
            'keterangan' => 'required|string|max:255',
            'nominal'    => 'required|numeric|min:1000',
            'tanggal'    => 'required|date',
            'kategori_id' => 'required|exists:kategoris,id',
        ]);

        Transaksi::create($validated);

        return redirect('/')
            ->with('success', 'Transaksi berhasil ditambahkan!');
    }

   public function edit($id)
   {
      $transaksi = Transaksi::findOrFail($id);
      $kategoris = Kategori::all();

      return view('transaksi.edit', compact('transaksi', 'kategoris'));
   }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'keterangan' => 'required|string|max:255',
            'nominal'    => 'required|numeric|min:1000',
            'tanggal'    => 'required|date',
            'kategori_id' => 'required|exists:kategoris,id'
        ]);

        $transaksi = Transaksi::findOrFail($id);
        $transaksi->update($validated);

        return redirect('/')
            ->with('success', 'Transaksi berhasil diperbarui!');
    }

   public function destroy($id)
    {
        $transaksi = Transaksi::findOrFail($id);
        $transaksi->delete();

        return redirect('/')
            ->with('success', 'Transaksi berhasil dihapus!');
    }

}

