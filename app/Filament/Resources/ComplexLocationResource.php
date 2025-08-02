<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ComplexLocationResource\Pages;
use App\Models\ComplexLocation;
use Filament\Forms;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ComplexLocationResource extends Resource
{
    protected static ?string $model = ComplexLocation::class;

    protected static ?string $navigationIcon = 'heroicon-o-map';

    public static function getNavigationGroup(): ?string
    {
        return 'Complex group';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('complex_id')
                    ->relationship('complex', 'name')
                    ->required(),

                FileUpload::make('large_image_path')
                    ->label('Large Image')
                    ->directory('complex_location') // Папка для сохранения изображений
                    ->disk('public')
                    ->nullable()
                    ->image()
                    ->downloadable()
                    ->nullable(),

                Forms\Components\TextInput::make('area_name')
                    ->label('Area Name (e.g. "Canggu area")')
                    ->required(),

                Forms\Components\TextInput::make('title')
                    ->label('Location Title')
                    ->required(),

                Forms\Components\Textarea::make('description')
                    ->label('Location Description')
                    ->required(),

                Forms\Components\TextInput::make('map_embed_url')
                    ->label('Google Maps Embed URL')
                    ->url()
                    ->required(),

                Forms\Components\Repeater::make('features')
                    ->label('Location Features')
                    ->schema([
                        Forms\Components\FileUpload::make('icon')
                            ->label('Icon')
                            ->directory('complex_location/location-icons')
                            ->image()
                            ->downloadable()
                            ->disk('public')
                            ->required(),

                        Forms\Components\TextInput::make('title')
                            ->label('Feature Title')
                            ->required(),

                        Forms\Components\Textarea::make('description')
                            ->label('Feature Description')
                            ->required(),
                    ])
                    ->columns(3)
                    ->minItems(3)
                    ->maxItems(3),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('complex.name')
                    ->label('Complex')
                    ->sortable(),

                Tables\Columns\TextColumn::make('area_name')
                    ->label('Area'),

                Tables\Columns\ImageColumn::make('large_image_path')
                    ->label('Image')
                    ->disk('public'),

            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListComplexLocations::route('/'),
            'create' => Pages\CreateComplexLocation::route('/create'),
            'edit' => Pages\EditComplexLocation::route('/{record}/edit'),
        ];
    }
}
