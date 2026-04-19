<?php

namespace App\Filament\Resources\ProductModifierGroups\Pages;

use App\Filament\Resources\ProductModifierGroups\ProductModifierGroupResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditProductModifierGroup extends EditRecord
{
    protected static string $resource = ProductModifierGroupResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
