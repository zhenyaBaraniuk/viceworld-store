<?php

use App\Providers\AppServiceProvider;
use App\Providers\Filament\AdminPanelProvider;
use App\Providers\NovaPostProvider;
use App\Providers\PexelsServiceProvider;

return [
    AppServiceProvider::class,
    AdminPanelProvider::class,
    NovaPostProvider::class,
    PexelsServiceProvider::class,
];
