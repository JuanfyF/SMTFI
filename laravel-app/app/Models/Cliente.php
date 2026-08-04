<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    protected $table = 'clientes';
    protected $primaryKey = 'IdCliente';
    public $incrementing = true;
    protected $keyType = 'int';
    public $timestamps = false;

    protected $fillable = [
        'IdTipoDocumento',
        'CedulaRUC',
        'Apellidos',
        'Nombres',
        'NombreComercial',
        'FechaNacimiento',
        'Telefonos',
        'Direccion',
        'Ciudad',
        'Pais',
        'Email',
        'Estado',
        'aud_usuario_proc',
    ];
}
