<x-app-layout>
    <x-slot name="header">
        <a href="{{ url('schedule') }}" class="inline-block bg-blue-600 hover:bg-blue-800 text-white font-semibold py-2 px-4 rounded-md shadow-lg transition duration-200 ease-in-out transform hover:-translate-y-0.5 hover:scale-105">
            Atrás
        </a>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <form action="{{ url('schedule/'.$horario->id) }}" method="post" class="bg-white shadow-md rounded-lg p-6"> <!-- Cambiar la acción del formulario -->
                @csrf
                @method('PUT')
    
                <x-ui.grouper title="Editar este registro">
                    <div class="flex flex-wrap">
                        <div class="w-full md:w-1/2 lg:w-1/4 p-2">
                            <label for="tipo_horario" class="block text-sm font-medium text-gray-700">Tipo de Horario *</label>
                            <select name="tipo_horario" id="tipo_horario" required class="block  rounded-md border-0  text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset 
                            focus:ring-indigo-600 sm:max-w-xs sm:text-sm sm:leading-6 w-64 px-2 py-1 border-b-2 focus:outline-none">
                                @foreach ($tiposHorario as $tipo)
                                    <option value="{{ $tipo['id'] }}" {{ $tipo['id'] == $horario->tipo_horario ? 'selected' : '' }}>
                                        {{ $tipo['nombre'] }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="w-full md:w-1/2 lg:w-1/4 p-2">
                            <label for="dia_semana" class="block text-sm font-medium text-gray-700">Día de la Semana *</label>
                            <select name="dia_semana" id="dia_semana" required class="block  rounded-md border-0  text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset 
                            focus:ring-indigo-600 sm:max-w-xs sm:text-sm sm:leading-6 w-64 px-2 py-1 border-b-2 focus:outline-none">
                                @foreach ($diasSemana as $dia)
                                    <option value="{{ $dia['id'] }}" {{ $dia['id'] == $horario->dia_semana ? 'selected' : '' }}>
                                        {{ $dia['nombre'] }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="w-full md:w-1/2 lg:w-1/4 p-2">
                            <x-forms.input 
                                label="Hora inicio *" 
                                type="time" 
                                name="hora_inicio" 
                                required="true" 
                                value="{{ $horario->hora_inicio }}" 
                                class="block  rounded-md border-0  text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset 
                                focus:ring-indigo-600 sm:max-w-xs sm:text-sm sm:leading-6 w-64 px-2 py-1 border-b-2 focus:outline-none"
                            />
                        </div>
                        <div class="w-full md:w-1/2 lg:w-1/4 p-2">
                            <x-forms.input 
                                label="Hora finalización *" 
                                type="time" 
                                name="hora_fin" 
                                required="true" 
                                value="{{ $horario->hora_fin }}" 
                                class="block  rounded-md border-0  text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset 
                                focus:ring-indigo-600 sm:max-w-xs sm:text-sm sm:leading-6 w-64 px-2 py-1 border-b-2 focus:outline-none"
                            />
                        </div>
                        <div class="w-full md:w-1/2 lg:w-1/4 p-2">
                            <label for="materia_id" class="block text-sm font-medium text-gray-700">Materia *</label>
                            <select name="materia_id" id="materia_id" required class="block  rounded-md border-0  text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset 
                            focus:ring-indigo-600 sm:max-w-xs sm:text-sm sm:leading-6 w-64 px-2 py-1 border-b-2 focus:outline-none">
                                @foreach ($materias as $materia)
                                    <option value="{{ $materia->id }}" {{ $materia->id == $horario->materia_id ? 'selected' : '' }}>
                                        {{ $materia->nom_materia }}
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