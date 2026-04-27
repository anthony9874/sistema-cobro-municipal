<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReciboDetalle extends Model
{
    protected $fillable = [
        'recibo_id', 'concepto_id', 'tarifa_id',
        'precio_unit', 'meses', 'monto'
    ];

    public function recibo()
    {
        return $this->belongsTo(Recibo::class);
    }

    public function concepto()
    {
        return $this->belongsTo(Concepto::class);
    }

    public function tarifa()
    {
        return $this->belongsTo(Tarifa::class);
    }
}