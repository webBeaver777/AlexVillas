<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BlockFiveSectionResource\Pages;
use App\Models\BlockFiveSection;
use Filament\Forms;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Table;

class BlockFiveSectionResource extends Resource
{
    protected static ?string $model = BlockFiveSection::class;

    protected static ?string $navigationIcon = 'heroicon-o-puzzle-piece';

    public static function getNavigationGroup(): ?string
    {
        return 'Main page group';
    }

    public static function getNavigationSort(): ?int
    {
        return 4;
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Main Information')
                    ->schema([
                        Forms\Components\TextInput::make('white_digit')
                            ->label('White digit')
                            ->nullable()
                            ->columnSpan(1),

                        Forms\Components\TextInput::make('text')
                            ->label('Text')
                            ->nullable()
                            ->columnSpan(1),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Image')
                    ->schema([
                        SpatieMediaLibraryFileUpload::make('image')
                            ->collection('b5_image')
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
                    ->collection('b5_image')
                    ->label('Image')
                    ->circular()
                    ->width(50)
                    ->height(50),

                Tables\Columns\TextColumn::make('white_digit')
                    ->label('White digit'),

                Tables\Columns\TextColumn::make('text')
                    ->label('Text'),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function canCreate(): bool
    {
        return BlockFiveSection::count() === 0;
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBlockFiveSections::route('/'),
            'create' => BlockFiveSection::count() === 0
                ? Pages\CreateBlockFiveSection::route('/create')
                : Pages\EditBlockFiveSection::route('/{record}/edit'),
            'edit' => Pages\EditBlockFiveSection::route('/{record}/edit'),
        ];
    }
}
