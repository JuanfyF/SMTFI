<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Movref extends Model
{
    protected $table = 'movref';
    protected $primaryKey = null;
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'IdAlmacen',
        'TipDoc',
        'IdCaja',
        'IdMov',
        'Item',
        'IdReferencia',
        'Cantidad',
        'Precio',
        'TotalBruto',
        'Descuento',
        'SubTotalLinea',
        'ValorImpto',
        'TotalLinea',
        'FactorImpto',
        'Lote',
        'CostoVenta',
    ];

    public function referencia()
    {
        return $this->belongsTo(Referencia::class, 'IdReferencia');
    }
}
