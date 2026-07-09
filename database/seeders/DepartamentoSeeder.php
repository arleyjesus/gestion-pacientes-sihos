<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DepartamentoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('departamentos')->insert([
            ['nombre' => 'Bogotá'],
            ['nombre' => 'Antioquia'],
            ['nombre' => 'Valle del Cauca'],
            ['nombre' => 'Cundinamarca'],
            ['nombre' => 'Santander'],
        ]);
    }
}
