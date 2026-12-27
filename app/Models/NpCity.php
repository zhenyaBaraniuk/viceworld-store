<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'ref',
    'name',
    'type_name',
    'area_ref',
    'is_active',
])]
class NpCity extends Model
{
    public function warehouses(): HasMany
    {
        return $this->hasMany(NpWarehouse::class, 'city_ref', 'ref');
    }

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }
}
