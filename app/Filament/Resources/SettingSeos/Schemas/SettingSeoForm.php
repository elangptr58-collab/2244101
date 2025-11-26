<?php

namespace App\Filament\Resources\SettingSeos\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class SettingSeoForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('id'),
                TextInput::make('meta_title'),
                TextInput::make('meta_description'),
                TextInput::make('meta_keywords'),
                TextInput::make('robots'),
            ]);
    }
}
