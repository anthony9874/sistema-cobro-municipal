<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'nombre', 'email', 'password', 'rol', 'estado'
    ];

    protected $hidden = [
        'password', 'remember_token'
    ];

    public function recibos()
    {
        return $this->hasMany(Recibo::class, 'usuario_id');
    }

    public function logs()
    {
        return $this->hasMany(LogSistema::class, 'usuario_id');
    }

    public function cortesRegistrados()
    {
        return $this->hasMany(CorteServicio::class, 'usuario_id');
    }

    public function exoneracionesRegistradas()
    {
        return $this->hasMany(Exoneracion::class, 'usuario_id');
    }

    public function isAdmin()
    {
        return $this->rol === 'administrador';
    }
}