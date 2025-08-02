<?php

namespace App\Filament\Resources\BlockTwoSectionResource\Pages;

use App\Filament\Resources\BlockTwoSectionResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditBlockTwoSection extends EditRecord
{
    protected static string $resource = BlockTwoSectionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
