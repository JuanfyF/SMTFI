<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PeriodoLectivo extends Model
{
    protected $table = 'periodoslectivos';
    protected $primaryKey = 'IdPeriodoLectivo';
    public $incrementing = true;
    protected $keyType = 'int';
    public $timestamps = false;

    protected $fillable = [
        'DescripcionPeriodo',
        'FechaInicio',
        'FechaFin',
        'Estado',
    ];
}
