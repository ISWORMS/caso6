<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RawMaterial extends Model
{
    use HasFactory;

    protected $table = 'raw_materials';

    protected $fillable = [
        'name',
        'description',
        'unit_measurement',
        'date_adquisition',
        'amount',
        'supplier_id',
        'responsible_id',
    ];


    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id');
    }

    
    public function responsible()
    {
        return $this->belongsTo(Responsible::class, 'responsible_id');
    }
}