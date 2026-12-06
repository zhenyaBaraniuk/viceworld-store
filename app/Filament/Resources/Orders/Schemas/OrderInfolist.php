<?php

namespace App\Filament\Resources\Orders\Schemas;

use App\Enums\Order\DeliveryMethod;
use App\Models\Order;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class OrderInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('customer.full_name')
                    ->placeholder('-'),

                TextEntry::make('payment.external_id')
                    ->placeholder('-'),

                TextEntry::make('order_number'),

                TextEntry::make('status')
                    ->badge(),

                TextEntry::make('total_amount')
                    ->numeric(),

                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),

                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),

                Section::make('Адреса доставки')
                    ->columnSpanFull()
                    ->visible(fn (Order $order) => $order->delivery_method === DeliveryMethod::NOVA_POST)
                    ->schema([
                        TextEntry::make('shipping_address.city')
                            ->label('Місто'),

                        TextEntry::make('shipping_address.warehouse')
                            ->label('Відділення'),

                        TextEntry::make('shipping_address.warehouse_number')
                            ->label('Номер відділення'),
                    ]),
            ]);
    }
}
