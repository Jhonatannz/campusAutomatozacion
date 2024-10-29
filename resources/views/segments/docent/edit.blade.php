<x-app-layout>
    <x-slot name="header">
        <a href="{{ url('docent') }}" class="inline-block bg-blue-600 hover:bg-blue-800 text-white font-semibold py-2 px-4 rounded-md shadow-lg transition duration-200 ease-in-out transform hover:-translate-y-0.5 hover:scale-105">
            Atrás
        </a>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <form action="{{ url('docent/'.$docente->id) }}" method="post" class="bg-white shadow-md rounded-lg p-6">
                @csrf
                @method('PUT')
    
                <x-ui.grouper title="Editar este registro">
                    <div class="flex flex-wrap">
                        <div class="w-full md:w-1/2 lg:w-1/4 p-2">
                            <x-forms.input 
                                label="Nombre *" 
                                maxlength="15" 
                                name="nombres" 
                                required="true" 
                                value="{{ $docente->nombres }}" 
                                class="border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring focus:ring-blue-400" 
                            />
                        </div>
                        <div class="w-full md:w-1/2 lg:w-1/4 p-2">
                            <x-forms.input 
                                label="Apellido *" 
                                maxlength="15" 
                                name="apellidos" 
                                required="true" 
                                value="{{ $docente->apellidos }}" 
                                class="border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring focus:ring-blue-400" 
                            />
                        </div>
                        <div class="w-full md:w-1/2 lg:w-1/4 p-2">
                            <x-forms.input 
                                label="Identificación *" 
                                maxlength="15" 
                                name="identificacion" 
                                required="true" 
                                value="{{ $docente->identificacion }}" 
                                class="border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring focus:ring-blue-400" 
                            />
                        </div>
                        <div class="w-full md:w-1/2 lg:w-1/4 p-2">
                            <x-forms.input 
                                label="Correo *" 
                                maxlength="15" 
                                name="email" 
                                required="true" 
                                value="{{ $docente->email }}" 
                                class="border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring focus:ring-blue-400" 
                            />
                        </div>
                        <div class="w-full md:w-1/2 lg:w-1/4 p-2">
                            <x-forms.input 
                                label="Teléfono *" 
                                maxlength="15" 
                                name="telefono" 
                                required="true" 
                                value="{{ $docente->telefono }}" 
                                class="border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring focus:ring-blue-400" 
                            />
                        </div>
                        <div class="w-full md:w-1/2 lg:w-1/4 p-2">
                            <x-forms.input 
                                label="Área especialización *" 
                                maxlength="15" 
                                name="area_especializacion" 
                                required="true" 
                                value="{{ $docente->area_especializacion }}" 
                                class="border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring focus:ring-blue-400" 
                            />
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