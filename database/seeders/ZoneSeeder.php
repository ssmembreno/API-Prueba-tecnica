<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Zone;

class ZoneSeeder extends Seeder
{
    public function run(): void
    {
        Zone::insert([
            ['type' => 'neighborhood', 'name' => 'Centro'],
            ['type' => 'district', 'name' => 'Salamanca'],
            ['type' => 'municipality', 'name' => 'Madrid'],
            ['type' => 'region', 'name' => 'Comunidad Valenciana'],
            ['type' => 'location', 'name' => 'Valencia'],
        ]);
    }
}
