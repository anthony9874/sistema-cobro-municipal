<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ConceptosSeeder extends Seeder
{
    public function run(): void
    {
        $conceptos = [
            ['codigo_contable' => 'COD. 1.3.1.3.1.1',  'nombre' => 'Agua Potable',                          'grupo' => 'agua',     'orden' => 1, 'estado' => 'activo'],
            ['codigo_contable' => 'COD. 1.3.3.9.2.23', 'nombre' => 'Limpieza Pública - Residuos Sólidos',   'grupo' => 'arbitrio', 'orden' => 2, 'estado' => 'activo'],
            ['codigo_contable' => 'COD. 1.3.3.9.2.27', 'nombre' => 'Parques y Jardines',                    'grupo' => 'arbitrio', 'orden' => 3, 'estado' => 'activo'],
            ['codigo_contable' => 'COD. 1.3.3',        'nombre' => 'Serenazgo',                             'grupo' => 'arbitrio', 'orden' => 4, 'estado' => 'activo'],
        ];

        foreach ($conceptos as $concepto) {
            DB::table('conceptos')->insert($concepto);
        }
    }
}