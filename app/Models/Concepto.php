<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Concepto extends Model
{
    protected $fillable = [
        'codigo_contable', 'nombre', 'grupo', 'orden', 'estado'
    ];

    public function tarifas()
    {
        return $this->hasMany(Tarifa::class);
    }

    public function reciboDetalles()
    {
        return $this->hasMany(ReciboDetalle::class);
    }

    public function exoneraciones()
    {
        return $this->hasMany(Exoneracion::class);
    }
}