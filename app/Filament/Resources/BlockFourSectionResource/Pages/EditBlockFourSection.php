<?php

namespace App\Filament\Resources\BlockFourSectionResource\Pages;

use App\Filament\Resources\BlockFourSectionResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditBlockFourSection extends EditRecord
{
    protected static string $resource = BlockFourSectionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
