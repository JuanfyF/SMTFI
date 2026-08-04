<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TipoUsuario extends Model
{
    protected $table = 'admtipousuario';
    protected $primaryKey = 'IdTipoUsuario';
    public $incrementing = true;
    protected $keyType = 'int';
    public $timestamps = false;

    protected $fillable = [
        'DescripcionTipoUsuario',
        'Estado',
    ];
}
