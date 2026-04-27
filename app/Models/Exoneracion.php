<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Exoneracion extends Model
{
    protected $table = 'exoneraciones';

    protected $fillable = [
        'contribuyente_id', 'concepto_id',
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

    public function concepto()
    {
        return $this->belongsTo(Concepto::class);
    }

    public function usuario()
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    public function estaActiva()
    {
        return is_null($this->fecha_fin);
    }
}