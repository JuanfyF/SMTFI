<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Movta extends Model
{
    protected $table = 'movta';
    protected $primaryKey = 'IdMov';
    public $incrementing = true;
    protected $keyType = 'int';
    public $timestamps = false;

    protected $fillable = [
        'TipDoc',
        'Caja',
        'Fecha',
        'SubTotal',
        'Descuento',
        'Impuesto',
        'Total',
        'IdAsignacion',
        'IdAlmacen',
        'IdCliente',
        'IdEmpresa',
        'FactSri',
        'Estado',
        'aud_usuario_proc',
    ];

    public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'IdCliente');
    }

    public function almacen()
    {
        return $this->belongsTo(Almacen::class, 'IdAlmacen');
    }

    public function detalles()
    {
        return $this->hasMany(Movref::class, 'IdMov');
    }

    public function formasPago()
    {
        return $this->hasMany(FormaPagoFactura::class, 'IdMovta');
    }
}
