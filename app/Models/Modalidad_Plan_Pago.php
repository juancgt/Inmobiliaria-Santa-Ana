<?php

namespace Dist\Models;

use Illuminate\Database\Eloquent\Model;

class Modalidad_Plan_Pago extends Model
{
    protected $table="modalidad_plan_pago";
    protected $fillable = [
        'id',
        'id_modalidad_pago',
        'id_plan_pago',
        'id_usuario',
        'estado',
    ];
    public function plan_pago()
    {
        return $this->belongsTo('Dist\Models\Plan_Pago','id_plan_pago');
    }
    public function modalidad_pago()
    {
        return $this->belongsTo('Dist\Models\Modalidad_Pago','id_modalidad_pago');
    }
}
