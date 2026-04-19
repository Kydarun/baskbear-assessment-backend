<?php

namespace App\Filament\Resources\Modifiers\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use App\Helpers\Filament\TranslationHelper;

class ModifierForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('modifier_group_id')
                    ->relationship('group', 'id')
                    ->required()
                    ->searchable(),
                TextInput::make('price_adjustment')
                    ->required()
                    ->numeric()
                    ->default(0.0),
                TranslationHelper::make(fn ($locale) => [
                    TextInput::make("$locale.name")
                        ->label("Name (" . strtoupper($locale) . ")")
                        ->required(),
                ]),
            ]);
    }
}
