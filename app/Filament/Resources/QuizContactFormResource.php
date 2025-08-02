<?php

namespace App\Filament\Resources;

use App\Filament\Resources\QuizContactFormResource\Pages;
use App\Models\QuizContactForm;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class QuizContactFormResource extends Resource
{
    protected static ?string $model = QuizContactForm::class;

    protected static ?string $navigationIcon = 'heroicon-o-question-mark-circle';

    protected static ?string $modelLabel = 'Quiz Feedback';

    protected static ?string $pluralModelLabel = 'Quiz Feedback';

    public static function getNavigationGroup(): ?string
    {
        return 'Quiz Contact form';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->label('Имя')
                    ->required()
                    ->maxLength(255),

                Forms\Components\TextInput::make('phone')
                    ->label('Телефон')
                    ->tel()
                    ->required()
                    ->maxLength(20),

                Forms\Components\DateTimePicker::make('created_at')
                    ->label('Дата создания')
                    ->displayFormat('d.m.Y H:i')
                    ->disabled(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('ID')
                    ->sortable(),

                TextColumn::make('name')
                    ->label('Имя')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('phone')
                    ->label('Телефон')
                    ->searchable(),

                TextColumn::make('created_at')
                    ->label('Дата создания')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                // Фильтры при необходимости
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListQuizContactForms::route('/'),
            'create' => Pages\CreateQuizContactForm::route('/create'),
            'edit' => Pages\EditQuizContactForm::route('/{record}/edit'),
        ];
    }
}
