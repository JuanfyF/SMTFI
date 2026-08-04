<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CuadreCaja extends Model
{
    protected $table = 'cuadrescaja';
    protected $primaryKey = null;
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'IdAsignacion',
        'IdTipoCuadre',
        'CuadreFecha',
        'CuadreValorEfectivo',
        'CuadreCantidadCheques',
        'CuadreValorCheques',
        'CuadreCantidadTC',
        'CuadreValorTC',
        'CuadreCantidadCredito',
        'CuadreValorCredito',
        'CuadreCantidadOtros',
        'CuadreValorOtros',
        'CuadreCantNV',
        'CuadreValorNV',
        'CuadreCantNC',
        'CuadreValorNC',
        'Total',
        'aud_usuario_proc',
        'aud_fecha_proc',
    ];

    public function controlCaja()
    {
        return $this->belongsTo(ControlCaja::class, 'IdAsignacion');
    }
}
