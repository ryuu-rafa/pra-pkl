<?php

namespace Database\Seeders;

use App\Models\Peralatan;
use Illuminate\Database\Seeder;

class PeralatanSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['nama_barang' => 'Laptop Asus', 'kategori_barang' => 'Laptop', 'stok' => 10, 'kondisi_barang' => 'Baik'],
            ['nama_barang' => 'Mouse Logitech', 'kategori_barang' => 'Aksesoris', 'stok' => 15, 'kondisi_barang' => 'Baik'],
            ['nama_barang' => 'Keyboard Mechanical', 'kategori_barang' => 'Aksesoris', 'stok' => 8, 'kondisi_barang' => 'Baik'],
        ];

        foreach ($items as $item) {
            Peralatan::create($item);
        }
    }
}
