<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HistorialCategoria extends Model
{
    protected $fillable = [
        'contribuyente_id', 'categoria_id',
        'fecha_inicio', 'fecha_fin'
    ];

    protected $casts = [
        'fecha_inicio' => 'date',
        'fecha_fin'    => 'date',
    ];

    public function contribuyente()
    {
        return $this->belongsTo(Contribuyente::class);
    }

    public function categoria()
    {
        return $this->belongsTo(Categoria::class);
    }
}