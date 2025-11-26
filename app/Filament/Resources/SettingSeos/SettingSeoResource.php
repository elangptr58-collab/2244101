<?php

namespace App\Filament\Resources\SettingSeos;

use App\Filament\Resources\SettingSeos\Pages\CreateSettingSeo;
use App\Filament\Resources\SettingSeos\Pages\EditSettingSeo;
use App\Filament\Resources\SettingSeos\Pages\ListSettingSeos;
use App\Models\SettingSeo;
use BackedEnum;
use UnitEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\FileUpload;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Filters\Filter;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;

class SettingSeoResource extends Resource
{
    protected static ?string $model = SettingSeo::class;

    protected static BackedEnum|string|null $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $recordTitleAttribute = 'meta_title';

    protected static UnitEnum|string|null $navigationGroup = 'Settings';

    protected static ?string $modelLabel = 'Setting SEO';

    protected static ?string $pluralModelLabel = 'Setting SEO';

    protected static ?string $navigationLabel = 'SEO Settings';

    public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            TextInput::make('meta_title')
                ->label('Meta Title')
                ->required()
                ->maxLength(60)
                ->helperText('Recommended: 50-60 characters'),

            Textarea::make('meta_description')
                ->label('Meta Description')
                ->required()
                ->maxLength(160)
                ->rows(3)
                ->helperText('Recommended: 150-160 characters'),

            TextInput::make('meta_keywords')
                ->label('Meta Keywords')
                ->maxLength(255)
                ->helperText('Separate keywords with commas'),

            TextInput::make('canonical_url')
                ->label('Canonical URL')
                ->url()
                ->maxLength(255),

            TextInput::make('og_title')
                ->label('OG Title')
                ->maxLength(95),

            Textarea::make('og_description')
                ->label('OG Description')
                ->maxLength(200)
                ->rows(3),

            FileUpload::make('og_image')
                ->label('OG Image')
                ->image()
                ->directory('seo/og-images')
                ->helperText('Recommended size: 1200x630px'),

            TextInput::make('twitter_card')
                ->label('Twitter Card Type')
                ->default('summary_large_image')
                ->maxLength(50),

            TextInput::make('twitter_title')
                ->label('Twitter Title')
                ->maxLength(70),

            Textarea::make('twitter_description')
                ->label('Twitter Description')
                ->maxLength(200)
                ->rows(3),

            FileUpload::make('twitter_image')
                ->label('Twitter Image')
                ->image()
                ->directory('seo/twitter-images')
                ->helperText('Recommended size: 1200x600px'),

            TextInput::make('robots')
                ->label('Robots Meta Tag')
                ->default('index, follow')
                ->maxLength(100),

            TextInput::make('page_type')
                ->label('Page Type')
                ->maxLength(50)
                ->helperText('e.g., homepage, article, product'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('ID')
                    ->sortable(),

                TextColumn::make('meta_title')
                    ->label('Meta Title')
                    ->sortable()
                    ->searchable()
                    ->limit(50),

                TextColumn::make('page_type')
                    ->label('Page Type')
                    ->sortable(),

                ImageColumn::make('og_image')
                    ->label('OG Image')
                    ->size(40),

                TextColumn::make('robots')
                    ->label('Robots'),

                TextColumn::make('created_at')
                    ->label('Created')
                    ->dateTime('d M Y - H:i')
                    ->sortable(),

                TextColumn::make('updated_at')
                    ->label('Updated')
                    ->dateTime('d M Y - H:i')
                    ->sortable(),
            ])
            ->filters([
                Filter::make('indexed')
                    ->label('Indexed Pages')
                    ->query(fn ($query) => $query->where('robots', 'like', '%index%')),
            ])
            ->actions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->bulkActions([
                DeleteBulkAction::make(),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
{
    return [
        'index' => ListSettingSeos::route('/'),
        'create' => CreateSettingSeo::route('/create'),
        'edit' => EditSettingSeo::route('/{record}/edit'),
    ];
}
}
