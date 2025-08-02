<?php

namespace App\Services;

use App\Models\Complex;

class ComplexService
{
    public function getComplexData(int $id): array
    {
        $complex = $this->getComplex($id);

        return [
            'complex' => $complex,
        ];
    }

    protected function getComplex(int $id): Complex
    {
        return Complex::findOrFail($id);
    }
}
