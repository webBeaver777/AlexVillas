<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ConstructionResource\Pages;
use App\Models\Construction;
use Filament\Forms;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ConstructionResource extends Resource
{
    protected static ?string $model = Construction::class;

    protected static ?string $navigationIcon = 'heroicon-o-building-office';

    public static function getNavigationGroup(): ?string
    {
        return 'Complex group';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->maxLength(255),

                Forms\Components\Select::make('type')
                    ->options([
                        'apartments' => 'Apartments',
                        'villas' => 'Villas',
                    ])
                    ->required(),
                Forms\Components\Section::make('Изображения')
                    ->schema([
                        SpatieMediaLibraryFileUpload::make('constructions')
                            ->collection('constructions')
                            ->multiple()
                            ->reorderable()
                            ->appendFiles()
                            ->downloadable()
                            ->openable()
                            ->image()
                            ->imageEditor()
                            ->imageEditorAspectRatios([
                                '16:9',
                                '4:3',
                                '1:1',
                            ])
                            ->maxFiles(20)
                            ->responsiveImages()
                            ->columnSpanFull(),
                    ]),

                Forms\Components\TextInput::make('unit_price')
                    ->maxLength(50),

                Forms\Components\TextInput::make('space')
                    ->maxLength(50),

                Forms\Components\TextInput::make('land_lease_term')
                    ->maxLength(50),

                Forms\Components\TextInput::make('monthly_roi')
                    ->label('Monthly ROI (%)')
                    ->maxLength(50),

                Forms\Components\TextInput::make('average_monthly_income')
                    ->maxLength(50),

                Forms\Components\TextInput::make('average_annual_income')
                    ->maxLength(50),

                Forms\Components\Select::make('complex_id')
                    ->relationship('complex', 'name')
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable(),

                Tables\Columns\TextColumn::make('type')
                    ->searchable(),

                Tables\Columns\TextColumn::make('unit_price')
                    ->searchable(),

                Tables\Columns\TextColumn::make('space')
                    ->searchable(),

                Tables\Columns\TextColumn::make('complex.name')
                    ->label('Complex')
                    ->sortable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('type')
                    ->options([
                        'apartments' => 'Apartments',
                        'villas' => 'Villas',
                    ]),

                Tables\Filters\SelectFilter::make('complex')
                    ->relationship('complex', 'name'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListConstructions::route('/'),
            'create' => Pages\CreateConstruction::route('/create'),
            'edit' => Pages\EditConstruction::route('/{record}/edit'),
        ];
    }
}
