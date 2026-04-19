<?php

namespace App\Filament\Resources\Products\Schemas;

use App\Models\Product;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use App\Helpers\Filament\TranslationHelper;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('General Information')
                    ->schema([
                        TextInput::make('sku')
                            ->required()
                            ->unique(ignorable: fn ($record) => $record),
                        Toggle::make('is_active')
                            ->default(true),
                    ]),
                Section::make('Relationships')
                    ->schema([
                        Select::make('categories')
                            ->relationship('categories', 'slug')
                            ->multiple()
                            ->searchable()
                            ->preload(),
                        Select::make('modifierGroups')
                            ->relationship('modifierGroups', 'id')
                            ->multiple()
                            ->searchable()
                            ->preload(),
                    ]),
                TranslationHelper::make(fn ($locale) => [
                    TextInput::make("$locale.name")
                        ->label("Name (" . strtoupper($locale) . ")")
                        ->required(),
                    Textarea::make("$locale.description")
                        ->label("Description (" . strtoupper($locale) . ")"),
                ]),
            ]);
    }
}
