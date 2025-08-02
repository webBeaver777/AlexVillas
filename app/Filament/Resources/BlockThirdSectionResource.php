<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BlockThirdSectionResource\Pages;
use App\Models\BlockThirdSection;
use Filament\Forms;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Table;

class BlockThirdSectionResource extends Resource
{
    protected static ?string $model = BlockThirdSection::class;

    protected static ?string $navigationIcon = 'heroicon-o-puzzle-piece';

    public static function getNavigationGroup(): ?string
    {
        return 'Main page group';
    }

    public static function getNavigationSort(): ?int
    {
        return 2;
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Testimonial Content')
                    ->description('Add or update testimonial information')
                    ->schema([
                        SpatieMediaLibraryFileUpload::make('image')
                            ->collection('b3_author_image')
                            ->label('Author Avatar')
                            ->image()
                            ->imageEditor()
                            ->columnSpanFull()
                            ->downloadable(),

                        Forms\Components\RichEditor::make('text')
                            ->label('Testimonial Text')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull()
                            ->placeholder('Enter the testimonial content here...'),

                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\TextInput::make('author')
                                    ->label('Author Name')
                                    ->required()
                                    ->maxLength(50)
                                    ->placeholder('John Doe'),

                                Forms\Components\TextInput::make('position')
                                    ->label('Author Position')
                                    ->required()
                                    ->maxLength(50)
                                    ->placeholder('CEO, Company Inc.'),
                            ]),
                    ])
                    ->columns(2)
                    ->collapsible(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                SpatieMediaLibraryImageColumn::make('image')
                    ->collection('b3_author_image')
                    ->label('Avatar')
                    ->circular()
                    ->width(50)
                    ->height(50),

                Tables\Columns\TextColumn::make('author')
                    ->label('Author')
                    ->searchable()
                    ->sortable()
                    ->weight('medium')
                    ->description(fn (BlockThirdSection $record) => $record->position),

                Tables\Columns\TextColumn::make('text')
                    ->label('Testimonial')
                    ->wrap()
                    ->limit(50)
                    ->tooltip(fn (Tables\Columns\TextColumn $column) => $column->getState()),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->iconButton()
                    ->color('primary'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->label('Delete Selected'),
                ]),
            ])
            ->emptyStateHeading('No testimonials yet')
            ->emptyStateDescription('Once you add a testimonial, it will appear here.');
    }

    public static function canCreate(): bool
    {
        return BlockThirdSection::count() === 0;
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBlockThirdSections::route('/'),
            'create' => BlockThirdSection::count() === 0
                ? Pages\CreateBlockThirdSection::route('/create')
                : Pages\EditBlockThirdSection::route('/{record}/edit'),
            'edit' => Pages\EditBlockThirdSection::route('/{record}/edit'),
        ];
    }
}
