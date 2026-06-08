<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Materia;

class MateriaSeeder extends Seeder
{
    //Inserta datos iniciales de materias para pruebas
    public function run(): void
    {
        //Limpiar registros existentes
        Materia::truncate();

        //Datos de ejemplo para poblar la base de datos
        $materias = [
            ['nombre'=>'Programación Avanzada','codigo'=>'SIS-500','creditos'=>5,'nota_obtenida'=>82],
            ['nombre'=>'Base de Datos II','codigo'=>'SIS-480','creditos'=>4,'nota_obtenida'=>71],
            ['nombre'=>'Redes de Computadoras','codigo'=>'SIS-460','creditos'=>4,'nota_obtenida'=>68],
            ['nombre'=>'Inglés Técnico','codigo'=>'ING-300','creditos'=>3,'nota_obtenida'=>45],
        ];

        foreach ($materias as $m) {
            Materia::create($m);
        }
    }
}