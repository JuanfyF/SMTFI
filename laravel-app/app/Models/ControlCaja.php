<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ControlCaja extends Model
{
    protected $table = 'controlcaja';
    protected $primaryKey = 'IdAsignacion';
    public $incrementing = true;
    protected $keyType = 'int';
    public $timestamps = false;

    protected $fillable = [
        'IdCaja',
        'IdTurno',
        'IdCajero',
        'IdAlmacen',
        'FechaAsignacion',
        'Base',
        'EstadoAsignacion',
        'aud_fecha_proc',
        'aud_usuario_proc',
    ];

    public function caja()
    {
        return $this->belongsTo(Caja::class, 'IdCaja');
    }

    public function almacen()
    {
        return $this->belongsTo(Almacen::class, 'IdAlmacen');
    }

    public function cajero()
    {
        return $this->belongsTo(Usuario::class, 'IdCajero', 'IdUsuario');
    }

    public function cuadres()
    {
        return $this->hasMany(CuadreCaja::class, 'IdAsignacion');
    }
}
