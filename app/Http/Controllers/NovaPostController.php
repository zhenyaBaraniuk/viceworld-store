<?php

namespace App\Http\Controllers;

use App\Http\Requests\NovaPostCityRequest;
use App\Http\Requests\NovaPostWarehouseRequest;
use App\Services\NovaPostSearchService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Arr;

class NovaPostController extends Controller
{
    public function __construct(
        private readonly NovaPostSearchService $novaPostSearchService
    ) {}

    public function cities(NovaPostCityRequest $request): JsonResponse
    {
        $data = $request->validated();

        $query = trim(Arr::get($data, 'query') ?? '');

        $cities = $this->novaPostSearchService->searchCities($query);

        return response()->json($cities);
    }

    public function warehouses(NovaPostWarehouseRequest $request): JsonResponse
    {
        $data = $request->validated();

        $query = trim(Arr::get($data, 'query') ?? '');
        $cityRef = Arr::get($data, 'city_ref');

        $warehouses = $this->novaPostSearchService->searchWarehouses($cityRef, $query);

        return response()->json($warehouses);
    }
}
