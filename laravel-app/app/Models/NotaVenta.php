<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NotaVenta extends Model
{
    protected $table = 'nv_cabecera';
    protected $primaryKey = 'IdNotaVenta';
    public $incrementing = true;
    protected $keyType = 'int';
    public $timestamps = false;

    protected $fillable = [
        'IdAlmacen',
        'IdCliente',
        'Fecha',
        'nv_cabeceracol',
        'SecuencialSRI',
        'Subtotal',
        'Descuento',
        'Subtotal2',
        'Iva',
        'Total',
    ];

    public function almacen()
    {
        return $this->belongsTo(Almacen::class, 'IdAlmacen');
    }

    public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'IdCliente');
    }

    public function detalles()
    {
        return $this->hasMany(NotaVentaDetalle::class, 'IdNotaVenta');
    }
}
