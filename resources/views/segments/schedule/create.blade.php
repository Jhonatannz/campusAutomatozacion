<x-app-layout>
    <x-slot name="header">
        <a href="{{ url('schedule') }}" class="inline-block bg-blue-600 hover:bg-blue-800 text-white font-semibold py-2 px-4 rounded-md shadow-lg transition duration-200 ease-in-out transform hover:-translate-y-0.5 hover:scale-105">
            Atrás
        </a>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <form action="{{ url('schedule') }}" method="POST" class="bg-white shadow-md rounded-lg p-6"> <!-- Agregar acción del formulario -->
                @csrf
                <x-ui.grouper title="Crear un nuevo registro">
                    <div class="flex flex-wrap">
                        <div class="w-full md:w-1/2 lg:w-1/4 p-2">
                            <x-forms.select 
                                label="Tipo horario *" 
                                name="tipo_horario" 
                                required="true" 
                                :options="$tiposHorario" 
                                valueKey="id" 
                                labelKey="nombre" 
                                class="border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring focus:ring-blue-400" 
                            />
                        </div>
                        <div class="w-full md:w-1/2 lg:w-1/4 p-2">
                            <x-forms.select 
                                label="Día de la semana *" 
                                name="dia_semana" 
                                required="true" 
                                :options="$diasSemana" 
                                valueKey="id" 
                                labelKey="nombre" 
                                class="border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring focus:ring-blue-400" 
                            />
                        </div>
                        <div class="w-full md:w-1/2 lg:w-1/4 p-2">
                            <x-forms.input 
                                label="Hora inicio *" 
                                type="time" 
                                name="hora_inicio" 
                                required="true" 
                                class="border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring focus:ring-blue-400" 
                            />
                        </div>
                        <div class="w-full md:w-1/2 lg:w-1/4 p-2">
                            <x-forms.input 
                                label="Hora finalización *" 
                                type="time" 
                                name="hora_fin" 
                                required="true" 
                                class="border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring focus:ring-blue-400" 
                            />
                        </div>
                        <div class="w-full md:w-1/2 lg:w-1/4 p-2">
                            <x-forms.select 
                                label="Materia *" 
                                name="materia_id" 
                                required="true" 
                                :options="$materias" 
                                valueKey="id" 
                                labelKey="nom_materia" 
                                class="border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring focus:ring-blue-400" 
                            />
                        </div>
                    </div>
                    <x-ui.button dusk="btn-crear"
                        description="Crear" 
                        type="submit" 
                        class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded transition duration-200 ease-in-out mt-4"
                    />
                </x-ui.grouper>
            </form> <!-- Cerrar el formulario -->
        </div>
    </div>
    
</x-app-layout>