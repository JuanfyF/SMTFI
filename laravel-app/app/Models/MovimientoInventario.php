<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MovimientoInventario extends Model
{
    protected $table = 'movimientosinventarios';
    protected $primaryKey = 'IdMovInventario';
    public $incrementing = true;
    protected $keyType = 'int';
    public $timestamps = false;

    protected $fillable = [
        'IdCodigoTraslado',
        'FechaMovimiento',
        'IdAlmacen',
        'IdBodega',
        'IdBodegaOrigen',
        'IdBodegaDestino',
        'Observacion',
        'EstadoMovimiento',
        'aud_usuario_proc',
    ];

    public function almacen()
    {
        return $this->belongsTo(Almacen::class, 'IdAlmacen');
    }

    public function detalles()
    {
        return $this->hasMany(MovimientoInventarioDetalle::class, 'IdMovInventario');
    }
}
