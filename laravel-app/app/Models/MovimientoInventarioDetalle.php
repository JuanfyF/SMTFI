<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MovimientoInventarioDetalle extends Model
{
    protected $table = 'movimientosinventariosdetalle';
    protected $primaryKey = null;
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'IdMovInventario',
        'Secuencial',
        'IdReferencia',
        'Cantidad',
        'CostoPromedio',
    ];

    public function referencia()
    {
        return $this->belongsTo(Referencia::class, 'IdReferencia');
    }
}
