<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        Product::create([
            'category_id' => 1,
            'name' => 'Coca Cola',
            'barcode' => '111',
            'cost_price' => 0.5,
            'price' => 1,
            'qty' => 100,
        ]);
    }
}