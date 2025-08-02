<?php

namespace App\Filament\Resources\BlockThirdSectionResource\Pages;

use App\Filament\Resources\BlockThirdSectionResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListBlockThirdSections extends ListRecords
{
    protected static string $resource = BlockThirdSectionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
