<?php

namespace App\Filament\Resources\Orders\Schemas;

use App\Models\Order;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class OrderInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('user.name')
                    ->label('User'),
                TextEntry::make('outlet.name')
                    ->label('Outlet'),
                TextEntry::make('voucher.id')
                    ->label('Voucher')
                    ->placeholder('-'),
                TextEntry::make('discount.id')
                    ->label('Discount')
                    ->placeholder('-'),
                TextEntry::make('order_type')
                    ->badge(),
                TextEntry::make('deliveryAddress.id')
                    ->label('Delivery address')
                    ->placeholder('-'),
                TextEntry::make('delivery_fee')
                    ->numeric(),
                TextEntry::make('currency_code'),
                TextEntry::make('total_amount')
                    ->numeric(),
                TextEntry::make('notes')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('status')
                    ->badge(),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('deleted_at')
                    ->dateTime()
                    ->visible(fn (Order $record): bool => $record->trashed()),
            ]);
    }
}
