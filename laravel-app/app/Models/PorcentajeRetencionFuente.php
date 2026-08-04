<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PorcentajeRetencionFuente extends Model
{
    protected $table = 'porcentajesretencionesfuente';
    protected $primaryKey = 'IdPorcentajeRetencionFuente';
    public $incrementing = true;
    protected $keyType = 'int';
    public $timestamps = false;

    protected $fillable = [
        'PorcentajeRetencionFuente',
        'DescripcionRetencionFuente',
        'Formulario',
        'CodigoAnexo',
        'EstadoRetencionFuente',
    ];
}
