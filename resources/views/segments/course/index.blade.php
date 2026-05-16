<x-app-layout>
    <x-slot name="header">
        {{-- @section('styles')
            <link rel="stylesheet" href="{{ asset('librerias/datatables-bs4/css/dataTables.bootstrap4.css') }}">
        @endsection --}}
        <!-- Botón Atrás -->
        <a href="{{ url('dashboard') }}" class="inline-block bg-blue-600 hover:bg-blue-800 text-white font-semibold py-2 px-4 rounded-md shadow-lg transition duration-200 ease-in-out transform hover:-translate-y-0.5 hover:scale-105">
            Atrás
        </a>  
    
        <!-- Contenedor para centrar el formulario de búsqueda -->
        {{-- <div class="inline-block mx-4 w-full max-w-4xl">
            <!-- Formulario de búsqueda -->
            <form action="{{ url('search') }}" method="GET" class="flex w-full justify-between">
                <input type="text" name="query" class="w-full px-4 py-2 border border-gray-300 rounded-md" placeholder="Buscar por nombre">
                <button type="submit" class="bg-green-500 hover:bg-green-600 text-white font-semibold py-2 px-4 rounded-md shadow-lg transition duration-200 ease-in-out transform hover:-translate-y-0.5 hover:scale-105">
                    Buscar
                </button>
            </form>
        </div> --}}
    
        <!-- Botón Nuevo registro -->
        <div class="inline-block float-right">
            <a href="{{ url('course/create') }}" dusk="btn-nuevo-registro" class="bg-yellow-500 hover:bg-yellow-600 text-white font-semibold py-2 px-4 rounded-md shadow-lg transition duration-200 ease-in-out transform hover:-translate-y-0.5 hover:scale-105">
                Nuevo registro
            </a>
        </div>
    </x-slot>
    

    <div class="py-12">
        <!-- Mensaje de éxito -->
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4 shadow-md" role="alert">
                    {{ session('success') }}
                </div>
            @endif
    
            <!-- Tabla con estilo mejorado -->
            <div class="overflow-hidden shadow-lg rounded-lg">
                <table class="min-w-full bg-white border border-gray-300 paginacion">
                    <!-- Encabezado de la tabla -->
                    <thead>
                        <tr class="bg-blue-200 text-blue-900 text-sm font-bold">
                            @foreach($columns as $column)
                                <th class="py-3 px-6 text-left border border-gray-300 uppercase tracking-wider">
                                    {{ $column }}
                                </th>
                            @endforeach
                        </tr>
                    </thead>
                    <!-- Cuerpo de la tabla -->
                    <tbody>
                        @forelse ($cursos as $curso)
                            @if ($curso['estado'] != 0)
                                <tr class="hover:bg-gray-100">
                                    <td class="py-4 px-6 text-gray-700 border border-gray-300">{{ $curso['nom_curso'] }}</td>
                                    <!-- Botón 'Editar' -->
                                    <td class="py-4 px-6 border border-gray-300">
                                        <a href="{{ route('course.edit', $curso['id']) }}" dusk="btn-editar-curso" title="Editar curso"
                                           class="bg-yellow-400 hover:bg-yellow-500 text-white font-semibold py-1 px-3 rounded-md transition duration-150 ease-in-out transform hover:scale-105 mr-2">
                                            Editar
                                        </a>  
                                    
                                        <form action="{{ url('statusUpdateCourse', $curso['id']) }}"  method="POST" style="display: inline;">
                                            @csrf <!-- Token de protección contra CSRF -->
                                            <button type="submit" title="Inhabilitar" dusk="btn-inhabilitar-curso-{{ $curso->id }}"
                                                    class="bg-yellow-400 hover:bg-yellow-500 text-white font-semibold py-1 px-3 rounded-md transition duration-150 ease-in-out transform hover:scale-105">
                                                Inhabilitar
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endif
                        @empty
                            <!-- Mensaje si no hay cursos -->
                            <tr>
                                <td colspan="{{ count($columns) }}" class="text-center py-4 text-gray-500">
                                    No hay registros de cursos disponibles.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <x-ui.paginacion/>
</x-app-layout>