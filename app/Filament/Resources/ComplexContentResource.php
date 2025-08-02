<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ComplexContentResource\Pages;
use App\Models\ComplexContent;
use Filament\Forms;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Table;

class ComplexContentResource extends Resource
{
    protected static ?string $model = ComplexContent::class;

    protected static ?string $navigationIcon = 'heroicon-o-photo';

    public static function getNavigationGroup(): ?string
    {
        return 'Complex group';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Основная информация')
                    ->schema([
                        Forms\Components\Select::make('complex_id')
                            ->relationship('complex', 'name')
                            ->required()
                            ->native(false)
                            ->label('Комплекс')
                            ->columnSpan(1),

                        Forms\Components\RichEditor::make('title')
                            ->required()
                            ->label('Заголовок')
                            ->maxLength(255)
                            ->placeholder('Enter title')
                            ->columnSpan(1),
                    ]),

                Forms\Components\Section::make('Контент')
                    ->schema([
                        SpatieMediaLibraryFileUpload::make('content_images')
                            ->collection('content_images')
                            ->label('Изображения')
                            ->image()
                            ->imageEditor()
                            ->reorderable()
                            ->downloadable()
                            ->openable()
                            ->directory('complex-content-images')
                            ->columnSpanFull(),

                        Forms\Components\RichEditor::make('text')
                            ->label('Текст')
                            ->columnSpanFull()
                            ->toolbarButtons([
                                'attachFiles',
                                'blockquote',
                                'bold',
                                'bulletList',
                                'codeBlock',
                                'h2',
                                'h3',
                                'italic',
                                'link',
                                'orderedList',
                                'redo',
                                'strike',
                                'underline',
                                'undo',
                            ])
                            ->fileAttachmentsDirectory('complex-content-text-attachments'),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                SpatieMediaLibraryImageColumn::make('content_images')
                    ->collection('content_images')
                    ->label('Изображение')
                    ->circular(),

                Tables\Columns\TextColumn::make('title')
                    ->label('Заголовок')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('complex.name')
                    ->label('Комплекс')
                    ->searchable()
                    ->sortable(),
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->icon('heroicon-o-pencil')
                    ->color('primary'),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListComplexContents::route('/'),
            'create' => Pages\CreateComplexContent::route('/create'),
            'edit' => Pages\EditComplexContent::route('/{record}/edit'),
        ];
    }
}
