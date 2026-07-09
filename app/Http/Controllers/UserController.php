<?php

namespace App\Http\Controllers;

use App\Models\Paciente;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    // 1. LEER: Obtener todos los pacientes (con opción de búsqueda)
    public function index(Request $request)
    {
        $query = Paciente::query();

        // Si el usuario busca por nombre o correo (para el Punto 3.4 del desafío)
        if ($request->has('search')) {
            $search = $request->search;
            $query->where('nombre1', 'like', "%{$search}%")
                  ->orWhere('apellido1', 'like', "%{$search}%")
                  ->orWhere('correo', 'like', "%{$search}%");
        }

        // Retornamos los pacientes en formato JSON
        return response()->json($query->get(), 200);
    }

    // 2. CREAR: Guardar un nuevo paciente con validaciones de seguridad
    public function store(Request $request)
    {
        // Validamos que los datos sean correctos y seguros
        $validator = Validator::make($request->all(), [
            'tipo_documento_id' => 'required|integer',
            'numero_documento'  => 'required|string|unique:pacientes,numero_documento',
            'nombre1'           => 'required|string|max:255',
            'nombre2'           => 'nullable|string|max:255',
            'apellido1'         => 'required|string|max:255',
            'apellido2'         => 'nullable|string|max:255',
            'genero_id'         => 'required|integer',
            'departamento_id'   => 'required|integer',
            'municipio_id'      => 'required|integer',
            'correo'            => 'required|email|unique:pacientes,correo',
        ]);

        if ($validator->fails()) {
            return response()->json(['errores' => $validator->errors()], 400);
        }

        // Si la validación pasa, creamos el paciente en la base de datos
        $paciente = Paciente::create($request->all());

        return response()->json([
            'mensaje'  => 'Paciente creado correctamente',
            'paciente' => $paciente
        ], 201);
    }

    // 3. LEER UNO: Obtener los datos de un solo paciente por su ID
    public function show(string $id)
    {
        $paciente = Paciente::find($id);

        if (!$paciente) {
            return response()->json(['error' => 'Paciente no encontrado'], 404);
        }

        return response()->json($paciente, 200);
    }

    // 4. ACTUALIZAR: Modificar los datos de un paciente existente
    public function update(Request $request, string $id)
    {
        $paciente = Paciente::find($id);

        if (!$paciente) {
            return response()->json(['error' => 'Paciente no encontrado'], 404);
        }

        // Validamos (ignorando el ID actual para que permita mantener el mismo número o correo)
        $validator = Validator::make($request->all(), [
            'tipo_documento_id' => 'required|integer',
            'numero_documento'  => 'required|string|unique:pacientes,numero_documento,' . $id,
            'nombre1'           => 'required|string|max:255',
            'apellido1'         => 'required|string|max:255',
            'genero_id'         => 'required|integer',
            'departamento_id'   => 'required|integer',
            'municipio_id'      => 'required|integer',
            'correo'            => 'required|email|unique:pacientes,correo,' . $id,
        ]);

        if ($validator->fails()) {
            return response()->json(['errores' => $validator->errors()], 400);
        }

        $paciente->update($request->all());

        return response()->json([
            'mensaje'  => 'Paciente actualizado correctamente',
            'paciente' => $paciente
        ], 200);
    }

    // 5. ELIMINAR: Borrar un registro de la base de datos
    public function destroy(string $id)
    {
        $paciente = Paciente::find($id);

        if (!$paciente) {
            return response()->json(['error' => 'Error al eliminar paciente: no encontrado'], 404);
        }

        $paciente->delete();

        return response()->json(['mensaje' => 'Paciente eliminado correctamente'], 200);
    }
}