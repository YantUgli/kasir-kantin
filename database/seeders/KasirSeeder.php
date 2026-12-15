<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class KasirSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'kasir@kantin.com'],
            [
                'name' => 'Kasir Kantin',
                'password' => Hash::make('kasir12345'),
            ]
        );
    }
}
