<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        Category::insert([
            [
                'name' => 'Food',
                'description' => 'Food category',
                'status' => true,
            ],
            [
                'name' => 'Drink',
                'description' => 'Drink category',
                'status' => true,
            ],
        ]);
    }
}