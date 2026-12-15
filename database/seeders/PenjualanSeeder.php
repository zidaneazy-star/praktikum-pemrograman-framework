<?php

namespace Database\Seeders;

use App\Models\Penjualan;
use Illuminate\Database\Seeder;

class PenjualanSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'id' => 1,
                'name' => 'Water Gun',
                'code' => 'TOY#WG01',
                'category' => 'Water Games',
                'price' => 100,
                'stock_count' => 1000,
                'created_at' => '2024-11-24 15:45:40',
                'updated_at' => null,
            ],
            [
                'id' => 2,
                'name' => 'Word Puzzles',
                'code' => 'TOY#PZ01',
                'category' => 'Puzzles',
                'price' => 200,
                'stock_count' => 200,
                'created_at' => '2024-11-24 15:45:41',
                'updated_at' => null,
            ],
            [
                'id' => 3,
                'name' => 'Basket Ball',
                'code' => 'TOY#BB01',
                'category' => 'Outdoor Toys',
                'price' => 2000,
                'stock_count' => 500,
                'created_at' => '2024-11-24 15:45:42',
                'updated_at' => null,
            ],
        ];

        foreach ($data as $row) {
            Penjualan::create($row);
        }
    }
}
