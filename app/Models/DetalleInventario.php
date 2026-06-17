<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetalleInventario extends Model
{
    protected $table = 'detalle_inventario';
    public $timestamps = false;

    protected $fillable = [
        'inventario_id',
        'tipo_movimiento',
        'referencia',
        'observacion',
        'fecha',
        'cantidad_anterior',
        'movimiento',
        'cantidad_final'
    ];
}
