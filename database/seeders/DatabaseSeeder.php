<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AdminSeeder::class,
            ConfiguracionesSeeder::class,
            CategoriasSeeder::class,
            ConceptosSeeder::class,
            TarifasSeeder::class, 
        ]);
    }
}