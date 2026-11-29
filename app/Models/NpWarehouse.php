<?php

namespace App\Models;

use App\Enums\NovaPost\PostomatType;
use App\Enums\NovaPost\WarehouseCategory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NpWarehouse extends Model
{
    protected $fillable = [
        'ref',
        'city_ref',
        'name',
        'number',
        'category',
        'postomat_type',
        'status',
    ];

    protected $casts = [
        'category' => WarehouseCategory::class,
        'postomat_type' => PostomatType::class,
    ];

    public function city(): BelongsTo
    {
        return $this->belongsTo(NpCity::class, 'city_ref', 'ref');
    }
}
