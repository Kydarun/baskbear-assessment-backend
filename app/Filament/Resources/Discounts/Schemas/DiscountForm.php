<?php

namespace App\Filament\Resources\Discounts\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use App\Helpers\Filament\TranslationHelper;

class DiscountForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('type')
                    ->options(['fixed_amount' => 'Fixed amount', 'percentage' => 'Percentage'])
                    ->required(),
                TextInput::make('value')
                    ->required()
                    ->numeric(),
                TextInput::make('min_spend')
                    ->numeric(),
                DateTimePicker::make('starts_at'),
                DateTimePicker::make('expires_at'),
                Toggle::make('is_active')
                    ->required(),
                TranslationHelper::make(fn ($locale) => [
                    TextInput::make("$locale.name")
                        ->label("Name (" . strtoupper($locale) . ")")
                        ->required(),
                ]),
            ]);
    }
}
