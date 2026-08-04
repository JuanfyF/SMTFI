<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PorcentajeRetencionIva extends Model
{
    protected $table = 'porcentajesretencionesiva';
    protected $primaryKey = 'IdPorcentajeRetencionIva';
    public $incrementing = true;
    protected $keyType = 'int';
    public $timestamps = false;

    protected $fillable = [
        'PorcentajeRetencionIva',
        'CodigoSRI',
        'Descripcion',
        'Estado',
    ];
}
