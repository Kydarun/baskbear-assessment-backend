<?php

namespace App\Filament\Resources\Outlets\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use App\Helpers\Filament\TranslationHelper;

class OutletForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('country_id')
                    ->relationship('country', 'name')
                    ->required(),
                TextInput::make('phone')
                    ->tel()
                    ->required(),
                TextInput::make('latitude')
                    ->numeric()
                    ->required(),
                TextInput::make('longitude')
                    ->numeric()
                    ->required(),
                TranslationHelper::make(fn ($locale) => [
                    TextInput::make("$locale.name")
                        ->label("Name (" . strtoupper($locale) . ")")
                        ->required(),
                    TextInput::make("$locale.address")
                        ->label("Address (" . strtoupper($locale) . ")")
                        ->required(),
                ]),
            ]);
    }
}
