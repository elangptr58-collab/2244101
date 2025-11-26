<?php

namespace App\Filament\Resources\CategoryBlogs\Schemas;

use Filament\Forms;
use Filament\Schemas\Schema;

class CategoryBlogForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->schema([
            Forms\Components\TextInput::make('name')
                ->label('Category Name')
                ->required()
                ->maxLength(150),

            Forms\Components\Textarea::make('description')
                ->label('Description')
                ->nullable(), // <- hanya satu nullable, baris kedua dihapus
                Forms\Components\Toggle::make('is_active')
                ->label('Active')
                ->default(true)
        ]);
    }
}
