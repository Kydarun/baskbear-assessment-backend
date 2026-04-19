<?php

namespace App\Filament\Resources\ModifierGroups\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use App\Helpers\Filament\TranslationHelper;

class ModifierGroupForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('min_selections')
                    ->required()
                    ->numeric()
                    ->default(0),
                TextInput::make('max_selections')
                    ->required()
                    ->numeric()
                    ->default(1),
                TranslationHelper::make(fn ($locale) => [
                    TextInput::make("$locale.name")
                        ->label("Name (" . strtoupper($locale) . ")")
                        ->required(),
                ]),
            ]);
    }
}
