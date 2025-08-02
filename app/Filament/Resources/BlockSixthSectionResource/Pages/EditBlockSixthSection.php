<?php

namespace App\Filament\Resources\BlockSixthSectionResource\Pages;

use App\Filament\Resources\BlockSixthSectionResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditBlockSixthSection extends EditRecord
{
    protected static string $resource = BlockSixthSectionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
