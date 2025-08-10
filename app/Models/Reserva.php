<?php

namespace Dist\Models;

use Illuminate\Database\Eloquent\Model;

class Reserva extends Model
{
    protected $table="reserva";
    protected $fillable = [
        'id',
        'id_inmueble',
        'id_cliente',
        'fecha_limite',
        'id_usuario',
        'estado',

    ];
    public function inmueble()
    {
        return $this->belongsTo('Dist\Models\Inmueble','id_inmueble');
    }
}
