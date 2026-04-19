<?php

namespace App\Filament\Resources\ProductModifierGroups\Pages;

use App\Filament\Resources\ProductModifierGroups\ProductModifierGroupResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListProductModifierGroups extends ListRecords
{
    protected static string $resource = ProductModifierGroupResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
