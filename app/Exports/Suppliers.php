<?php

namespace App\Exports;

use App\Models\Supplier;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class Suppliers implements FromCollection
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Supplier::select([
            'name',
            'identification_card',
            'telephone',
            'date_birth',
            'gender',
            'age',
            'email',
            'marital_status',
            'address'
            
        ]) ->get();
    }

    public function headings(): array
    {
        return [
            'Nombre',
            'Cedula',
            'Teléfono',
            'Fecha de Nacimiento',
            'Genero',
            'Edad',
            'Correo Electrónico',
            'Estado Civil',
            'Dirección'
        ];
    }
    
}
