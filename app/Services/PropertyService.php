<?php

namespace App\Services;

use App\Models\Complex;
use App\Models\Construction;
use Illuminate\Database\Eloquent\Collection;

class PropertyService
{
    public function getPropertyData($complexId): array
    {
        return [
            'complexes' => $this->getAllComplexes(),
            'constructions' => $this->getFilteredConstructions($complexId),
            'selectedComplexId' => $complexId,
        ];
    }

    public function getAllComplexes(): Collection
    {
        return Complex::all();
    }

    public function getFilteredConstructions($complexId): Collection
    {
        $query = Construction::query();

        if ($complexId) {
            $query->where('complex_id', $complexId);
        }

        return $query->get();
    }
}
