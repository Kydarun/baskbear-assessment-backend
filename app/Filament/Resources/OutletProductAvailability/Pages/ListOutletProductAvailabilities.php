<?php

namespace App\Filament\Resources\OutletProductAvailability\Pages;

use App\Filament\Resources\OutletProductAvailability\OutletProductAvailabilityResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListOutletProductAvailabilities extends ListRecords
{
    protected static string $resource = OutletProductAvailabilityResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
