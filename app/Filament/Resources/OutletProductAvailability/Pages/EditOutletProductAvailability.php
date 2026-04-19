<?php

namespace App\Filament\Resources\OutletProductAvailability\Pages;

use App\Filament\Resources\OutletProductAvailability\OutletProductAvailabilityResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditOutletProductAvailability extends EditRecord
{
    protected static string $resource = OutletProductAvailabilityResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
