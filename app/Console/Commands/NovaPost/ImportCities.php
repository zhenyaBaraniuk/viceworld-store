<?php

namespace App\Console\Commands\NovaPost;

use App\Models\NpCity;
use App\Services\NovaPost\NovaPostService;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Arr;

#[Description('Command to import cities from api data')]
#[Signature('np:sync-cities')]
class ImportCities extends Command
{
    private const int INACTIVE_AFTER_DAYS = 3;

    private const int PAGE_LIMIT = 500;

    public function handle(NovaPostService $service): int
    {
        $page = 1;

        do {
            $data = $service->fetchCityPage($page, self::PAGE_LIMIT);

            $this->syncCities($data);

            $page++;
        } while (count($data) === self::PAGE_LIMIT);

        NpCity::query()->where('updated_at', '<', now()->subDays(self::INACTIVE_AFTER_DAYS))->update(['is_active' => false]);

        return self::SUCCESS;
    }

    protected function syncCities(array $data): void
    {
        $rows = collect($data)
            ->filter(fn (array $city) => ! empty($city['Ref']) && ! empty($city['Description']))
            ->map(fn (array $city) => [
                'ref' => Arr::get($city, 'Ref'),
                'name' => Arr::get($city, 'Description'),
                'type_name' => Arr::get($city, 'SettlementTypeDescription'),
                'area_ref' => Arr::get($city, 'Area'),
                'is_active' => true,
            ])
            ->values()
            ->all();

        NpCity::query()->upsert($rows, ['ref'], ['name', 'type_name', 'area_ref', 'is_active']);
    }
}
