<?php

namespace Dist\Models;

use Illuminate\Database\Eloquent\Model;

class Precio extends Model
{
    protected $table="precio";
    protected $fillable = [
        'id',
        'precio_venta',
        'id_inmueble',
        'id_usuario',
        'estado',

    ];

    public function inmueble()
    {
        return $this->belongsTo('Dist\Models\Inmueble','id_inmueble');
    }
    public function compra()
    {
        return $this->hasMany('Dist\Models\Compra','id_precio');
    }
    
}
