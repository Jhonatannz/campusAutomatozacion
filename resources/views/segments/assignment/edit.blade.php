<x-app-layout>
    <x-slot name="header">
        <a href="{{ url('assignment') }}" class="inline-block bg-blue-600 hover:bg-blue-800 text-white font-semibold py-2 px-4 rounded-md shadow-lg transition duration-200 ease-in-out transform hover:-translate-y-0.5 hover:scale-105">
            Atrás
        </a>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <form action="{{ url('assignment/'.$asignacion->id) }}" method="POST" class="bg-white shadow-md rounded-lg p-6">
                @csrf
                @method('PUT')
    
                <x-ui.grouper title="Editar este Horario">
                    <div class="flex flex-wrap">
                        <div class="w-full md:w-1/2 lg:w-1/4 p-2">
                            <label for="horario_id" class="block text-sm font-medium text-gray-700">Horario materia *</label>
                            <select name="horario_id" id="horario_id" required class="border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring focus:ring-blue-400">
                                @foreach ($horario as $horario)
                                    <option value="{{ $horario->id }}"
                                        {{ $horario->id == $asignacion->horario_id ? 'selected' : '' }}>
                                        {{ $horario->hora_inicio }}
                                    </option>                     
                                @endforeach
                            </select>
                        </div>
                        <div class="w-full md:w-1/2 lg:w-1/4 p-2">
                            <label for="salon_id" class="block text-sm font-medium text-gray-700">Salon *</label>
                            <select name="salon_id" id="salon_id" required class="border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring focus:ring-blue-400">
                                @foreach ($salon as $salon)
                                    <option value="{{ $salon->id }}"
                                        {{ $salon->id == $asignacion->salon_id ? 'selected' : '' }}>
                                        {{ $salon->salon }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="w-full md:w-1/2 lg:w-1/4 p-2">
                            <label for="docente_id" class="block text-sm font-medium text-gray-700">Docente *</label>
                            <select name="docente_id" id="docente_id" required class="border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring focus:ring-blue-400">
                                @foreach ($docente as $docente)
                                    <option value="{{ $docente->id }}"
                                        {{ $docente->id == $asignacion->docente_id ? 'selected' : '' }}>
                                        {{ $docente->nombres }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <x-ui.button 
                        description="Actualizar" 
                        type="submit" 
                        class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded transition duration-200 ease-in-out mt-4"
                    />        
                </x-ui.grouper>
            </form>
        </div>
    </div>
    
</x-app-layout>
