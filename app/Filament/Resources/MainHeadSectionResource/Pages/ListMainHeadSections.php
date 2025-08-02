<?php

namespace App\Filament\Resources\MainHeadSectionResource\Pages;

use App\Filament\Resources\MainHeadSectionResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListMainHeadSections extends ListRecords
{
    protected static string $resource = MainHeadSectionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
