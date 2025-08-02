<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BlockSixthSectionResource\Pages;
use App\Models\BlockSixthSection;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class BlockSixthSectionResource extends Resource
{
    protected static ?string $model = BlockSixthSection::class;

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
                Forms\Components\Section::make('Block sixth section')
                    ->schema([
                        Forms\Components\TextInput::make('label_text')
                            ->label('Label text')
                            ->nullable()
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),

                        Forms\Components\RichEditor::make('text_up')
                            ->label('Text up')
                            ->nullable()
                            ->required()
                            ->toolbarButtons([
                                'bold',
                                'bulletList',
                                'italic',
                                'link',
                                'orderedList',
                                'redo',
                                'underline',
                                'undo',
                            ])
                            ->columnSpanFull(),

                        Forms\Components\RichEditor::make('text_down')
                            ->label('Text down')
                            ->nullable()
                            ->required()
                            ->toolbarButtons([
                                'bold',
                                'bulletList',
                                'italic',
                                'link',
                                'orderedList',
                                'redo',
                                'underline',
                                'undo',
                            ])
                            ->columnSpanFull(),
                    ])
                    ->columns(1)
                    ->collapsible(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('label_text')
                    ->label('Label text')
                    ->wrap()
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('text_up')
                    ->label('Text up')
                    ->html()
                    ->wrap()
                    ->limit(100)
                    ->tooltip(function (Tables\Columns\TextColumn $column): ?string {
                        $state = $column->getState();
                        if (strlen($state) <= 100) {
                            return null;
                        }

                        return strip_tags($state);
                    }),

                Tables\Columns\TextColumn::make('text_down')
                    ->label('Text down')
                    ->html()
                    ->wrap()
                    ->limit(100)
                    ->tooltip(function (Tables\Columns\TextColumn $column): ?string {
                        $state = $column->getState();
                        if (strlen($state) <= 100) {
                            return null;
                        }

                        return strip_tags($state);
                    }),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->iconButton()
                    ->tooltip('Edit'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('id', 'desc')
            ->striped()
            ->deferLoading();
    }

    public static function canCreate(): bool
    {
        return BlockSixthSection::count() === 0;
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBlockSixthSections::route('/'),
            'create' => BlockSixthSection::count() === 0
                ? Pages\CreateBlockSixthSection::route('/create')
                : Pages\EditBlockSixthSection::route('/{record}/edit'),
            'edit' => Pages\EditBlockSixthSection::route('/{record}/edit'),
        ];
    }
}
