<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\User::create([
            'name' => 'Administrator',
            'email' => 'admin@gmail.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'phone' => '08123456789',
        ]);

        \App\Models\User::create([
            'name' => 'Kasir 1',
            'email' => 'kasir@gmail.com',
            'password' => bcrypt('password'),
            'role' => 'kasir',
            'phone' => '08987654321',
        ]);
    }
}
