<?php

namespace App\Filament\Resources\Outlets\Pages;

use App\Filament\Resources\Outlets\OutletResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\DB;

class CreateOutlet extends CreateRecord
{
    protected static string $resource = OutletResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        if (isset($data['latitude']) && isset($data['longitude'])) {
            $data['coordinates'] = DB::raw("ST_PointFromText('POINT({$data['longitude']} {$data['latitude']})')");
            unset($data['latitude'], $data['longitude']);
        }

        return $data;
    }
}
