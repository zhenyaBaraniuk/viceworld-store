<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class NpCity extends Model
{
    protected $fillable = [
        'ref',
        'name',
        'type_name',
        'area_ref',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function warehouses(): HasMany
    {
        return $this->hasMany(NpWarehouse::class, 'city_ref', 'ref');
    }
}
