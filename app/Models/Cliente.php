<?php

namespace Dist\Models;

use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    protected $table="cliente";
    protected $fillable = [
        'id',
        'nombres',
        'apellidos',
        'ci',
        'direccion',
        'telefono',
        'correo',
        'estado',
        'id_usuario',
    ];
}
