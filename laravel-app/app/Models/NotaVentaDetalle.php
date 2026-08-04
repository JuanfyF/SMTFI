<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NotaVentaDetalle extends Model
{
    protected $table = 'nv_detalle';
    protected $primaryKey = null;
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'IdNotaVenta',
        'IdProducto',
        'Cantidad',
        'Precio',
        'Descuento',
        'Subtotal',
        'Iva',
        'TotalLinea',
    ];

    public function notaVenta()
    {
        return $this->belongsTo(NotaVenta::class, 'IdNotaVenta');
    }

    public function producto()
    {
        return $this->belongsTo(Referencia::class, 'IdProducto', 'IdReferencia');
    }
}
