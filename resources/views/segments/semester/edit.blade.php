<x-app-layout>
    <x-slot name="header">
        <a href="{{ url('semester') }}" class="inline-block bg-blue-600 hover:bg-blue-800 text-white font-semibold py-2 px-4 rounded-md shadow-lg transition duration-200 ease-in-out transform hover:-translate-y-0.5 hover:scale-105">
            Atrás
        </a>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <form action="{{ url('semester/' . $semestre['id']) }}" method="post" class="bg-white shadow-md rounded-lg p-6"> <!-- Cambiar la acción del formulario -->
                @csrf
                @method('PUT')
    
                <x-ui.grouper title="Editar este registro">
                    <div class="flex flex-wrap">
                        <!-- Select para número de semestre -->
                        <div class="w-full md:w-1/2 lg:w-1/4 p-2">
                            <label for="num_semestre" class="block text-sm font-medium text-gray-700">Número Semestre *</label>
                            <select name="num_semestre" id="num_semestre" required class="border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring focus:ring-blue-400">
                                @foreach ($options as $option)
                                    <option value="{{ $option['id'] }}" 
                                        {{ $option['id'] == $semestre['num_semestre'] ? 'selected' : '' }}>
                                        {{ $option['nombre'] }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
    
                        <!-- Select para nombre del curso -->
                        <div class="w-full md:w-1/2 lg:w-1/4 p-2">
                            <label for="curso_id" class="block text-sm font-medium text-gray-700">Nombre Curso *</label>
                            <select name="curso_id" id="curso_id" required class="border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring focus:ring-blue-400">
                                @foreach ($cursos as $curso)
                                    <option value="{{ $curso['id'] }}" 
                                        {{ $curso['id'] == $semestre['curso_id'] ? 'selected' : '' }}>
                                        {{ $curso['nom_curso'] }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <x-ui.button 
                        description="Editar" 
                        type="submit" 
                        class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded transition duration-200 ease-in-out mt-4"
                    />
                </x-ui.grouper>
            </form>
        </div>
    </div>
    
</x-app-layout>
