<?php

namespace App\Filament\Resources\BlockFiveSectionResource\Pages;

use App\Filament\Resources\BlockFiveSectionResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditBlockFiveSection extends EditRecord
{
    protected static string $resource = BlockFiveSectionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
