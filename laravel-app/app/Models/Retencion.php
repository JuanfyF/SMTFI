<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Retencion extends Model
{
    protected $table = 'retenciones';
    protected $primaryKey = 'IdRetencion';
    public $incrementing = true;
    protected $keyType = 'int';
    public $timestamps = false;

    protected $fillable = [
        'IdFacturaProveedor',
        'NumeroCompletoFactura',
        'SecSRI',
        'SubTotal',
        'Iva',
        'IdPorcentajeRetencionFuente',
        'ValorRetenidoFuente',
        'IdPorcentajeRetencionIva',
        'ValorRetenidoIva',
        'Total',
        'FechaRetencion',
        'Estado',
        'aud_fecha_proc',
        'aud_usuario_proc',
    ];

    public function facturaProveedor()
    {
        return $this->belongsTo(FacturaProveedor::class, 'IdFacturaProveedor');
    }

    public function porcentajeFuente()
    {
        return $this->belongsTo(PorcentajeRetencionFuente::class, 'IdPorcentajeRetencionFuente');
    }

    public function porcentajeIva()
    {
        return $this->belongsTo(PorcentajeRetencionIva::class, 'IdPorcentajeRetencionIva');
    }
}
