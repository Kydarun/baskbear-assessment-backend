<?php

namespace App\Filament\Resources\OrderItems\Schemas;

use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class OrderItemForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('order_id')
                    ->relationship('order', 'order_number')
                    ->required()
                    ->searchable(),
                Select::make('product_id')
                    ->relationship('product', 'sku')
                    ->required()
                    ->searchable(),
                TextInput::make('quantity')
                    ->numeric()
                    ->required()
                    ->default(1),
                TextInput::make('price')
                    ->numeric()
                    ->required()
                    ->prefix('$'),
                KeyValue::make('options')
                    ->nullable(),
            ]);
    }
}
