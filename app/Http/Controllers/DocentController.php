<?php

namespace App\Http\Controllers;

use App\Models\Docentes;
use Illuminate\Http\Request;

class DocentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('segments/docent/index', [
            'columns' => ['nombre','apellido','identificacion','correo','telefono','area_especializacion','acciones'],
            'docentes' => Docentes::all()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('segments/docent/create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        
        // Validar los datos que llegan del formulario  
        // nullable
        $validatedData = $request->validate([
            'nombres' => 'required|string',
            'apellidos' => 'required|string',
            'identificacion' => 'required|string',
            'email' => 'required|string',
            'telefono' => 'required|string',
            'area_especializacion' => 'required|string',
        ]);
        
        // Guardar los datos en la base de datos
        Docentes::create($validatedData);

        $validatedData['estado'] = 1;

        // Redireccionar o devolver una respuesta
        return redirect()->route('docent.index')->with('success', 'Docente registrado exitosamente');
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
        return view('segments/docent/edit', [
            'docente' => Docentes::find($id)
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validatedData = $request->validate([
            'nombres' => 'required|string',
            'apellidos' => 'required|string',
            'identificacion' => 'required|string',
            'email' => 'required|string',
            'telefono' => 'required|string',
            'area_especializacion' => 'required|string',
        ]);
    
        $docente = Docentes::findOrFail($id);

        $proceso = $docente->update($validatedData);
        
        if ($proceso) {
         return redirect()->route('subject.index')->with('success', 'Docente actualizado exitosamente');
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
        $docente = Docentes::findOrFail($id);

        // Cambia su estado (toggle entre 1 y 0)
        $docente->estado = $docente->estado == 1 ? 0 : 1;

        // Guarda los cambios
        $docente->save();

        return redirect()->route('semester.index')->with('success', 'Docente Inhabilitado exitosamente');
    }
}
