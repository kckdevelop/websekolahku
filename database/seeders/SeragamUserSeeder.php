<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SeragamUserSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'seragam@smkmuh1bantul.sch.id'],
            [
                'name'     => 'Petugas Pemesanan Seragam',
                'password' => Hash::make('seragam123'),
                'role'     => 'petugas_seragam',
            ]
        );
    }
}

