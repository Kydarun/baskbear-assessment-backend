<?php

namespace App\Filament\Resources\Outlets\Pages;

use App\Filament\Resources\Outlets\OutletResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;
use App\Traits\Filament\HasTranslatableEditRecord;
use Illuminate\Support\Facades\DB;

class EditOutlet extends EditRecord
{
    use HasTranslatableEditRecord {
        mutateFormDataBeforeFill as mutateFormDataBeforeFillTranslations;
    }

    protected static string $resource = OutletResource::class;

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $data = $this->mutateFormDataBeforeFillTranslations($data);

        $data['latitude'] = $this->record->latitude;
        $data['longitude'] = $this->record->longitude;

        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        if (isset($data['latitude']) && isset($data['longitude'])) {
            $data['coordinates'] = DB::raw("ST_PointFromText('POINT({$data['longitude']} {$data['latitude']})')");
            unset($data['latitude'], $data['longitude']);
        }

        return $data;
    }

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
