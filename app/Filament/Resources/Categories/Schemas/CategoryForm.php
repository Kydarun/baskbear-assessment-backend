<?php

namespace App\Filament\Resources\Categories\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;
use App\Helpers\Filament\TranslationHelper;

class CategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('General Information')
                    ->schema([
                        TextInput::make('slug')
                            ->required()
                            ->unique(ignorable: fn ($record) => $record),
                        FileUpload::make('image')
                            ->image()
                            ->directory('categories'),
                    ]),
                TranslationHelper::make(fn ($locale) => [
                    TextInput::make("$locale.name")
                        ->label("Name (" . strtoupper($locale) . ")")
                        ->required(),
                    Textarea::make("$locale.description")
                        ->label("Description (" . strtoupper($locale) . ")"),
                ]),
            ]);
    }
}
