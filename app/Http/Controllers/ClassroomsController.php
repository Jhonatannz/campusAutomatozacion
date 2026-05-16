<?php

namespace App\Http\Controllers;

use App\Models\Salones;
use Illuminate\Http\Request;

class ClassroomsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('segments/classrooms/index', [
            'columns' => ['piso','salon','tipo salon','capacidad','acciones'],
            'salones' => Salones::all()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

        $piso = [
            [
                'id' => '1', 
                'nombre' => '1'
            ],
            [
                'id' => '2', 
                'nombre' => '2'
            ],
            [
                'id' => '3', 
                'nombre' => '3'
            ],
            [
                'id' => '4', 
                'nombre' => '4'
            ],
            [
                'id' => '5', 
                'nombre' => '5'
            ]
        ];

        $tipo_salon = [
            [
                'id' => 'Sala', 
                'nombre' => 'Sala'
            ],
            [
                'id' => 'Normal', 
                'nombre' => 'Normal'
            ]
        ];

        return view('segments/classrooms/create', [
            'piso' => $piso, // Pasar las opciones a la vista
            'tipo_salon' => $tipo_salon, // Pasar los dias a la vista
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validar los datos que llegan del formulario  
        // nullable
        $validatedData = $request->validate([
            'piso' => 'required|string',
            'salon' => 'required|numeric',
            'tipo_salon' => 'required|string',
            'capacidad' => 'required|string',
        ]);
        
        $validatedData['estado'] = 1;

        // Guardar los datos en la base de datos
        Salones::create($validatedData);

        // Redireccionar o devolver una respuesta
        return redirect()->route('classrooms.index')->with('success', 'Salon creado exitosamente');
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
        // Encuentra el salón a editar
        $salon = Salones::find($id);
        
        // Definir las opciones para piso y tipo_salon
        $piso = [
            ['id' => '1', 'nombre' => '1'],
            ['id' => '2', 'nombre' => '2'],
            ['id' => '3', 'nombre' => '3'],
            ['id' => '4', 'nombre' => '4'],
            ['id' => '5', 'nombre' => '5'],
        ];

        $tipo_salon = [
            ['id' => 'Sala', 'nombre' => 'Sala'],
            ['id' => 'Normal', 'nombre' => 'Normal'],
        ];

        return view('segments/classrooms/edit', [
            'salon' => $salon,
            'piso' => $piso, // Pasar las opciones a la vista
            'tipo_salon' => $tipo_salon, // Pasar las opciones a la vista
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validatedData = $request->validate([
            'piso' => 'required|string',
            'salon' => 'required|numeric',
            'tipo_salon' => 'required|string',
            'capacidad' => 'required|string',
        ]);
    
        $salon = Salones::findOrFail($id);
        $proceso = $salon ->update($validatedData);
        
        if($proceso){
            return redirect()->route('classrooms.index')->with('success', 'Salón actualizado exitosamente');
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
        $salon = Salones::findOrFail($id);

        // Cambia su estado (toggle entre 1 y 0)
        $salon->estado = $salon->estado == 1 ? 0 : 1;

        // Guarda los cambios
        $salon->save();

        return redirect()->route('course.index')->with('success', 'Salon Inhabilitado exitosamente');
    }
}
