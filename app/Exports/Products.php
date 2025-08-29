<?php

namespace App\Exports;

use App\Models\Product;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class Products implements FromCollection
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Product::all([
        'name',
        'description',
        'type',
        'portions',
        'sales_price',
        'Recipe_id'
        ]);
    }
    public function headings(): array
    {
        return [
            'Nombre',
            'Descripción',
            'Tipo',
            'Porciones',
            'Precio de Venta',
            'Receta'
        ];
    }
}
