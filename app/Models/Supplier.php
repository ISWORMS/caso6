<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    use HasFactory;

    protected $table = 'suppliers';

    protected $fillable = [
        'name',
        'identification_card',
        'telephone',
        'date_birth',
        'gender',
        'age',
        'email',
        'marital_status',
        'address'
    ];
}