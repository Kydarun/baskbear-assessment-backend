<?php

namespace App\Filament\Resources\UserAddresses\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class UserAddressInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('user.name')
                    ->label('User'),
                TextEntry::make('label')
                    ->placeholder('-'),
                TextEntry::make('address_line_1'),
                TextEntry::make('address_line_2')
                    ->placeholder('-'),
                TextEntry::make('city'),
                TextEntry::make('postcode'),
                TextEntry::make('coordinates')
                    ->placeholder('-'),
                IconEntry::make('is_default')
                    ->boolean(),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}
