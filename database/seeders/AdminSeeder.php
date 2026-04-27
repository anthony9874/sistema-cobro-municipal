<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'nombre'   => 'Administrador',
            'email'    => 'admin@municipalidad.com',
            'password' => Hash::make('admin123'),
            'rol'      => 'administrador',
            'estado'   => 'activo',
        ]);
    }
}