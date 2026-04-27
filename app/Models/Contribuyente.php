<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contribuyente extends Model
{
    protected $fillable = [
        'codigo', 'nombre', 'dni', 'direccion',
        'numero_direccion', 'telefono', 'categoria_id',
        'fecha_inicio_cobro', 'estado'
    ];

    protected $casts = [
        'fecha_inicio_cobro' => 'date',
    ];

    public function categoria()
    {
        return $this->belongsTo(Categoria::class);
    }

    public function historialCategorias()
    {
        return $this->hasMany(HistorialCategoria::class);
    }

    public function recibos()
    {
        return $this->hasMany(Recibo::class);
    }

    public function cortesServicio()
    {
        return $this->hasMany(CorteServicio::class);
    }

    public function exoneraciones()
    {
        return $this->hasMany(Exoneracion::class);
    }

    public function tieneCortActivo()
    {
        return $this->cortesServicio()
            ->whereNull('fecha_fin')
            ->exists();
    }

    public function categoriaEnFecha($fecha)
    {
        $historial = $this->historialCategorias()
            ->where('fecha_inicio', '<=', $fecha)
            ->where(function($q) use ($fecha) {
                $q->whereNull('fecha_fin')
                  ->orWhere('fecha_fin', '>=', $fecha);
            })
            ->first();

        return $historial ? $historial->categoria : $this->categoria;
    }
}