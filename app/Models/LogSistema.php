<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LogSistema extends Model
{
    protected $table = 'logs_sistema';

    public $timestamps = false;

    protected $fillable = [
        'usuario_id', 'accion', 'tabla',
        'registro_id', 'descripcion', 'ip', 'fecha'
    ];

    protected $casts = [
        'fecha' => 'datetime',
    ];

    public function usuario()
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    public static function registrar($accion, $tabla, $registroId, $descripcion)
    {
        \DB::table('logs_sistema')->insert([
            'usuario_id'  => auth()->id(),
            'accion'      => $accion,
            'tabla'       => $tabla,
            'registro_id' => $registroId,
            'descripcion' => $descripcion,
            'ip'          => request()->ip(),
            'fecha'       => now(),
        ]);
    }
}