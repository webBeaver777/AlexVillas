<?php

namespace App\Filament\Traits;

trait RedirectAfterAction
{
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function afterCreate(): void
    {
        $this->redirect($this->getRedirectUrl());
    }

    protected function afterSave(): void
    {
        $this->redirect($this->getRedirectUrl());
    }
}
