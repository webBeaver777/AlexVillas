<?php

namespace App\Filament\Resources\BlockTwoSectionResource\Pages;

use App\Filament\Resources\BlockTwoSectionResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListBlockTwoSections extends ListRecords
{
    protected static string $resource = BlockTwoSectionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
