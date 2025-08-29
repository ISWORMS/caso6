<?php

namespace App\Exports;

use App\Models\RawMaterial;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class RawMaterials implements FromCollection
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return RawMaterial::select([
            'Name',
            'description',
            'unit_measurement',
            'Date_adquisition',
            'amount',
            'supplier_id',
            'responsible_id'
        ])->get();
    }
    public function headings(): array
    {
        return [
            'Nombre',
            'Descripción',
            'Unidad de Medida',
            'Fecha de Adquisición',
            'Cantidad',
            'Proveedor',
            'Responsable'
        ];
    }
}

