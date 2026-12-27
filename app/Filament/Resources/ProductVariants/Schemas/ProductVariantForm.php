<?php

namespace App\Filament\Resources\ProductVariants\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ProductVariantForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('price')
                    ->required()
                    ->numeric()
                    ->step(0.01)
                    ->prefix('$'),

                TextInput::make('sku')
                    ->label('SKU')
                    ->required(),

                Select::make('attributeValues')
                    ->label('Attribute Values')
                    ->multiple()
                    ->relationship(titleAttribute: 'value')
                    ->preload()
                    ->searchable(),

                Toggle::make('is_active')
                    ->required(),
            ]);
    }
}
