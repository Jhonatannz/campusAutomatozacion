<x-app-layout>
    <x-slot name="header">
        <a href="{{ url('subject') }}" class="inline-block bg-blue-600 hover:bg-blue-800 text-white font-semibold py-2 px-4 rounded-md shadow-lg transition duration-200 ease-in-out transform hover:-translate-y-0.5 hover:scale-105">
            Atrás
        </a>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <form action="{{ url('subject/'.$materia->id) }}" method="post" class="bg-white shadow-md rounded-lg p-6"> <!-- Cambiar la acción del formulario -->
                @csrf
                @method('PUT')
                
                <x-ui.grouper title="Editar este registro">
                    <div class="flex flex-wrap">
                        <!-- Campo para el nombre de la materia -->
                        <div class="w-full md:w-1/2 lg:w-1/4 p-2">
                            <x-forms.input 
                                label="Nombre de la materia *" 
                                type="text" 
                                name="nom_materia" 
                                required="true" 
                                value="{{ $materia->nom_materia }}" 
                                class="border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring focus:ring-blue-400"
                            />
                        </div>
                        
                        <!-- Select para número de créditos -->
                        <div class="w-full md:w-1/2 lg:w-1/4 p-2">
                            <label for="creditos" class="block text-sm font-medium text-gray-700">Número créditos *</label>
                            <select name="creditos" id="creditos" required class="border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring focus:ring-blue-400">
                                @foreach ($options as $option)
                                    <option value="{{ $option['id'] }}" 
                                        {{ $option['id'] == $materia->creditos ? 'selected' : '' }}>
                                        {{ $option['nombre'] }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
    
                        <!-- Select para el semestre -->
                        <div class="w-full md:w-1/2 lg:w-1/4 p-2">
                            <label for="semestre_id" class="block text-sm font-medium text-gray-700"># Semestre *</label>
                            <select name="semestre_id" id="semestre_id" required class="border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring focus:ring-blue-400">
                                @foreach ($semestres as $semestre)
                                    <option value="{{ $semestre->id }}" 
                                        {{ $semestre->id == $materia->semestre_id ? 'selected' : '' }}>
                                        {{ $semestre->num_semestre }}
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
            </form> <!-- Cerrar el formulario -->
        </div>
    </div>
    
</x-app-layout>
