<?php

namespace App\Filament\Resources\Orders\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class OrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('user_id')
                    ->relationship('user', 'name')
                    ->required(),
                Select::make('outlet_id')
                    ->relationship('outlet', 'name')
                    ->required(),
                Select::make('voucher_id')
                    ->relationship('voucher', 'code')
                    ->searchable(),
                Select::make('discount_id')
                    ->relationship('discount', 'name')
                    ->searchable(),
                Select::make('order_type')
                    ->options(['delivery' => 'Delivery', 'pickup' => 'Pickup', 'dine_in' => 'Dine in'])
                    ->default('delivery')
                    ->required(),
                Select::make('delivery_address_id')
                    ->relationship('deliveryAddress', 'label')
                    ->searchable(),
                TextInput::make('delivery_fee')
                    ->required()
                    ->numeric()
                    ->default(0.0),
                TextInput::make('currency_code')
                    ->required()
                    ->default('MYR'),
                TextInput::make('total_amount')
                    ->required()
                    ->numeric(),
                Textarea::make('notes')
                    ->columnSpanFull(),
                Select::make('status')
                    ->options([
            'pending' => 'Pending',
            'preparing' => 'Preparing',
            'ready' => 'Ready',
            'out_for_delivery' => 'Out for delivery',
            'completed' => 'Completed',
            'cancelled' => 'Cancelled',
        ])
                    ->default('pending')
                    ->required(),
            ]);
    }
}
