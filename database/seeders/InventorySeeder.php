<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Inventory;

class InventorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [

            // Jakarta
            [
                'branch_id' => 1,
                'product_id' => 1,
                'stock' => 150,
                'min_stock' => 20,
            ],
            [
                'branch_id' => 1,
                'product_id' => 2,
                'stock' => 80,
                'min_stock' => 20,
            ],
            [
                'branch_id' => 1,
                'product_id' => 3,
                'stock' => 10,
                'min_stock' => 20,
            ],

            // Bandung
            [
                'branch_id' => 2,
                'product_id' => 1,
                'stock' => 120,
                'min_stock' => 20,
            ],
            [
                'branch_id' => 2,
                'product_id' => 2,
                'stock' => 15,
                'min_stock' => 20,
            ],
            [
                'branch_id' => 2,
                'product_id' => 3,
                'stock' => 60,
                'min_stock' => 20,
            ],

            // Surabaya
            [
                'branch_id' => 3,
                'product_id' => 1,
                'stock' => 200,
                'min_stock' => 20,
            ],
            [
                'branch_id' => 3,
                'product_id' => 4,
                'stock' => 40,
                'min_stock' => 10,
            ],

            // Medan
            [
                'branch_id' => 4,
                'product_id' => 5,
                'stock' => 8,
                'min_stock' => 10,
            ],

            // Makassar
            [
                'branch_id' => 5,
                'product_id' => 2,
                'stock' => 90,
                'min_stock' => 20,
            ],

        ];

        foreach ($data as $inventory) {
            Inventory::create($inventory);
        }
    }
}
