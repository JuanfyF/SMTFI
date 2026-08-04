<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Caja extends Model
{
    protected $table = 'cajas';
    protected $primaryKey = 'IdCaja';
    public $incrementing = true;
    protected $keyType = 'int';
    public $timestamps = false;

    protected $fillable = [
        'IdAlmacen',
        'DescripcionCaja',
        'EstadoCaja',
    ];

    public function almacen()
    {
        return $this->belongsTo(Almacen::class, 'IdAlmacen');
    }
}
