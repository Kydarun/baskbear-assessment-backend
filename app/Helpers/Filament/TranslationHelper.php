<?php

namespace App\Helpers\Filament;

use Filament\Schemas\Components\Tabs;

class TranslationHelper
{
    /**
     * Dynamically generate translation tabs for each defined locale.
     * 
     * @param callable $schemaCallback A callback that returns the array of components for a given locale.
     * @return Tabs
     */
    public static function make(callable $schemaCallback): Tabs
    {
        $locales = config('translatable.locales', ['en']);
        $tabs = [];

        foreach ($locales as $locale) {
            $tabs[] = Tabs\Tab::make(strtoupper($locale))
                ->schema($schemaCallback($locale));
        }

        return Tabs::make('Translations')->tabs($tabs);
    }
}
