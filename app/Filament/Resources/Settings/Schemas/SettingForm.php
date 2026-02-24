<?php

namespace App\Filament\Resources\Settings\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Hidden;

class SettingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('value')
                    ->label('Theme Color')
                    ->options([
                        'blue'  => 'Blue',
                        'green' => 'Green',
                        'red'   => 'Red',
                    ])
                    ->required(),

                Hidden::make('key')
                    ->default('theme_color'),
            ]);
    }
}