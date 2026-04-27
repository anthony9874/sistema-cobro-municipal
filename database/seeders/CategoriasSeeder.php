<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategoriasSeeder extends Seeder
{
    public function run(): void
    {
        $categorias = [
            ['nombre' => 'Vivienda',                 'descripcion' => 'Uso residencial',                    'estado' => 'activo'],
            ['nombre' => 'Bares y Cantinas',         'descripcion' => 'Bares, cantinas y similares',        'estado' => 'activo'],
            ['nombre' => 'Comercio y Tiendas',       'descripcion' => 'Comercio menor y tiendas',           'estado' => 'activo'],
            ['nombre' => 'Hotel',                    'descripcion' => 'Hoteles y hospedajes',               'estado' => 'activo'],
            ['nombre' => 'Hotel-Grifo-Restaurante',  'descripcion' => 'Hotel, grifo y restaurante',         'estado' => 'activo'],
            ['nombre' => 'Comercio Mayor a 150',     'descripcion' => 'Comercio con área mayor a 150 m2',   'estado' => 'activo'],
            ['nombre' => 'Empresas',                 'descripcion' => 'Empresas según ordenanza',           'estado' => 'activo'],
        ];

        foreach ($categorias as $categoria) {
            DB::table('categorias')->insert($categoria);
        }
    }
}