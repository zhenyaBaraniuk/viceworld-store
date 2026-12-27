<?php

namespace App\Models;

use App\Enums\NovaPost\PostomatType;
use App\Enums\NovaPost\WarehouseCategory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'ref',
    'city_ref',
    'name',
    'number',
    'category',
    'postomat_type',
    'status',
])]
class NpWarehouse extends Model
{
    public function city(): BelongsTo
    {
        return $this->belongsTo(NpCity::class, 'city_ref', 'ref');
    }

    protected function casts(): array
    {
        return [
            'category' => WarehouseCategory::class,
            'postomat_type' => PostomatType::class,
        ];
    }
}
