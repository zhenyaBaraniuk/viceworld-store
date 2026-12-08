<?php

namespace App\Enums\NovaPost;

use Filament\Support\Contracts\HasLabel;
use Illuminate\Contracts\Support\Htmlable;

enum PostomatType: string implements HasLabel
{
    case FULL_DAY = 'FullDayService';
    case PART_TIME = 'PartTime';
    case RESIDENT_ENTRANCE = 'ForResidentsOfEntrance';
    case PRIVATE = 'Private';
    case LIMITED = 'LimitedAccess';

    public function getLabel(): string|Htmlable|null
    {
        return match ($this) {
            self::FULL_DAY => 'Доступний 24/7',
            self::PART_TIME => 'Не цілодобово',
            self::RESIDENT_ENTRANCE => "Для мешканців під'їзду",
            self::PRIVATE => 'Приватний',
            self::LIMITED => 'З обмеженим доступом',
        };
    }
}
