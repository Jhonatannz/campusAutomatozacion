<x-app-layout>
    <x-slot name="header">
        <a href="{{ url('dashboard') }}" class="inline-block bg-blue-600 hover:bg-blue-800 text-white font-semibold py-2 px-4 rounded-md shadow-lg transition duration-200 ease-in-out transform hover:-translate-y-0.5 hover:scale-105">
            Atrás
        </a>  
        
        <div class="inline-block float-right">
            <a href="{{ url('assignment/create') }}" dusk="btn-nuevo-registro" class="bg-yellow-500 hover:bg-yellow-600 text-white font-semibold py-2 px-4 rounded-md shadow-lg transition duration-200 ease-in-out transform hover:-translate-y-0.5 hover:scale-105">
                Nuevo registro
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                    {{ session('success') }}
                </div>
            @endif
    
            <div class="bg-white shadow-md rounded-lg overflow-hidden">
                <table class="min-w-full border-collapse border border-gray-300 paginacion">
                    <thead>
                        <tr class="bg-blue-200 text-left text-blue-900 uppercase text-sm font-bold">
                            @foreach ($columns as $column)
                            <th class="py-3 px-4 border border-gray-300">{{ $column }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($asignaciones as $asignacion)
                            @if ($asignacion['estado'] != 0)
                                <tr class="hover:bg-gray-100">
                                    <td class="py-2 px-4 border border-gray-300">{{ $asignacion['horario']['dia_semana'] }}</td>
                                    <td class="py-2 px-4 border border-gray-300">{{ $asignacion['salon']['salon'] }}</td>
                                    <td class="py-2 px-4 border border-gray-300">{{ $asignacion['docente']['nombres'] }}</td>
                                    <td class="py-2 px-4 border border-gray-300">
                                        <a href="{{ route('assignment.edit', $asignacion['id']) }}" 
                                            class="bg-yellow-400 hover:bg-yellow-500 text-white font-semibold py-1 px-3 rounded-md mr-2"> <!-- Aumentamos el margen derecho -->
                                            Editar
                                        </a>
                                    
                                        <form action="{{ url('statusUpdateAsignaciones', $asignacion['id']) }}" method="POST" style="display: inline;">
                                            @csrf <!-- Token de protección contra CSRF -->
                                            <button type="submit" title="Inhabilitar"
                                                class="bg-yellow-400 hover:bg-yellow-500 text-white font-semibold py-1 px-3 rounded-md transition duration-150 ease-in-out transform hover:scale-105 "> <!-- Añadimos margen izquierdo -->
                                                Inhabilitar
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endif
                        @empty
                            <tr>
                                <td colspan="{{ count($columns) }}" class="py-4 px-4 text-center text-gray-500">
                                    No hay salones disponibles
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<x-ui.paginacion/> 
</x-app-layout>
