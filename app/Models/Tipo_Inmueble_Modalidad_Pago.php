<?php

namespace Dist\Models;

use Illuminate\Database\Eloquent\Model;

class Tipo_Inmueble_Modalidad_Pago extends Model
{
    protected $table="tipo_inmueble_modalidad_pago";
    protected $fillable = [
        'id',
        'id_tipo_inmueble',
        'id_modalidad_pago',
        'id_usuario',
        'estado',
    ];
}
