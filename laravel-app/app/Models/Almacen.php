<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Almacen extends Model
{
    protected $table = 'almacenes';
    protected $primaryKey = 'IdAlmacen';
    public $incrementing = true;
    protected $keyType = 'int';
    public $timestamps = false;

    protected $fillable = [
        'DescripcionAlmacen',
        'IdBodega',
        'IdPunto',
        'DireccionAlmacen',
        'TelefonosAlmacen',
        'EstadoAlmacen',
        'aud_usuario_proc',
    ];

    public function scopeActivos($query)
    {
        return $query->where('EstadoAlmacen', 'A');
    }
}
