<?php

namespace Database\Seeders;

use App\Models\ProductVariant;
use App\Models\Warehouse;
use App\Models\WarehouseStock;
use Illuminate\Database\Seeder;

class WarehouseStockSeeder extends Seeder
{
    public function run(): void
    {
        $warehouses = Warehouse::all();

        ProductVariant::all()->each(function (ProductVariant $productVariant) use ($warehouses): void {
            foreach ($warehouses as $warehouse) {
                WarehouseStock::query()->firstOrCreate(
                    ['warehouse_id' => $warehouse->id, 'product_variant_id' => $productVariant->id],
                    ['quantity' => fake()->numberBetween(1, 100)]
                );
            }
        });
    }
}
