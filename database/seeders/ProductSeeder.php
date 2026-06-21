<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        Product::create([
            'name' => 'Indomie Goreng',
            'sku' => 'PRD001',
            'cost_price' => 2500,
            'selling_price' => 3500,
            'unit' => 'pcs',
        ]);

        Product::create([
            'name' => 'Aqua 600ml',
            'sku' => 'PRD002',
            'cost_price' => 2000,
            'selling_price' => 3000,
            'unit' => 'botol',
        ]);

        Product::create([
            'name' => 'Teh Botol',
            'sku' => 'PRD003',
            'cost_price' => 3000,
            'selling_price' => 4500,
            'unit' => 'botol',
        ]);

        Product::create([
            'name' => 'Beras Ramos 5Kg',
            'sku' => 'PRD004',
            'cost_price' => 60000,
            'selling_price' => 70000,
            'unit' => 'sak',
        ]);

        Product::create([
            'name' => 'Gula Pasir 1Kg',
            'sku' => 'PRD005',
            'cost_price' => 14000,
            'selling_price' => 17000,
            'unit' => 'pcs',
        ]);
    }
}