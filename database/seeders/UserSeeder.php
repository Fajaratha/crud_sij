<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // ADMIN
        User::create([
            'name' => 'Admin',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('123456'),
            'role' => 'admin'
        ]);

        // PRAJURIT
        User::create([
            'name' => 'Prajurit',
            'email' => 'prajurit@gmail.com',
            'password' => Hash::make('123456'),
            'role' => 'prajurit'
        ]);
    }
}