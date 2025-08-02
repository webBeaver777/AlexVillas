<?php

namespace App\Services;

use App\Models\Team;
use Illuminate\Database\Eloquent\Collection;

class AboutService
{
    public function getAboutData(): array
    {
        return [
            'persons' => $this->getTeamMembers(),
        ];
    }

    protected function getTeamMembers(): Collection
    {
        return Team::all();
    }
}
