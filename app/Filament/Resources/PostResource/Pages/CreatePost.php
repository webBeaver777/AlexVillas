<?php

namespace App\Filament\Resources\PostResource\Pages;

use App\Filament\Resources\PostResource;
use App\Filament\Traits\RedirectAfterAction;
use Filament\Resources\Pages\CreateRecord;

class CreatePost extends CreateRecord
{
    use RedirectAfterAction;

    protected static bool $canCreateAnother = false;

    protected static string $resource = PostResource::class;
}
