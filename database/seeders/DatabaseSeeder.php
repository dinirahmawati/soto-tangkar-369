<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@sototangkar369.com'],
            [
                'name' => 'Admin Soto Tangkar 369',
                'password' => Hash::make('Admin12345'),
            ]
        );
    }
}
