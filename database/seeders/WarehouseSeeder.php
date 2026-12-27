<?php

namespace Database\Seeders;

use App\Models\Warehouse;
use Illuminate\Database\Seeder;

class WarehouseSeeder extends Seeder
{
    public function run(): void
    {
        Warehouse::query()->firstOrCreate(
            ['code' => 'KYIV-01'],
            ['name' => 'Київ', 'is_active' => true]
        );

        Warehouse::query()->firstOrCreate(
            ['code' => 'LVIV-01'],
            ['name' => 'Львів', 'is_active' => true]
        );
    }
}
