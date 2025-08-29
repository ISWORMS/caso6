<?php

namespace App\Exports;

use App\Models\Recipe;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class Recipes implements FromCollection
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Recipe::select([
        'name',
        'description',
        'categories',
        'unit_measurement'
        ])->get();
    }
    public function headings(): array
    {
        return [
            'Nombre',
            'Descripción',
            'Categorías',
            'Unidad de Medida'
        ];
    }
}
