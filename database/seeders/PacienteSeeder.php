<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class PacienteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('pacientes')->insert([
            ['tipo_documento_id' => 1, 'numero_documento' => '10101010', 'nombre1' => 'Juan', 'nombre2' => 'David', 'apellido1' => 'Pérez', 'apellido2' => 'Rodríguez', 'genero_id' => 1, 'departamento_id' => 1, 'municipio_id' => 1, 'correo' => 'juan@mail.com', 'created_at' => now(), 'updated_at' => now()],
            ['tipo_documento_id' => 1, 'numero_documento' => '20202020', 'nombre1' => 'María', 'nombre2' => 'Isabel', 'apellido1' => 'Gómez', 'apellido2' => 'López', 'genero_id' => 2, 'departamento_id' => 2, 'municipio_id' => 3, 'correo' => 'maria@mail.com', 'created_at' => now(), 'updated_at' => now()],
            ['tipo_documento_id' => 2, 'numero_documento' => '30303030', 'nombre1' => 'Carlos', 'nombre2' => 'Andrés', 'apellido1' => 'Rodríguez', 'apellido2' => null, 'genero_id' => 1, 'departamento_id' => 3, 'municipio_id' => 5, 'correo' => 'carlos@mail.com', 'created_at' => now(), 'updated_at' => now()],
            ['tipo_documento_id' => 1, 'numero_documento' => '40404040', 'nombre1' => 'Ana', 'nombre2' => 'Lucía', 'apellido1' => 'Martínez', 'apellido2' => 'Sánchez', 'genero_id' => 2, 'departamento_id' => 4, 'municipio_id' => 7, 'correo' => 'ana@mail.com', 'created_at' => now(), 'updated_at' => now()],
            ['tipo_documento_id' => 1, 'numero_documento' => '50505050', 'nombre1' => 'Luis', 'nombre2' => 'Alberto', 'apellido1' => 'García', 'apellido2' => null, 'genero_id' => 1, 'departamento_id' => 5, 'municipio_id' => 9, 'correo' => 'luis@mail.com', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
