<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tarifa extends Model
{
    protected $fillable = [
        'categoria_id', 'concepto_id', 'precio',
        'vigente_desde', 'vigente_hasta', 'ordenanza'
    ];

    protected $casts = [
        'vigente_desde' => 'date',
        'vigente_hasta' => 'date',
    ];

    public function categoria()
    {
        return $this->belongsTo(Categoria::class);
    }

    public function concepto()
    {
        return $this->belongsTo(Concepto::class);
    }

    public function reciboDetalles()
    {
        return $this->hasMany(ReciboDetalle::class);
    }
}