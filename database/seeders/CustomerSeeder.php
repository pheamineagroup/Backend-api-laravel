<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Customer;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        Customer::create([
            'name' => 'Walk-in Customer',
            'phone' => '000000000',
            'address' => 'N/A',
        ]);
    }
}