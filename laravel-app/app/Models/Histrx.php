<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Histrx extends Model
{
    protected $table = 'histrx';
    protected $primaryKey = 'IdMov';
    public $incrementing = true;
    protected $keyType = 'int';
    public $timestamps = false;

    protected $fillable = [
        'TipDoc',
        'IdSecuencial',
        'FechaMov',
        'HoraMov',
        'IdCliente',
        'IdProveedor',
        'IdAlmacen',
        'SubtotalFactura',
        'IvaFactura',
        'TotalFactura',
        'Estado',
        'IdEmpresa',
        'aud_usuario_proc',
    ];

    protected $casts = [
        'FechaMov' => 'date',
        'SubtotalFactura' => 'decimal:2',
        'IvaFactura' => 'decimal:2',
        'TotalFactura' => 'decimal:2',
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
        return $this->hasMany(Movta::class, 'IdMov');
    }

    public function formasPago()
    {
        return $this->hasMany(FormaPagoFactura::class, 'IdMovta');
    }
}
