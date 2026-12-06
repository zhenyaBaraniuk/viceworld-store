<?php

namespace App\Enums\Order;

use Filament\Support\Contracts\HasLabel;
use Illuminate\Contracts\Support\Htmlable;

enum DeliveryMethod: string implements HasLabel
{
    case NOVA_POST = 'nova_post';
    case PICKUP = 'pickup';

    public function getLabel(): string|Htmlable|null
    {
        return match ($this) {
            self::NOVA_POST => 'Нова пошта',
            self::PICKUP => 'Самовивіз',
        };
    }
}
