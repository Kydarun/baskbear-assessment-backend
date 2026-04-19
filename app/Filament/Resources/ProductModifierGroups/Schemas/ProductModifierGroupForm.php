<?php

namespace App\Filament\Resources\ProductModifierGroups\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ProductModifierGroupForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('product_id')
                    ->relationship('product', 'sku')
                    ->required()
                    ->searchable(),
                Select::make('modifier_group_id')
                    ->relationship('group', 'id')
                    ->required()
                    ->searchable(),
            ]);
    }
}
