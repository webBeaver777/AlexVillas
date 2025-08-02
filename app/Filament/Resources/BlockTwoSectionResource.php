<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BlockTwoSectionResource\Pages;
use App\Models\BlockTwoSection;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class BlockTwoSectionResource extends Resource
{
    protected static ?string $model = BlockTwoSection::class;

    protected static ?string $navigationIcon = 'heroicon-o-puzzle-piece';

    public static function getNavigationGroup(): ?string
    {
        return 'Main page group';
    }

    public static function getNavigationSort(): ?int
    {
        return 1;
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('title')
                    ->label('Title')
                    ->required()
                    ->maxLength(255),

                Forms\Components\Textarea::make('description')
                    ->label('Description')
                    ->required()
                    ->columnSpanFull(),

                Forms\Components\Repeater::make('advantages')
                    ->label('Advantages')
                    ->schema([
                        Forms\Components\TextInput::make('number')
                            ->label('Number')
                            ->required(),

                        Forms\Components\TextInput::make('text')
                            ->label('Text')
                            ->required(),
                    ])
                    ->defaultItems(4)
                    ->minItems(4)
                    ->maxItems(4)
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->label('Title'),

                Tables\Columns\TextColumn::make('description')
                    ->label('Description'),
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
        return BlockTwoSection::count() === 0;
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBlockTwoSections::route('/'),
            'create' => BlockTwoSection::count() === 0
                ? Pages\CreateBlockTwoSection::route('/create')
                : Pages\EditBlockTwoSection::route('/{record}/edit'),
            'edit' => Pages\EditBlockTwoSection::route('/{record}/edit'),
        ];
    }
}
