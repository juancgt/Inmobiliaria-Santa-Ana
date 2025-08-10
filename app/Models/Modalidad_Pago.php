<?php

namespace Dist\Models;

use Illuminate\Database\Eloquent\Model;

class Modalidad_Pago extends Model
{
    protected $table="modalidad_pago";
    protected $fillable = [
        'id',
        'nombre',
        'descripcion',
        'id_usuario',
        'estado',
    ];

    public function plan_pago(){
        return $this->belongsToMany('Dist\Models\Plan_Pago','modalidad_plan_pago','id_modalidad_pago','id_plan_pago');
    }
}
