<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class MunicipioSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('municipios')->insert([
            ['departamento_id' => 1, 'nombre' => 'Bogotá'],
            ['departamento_id' => 1, 'nombre' => 'Soacha'],
            ['departamento_id' => 2, 'nombre' => 'Medellín'],
            ['departamento_id' => 2, 'nombre' => 'Envigado'],
            ['departamento_id' => 3, 'nombre' => 'Cali'],
            ['departamento_id' => 3, 'nombre' => 'Palmira'],
            ['departamento_id' => 4, 'nombre' => 'Chía'],
            ['departamento_id' => 4, 'nombre' => 'Zipaquirá'],
            ['departamento_id' => 5, 'nombre' => 'Bucaramanga'],
            ['departamento_id' => 5, 'nombre' => 'Girón'],
        ]);
    }
}
