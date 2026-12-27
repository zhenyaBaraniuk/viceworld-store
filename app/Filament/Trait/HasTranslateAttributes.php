<?php

namespace App\Filament\Trait;

use Astrotomic\Translatable\Translatable;

/** @mixin Translatable */
trait HasTranslateAttributes
{
    public function translated(string $attribute): ?string
    {
        return $this->translate(app()->getLocale(), true)?->getAttribute($attribute);
    }
}
