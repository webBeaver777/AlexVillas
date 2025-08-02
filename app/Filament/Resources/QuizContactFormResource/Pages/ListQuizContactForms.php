<?php

namespace App\Filament\Resources\QuizContactFormResource\Pages;

use App\Filament\Resources\QuizContactFormResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListQuizContactForms extends ListRecords
{
    protected static string $resource = QuizContactFormResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
