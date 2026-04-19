<?php

namespace App\Filament\Resources\ProductModifierGroups;

use App\Filament\Resources\ProductModifierGroups\Pages\CreateProductModifierGroup;
use App\Filament\Resources\ProductModifierGroups\Pages\EditProductModifierGroup;
use App\Filament\Resources\ProductModifierGroups\Pages\ListProductModifierGroups;
use App\Filament\Resources\ProductModifierGroups\Pages\ViewProductModifierGroup;
use App\Filament\Resources\ProductModifierGroups\Schemas\ProductModifierGroupForm;
use App\Filament\Resources\ProductModifierGroups\Schemas\ProductModifierGroupInfolist;
use App\Filament\Resources\ProductModifierGroups\Tables\ProductModifierGroupsTable;
use App\Models\ProductModifierGroup;
use BackedEnum;
use UnitEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ProductModifierGroupResource extends Resource
{
    protected static ?string $model = ProductModifierGroup::class;
    protected static string|UnitEnum|null $navigationGroup = 'Product Management';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return ProductModifierGroupForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return ProductModifierGroupInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ProductModifierGroupsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListProductModifierGroups::route('/'),
            'create' => CreateProductModifierGroup::route('/create'),
            'view' => ViewProductModifierGroup::route('/{record}'),
            'edit' => EditProductModifierGroup::route('/{record}/edit'),
        ];
    }
}
