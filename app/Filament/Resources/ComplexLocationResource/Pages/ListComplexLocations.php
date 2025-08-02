<?php

namespace App\Filament\Resources\ComplexLocationResource\Pages;

use App\Filament\Resources\ComplexLocationResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListComplexLocations extends ListRecords
{
    protected static string $resource = ComplexLocationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
