<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Seed a small demo catalogue of products.
     */
    public function run(): void
    {
        $categories = Category::pluck('id', 'name');

        $products = [
            ['category' => 'Makanan', 'code' => 'BRG-001', 'name' => 'Indomie Goreng', 'buy' => 2500, 'sell' => 3500, 'stock' => 120, 'min' => 20],
            ['category' => 'Makanan', 'code' => 'BRG-002', 'name' => 'Roti Tawar Sari Roti', 'buy' => 12000, 'sell' => 15000, 'stock' => 25, 'min' => 10],
            ['category' => 'Makanan', 'code' => 'BRG-003', 'name' => 'Biskuit Cokelat Roma', 'buy' => 8000, 'sell' => 10000, 'stock' => 40, 'min' => 10],
            ['category' => 'Minuman', 'code' => 'BRG-004', 'name' => 'Air Mineral Aqua 600ml', 'buy' => 2500, 'sell' => 4000, 'stock' => 200, 'min' => 30],
            ['category' => 'Minuman', 'code' => 'BRG-005', 'name' => 'Teh Botol Sosro 450ml', 'buy' => 3500, 'sell' => 5000, 'stock' => 60, 'min' => 15],
            ['category' => 'Minuman', 'code' => 'BRG-006', 'name' => 'Kopi Kapal Api Sachet', 'buy' => 1200, 'sell' => 2000, 'stock' => 150, 'min' => 25],
            ['category' => 'Sembako', 'code' => 'BRG-007', 'name' => 'Beras Premium 5kg', 'buy' => 65000, 'sell' => 72000, 'stock' => 18, 'min' => 5],
            ['category' => 'Sembako', 'code' => 'BRG-008', 'name' => 'Gula Pasir 1kg', 'buy' => 14000, 'sell' => 17000, 'stock' => 12, 'min' => 8],
            ['category' => 'Sembako', 'code' => 'BRG-009', 'name' => 'Minyak Goreng 1L', 'buy' => 17000, 'sell' => 19500, 'stock' => 9, 'min' => 10],
            ['category' => 'Alat Tulis', 'code' => 'BRG-010', 'name' => 'Pulpen Standard AE7', 'buy' => 2000, 'sell' => 3000, 'stock' => 80, 'min' => 15],
            ['category' => 'Alat Tulis', 'code' => 'BRG-011', 'name' => 'Buku Tulis 38 Lembar', 'buy' => 3000, 'sell' => 4500, 'stock' => 5, 'min' => 10],
            ['category' => 'Kebersihan', 'code' => 'BRG-012', 'name' => 'Sabun Mandi Lifebuoy', 'buy' => 3500, 'sell' => 5000, 'stock' => 30, 'min' => 10],
            ['category' => 'Kebersihan', 'code' => 'BRG-013', 'name' => 'Deterjen Rinso 800g', 'buy' => 18000, 'sell' => 21000, 'stock' => 4, 'min' => 6],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(
                ['product_code' => $product['code']],
                [
                    'category_id' => $categories[$product['category']],
                    'name' => $product['name'],
                    'buy_price' => $product['buy'],
                    'sell_price' => $product['sell'],
                    'stock' => $product['stock'],
                    'min_stock' => $product['min'],
                ],
            );
        }
    }
}
