<?php

namespace Database\Seeders;

use App\Models\Kategori;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class KategoriSeeder extends Seeder
{
    public function run()
    {
        $data = [
            ['nama_kategori' => 'Makanan', 'deskripsi' => 'Pengeluaran konsumsi'],
            ['nama_kategori' => 'Transportasi', 'deskripsi' => 'Biaya transport'],
            ['nama_kategori' => 'Gaji', 'deskripsi' => 'Pemasukan utama'],
            ['nama_kategori' => 'Hiburan', 'deskripsi' => 'Pengeluaran hiburan'],
            ['nama_kategori' => 'Tagihan', 'deskripsi' => 'Listrik, air, internet'],
        ];

        foreach ($data as $item) {
            Kategori::create($item);
        }
    }
}
