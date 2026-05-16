<?php

namespace App\Http\Controllers;

use App\Models\Materias;
use App\Models\Semestres;
use Illuminate\Http\Request;

class SubjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $materias = Materias::with('semestre')->get(); // Cargar la relación curso

        return view('segments/subject/index', [
            'columns' => ['nombre materia', 'creditos','semestre', 'acciones'],
            'materias' => $materias
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Obtener todos los semestres disponibles
        $semestres = Semestres::all(); // Obtiene los semestres desde la base de datos


        // Crear el rango de creditos del 1 al 7
        $options = collect(range(1, 7))->map(function ($number) {
            return [
                'id' => $number,
                'nombre' => $number,
            ];
        });

        return view('segments/subject/create',[
            'options' => $options, // Pasar las opciones a la vista
            'semestres' => $semestres // Pasar los semestres a la vista
        ]); 
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validar los datos que llegan del formulario  
        $validatedData = $request->validate([
            'nom_materia' => 'required|string',
            'creditos' => 'required|string',
            'semestre_id' => 'required|string',
        ]);

        // Guardar los datos en la base de datos
        Materias::create($validatedData);

        $validatedData['estado'] = 1;

        // Redireccionar o devolver una respuesta
        return redirect()->route('subject.index')->with('success', 'Materia creada exitosamente');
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
        $materia = Materias::find($id); // Obtén la materia que se está editando
        $semestres = Semestres::all();// Obtener todos los semestres disponibles

         // Opciones de créditos del 1 al 7
        $options = collect(range(1, 7))->map(function ($number) {
            return [
                'id' => $number,
                'nombre' => $number,
            ];
        });

        return view('segments/subject/edit', [
            'materia' => $materia,
            'options' => $options, // Pasar las opciones de créditos
            'semestres' => $semestres // Pasar los semestres
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validatedData = $request->validate([
            'nom_materia' => 'required|string',
            'creditos' => 'required|string',
            'semestre_id' => 'required|string',
        ]);
    
        $materia = Materias::findOrFail($id);

        $proceso = $materia->update($validatedData);
        
        if ($proceso) {
            return redirect()->route('subject.index')->with('success', 'Materia actualizada exitosamente');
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
        $materia = Materias::findOrFail($id);

        // Cambia su estado (toggle entre 1 y 0)
        $materia->estado = $materia->estado == 1 ? 0 : 1;

        // Guarda los cambios
        $materia->save();

        return redirect()->route('subject.index')->with('success', 'Materia Inhabilitado exitosamente');
    }
}
