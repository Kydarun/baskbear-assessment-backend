<?php

namespace App\Traits\Filament;

trait HasTranslatableEditRecord
{
    protected function mutateFormDataBeforeFill(array $data): array
    {
        foreach (config('translatable.locales') as $locale) {
            foreach ($this->record->translatedAttributes as $attribute) {
                $data[$locale][$attribute] = $this->record->translate($locale)?->{$attribute};
            }
        }

        return $data;
    }
}
