<?php

namespace Dist\Models;

use Illuminate\Database\Eloquent\Model;

class Compra extends Model
{
    protected $table="compra";
    protected $fillable = [
        'id',
        'id_precio',
        'id_modalidad_plan_pago',
        'id_cliente',
        'estado',
        'id_usuario',
    ];

    public function precio()
    {
        return $this->belongsTo('Dist\Models\Precio','id_precio');
    }
    public function cliente()
    {
        return $this->belongsTo('Dist\Models\Cliente','id_cliente');
    }
    public function modalidad_plan_pago()
    {
        return $this->belongsTo('Dist\Models\Modalidad_Plan_Pago','id_modalidad_plan_pago');
    }
}
