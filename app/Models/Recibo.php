<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Recibo extends Model
{
    protected $fillable = [
        'numero_correlativo', 'anio', 'numero_recibo',
        'contribuyente_id', 'usuario_id', 'estado',
        'periodo_desde', 'periodo_hasta', 'meses_pagados',
        'subtotal', 'mora_intereses', 'total',
        'fecha_emision', 'ultimo_dia_pago',
        'motivo_anulacion', 'usuario_anulacion', 'fecha_anulacion',
        'nro_recibo_caja'
    ];

    protected $casts = [
        'fecha_emision'   => 'datetime',
        'ultimo_dia_pago' => 'date',
        'fecha_anulacion' => 'datetime',
    ];

    public function contribuyente()
    {
        return $this->belongsTo(Contribuyente::class);
    }

    public function usuario()
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    public function usuarioAnulacion()
    {
        return $this->belongsTo(User::class, 'usuario_anulacion');
    }

    public function detalles()
    {
        return $this->hasMany(ReciboDetalle::class);
    }

    public static function generarNumero($anio)
    {
        $ultimo = self::where('anio', $anio)->max('numero_correlativo');
        $siguiente = ($ultimo ?? 0) + 1;
        return [
            'correlativo'    => $siguiente,
            'numero_recibo'  => str_pad($siguiente, 6, '0', STR_PAD_LEFT) . '-' . $anio,
        ];
    }
}