<?php

namespace App\Filament\Resources\BlockThirdSectionResource\Pages;

use App\Filament\Resources\BlockThirdSectionResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditBlockThirdSection extends EditRecord
{
    protected static string $resource = BlockThirdSectionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
