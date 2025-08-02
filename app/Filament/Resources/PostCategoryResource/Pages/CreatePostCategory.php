<?php

namespace App\Filament\Resources\PostCategoryResource\Pages;

use App\Filament\Resources\PostCategoryResource;
use App\Filament\Traits\RedirectAfterAction;
use Filament\Resources\Pages\CreateRecord;

class CreatePostCategory extends CreateRecord
{
    use RedirectAfterAction;

    protected static bool $canCreateAnother = false;

    protected static string $resource = PostCategoryResource::class;
}
