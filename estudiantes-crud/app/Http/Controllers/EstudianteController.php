<?php

namespace App\Http\Controllers;

use App\Models\Estudiante;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EstudianteController extends Controller
{
    public function index()
    {
        $estudiantes = Estudiante::orderBy('id')->get();

        return response()->json($estudiantes, 200);
    }

    public function show(int $id)
    {
        $estudiante = Estudiante::findOrFail($id);

        return response()->json($estudiante, 200);
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'nombre' => ['required', 'string', 'max:100'],
            'numero_cuenta' => ['required', 'regex:/^[0-9]{11}$/', 'unique:estudiantes,numero_cuenta'],
            'dni' => ['required', 'regex:/^[0-9]{13}$/', 'unique:estudiantes,dni'],
            'carrera' => ['required', 'string', 'max:100'],
        ]);

        $estudiante = new Estudiante;
        $estudiante->nombre = $datos['nombre'];
        $estudiante->numero_cuenta = $datos['numero_cuenta'];
        $estudiante->dni = $datos['dni'];
        $estudiante->carrera = $datos['carrera'];
        $estudiante->save();

        return response()->json($estudiante, 201);
    }

    public function update(Request $request, int $id)
    {
        $estudiante = Estudiante::findOrFail($id);

        $datos = $request->validate([
            'nombre' => ['required', 'string', 'max:100'],
            'numero_cuenta' => [
                'required',
                'regex:/^[0-9]{11}$/',
                Rule::unique('estudiantes', 'numero_cuenta')->ignore($estudiante),
            ],
            'dni' => [
                'required',
                'regex:/^[0-9]{13}$/',
                Rule::unique('estudiantes', 'dni')->ignore($estudiante),
            ],
            'carrera' => ['required', 'string', 'max:100'],
        ]);

        $estudiante->nombre = $datos['nombre'];
        $estudiante->numero_cuenta = $datos['numero_cuenta'];
        $estudiante->dni = $datos['dni'];
        $estudiante->carrera = $datos['carrera'];
        $estudiante->save();

        return response()->json($estudiante, 200);
    }

    public function destroy(int $id)
    {
        $estudiante = Estudiante::findOrFail($id);
        $estudiante->delete();

        return response()->noContent();
    }
}
