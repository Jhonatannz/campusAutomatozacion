<?php

namespace App\Http\Controllers;

use App\Models\Horarios;
use App\Models\Materias;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $horarios = Horarios::with('materia')->get(); // Cargar la relación materia

        return view('segments/schedule/index', [
            'columns' => ['Tipo horario','dia','Hora inicio','Hora finalizacion','Materia','acciones'],
            'horarios' => $horarios
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Obtener todos los cursos disponibles
        $materias = Materias::all(); // Obtiene los cursos desde la base de datos

        // Definir las opciones para el tipo de horario
        $tiposHorario = [
            [
                'id' => 'diurno', 
                'nombre' => 'Diurno'
            ],
            [
                'id' => 'nocturno', 
                'nombre' => 'Nocturno'
            ]
        ];

        // Definir las opciones para el día de la semana
        $diasSemana = [
            [   
                'id' => 'lunes', 
                'nombre' => 'Lunes'
            ],
            [
                'id' => 'martes', 
                'nombre' => 'Martes'
            ],
            [
                'id' => 'miercoles', 
                'nombre' => 'Miércoles'
            ],
            [
                'id' => 'jueves', 
                'nombre' => 'Jueves'
            ],
            [
                'id' => 'viernes', 
                'nombre' => 'Viernes'
            ],
            [
                'id' => 'sabado', 
                'nombre' => 'Sábado'
            ]
        ];
        
    
        return view('segments/schedule/create',[
            'tiposHorario' => $tiposHorario, // Pasar las opciones a la vista
            'diasSemana' => $diasSemana, // Pasar los dias a la vista
            'materias'=> $materias  // Pasar las materias a la vista
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        
         // Validar los datos que llegan del formulario  
         $validatedData = $request->validate([
            'tipo_horario' => 'required|string',
            'dia_semana' => 'required|string',
            'hora_inicio' => 'required|string',
            'hora_fin' => 'required|string',
            'materia_id' => 'required|numeric',
        ]);

        // Guardar los datos en la base de datos
        Horarios::create($validatedData);

        $validatedData['estado'] = 1;

        // Redireccionar o devolver una respuesta
        return redirect()->route('schedule.index')->with('success', 'Horario creado exitosamente');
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
        $horario = Horarios::find($id);
        $materias = Materias::all();
    
    $tiposHorario = [
        ['id' => 'diurno', 'nombre' => 'Diurno'],
        ['id' => 'nocturno', 'nombre' => 'Nocturno']
    ];
    
    $diasSemana = [
        ['id' => 'lunes', 'nombre' => 'Lunes'],
        ['id' => 'martes', 'nombre' => 'Martes'],
        ['id' => 'miercoles', 'nombre' => 'Miércoles'],
        ['id' => 'jueves', 'nombre' => 'Jueves'],
        ['id' => 'viernes', 'nombre' => 'Viernes'],
        ['id' => 'sabado', 'nombre' => 'Sábado']
    ];
    
    return view('segments/schedule/edit', [
        'horario' => $horario,
        'tiposHorario' => $tiposHorario,
        'diasSemana' => $diasSemana,
        'materias' => $materias
    ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // Validar los datos del formulario
        $validatedData = $request->validate([
            'tipo_horario' => 'required|string',
            'dia_semana' => 'required|string',
            'hora_inicio' => 'required|string',
            'hora_fin' => 'required|string',
            'materia_id' => 'required|numeric',
        ]);

        // Buscar el registro en la base de datos y actualizarlo
        $horario = Horarios::findOrFail($id);
        $horario->update($validatedData);

        // Redireccionar con un mensaje de éxito
        return redirect()->route('schedule.index')->with('success', 'Horario actualizado exitosamente');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        
    }

    public function statusUpdate($id){
        // Encuentra el registro por ID
        $horario = Horarios::findOrFail($id);

        // Cambia su estado (toggle entre 1 y 0)
        $horario->estado = $horario->estado == 1 ? 0 : 1;

        // Guarda los cambios
        $horario->save();

        return redirect()->route('schedule.index')->with('success', 'Horario Inhabilitado exitosamente');
    }
}
