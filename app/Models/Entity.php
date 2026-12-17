<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Entity extends Model
{
    protected $fillable = [
        'name',
        'cif',
        'type',
        'address',
        'phone_num',
        'contact_person',
        'attended_families'
    ];
}
