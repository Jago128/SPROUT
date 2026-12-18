<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Donador extends Model
{
    protected $fillable = [
        'nombre',
        'tipo',
        'email',
        'telefono'
    ];

}
