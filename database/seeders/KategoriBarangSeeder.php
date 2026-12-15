<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class KategoriBarangSeeder extends Seeder
{
    /**
     * Katalog kantin: kategori => daftar barang
     * [kode, nama, harga beli, harga jual, stok awal, satuan, stok minimum]
     */
    private const CATALOG = [
        'Makanan Berat' => [
            ['MB001', 'Nasi Goreng', 8000, 12000, 40, 'porsi', 10],
            ['MB002', 'Mie Ayam', 9000, 13000, 40, 'porsi', 10],
            ['MB003', 'Nasi Ayam Geprek', 11000, 15000, 40, 'porsi', 10],
            ['MB004', 'Soto Ayam', 9000, 13000, 30, 'porsi', 10],
            ['MB005', 'Bakso', 8000, 12000, 30, 'porsi', 10],
        ],
        'Snack' => [
            ['SN001', 'Keripik Singkong', 3000, 5000, 60, 'bungkus', 15],
            ['SN002', 'Chitato 68g', 8500, 11000, 36, 'bungkus', 10],
            ['SN003', 'Taro Net 70g', 6500, 9000, 36, 'bungkus', 10],
            ['SN004', 'Biskuit Roma Kelapa', 6000, 8500, 12, 'bungkus', 10],
            ['SN005', 'Wafer Tango', 1500, 2500, 80, 'pcs', 20],
        ],
        'Minuman' => [
            ['MN001', 'Air Mineral 600ml', 2500, 4000, 120, 'botol', 24],
            ['MN002', 'Teh Botol Sosro', 4000, 6000, 72, 'botol', 24],
            ['MN003', 'Es Teh Manis', 2000, 4000, 80, 'gelas', 20],
            ['MN004', 'Es Jeruk', 3000, 5000, 60, 'gelas', 20],
            ['MN005', 'Susu Ultra Coklat 200ml', 4500, 6500, 48, 'kotak', 12],
            ['MN006', 'Pop Ice', 3000, 5000, 9, 'gelas', 10],
        ],
        'Roti & Kue' => [
            ['RK001', 'Roti Coklat', 3500, 5500, 40, 'pcs', 10],
            ['RK002', 'Roti Keju', 4000, 6000, 40, 'pcs', 10],
            ['RK003', 'Donat Gula', 2500, 4000, 36, 'pcs', 10],
            ['RK004', 'Bolu Kukus', 2000, 3500, 8, 'pcs', 10],
            ['RK005', 'Risoles Sayur', 3000, 4500, 30, 'pcs', 10],
        ],
        'Gorengan' => [
            ['GR001', 'Tahu Isi', 1000, 2000, 80, 'pcs', 20],
            ['GR002', 'Tempe Goreng', 800, 1500, 80, 'pcs', 20],
            ['GR003', 'Pisang Goreng', 1200, 2500, 60, 'pcs', 15],
            ['GR004', 'Bakwan', 1000, 2000, 70, 'pcs', 20],
        ],
        'Alat Tulis' => [
            ['AT001', 'Pulpen Standard AE7', 2000, 3500, 50, 'pcs', 12],
            ['AT002', 'Pensil 2B', 1500, 2500, 50, 'pcs', 12],
            ['AT003', 'Buku Tulis 38 Lembar', 3500, 5000, 40, 'pcs', 10],
            ['AT004', 'Penghapus', 1000, 2000, 6, 'pcs', 10],
            ['AT005', 'Penggaris 30cm', 2500, 4000, 25, 'pcs', 8],
        ],
    ];

    public function run(): void
    {
        $userId = User::value('id');

        foreach (self::CATALOG as $categoryName => $items) {
            $category = Category::firstOrCreate(
                ['name' => $categoryName],
                ['description' => 'Kategori ' . $categoryName]
            );

            foreach ($items as [$code, $name, $cost, $price, $stock, $unit, $minStock]) {
                $product = Product::firstOrCreate(
                    ['code' => $code],
                    [
                        'name' => $name,
                        'category_id' => $category->id,
                        'cost_price' => $cost,
                        'selling_price' => $price,
                        'stock' => $stock,
                        'unit' => $unit,
                        'min_stock' => $minStock,
                        'is_active' => true,
                    ]
                );

                if ($product->wasRecentlyCreated) {
                    $product->stockMovements()->create([
                        'type' => 'in',
                        'quantity' => $stock,
                        'stock_before' => 0,
                        'stock_after' => $stock,
                        'description' => 'Stok awal',
                        'user_id' => $userId,
                    ]);
                }
            }
        }
    }
}
