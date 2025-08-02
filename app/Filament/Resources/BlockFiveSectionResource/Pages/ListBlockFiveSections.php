<?php

namespace App\Filament\Resources\BlockFiveSectionResource\Pages;

use App\Filament\Resources\BlockFiveSectionResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListBlockFiveSections extends ListRecords
{
    protected static string $resource = BlockFiveSectionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
