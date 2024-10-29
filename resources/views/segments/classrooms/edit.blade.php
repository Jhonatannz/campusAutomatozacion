<x-app-layout>
    <x-slot name="header">
        <a href="{{ url('classrooms') }}" class="inline-block bg-blue-600 hover:bg-blue-800 text-white font-semibold py-2 px-4 rounded-md shadow-lg transition duration-200 ease-in-out transform hover:-translate-y-0.5 hover:scale-105">
            Atrás
        </a>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <form action="{{ url('classrooms/'.$salon->id) }}" method="POST" class="bg-white shadow-md rounded-lg p-6">
                @csrf
                @method('PUT')
    
                <x-ui.grouper title="Editar este salón">
                    <div class="flex flex-wrap">
                        <div class="w-full md:w-1/2 lg:w-1/4 p-2">
                                <label for="piso" class="block text-gray-700 font-semibold mb-1">Piso *</label>
                                <select name="piso" id="piso" required class="block  rounded-md border-0  text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset 
                                focus:ring-indigo-600 sm:max-w-xs sm:text-sm sm:leading-6 w-64 px-2 py-1 border-b-2 focus:outline-none">
                                    @foreach ($piso as $option)
                                        <option value="{{ $option['id'] }}" 
                                            {{ $option['id'] == $salon->piso ? 'selected' : '' }}>
                                            {{ $option['nombre'] }}
                                        </option>
                                    @endforeach
                                </select>
                        </div>
                        <div class="w-full md:w-1/2 lg:w-1/4 p-2">
                            <x-forms.input 
                                label="# Salón *" 
                                name="salon" 
                                maxlength="3" 
                                required="true" 
                                value="{{ $salon->salon }}" 
                                class="border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring focus:ring-blue-400"
                            />
                        </div>
                        <div class="w-full md:w-1/2 lg:w-1/4 p-2">
                            <label for="tipo_salon" class="block text-gray-700 font-semibold mb-1">Tipo salón *</label>
                            <select name="tipo_salon" id="tipo_salon" required class="block  rounded-md border-0  text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset 
                            focus:ring-indigo-600 sm:max-w-xs sm:text-sm sm:leading-6 w-64 px-2 py-1 border-b-2 focus:outline-none">
                                @foreach ($tipo_salon as $option)
                                    <option value="{{ $option['id'] }}" 
                                        {{ $option['id'] == $salon->tipo_salon ? 'selected' : '' }}>
                                        {{ $option['nombre'] }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="w-full md:w-1/2 lg:w-1/4 p-2">
                            <x-forms.input 
                                label="Capacidad *" 
                                name="capacidad" 
                                maxlength="2" 
                                required="true" 
                                value="{{ $salon->capacidad }}" 
                                class="border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring focus:ring-blue-400"
                            />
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
