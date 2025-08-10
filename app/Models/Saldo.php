<?php

namespace Dist\Models;

use Illuminate\Database\Eloquent\Model;

class Saldo extends Model
{
    protected $table="saldo";
    protected $fillable = [
        'id',
        'id_compra',
        'saldo',
        'estado',
        'id_usuario',
    ];
}
