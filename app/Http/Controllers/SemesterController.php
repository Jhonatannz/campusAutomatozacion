<?php

namespace App\Http\Controllers;

use App\Models\Cursos;
use App\Models\Semestres;
use Illuminate\Http\Request;

class SemesterController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $semestres = Semestres::with('curso')->get(); // Cargar la relación curso

        return view('segments/semester/index', [
            'columns' => ['# semestre', 'Programa', 'acciones'],
            'semestres' => $semestres
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Obtener todos los cursos disponibles
        $cursos = Cursos::all(); // Obtiene los cursos desde la base de datos

        // Crear el rango de semestres del 1 al 10
        $options = collect(range(1, 10))->map(function ($number) {
            return [
                'id' => $number,
                'nombre' => $number,
            ];
        });

        return view('segments/semester/create',[
            'options' => $options, // Pasar las opciones a la vista
            'cursos' => $cursos // Pasar los cursos a la vista
        ]);  

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validar los datos que llegan del formulario  
        $validatedData = $request->validate([
            'num_semestre' => 'required|string',
            'curso_id' => 'required|string',
        ]);

        // Guardar los datos en la base de datos
        Semestres::create($validatedData);

        $validatedData['estado'] = 1;

        // Redireccionar o devolver una respuesta
        return redirect()->route('semester.index')->with('success', 'Semestre creado exitosamente');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $semestre = Semestres::find($id);
        // Obtener todos los cursos disponibles
        $cursos = Cursos::all(); // Obtiene los cursos desde la base de datos

        $options = collect(range(1, 10))->map(function ($number) {
            return [
                'id' => $number,
                'nombre' => $number,
            ];
        });

        return view('segments/semester/edit', [
            'semestre' => $semestre,
            'options' => $options, // Pasar las opciones a la vista
            'cursos' => $cursos // Pasar los cursos a la vista
        ]);    
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validatedData = $request->validate([
            'num_semestre' => 'required|int|max:3',
            'curso_id' => 'required|string|max:45',
        ]);
    
        $semestre = Semestres::findOrFail($id);
    
        $proceso = $semestre->update($validatedData);
    
        if ($proceso) {
            return redirect()->route('semester.index')->with('success', 'Semestre actualizado exitosamente');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function statusUpdate($id){
        // Encuentra el registro por ID
        $semestre = Semestres::findOrFail($id);

        // Cambia su estado (toggle entre 1 y 0)
        $semestre->estado = $semestre->estado == 1 ? 0 : 1;

        // Guarda los cambios
        $semestre->save();

        return redirect()->route('semester.index')->with('success', 'Semestre Inhabilitado exitosamente');
    }
}
