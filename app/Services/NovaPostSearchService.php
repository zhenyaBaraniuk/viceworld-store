<?php

namespace App\Services;

use App\Enums\NovaPost\WarehouseCategory;
use App\Models\NpCity;
use App\Models\NpWarehouse;
use Illuminate\Support\Collection;

class NovaPostSearchService
{
    public function searchCities(string $query): Collection
    {
        return NpCity::query()
            ->where('is_active', '=', true)
            ->whereLike('name', "{$query}%")
            ->orderBy('name')
            ->limit(20)
            ->get(['ref', 'name']);
    }

    public function searchWarehouses(string $city, string $query): Collection
    {
        $isNumeric = ctype_digit($query);

        return NpWarehouse::query()
            ->where('city_ref', '=', $city)
            ->when($isNumeric,
                fn ($q) => $q->whereLike('number', "{$query}%"),
                fn ($q) => $q->whereLike('name', "%{$query}%"),
            )
            ->whereNotIn('category', [WarehouseCategory::FULFILLMENT, WarehouseCategory::OTHER_OPERATING])
            ->orderBy('number')
            ->limit(20)
            ->get(['ref', 'name', 'number', 'category', 'postomat_type']);
    }
}
