<?php

namespace App\Filament\Resources\Banners\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;

class BannerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required(),

                TextInput::make('subtitle'),

                FileUpload::make('image_url')
                    ->image()
                    ->required(),

                TextInput::make('link_url')
                    ->url(),

                Select::make('position')
                    ->label('Position')
                    ->options([
                        'top' => 'Top',
                        'sidebar' => 'Sidebar',
                        'footer' => 'Footer',
                        'popup' => 'Popup',
                    ])
                    ->required()
                    ->default('top'),

                TextInput::make('order_index')
                    ->required()
                    ->numeric()
                    ->default(0),

                Toggle::make('is_active')
                    ->required(),

                DateTimePicker::make('start_date'),

                DateTimePicker::make('end_date'),


       ]);
    }
}
