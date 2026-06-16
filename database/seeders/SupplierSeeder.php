<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Supplier;

class SupplierSeeder extends Seeder
{
    public function run(): void
    {
        Supplier::create([
            'name' => 'Default Supplier',
            'phone' => '000000000',
            'address' => 'Phnom Penh',
        ]);
    }
}