<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MainHeadSectionResource\Pages;
use App\Models\MainHeadSection;
use Filament\Forms;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class MainHeadSectionResource extends Resource
{
    protected static ?string $model = MainHeadSection::class;

    protected static ?string $navigationIcon = 'heroicon-o-puzzle-piece';

    public static function getNavigationGroup(): ?string
    {
        return 'Main page group';
    }

    public static function getNavigationSort(): ?int
    {
        return -3;
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Основная информация')
                    ->schema([
                        Forms\Components\TextInput::make('title')
                            ->label('Заголовок')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),
                    ]),

                Forms\Components\Section::make('Преимущества')
                    ->schema([
                        Forms\Components\TextInput::make('adv_item_1')
                            ->label('Преимущество 1')
                            ->required()
                            ->maxLength(255),

                        Forms\Components\TextInput::make('adv_item_2')
                            ->label('Преимущество 2')
                            ->required()
                            ->maxLength(255),

                        Forms\Components\TextInput::make('adv_item_3')
                            ->label('Преимущество 3')
                            ->required()
                            ->maxLength(255),
                    ])
                    ->columns(3),

                Forms\Components\Section::make('Медиа')
                    ->schema([
                        SpatieMediaLibraryFileUpload::make('background_image')
                            ->label('Фоновое изображение')
                            ->collection('background_image')
                            ->image()
                            ->imageEditor()
                            ->columnSpanFull(),

                        SpatieMediaLibraryFileUpload::make('video_url')
                            ->label('Видео')
                            ->collection('video_url')
                            ->acceptedFileTypes(['video/mp4', 'video/avi', 'video/mkv'])
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->label('Заголовок')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\SpatieMediaLibraryImageColumn::make('background_image')
                    ->label('Фоновое изображение')
                    ->collection('background_image'),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Создано')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function canCreate(): bool
    {
        return MainHeadSection::count() === 0;
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListMainHeadSections::route('/'),
            'create' => MainHeadSection::count() === 0
                ? Pages\CreateMainHeadSection::route('/create')
                : Pages\EditMainHeadSection::route('/{record}/edit'),
            'edit' => Pages\EditMainHeadSection::route('/{record}/edit'),
        ];
    }
}
