<?php

namespace App\Filament\Resources\ProductCategories\Schemas;

use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;

class ProductCategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('product_id')
                    ->relationship('product', 'sku')
                    ->required()
                    ->searchable(),
                Select::make('category_id')
                    ->relationship('category', 'slug')
                    ->required()
                    ->searchable(),
            ]);
    }
}
