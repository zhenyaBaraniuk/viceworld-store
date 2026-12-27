<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'name',
    'slug',
    'description',
])]
class ProductTranslation extends Model
{
    use HasUlids;

    protected function casts(): array
    {
        return [
            'description' => 'array',
        ];
    }
}
