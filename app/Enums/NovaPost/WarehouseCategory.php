<?php

namespace App\Enums\NovaPost;

use Filament\Support\Contracts\HasLabel;
use Illuminate\Contracts\Support\Htmlable;

enum WarehouseCategory: string implements HasLabel
{
    case BRANCH = 'Branch';
    case POSTOMAT = 'Postomat';
    case STORE = 'Store';
    case DROP_OFF = 'DropOff';
    case FULFILLMENT = 'Fulfillment';
    case OTHER_OPERATING = 'OtherOperating';

    public function getLabel(): string|Htmlable|null
    {
        return match ($this) {
            self::BRANCH => 'Відділення',
            self::POSTOMAT => 'Поштомат',
            self::STORE => 'Пункт приймання-видачі',
            self::DROP_OFF => 'Пункт у магазині',
            self::FULFILLMENT => 'Склад фулфілменту',
            self::OTHER_OPERATING => 'Службовий склад',
        };
    }
}
