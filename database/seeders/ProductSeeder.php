<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            ['barcode' => '899999900001', 'name' => 'Kopi Sachet Susu', 'purchase_price' => 1500, 'selling_price' => 2500, 'stock' => 50],
            ['barcode' => '899999900002', 'name' => 'Mie Instan Goreng', 'purchase_price' => 2800, 'selling_price' => 3500, 'stock' => 40],
            ['barcode' => '899999900003', 'name' => 'Air Mineral 600ml', 'purchase_price' => 2200, 'selling_price' => 4000, 'stock' => 30],
            ['barcode' => '899999900004', 'name' => 'Roti Tawar Kupas', 'purchase_price' => 12000, 'selling_price' => 16000, 'stock' => 10],
            ['barcode' => '899999900005', 'name' => 'Teh Kotak 250ml', 'purchase_price' => 3000, 'selling_price' => 5000, 'stock' => 4], // Stok menipis untuk demo indikator merah
        ];

        foreach ($products as $p) {
            Product::create($p);
        }
    }
}
