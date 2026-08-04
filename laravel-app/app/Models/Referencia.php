<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Referencia extends Model
{
    protected $table = 'referencias';
    protected $primaryKey = 'IdReferencia';
    public $incrementing = true;
    protected $keyType = 'int';
    public $timestamps = false;

    protected $fillable = [
        'CodigoBarra',
        'DescripcionReferencia',
        'IdMarca',
        'IdEditorial',
        'AnioEdicion',
        'IdAutor',
        'IdCategoria',
        'IdSubCategoria',
        'IdProveedor',
        'Isbn',
        'IdNivel',
        'Costo1',
        'CostoPromedio',
        'UltimoCosto',
        'Descuento',
        'Pvp',
        'CargaIva',
        'pvpfinal',
        'IdUbicacion',
        'Stock',
        'Estado',
        'descripcionamplia',
    ];

    public function marca()
    {
        return $this->belongsTo(Marca::class, 'IdMarca');
    }

    public function categoria()
    {
        return $this->belongsTo(Categoria::class, 'IdCategoria');
    }

    public function subCategoria()
    {
        return $this->belongsTo(SubCategoria::class, 'IdSubCategoria');
    }

    public function proveedor()
    {
        return $this->belongsTo(Proveedor::class, 'IdProveedor');
    }

    public function editorial()
    {
        return $this->belongsTo(Editorial::class, 'IdEditorial');
    }

    public function autor()
    {
        return $this->belongsTo(Autor::class, 'IdAutor');
    }
}
