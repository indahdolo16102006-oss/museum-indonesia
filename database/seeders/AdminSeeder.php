<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@museum.com'],
            [
                'name' => 'Administrator Museum',
                'username' => 'indah',
                'password' => Hash::make('indah123'),
            ]
        );
    }
}
