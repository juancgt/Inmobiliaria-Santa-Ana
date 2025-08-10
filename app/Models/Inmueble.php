<?php

namespace Dist\Models;

use Illuminate\Database\Eloquent\Model;

class Inmueble extends Model
{
    protected $table="inmueble";
    protected $fillable = [
        'id',
        'nombre',
        'descripcion',
        'id_tipo_inmueble',
        'id_ubicacion',
        'estado',
        'id_usuario',

    ];
    public function tipo_inmueble()
    {
        return $this->belongsTo('Dist\Models\Tipo_Inmueble','id_tipo_inmueble');
    }
    public function ubicacion()
    {
        return $this->belongsTo('Dist\Models\Ubicacion','id_ubicacion');
    }
    public function precio()
    {
        return $this->hasMany('Dist\Models\Precio','id_inmueble');
    }
    public function archivo()
    {
        return $this->hasMany('Dist\Models\Archivo','id_inmueble');
    }
}
