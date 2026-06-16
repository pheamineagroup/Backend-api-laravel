<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        Role::create([
            'name' => 'Admin',
            'code' => 'admin',
            'status' => true,
        ]);

        Role::create([
            'name' => 'Cashier',
            'code' => 'cashier',
            'status' => true,
        ]);
    }
}