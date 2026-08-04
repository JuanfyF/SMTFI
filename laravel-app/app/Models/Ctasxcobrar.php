<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ctasxcobrar extends Model
{
    protected $table = 'ctasxcobrar';
    protected $primaryKey = null;
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'IdMov',
        'TipDoc',
        'IdEmpresa',
        'IdCliente',
        'IdAlmacen',
        'FechaMov',
        'ValorFactura',
        'Estado',
    ];
}
