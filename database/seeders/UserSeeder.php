<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@gmail.com',
            'password' => '123456',
            'status' => true,
        ]);

        $cashier = User::create([
            'name' => 'Cashier',
            'email' => 'cashier@gmail.com',
            'password' => '123456',
            'status' => true,
        ]);

        // 👉 assign roles (IMPORTANT)
        $admin->roles()->attach(1);   // Admin role id
        $cashier->roles()->attach(2); // Cashier role id
    }
}