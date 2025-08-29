<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Responsible extends Model
{
    use HasFactory;

    protected $table = 'responsibles';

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