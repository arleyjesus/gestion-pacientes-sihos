<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Paciente;

class PacienteApiTest extends TestCase
{
    // Test 1: Verificar que el endpoint GET /api/pacientes responde un status 200 OK
    public function test_puede_listar_pacientes(): void
    {
        $response = $this->getJson('/api/pacientes');

        $response->assertStatus(200);
    }

    // Test 2: Verificar que se puede crear un paciente mediante POST
    public function test_puede_crear_un_paciente(): void
    {
        $datos = [
            'tipo_documento_id' => 1,
            'numero_documento'  => '99887766',
            'nombre1'           => 'Test',
            'nombre2'           => 'Usuario',
            'apellido1'         => 'Demostracion',
            'apellido2'         => 'Prueba',
            'genero_id'         => 1,
            'departamento_id'   => 1,
            'municipio_id'      => 1,
            'correo'            => 'test_phpunit@mail.com',
        ];

        $response = $this->postJson('/api/pacientes', $datos);

        // Verificamos que responda status 201 (Creado) y contenga el mensaje de éxito
        $response->assertStatus(201)
                 ->assertJsonFragment(['mensaje' => 'Paciente creado correctamente']);
    }
}