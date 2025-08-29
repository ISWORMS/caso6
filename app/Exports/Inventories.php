<?php

namespace App\Exports;

use App\Models\Inventory;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class Inventories implements FromCollection
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Inventory::select([
        'name',
        'description',
        'purchase_date',
        'datetime',
        'type',
        'amount',
        'raw_material_id',
        'product_id',
        'supplier_id',
        'responsible_id'
        ])->get();
    }
    public function headings(): array
    {
        return [
            'Nombre',
            'Descripción',
            'Fecha de Compra',
            'Fecha',
            'Tipo',
            'Cantidad',
            'Materia Prima',
            'Producto',
            'Proveedor',
            'Responsable'
        ];
    }
}
