<?php

namespace App\Filament\Resources\ProductModifierGroups\Pages;

use App\Filament\Resources\ProductModifierGroups\ProductModifierGroupResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewProductModifierGroup extends ViewRecord
{
    protected static string $resource = ProductModifierGroupResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
