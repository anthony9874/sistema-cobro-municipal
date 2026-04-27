<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TarifasSeeder extends Seeder
{
    public function run(): void
    {
        // IDs de categorias:
        // 1=Vivienda, 2=Bares y Cantinas, 3=Comercio y Tiendas
        // 4=Hotel, 5=Hotel-Grifo-Restaurante, 6=Comercio Mayor a 150, 7=Empresas

        // IDs de conceptos:
        // 1=Agua Potable, 2=Limpieza Pública, 3=Parques y Jardines, 4=Serenazgo

        $tarifas = [
            // VIVIENDA — Total S/. 9.00/mes
            ['categoria_id' => 1, 'concepto_id' => 1, 'precio' => 4.00, 'vigente_desde' => '2020-01-01', 'ordenanza' => 'N° 005-2020/CM-MDSM'],
            ['categoria_id' => 1, 'concepto_id' => 2, 'precio' => 1.70, 'vigente_desde' => '2020-01-01', 'ordenanza' => 'N° 005-2020/CM-MDSM'],
            ['categoria_id' => 1, 'concepto_id' => 3, 'precio' => 1.70, 'vigente_desde' => '2020-01-01', 'ordenanza' => 'N° 005-2020/CM-MDSM'],
            ['categoria_id' => 1, 'concepto_id' => 4, 'precio' => 1.60, 'vigente_desde' => '2020-01-01', 'ordenanza' => 'N° 005-2020/CM-MDSM'],

            // BARES Y CANTINAS — Total S/. 12.00/mes
            ['categoria_id' => 2, 'concepto_id' => 1, 'precio' => 4.50, 'vigente_desde' => '2020-01-01', 'ordenanza' => 'N° 005-2020/CM-MDSM'],
            ['categoria_id' => 2, 'concepto_id' => 2, 'precio' => 3.20, 'vigente_desde' => '2020-01-01', 'ordenanza' => 'N° 005-2020/CM-MDSM'],
            ['categoria_id' => 2, 'concepto_id' => 3, 'precio' => 2.20, 'vigente_desde' => '2020-01-01', 'ordenanza' => 'N° 005-2020/CM-MDSM'],
            ['categoria_id' => 2, 'concepto_id' => 4, 'precio' => 2.10, 'vigente_desde' => '2020-01-01', 'ordenanza' => 'N° 005-2020/CM-MDSM'],

            // COMERCIO Y TIENDAS — Total S/. 10.00/mes
            ['categoria_id' => 3, 'concepto_id' => 1, 'precio' => 3.50, 'vigente_desde' => '2020-01-01', 'ordenanza' => 'N° 005-2020/CM-MDSM'],
            ['categoria_id' => 3, 'concepto_id' => 2, 'precio' => 2.20, 'vigente_desde' => '2020-01-01', 'ordenanza' => 'N° 005-2020/CM-MDSM'],
            ['categoria_id' => 3, 'concepto_id' => 3, 'precio' => 2.20, 'vigente_desde' => '2020-01-01', 'ordenanza' => 'N° 005-2020/CM-MDSM'],
            ['categoria_id' => 3, 'concepto_id' => 4, 'precio' => 2.10, 'vigente_desde' => '2020-01-01', 'ordenanza' => 'N° 005-2020/CM-MDSM'],

            // HOTEL — Total S/. 20.00/mes
            ['categoria_id' => 4, 'concepto_id' => 1, 'precio' => 8.50, 'vigente_desde' => '2020-01-01', 'ordenanza' => 'N° 005-2020/CM-MDSM'],
            ['categoria_id' => 4, 'concepto_id' => 2, 'precio' => 7.20, 'vigente_desde' => '2020-01-01', 'ordenanza' => 'N° 005-2020/CM-MDSM'],
            ['categoria_id' => 4, 'concepto_id' => 3, 'precio' => 2.20, 'vigente_desde' => '2020-01-01', 'ordenanza' => 'N° 005-2020/CM-MDSM'],
            ['categoria_id' => 4, 'concepto_id' => 4, 'precio' => 2.10, 'vigente_desde' => '2020-01-01', 'ordenanza' => 'N° 005-2020/CM-MDSM'],

            // HOTEL-GRIFO-RESTAURANTE — Total S/. 25.00/mes
            ['categoria_id' => 5, 'concepto_id' => 1, 'precio' => 10.50, 'vigente_desde' => '2020-01-01', 'ordenanza' => 'N° 005-2020/CM-MDSM'],
            ['categoria_id' => 5, 'concepto_id' => 2, 'precio' => 8.20,  'vigente_desde' => '2020-01-01', 'ordenanza' => 'N° 005-2020/CM-MDSM'],
            ['categoria_id' => 5, 'concepto_id' => 3, 'precio' => 3.20,  'vigente_desde' => '2020-01-01', 'ordenanza' => 'N° 005-2020/CM-MDSM'],
            ['categoria_id' => 5, 'concepto_id' => 4, 'precio' => 3.10,  'vigente_desde' => '2020-01-01', 'ordenanza' => 'N° 005-2020/CM-MDSM'],

            // EMPRESAS — solo agua por ahora
            ['categoria_id' => 7, 'concepto_id' => 1, 'precio' => 20.50, 'vigente_desde' => '2020-01-01', 'ordenanza' => 'N° 005-2020/CM-MDSM'],
        ];

        foreach ($tarifas as $tarifa) {
            DB::table('tarifas')->insert($tarifa);
        }
    }
}