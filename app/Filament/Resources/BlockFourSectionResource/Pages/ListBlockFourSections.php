<?php

namespace App\Filament\Resources\BlockFourSectionResource\Pages;

use App\Filament\Resources\BlockFourSectionResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListBlockFourSections extends ListRecords
{
    protected static string $resource = BlockFourSectionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
