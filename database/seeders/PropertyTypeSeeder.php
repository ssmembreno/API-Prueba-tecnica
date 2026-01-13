<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PropertyType;

class PropertyTypeSeeder extends Seeder
{
    public function run(): void
    {
        PropertyType::insert([
            ['name' => 'Piso'],
            ['name' => 'Chalet'],
            ['name' => 'Local'],
        ]);
    }
}
