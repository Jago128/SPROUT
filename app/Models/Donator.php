<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Donator extends Model
{
    protected $fillable = [
        'name',
        'type',
        'email',
        'phone_num'
    ];

}
