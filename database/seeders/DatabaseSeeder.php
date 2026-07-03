<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(ParfumSeeder::class);

        User::firstOrCreate(
            ['email' => 'admin@parfum.com'],
            [
                'name' => 'Admin Parfum',
                'password' => Hash::make('admin123'),
            ]
        );
    }
}
