<?php

namespace App\Filament\Resources\UserResource\Pages;

use App\Filament\Resources\UserResource;
use App\Filament\Traits\RedirectAfterAction;
use Filament\Resources\Pages\CreateRecord;

class CreateUser extends CreateRecord
{
    use RedirectAfterAction;

    protected static bool $canCreateAnother = false;

    protected static string $resource = UserResource::class;
}
