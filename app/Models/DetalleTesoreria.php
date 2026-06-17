<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetalleTesoreria extends Model
{
    protected $table = 'detalle_tesoreria';
    public $timestamps = false;

    protected $fillable = [
        'tesoreria_id',
        'factura_id',
        'tipo_movimiento',
        'metodo_pago',
        'descripcion',
        'fecha',
        'saldo_anterior',
        'movimiento',
        'saldo_final'
    ];
}
