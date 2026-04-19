<?php

namespace App\Filament\Resources\OutletProductAvailability\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class OutletProductAvailabilityForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('outlet_id')
                    ->relationship('outlet', 'name')
                    ->required()
                    ->searchable(),
                Select::make('product_id')
                    ->relationship('product', 'sku')
                    ->required()
                    ->searchable(),
                Toggle::make('is_available')
                    ->label('Is Available')
                    ->default(false),
            ]);
    }
}
