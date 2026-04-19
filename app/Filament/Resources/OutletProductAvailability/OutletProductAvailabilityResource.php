<?php

namespace App\Filament\Resources\OutletProductAvailability;

use App\Filament\Resources\OutletProductAvailability\Pages\CreateOutletProductAvailability;
use App\Filament\Resources\OutletProductAvailability\Pages\EditOutletProductAvailability;
use App\Filament\Resources\OutletProductAvailability\Pages\ListOutletProductAvailabilities;
use App\Filament\Resources\OutletProductAvailability\Schemas\OutletProductAvailabilityForm;
use App\Filament\Resources\OutletProductAvailability\Tables\OutletProductAvailabilitiesTable;
use App\Models\OutletProductAvailability;
use BackedEnum;
use UnitEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class OutletProductAvailabilityResource extends Resource
{
    protected static ?string $model = OutletProductAvailability::class;

    protected static string|UnitEnum|null $navigationGroup = 'Product Management';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCheckCircle;

    public static function form(Schema $schema): Schema
    {
        return OutletProductAvailabilityForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return OutletProductAvailabilitiesTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListOutletProductAvailabilities::route('/'),
            'create' => CreateOutletProductAvailability::route('/create'),
            'edit' => EditOutletProductAvailability::route('/{record}/edit'),
        ];
    }
}
