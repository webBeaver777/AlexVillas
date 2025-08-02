<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BlockFourSectionResource\Pages;
use App\Models\BlockFourSection;
use Filament\Forms;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Table;

class BlockFourSectionResource extends Resource
{
    protected static ?string $model = BlockFourSection::class;

    protected static ?string $navigationIcon = 'heroicon-o-puzzle-piece';

    public static function getNavigationGroup(): ?string
    {
        return 'Main page group';
    }

    public static function getNavigationSort(): ?int
    {
        return 3;
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Main Information')
                    ->schema([
                        Forms\Components\TextInput::make('complex_name')
                            ->label('Complex Name')
                            ->nullable()
                            ->columnSpan(1),

                        Forms\Components\TextInput::make('yellow_digit')
                            ->label('Yellow Digit')
                            ->nullable()
                            ->columnSpan(1),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Text Content')
                    ->schema([
                        Forms\Components\TextInput::make('text_up')
                            ->label('Upper Text')
                            ->nullable()
                            ->columnSpan(1),

                        Forms\Components\TextInput::make('text_down')
                            ->label('Lower Text')
                            ->nullable()
                            ->columnSpan(1),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Image')
                    ->schema([
                        SpatieMediaLibraryFileUpload::make('image')
                            ->collection('b4_image')
                            ->label('Block Image')
                            ->image()
                            ->imageEditor()
                            ->downloadable()
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                SpatieMediaLibraryImageColumn::make('image')
                    ->collection('b4_image')
                    ->label('Image')
                    ->circular()
                    ->width(50)
                    ->height(50)
                    ->sortable(),

                Tables\Columns\TextColumn::make('complex_name')
                    ->label('Complex Name')
                    ->searchable()
                    ->sortable()
                    ->wrap(),

                Tables\Columns\TextColumn::make('yellow_digit')
                    ->label('Digit')
                    ->searchable()
                    ->sortable()
                    ->alignCenter(),

                Tables\Columns\TextColumn::make('text_up')
                    ->label('Upper Text')
                    ->searchable()
                    ->sortable()
                    ->wrap()
                    ->limit(30),

                Tables\Columns\TextColumn::make('text_down')
                    ->label('Lower Text')
                    ->searchable()
                    ->sortable()
                    ->wrap()
                    ->limit(30),
            ])
            ->filters([
                // Фильтры могут быть добавлены здесь при необходимости
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->icon('heroicon-o-pencil')
                    ->color('primary'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->icon('heroicon-o-trash')
                        ->requiresConfirmation(),
                ]),
            ])
            ->defaultSort('created_at', 'desc')
            ->striped();
    }

    public static function canCreate(): bool
    {
        return BlockFourSection::count() === 0;
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBlockFourSections::route('/'),
            'create' => BlockFourSection::count() === 0
                ? Pages\CreateBlockFourSection::route('/create')
                : Pages\EditBlockFourSection::route('/{record}/edit'),
            'edit' => Pages\EditBlockFourSection::route('/{record}/edit'),
        ];
    }
}
