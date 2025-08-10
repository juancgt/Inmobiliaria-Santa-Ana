<?php

namespace Dist\Models;

use Illuminate\Database\Eloquent\Model;

class archivo extends Model
{
    protected $table="archivo";
    protected $fillable = [
        'id',
        'archivo',
        'id_inmueble',
        'estado',
        'id_usuario',
    ];
}
