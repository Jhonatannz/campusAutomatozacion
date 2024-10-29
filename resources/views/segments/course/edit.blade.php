<x-app-layout>
    <x-slot name="header">
        <a href="{{ url('course') }}" class="inline-block bg-blue-600 hover:bg-blue-800 text-white font-semibold py-2 px-4 rounded-md shadow-lg transition duration-200 ease-in-out transform hover:-translate-y-0.5 hover:scale-105">
            Atrás
        </a>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <form action="{{ url('course/'.$curso['id']) }}" method="post" class="bg-white shadow-md rounded-lg p-6">
                @csrf
                @method('PUT')
    
                <x-ui.grouper title="Editar este registro">
                    <div class="flex flex-wrap">
                        <div class="w-full md:w-1/2 lg:w-1/4 p-2">
                            <x-forms.input 
                                label="Nombre" 
                                name="nom_curso" 
                                maxlength="45" 
                                value="{{$curso['nom_curso']}}" 
                                required="true" 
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