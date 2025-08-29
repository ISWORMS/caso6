<?php

namespace App\Exports;

use App\Models\Production;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class Productions implements FromCollection
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Production::select([
        'name',
        'quanty_produced',
        'datetime',
        'responsible_id',
        'product_id'
        ])->get();
    }
    public function headings(): array
    {
        return [
            'Nombre',
            'Cantidad Producida',
            'Fecha y Hora',
            'Responsable',
            'Producto'
        ];
    }
}
