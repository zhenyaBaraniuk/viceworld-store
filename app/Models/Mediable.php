<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Attributes\WithoutTimestamps;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Relations\MorphPivot;

#[Fillable([
    'collection',
    'order',
])]
#[Table(name: 'mediables')]
#[WithoutTimestamps]
class Mediable extends MorphPivot
{
    use HasUlids;
}
