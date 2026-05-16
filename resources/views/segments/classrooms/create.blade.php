<x-app-layout>
    <x-slot name="header">
        <a href="{{ url('classrooms') }}" class="inline-block bg-blue-600 hover:bg-blue-800 text-white font-semibold py-2 px-4 rounded-md shadow-lg transition duration-200 ease-in-out transform hover:-translate-y-0.5 hover:scale-105">
            Atrás
        </a>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <form action="{{url('classrooms')}}" method="POST" class="bg-white shadow-md rounded-lg p-6">
                @csrf
                <x-ui.grouper title="Crear un nuevo registro">
                    <div class="flex flex-wrap">
                        <div class="w-full md:w-1/2 lg:w-1/4 p-2">
                            <x-forms.select 
                                label="Piso *" 
                                name="piso" 
                                :options="$piso" 
                                valueKey="id" 
                                labelKey="nombre"  
                                required="true" 
                                class="border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring focus:ring-blue-400"
                            />
                        </div>
                        <div class="w-full md:w-1/2 lg:w-1/4 p-2">
                            <x-forms.input 
                                label="# Salon *"  
                                name="salon" 
                                maxlength="3" 
                                required="true" 
                                class="border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring focus:ring-blue-400"
                            />
                        </div>
                        <div class="w-full md:w-1/2 lg:w-1/4 p-2">
                            <x-forms.select 
                                label="Tipo salon *" 
                                name="tipo_salon" 
                                :options="$tipo_salon" 
                                valueKey="id" 
                                labelKey="nombre" 
                                required="true" 
                                class="border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring focus:ring-blue-400"
                            />
                        </div>
                        <div class="w-full md:w-1/2 lg:w-1/4 p-2">
                            <x-forms.input 
                                label="Capacidad *" 
                                name="capacidad" 
                                maxlength="2" 
                                required="true" 
                                class="border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring focus:ring-blue-400"
                            />
                        </div>
                    </div>
                    <x-ui.button dusk="btn-crear"
                        description="crear" 
                        type="submit" 
                        class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded transition duration-200 ease-in-out mt-4"
                    />
                </x-ui.grouper>
            </form>
        </div>
    </div>
    
</x-app-layout>