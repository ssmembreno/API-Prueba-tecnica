<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::insert([
            [
                'name' => 'Admin User',
                'email' => 'admin@test.com',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'office_id' => 1,
            ],
            [
                'name' => 'Agent Valencia',
                'email' => 'agent1@test.com',
                'password' => Hash::make('password'),
                'role' => 'agent',
                'office_id' => 1,
            ],
            [
                'name' => 'Agent Madrid',
                'email' => 'agent2@test.com',
                'password' => Hash::make('password'),
                'role' => 'agent',
                'office_id' => 2,
            ],
        ]);
    }
}
