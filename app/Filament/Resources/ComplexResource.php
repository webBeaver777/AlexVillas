<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ComplexResource\Pages;
use App\Models\Complex;
use Filament\Forms;
use Filament\Forms\Components\Fieldset;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ComplexResource extends Resource
{
    protected static ?string $model = Complex::class;

    protected static ?string $navigationIcon = 'heroicon-o-home-modern';

    public static function getNavigationGroup(): ?string
    {
        return 'Complex group';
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
                    ->icon('heroicon-o-information-circle')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->label('Название комплекса')
                            ->required()
                            ->maxLength(255)
                            ->columnSpan(1)
                            ->placeholder('Введите полное название комплекса'),

                        SpatieMediaLibraryFileUpload::make('complex_background')
                            ->label('Фон страницы комплекса')
                            ->collection('complex_background')
                            ->image()
                            ->directory('complex_background')
                            ->required()
                            ->columnSpan(1)
                            ->imageEditor()
                            ->downloadable()
                            ->openable(),

                        Forms\Components\TextInput::make('short_name')
                            ->label('Короткое название')
                            ->maxLength(255)
                            ->nullable()
                            ->columnSpan(1)
                            ->placeholder('Введите сокращенное название'),
                    ])
                    ->columns(2)
                    ->collapsible(),

                Forms\Components\Section::make('Детали')
                    ->icon('heroicon-o-clipboard-document-list')
                    ->schema([
                        Forms\Components\Select::make('developments')
                            ->label('Тип разработки')
                            ->options([
                                'building' => 'Строится',
                                'finish' => 'Закончен',
                            ])
                            ->default('building')
                            ->required()
                            ->columnSpan(1)
                            ->native(false),

                        SpatieMediaLibraryFileUpload::make('complex_menu_image')
                            ->label('Изображение для меню')
                            ->collection('complex_menu_image')
                            ->image()
                            ->directory('complex-menu-images')
                            ->required()
                            ->columnSpan(1)
                            ->imageEditor()
                            ->downloadable()
                            ->openable(),
                    ])
                    ->columns(2)
                    ->collapsible(),

                Forms\Components\Section::make('Описание')
                    ->icon('heroicon-o-document-text')
                    ->schema([
                        Forms\Components\Textarea::make('menu_description')
                            ->label('Описание для меню')
                            ->maxLength(255)
                            ->columnSpanFull()
                            ->rows(3)
                            ->placeholder('Краткое описание комплекса для отображения в меню'),
                    ])
                    ->collapsible(),

                Forms\Components\Section::make('Характеристики')
                    ->icon('heroicon-o-document-text')
                    ->schema([
                        Forms\Components\Textarea::make('building_status')
                            ->label('Building status')
                            ->columnSpanFull()
                            ->nullable()
                            ->rows(3)
                            ->placeholder('Building status'),

                        Forms\Components\Textarea::make('unit_count')
                            ->label('Units count')
                            ->columnSpanFull()
                            ->nullable()
                            ->rows(3)
                            ->placeholder('units count'),

                        Forms\Components\Textarea::make('units_available')
                            ->label('Units available')
                            ->maxLength(255)
                            ->columnSpanFull()
                            ->rows(3)
                            ->placeholder('units available'),

                        Forms\Components\Textarea::make('expected_roi')
                            ->label('Expected roi')
                            ->maxLength(255)
                            ->columnSpanFull()
                            ->rows(3)
                            ->placeholder('expected roi'),

                        Forms\Components\Textarea::make('price_range')
                            ->label('Price range')
                            ->maxLength(255)
                            ->columnSpanFull()
                            ->rows(3)
                            ->placeholder('price range'),

                        Forms\Components\Textarea::make('total_object_area')
                            ->label('Total object area')
                            ->maxLength(255)
                            ->columnSpanFull()
                            ->rows(3)
                            ->placeholder('Total object area'),

                        Forms\Components\Textarea::make('total_site_area')
                            ->label('Total site area')
                            ->maxLength(255)
                            ->columnSpanFull()
                            ->rows(3)
                            ->placeholder('Total site area'),

                        Forms\Components\Textarea::make('huge_pool_area')
                            ->label('Huge pool area')
                            ->maxLength(255)
                            ->columnSpanFull()
                            ->rows(3)
                            ->placeholder('Huge pool area'),

                        Forms\Components\Textarea::make('estimated_completion_date')
                            ->label('Estimated completion date')
                            ->maxLength(255)
                            ->columnSpanFull()
                            ->rows(3)
                            ->placeholder('Estimated completion date'),

                        Fieldset::make('Apartments')
                            ->schema([
                                Forms\Components\Textarea::make('apartments_count')
                                    ->label('Apartments count')
                                    ->maxLength(50)
                                    ->rows(1)
                                    ->placeholder('Apartments count'),

                                Forms\Components\Textarea::make('apartments_type')
                                    ->label('Apartments type')
                                    ->maxLength(50)
                                    ->rows(1)
                                    ->placeholder('Apartments type'),
                            ]),

                        Fieldset::make('Villas')
                            ->schema([
                                Forms\Components\Textarea::make('villas_count')
                                    ->label('Villas count')
                                    ->maxLength(100)
                                    ->rows(1)
                                    ->placeholder('Villas count'),

                                Forms\Components\Textarea::make('villas_type')
                                    ->label('Villas type')
                                    ->maxLength(100)
                                    ->rows(1)
                                    ->placeholder('Villas type'),
                            ]),

                    ])
                    ->collapsible(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                SpatieMediaLibraryImageColumn::make('complex_menu_image')
                    ->collection('complex_menu_image')
                    ->label('Изображение')
                    ->circular()
                    ->width(50)
                    ->height(50),

                TextColumn::make('name')
                    ->label('Название')
                    ->searchable()
                    ->sortable()
                    ->weight('medium')
                    ->description(fn (Complex $record): ?string => $record->short_name),

                TextColumn::make('developments')
                    ->label('Статус')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'building' => 'primary',
                        'finish' => 'success',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'building' => 'Строится',
                        'finish' => 'Закончен',
                        default => $state,
                    })
                    ->alignCenter(),
                Tables\Columns\TextColumn::make('building_status')
                    ->label('Building status'),

                Tables\Columns\TextColumn::make('unit_count')
                    ->label('Units count'),

                Tables\Columns\TextColumn::make('units_available')
                    ->label('Units available'),

                Tables\Columns\TextColumn::make('expected_roi')
                    ->label('Expected roi'),

                Tables\Columns\TextColumn::make('price_range')
                    ->label('Price range'),

                TextColumn::make('created_at')
                    ->label('Дата создания')
                    ->dateTime('d.m.Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('developments')
                    ->label('Тип разработки')
                    ->options([
                        'building' => 'Строится',
                        'finish' => 'Закончен',
                    ])
                    ->native(false),
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->icon(null)
                    ->color('gray'),
                Tables\Actions\DeleteAction::make()
                    ->icon(null),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc')
            ->striped();
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListComplexes::route('/'),
            'create' => Pages\CreateComplex::route('/create'),
            'edit' => Pages\EditComplex::route('/{record}/edit'),
        ];
    }
}
