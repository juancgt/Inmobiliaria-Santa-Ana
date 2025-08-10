<?php

namespace Dist\Models;

use Illuminate\Database\Eloquent\Model;

class Plan_Pago extends Model
{
    protected $table="plan_pago";
    protected $fillable = [
        'id',
        'nombre',
        'descripcion',
        'descuento',
        'interes',
        'tiempo',
        'id_usuario',
        'estado',
    ];

    
}
