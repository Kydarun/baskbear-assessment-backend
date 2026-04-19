<?php

namespace App\Filament\Resources\Vouchers\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;
use App\Helpers\Filament\TranslationHelper;

class VoucherForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('country_id')
                    ->relationship('country', 'name')
                    ->required(),
                TextInput::make('code')
                    ->required(),
                Select::make('type')
                    ->options(['fixed_amount' => 'Fixed amount', 'percentage' => 'Percentage'])
                    ->required(),
                TextInput::make('value')
                    ->required()
                    ->numeric(),
                TextInput::make('min_spend')
                    ->numeric(),
                TextInput::make('max_discount')
                    ->numeric(),
                TextInput::make('usage_limit')
                    ->numeric(),
                DateTimePicker::make('starts_at'),
                DateTimePicker::make('expires_at'),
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
