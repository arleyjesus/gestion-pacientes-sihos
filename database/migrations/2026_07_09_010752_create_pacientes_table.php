<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pacientes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tipo_documento_id')->constrained('tipos_documento'); // Relación 1
            $table->string('numero_documento')->unique(); // Único por paciente
            $table->string('nombre1');
            $table->string('nombre2')->nullable(); // Campo opcional
            $table->string('apellido1');
            $table->string('apellido2')->nullable(); // Campo opcional
            $table->foreignId('genero_id')->constrained('generos'); // Relación 2
            $table->foreignId('departamento_id')->constrained('departamentos'); // Relación 3
            $table->foreignId('municipio_id')->constrained('municipios'); // Relación 4
            $table->string('correo')->unique(); // Único por paciente
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pacientes');
    }
};
