<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Data Akun Admin
        User::create([
            'name'     => 'Admin Toko',
            'email'    => 'admin@kasir.com',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);

        // Data Akun Kasir
        User::create([
            'name'     => 'Kasir Toko',
            'email'    => 'kasir@kasir.com',
            'password' => Hash::make('password'),
            'role'     => 'kasir',
        ]);
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
    }
}
