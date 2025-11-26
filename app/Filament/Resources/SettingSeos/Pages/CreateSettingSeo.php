<?php

namespace App\Filament\Resources\SettingSeos\Pages;

use App\Filament\Resources\SettingSeos\SettingSeoResource;
use Filament\Resources\Pages\CreateRecord;

class CreateSettingSeo extends CreateRecord
{
    protected static string $resource = SettingSeoResource::class;

    protected function getCreatedRedirectUrl(): string
    {
        return static::$resource::getUrl('index');
    }
}
