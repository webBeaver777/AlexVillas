<?php

namespace App\Filament\Resources\MainHeadSectionResource\Pages;

use App\Filament\Resources\MainHeadSectionResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditMainHeadSection extends EditRecord
{
    protected static string $resource = MainHeadSectionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
