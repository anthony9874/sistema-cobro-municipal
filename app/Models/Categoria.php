<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    protected $fillable = ['nombre', 'descripcion', 'estado'];

    public function tarifas()
    {
        return $this->hasMany(Tarifa::class);
    }

    public function contribuyentes()
    {
        return $this->hasMany(Contribuyente::class);
    }

    public function historialCategorias()
    {
        return $this->hasMany(HistorialCategoria::class);
    }
}