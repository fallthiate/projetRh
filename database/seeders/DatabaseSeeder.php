<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        User::truncate();

        User::create([
            'name' => 'Admin',
            'email' => 'admin@supdeco.com',
            'password' => Hash::make('passer123'),
            'role' => 'ADMIN',
        ]);

        User::create([
            'name' => 'Manager',
            'email' => 'manager@supdeco.com',
            'password' => Hash::make('passer123'),
            'role' => 'MANAGER',
        ]);

        User::create([
            'name' => 'Employe Test',
            'email' => 'employee@supdeco.com',
            'password' => Hash::make('passer123'),
            'role' => 'EMPLOYEE',
        ]);
    }
}
