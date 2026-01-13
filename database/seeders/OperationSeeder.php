<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Operation;

class OperationSeeder extends Seeder
{
    public function run(): void
    {
        Operation::insert([
            [
                'property_id' => 1,
                'status_id' => 1,
                'created_at' => now(),
            ],
            [
                'property_id' => 2,
                'status_id' => 2,
                'created_at' => now(),
            ],
        ]);
    }
}
