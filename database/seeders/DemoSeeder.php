<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class DemoSeeder extends Seeder
{
    /**
     * Isi data demo (kategori, barang, riwayat penjualan) hanya jika belum ada barang,
     * sehingga aman dijalankan setiap kali aplikasi start dan tidak menimpa data yang sudah diubah.
     */
    public function run(): void
    {
        if (Product::exists()) {
            return;
        }

        $this->call([
            KategoriBarangSeeder::class,
            DemoTransaksiSeeder::class,
        ]);
    }
}
