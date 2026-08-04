<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Usuario extends Authenticatable
{
    protected $table = 'admusuarios';
    protected $primaryKey = 'IdUsuario';
    public $incrementing = true;
    protected $keyType = 'int';
    public $timestamps = false;

    protected $fillable = [
        'UserName',
        'CedulaUsuario',
        'NombresUsuario',
        'ApellidosUsuario',
        'EmailUsuario',
        'IdArea',
        'IdTipoUsuario',
        'Telefonos',
        'Direccion',
        'FechaNacimiento',
        'LugarNacimiento',
        'EstadoUsuario',
    ];

    protected $hidden = [
        'Password',
    ];

    public function tipoUsuario()
    {
        return $this->belongsTo(TipoUsuario::class, 'IdTipoUsuario');
    }
}
