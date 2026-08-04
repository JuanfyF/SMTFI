<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FacturaProveedor extends Model
{
    protected $table = 'factprov';
    protected $primaryKey = 'IdFacturaProveedor';
    public $incrementing = true;
    protected $keyType = 'int';
    public $timestamps = false;

    protected $fillable = [
        'IdFacturaProveedorSRI',
        'Fecha',
        'IdProveedor',
        'SubTotal',
        'Descuento',
        'Iva',
        'Total',
        'IdFormaPago',
        'IdAlmacen',
        'IdBodega',
        'EstadoFinancieroFactura',
        'EstadoFactura',
        'aud_usuario_proc',
        'aud_fecha_proc',
        'IdBanco',
        'NumeroCuenta',
        'Referencia',
    ];

    public function proveedor()
    {
        return $this->belongsTo(Proveedor::class, 'IdProveedor');
    }

    public function retenciones()
    {
        return $this->hasMany(Retencion::class, 'IdFacturaProveedor');
    }
}
