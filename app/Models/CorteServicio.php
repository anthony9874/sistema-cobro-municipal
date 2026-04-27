<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CorteServicio extends Model
{
    protected $table = 'cortes_servicio';

    protected $fillable = [
        'contribuyente_id', 'tipo',
        'fecha_inicio', 'fecha_fin',
        'motivo', 'usuario_id'
    ];

    protected $casts = [
        'fecha_inicio' => 'date',
        'fecha_fin'    => 'date',
    ];

    public function contribuyente()
    {
        return $this->belongsTo(Contribuyente::class);
    }

    public function usuario()
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    public function estaActivo()
    {
        return is_null($this->fecha_fin);
    }
}