<?php

namespace App\Filament\Resources\ComplexContentResource\Pages;

use App\Filament\Resources\ComplexContentResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListComplexContents extends ListRecords
{
    protected static string $resource = ComplexContentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
