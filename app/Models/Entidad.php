<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Entidad extends Model
{
    protected $fillable = [
        'nombre',
        'cif',
        'tipo',
        'direccion',
        'telefono',
        'persona_contacto',
        'familias_atendidas'
    ];
}
