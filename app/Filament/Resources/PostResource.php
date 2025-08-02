<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PostResource\Pages;
use App\Models\Post;
use BezhanSalleh\FilamentShield\Contracts\HasShieldPermissions;
use Filament\Forms;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\SpatieTagsInput;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\SpatieTagsColumn;
use Illuminate\Database\Eloquent\Builder;

class PostResource extends Resource implements HasShieldPermissions
{
    protected static ?string $model = Post::class;

    protected static ?string $navigationIcon = 'heroicon-s-newspaper';

    public static function getNavigationGroup(): ?string
    {
        return 'Post group';
    }

    public static function getNavigationSort(): ?int
    {
        return -2; // Чем меньше число, тем выше группа в меню
    }

    public static function getPermissionPrefixes(): array
    {
        return [
            'create',
            'view_any',
            'update',
            'delete',
        ];
    }

    public static function canViewAny(): bool
    {
        return auth()->user()->can('view_any_post'); // Проверка общего разрешения
    }

    public static function form(Forms\Form $form): Forms\Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('title')
                    ->required()
                    ->maxLength(255)
                    ->label('Title')
                    ->placeholder('Enter the post title'),
                Forms\Components\RichEditor::make('content')
                    ->required()
                    ->label('Content')
                    ->placeholder('Enter the post content'),
                Forms\Components\Select::make('post_category_id')
                    ->relationship('category', 'name')
                    ->required()
                    ->searchable()
                    ->preload()
                    ->placeholder('Select a category'),
                FileUpload::make('image')
                    ->label('Image')
                    ->directory('posts') // Папка для сохранения изображений
                    ->disk('public')
                    ->image()
                    ->maxSize(20000) // Максимальный размер файла в KB
                    ->nullable(),
                FileUpload::make('social_image')
                    ->label('Social image')
                    ->directory('posts') // Папка для сохранения изображений
                    ->disk('public')
                    ->image()
                    ->maxSize(20000) // Максимальный размер файла в KB
                    ->nullable(),
                SpatieTagsInput::make('tags'),
            ])
            ->columns(1);
    }

    public static function table(Tables\Table $table): Tables\Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->sortable()
                    ->searchable(), // Поиск включен для столбца "title"
                Tables\Columns\TextColumn::make('content')
                    ->limit(50)
                    ->formatStateUsing(fn (?string $state): string => $state ? strip_tags($state) : '')
                    ->sortable()
                    ->searchable(), // Поиск включен для столбца "content"
                ImageColumn::make('image')
                    ->label('Image')
                    ->disk('public'), // Указываем диск, если используется public
                ImageColumn::make('social_image')
                    ->label('Social image')
                    ->disk('public'), // Указываем диск, если используется public
                Tables\Columns\TextColumn::make('category.name')
                    ->label('Category')
                    ->sortable()
                    ->searchable(), // Поиск включен для столбца "category.name"
                SpatieTagsColumn::make('tags'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('category')
                    ->relationship('category', 'name')
                    ->label('Category')
                    ->placeholder('All categories'),
                Tables\Filters\Filter::make('created_at')
                    ->form([
                        Forms\Components\DatePicker::make('start_date')
                            ->label('Start Date'),
                        Forms\Components\DatePicker::make('end_date')
                            ->label('End Date'),
                    ])
                    ->query(fn (Builder $query, array $data): Builder => isset($data['start_date'], $data['end_date'])
                        ? $query->whereBetween('created_at', [$data['start_date'], $data['end_date']])
                        : $query
                    )
                    ->label('Date Range'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ])
            ->selectable(); // Чекбоксы для выбора строк
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPosts::route('/'),
            'create' => Pages\CreatePost::route('/create'),
            'edit' => Pages\EditPost::route('/{record}/edit'),
        ];
    }
}
