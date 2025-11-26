<?php

namespace App\Filament\Resources\Pages;

use App\Filament\Resources\Pages\PageResource\Pages\ListPages;
use App\Filament\Resources\Pages\PageResource\Pages\CreatePage;
use App\Filament\Resources\Pages\PageResource\Pages\EditPage;
use App\Models\Page;
use BackedEnum;
use UnitEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\DateTimePicker;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Filters\Filter;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;

class PageResource extends Resource
{
    protected static ?string $model = Page::class;

    protected static BackedEnum|string|null $navigationIcon = 'heroicon-o-document-text';
    
    protected static ?string $recordTitleAttribute = 'title';
    
    protected static UnitEnum|string|null $navigationGroup = 'Content';

    protected static ?string $modelLabel = 'Pages';
    
    protected static ?string $pluralModelLabel = 'Pages';

    protected static ?string $navigationLabel = 'Pages';

    public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            TextInput::make('title')
                ->label('Judul Halaman')
                ->required()
                ->maxLength(150),

            TextInput::make('slug')
                ->label('Slug')
                ->required()
                ->maxLength(150)
                ->unique(ignoreRecord: true),

            FileUpload::make('featured_image')
                ->label('Gambar Utama')
                ->image()
                ->directory('pages/featured-images'),

            RichEditor::make('content')
                ->label('Isi Konten')
                ->required(),

            TextInput::make('meta_title')
                ->label('Judul SEO')
                ->maxLength(60),

            Textarea::make('meta_description')
                ->label('Deskripsi SEO')
                ->maxLength(160)
                ->rows(3),

            TextInput::make('meta_keywords')
                ->label('Kata Kunci SEO')
                ->maxLength(255),

            Toggle::make('is_published')
                ->label('Diterbitkan')
                ->default(false),

            DateTimePicker::make('published_at')
                ->label('Tanggal Publikasi'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('ID')
                    ->sortable(),

                ImageColumn::make('featured_image')
                    ->label('Gambar')
                    ->size(40),

                TextColumn::make('title')
                    ->label('Judul')
                    ->searchable()
                    ->sortable()
                    ->limit(50),

                TextColumn::make('slug')
                    ->label('Slug')
                    ->limit(30)
                    ->searchable(),

                IconColumn::make('is_published')
                    ->label('Status')
                    ->boolean(),

                TextColumn::make('published_at')
                    ->label('Dipublikasikan')
                    ->dateTime('d M Y - H:i')
                    ->sortable(),

                TextColumn::make('updated_at')
                    ->label('Diperbarui')
                    ->dateTime('d M Y - H:i')
                    ->sortable(),
            ])
            ->filters([
                Filter::make('is_published')
                    ->label('Diterbitkan')
                    ->query(fn ($query) => $query->where('is_published', true)),
            ])
            ->actions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->bulkActions([
                DeleteBulkAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPages::route('/'),
            'create' => CreatePage::route('/create'),
            'edit' => EditPage::route('/{record}/edit'),
        ];
    }
}