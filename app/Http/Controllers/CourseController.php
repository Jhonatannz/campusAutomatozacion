<?php

namespace App\Http\Controllers;

use App\Models\Cursos;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('segments/course/index', [
            'columns' => ['nombre','acciones'],
            'cursos' => Cursos::all()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('segments/course/create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validar los datos que llegan del formulario  
        // nullable
        $validatedData = $request->validate([
            'nom_curso' => 'required|string|max:45',
        ]);

        // Guardar los datos en la base de datos
        Cursos::create($validatedData);

        // Redireccionar o devolver una respuesta
        return redirect()->route('course.index')->with('success', 'Curso creado exitosamente');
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
        return view('segments/course/edit', [
            'curso' => Cursos::find($id)
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validatedData = $request->validate([
            'nom_curso' => 'required|string|max:45',
        ]);

        $curso = Cursos::findOrFail($id);

        $proceso = $curso->update($validatedData);

        if ($proceso) {
            return redirect()->route('course.index')->with('success', 'Curso actualizado exitosamente');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
