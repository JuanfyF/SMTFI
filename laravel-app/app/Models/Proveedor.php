<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Proveedor extends Model
{
    protected $table = 'proveedores';
    protected $primaryKey = 'IdProveedor';
    public $incrementing = true;
    protected $keyType = 'int';
    public $timestamps = false;

    protected $fillable = [
        'RUC',
        'DescripcionProveedor',
        'Direccion',
        'IdCiudad',
        'Email',
        'Telefonos',
        'EstadoProveedor',
        'aud_usuario_proc',
    ];
}
