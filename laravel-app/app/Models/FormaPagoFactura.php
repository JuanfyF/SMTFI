<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FormaPagoFactura extends Model
{
    protected $table = 'formapagofactura';
    protected $primaryKey = null;
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'IdAlmacen',
        'TipDoc',
        'IdMovta',
        'IdSecuencial',
        'IdFormaPago',
        'IdBanco',
        'IdTarjetas',
        'Numero',
        'Valor',
        'aud_usuario_proc',
        'Estado',
    ];
}
