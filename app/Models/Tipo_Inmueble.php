<?php

namespace Dist\Models;

use Illuminate\Database\Eloquent\Model;

class Tipo_Inmueble extends Model
{
 
    protected $table="tipo_inmueble";
    //protected $primaryKey  = 'id_categoria';
    //const ID = 'id_categoria';
    //const CREATED_AT = 'fecha_creacion';
    //const UPDATED_AT = 'fecha_modificacion';
    //public $timestamps = false;
    protected $fillable = [
        'id',
        'nombre',
        'descripcion',
        'id_usuario',
        'estado',
    ];

    public function modalidad_pago(){
        return $this->belongsToMany('Dist\Models\Modalidad_Pago','tipo_inmueble_modalidad_pago','id_tipo_inmueble','id_modalidad_pago');
    }
}
