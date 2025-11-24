<?php

namespace Database\Seeders;

use App\Models\Alojamiento;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;


class AlojamientoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        Alojamiento::insert([
            ['nombre' => 'Cabaña del Bosque', 'descripcion' => 'Lugar tranquilo', 'cantidad' => 5, 'precio' => 75],
            ['nombre' => 'Casa de Playa', 'descripcion' => 'Vista al mar', 'cantidad' => 3, 'precio' => 120],
            ['nombre' => 'Hotel Centro', 'descripcion' => 'En el corazón de la ciudad', 'cantidad' => 10, 'precio' => 90],
        ]);
    }
}
