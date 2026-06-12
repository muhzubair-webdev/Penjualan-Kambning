<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // Create admin user
        User::factory()->create([
            'name' => 'Administrator',
            'email' => 'admin@mbingstore.com',
            'role' => 'admin',
        ]);

        // Create sample buyer
        User::factory()->create([
            'name' => 'Pembeli Demo',
            'email' => 'pembeli@mbingstore.com',
            'role' => 'pembeli',
            'alamat' => 'Jl. Contoh No. 123, Jakarta',
            'no_telepon' => '081234567890',
        ]);

        // Seed kambing
        $this->call(KambingSeeder::class);
    }
}
