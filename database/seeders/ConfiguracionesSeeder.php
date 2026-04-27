<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ConfiguracionesSeeder extends Seeder
{
    public function run(): void
    {
        $configs = [
            ['clave' => 'nombre_municipalidad', 'valor' => 'Municipalidad Distrital de San Mateo', 'descripcion' => 'Nombre en cabecera del recibo'],
            ['clave' => 'ruc',                  'valor' => '20196625608',                          'descripcion' => 'RUC de la municipalidad'],
            ['clave' => 'direccion',             'valor' => 'Plaza de Armas s/n',                  'descripcion' => 'Dirección en el recibo'],
            ['clave' => 'distrito',              'valor' => 'San Mateo',                           'descripcion' => 'Nombre del distrito'],
            ['clave' => 'provincia',             'valor' => 'Huarochirí',                          'descripcion' => 'Nombre de la provincia'],
            ['clave' => 'nombre_alcalde',        'valor' => 'Julio César del Pozo Campos',         'descripcion' => 'Nombre del alcalde en recibo'],
            ['clave' => 'cargo_alcalde',         'valor' => 'Alcalde',                             'descripcion' => 'Cargo en el recibo'],
            ['clave' => 'ordenanza_vigente',     'valor' => 'N° 005-2020/CM-MDSM',                'descripcion' => 'Referencia legal en recibos'],
            ['clave' => 'moneda_simbolo',        'valor' => 'S/',                                  'descripcion' => 'Símbolo de moneda'],
            ['clave' => 'mora_porcentaje',       'valor' => '0.00',                                'descripcion' => '% de mora (0 = sin mora)'],
            ['clave' => 'mora_descripcion',      'valor' => 'Mora e Intereses',                    'descripcion' => 'Texto en el recibo'],
        ];

        foreach ($configs as $config) {
            DB::table('configuraciones')->insert($config);
        }
    }
}