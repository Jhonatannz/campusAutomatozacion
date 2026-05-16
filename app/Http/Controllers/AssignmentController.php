<?php

namespace App\Http\Controllers;

use App\Models\Asignacion;
use App\Models\Asignaciones;
use App\Models\Docentes;
use App\Models\Horarios;
use App\Models\Salones;
use Illuminate\Http\Request;

class AssignmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $asignaciones = Asignaciones::with('salon','docente','horario')->get();

        // dd($asignaciones);
        return view('segments/assignment/index', [
            'columns' => ['Dia','salon','docente','acciones'],
            'asignaciones' => $asignaciones
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $horario = Horarios::all();
        $salon = Salones::all();
        $docente = Docentes::all();

        return view('segments/assignment/create', [
            'horario' => $horario, // Pasar los Horarios a la vista
            'salon' => $salon, // Pasar los salones a la vista
            'docente' => $docente, // Pasar los docentes a la vista
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd($request);
        $validatedData = $request->validate([
            'horario_id' => 'required|String',
            'salon_id' => 'required|String',
            'docente_id' => 'required|String',
        ]);

        $validatedData['estado'] = 1;

        Asignaciones::create($validatedData);

        //Redireccionar con mensaje de éxito
        return redirect()->route('assignment.index')->with('success', 'Registro creado exitosamente.');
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
        $asignacion = Asignaciones::find($id);
        $horario = Horarios::all();
        $salon = Salones::all();
        $docente = Docentes::all();

        return view('segments/assignment/edit', [
            // Pasar las opciones a la vista
            'asignacion' => $asignacion,
            'horario' => $horario, // Pasar los Horarios a la vista
            'salon' => $salon, // Pasar los salones a la vista
            'docente' => $docente, // Pasar los docentes a la vista
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validatedData = $request->validate([
            'horario_id' => 'required|String',
            'salon_id' => 'required|String',
            'docente_id' => 'required|String',
        ]);
    
        $asignacion = Asignaciones::findOrFail($id);
        $proceso = $asignacion ->update($validatedData);
        
        if($proceso){
            return redirect()->route('assignment.index')->with('success', 'Horario actualizado exitosamente');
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
        $asignaciones = Asignaciones::findOrFail($id);

        // Cambia su estado (toggle entre 1 y 0)
        $asignaciones ->estado = $asignaciones->estado == 1 ? 0 : 1;

        // Guarda los cambios
        $asignaciones ->save();

        return redirect()->route('assignment.index')->with('success', 'Horario Inhabilitado exitosamente');
    }
}
