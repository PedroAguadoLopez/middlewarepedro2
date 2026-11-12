<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Director Admin',
            'email' => 'admin@resort.com',
            'password' => Hash::make('12345678'),
            'is_admin' => true,
            'age' => 35,
        ]);

        User::create([
            'name' => 'Cliente Adulto',
            'email' => 'adulto@resort.com',
            'password' => Hash::make('12345678'),
            'is_admin' => false,
            'age' => 25,
        ]);

        User::create([
            'name' => 'Cliente Menor',
            'email' => 'menor@resort.com',
            'password' => Hash::make('12345678'),
            'is_admin' => false,
            'age' => 16,
        ]);
    }
}