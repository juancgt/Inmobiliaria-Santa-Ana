<?php

namespace Dist\Models;

use Illuminate\Database\Eloquent\Model;

class Ubicacion extends Model
{
    protected $table="ubicacion";
    protected $fillable = [
        'id',
        'ubicacion',
        'latitud',
        'longitud',
        'estado',

    ];
}
