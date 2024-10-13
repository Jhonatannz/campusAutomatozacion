<x-app-layout>
    <x-slot name="header">
        <a href="{{url('academic')}}" class="inline-block bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
            Atras
        </a>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <x-ui.grouper title="Crear un nuevo registro">
                <div class="flex flex-wrap">
                    <div class="w-full md:w-1/2 lg:w-1/4 p-2">
                        <x-forms.input label="Periodo Academico" maxlength="1" required="true" />
                    </div>
                    <div class="w-full md:w-1/2 lg:w-1/4 p-2">
                        <x-forms.input label="Fecha Inicio" type="date" required="true" />
                    </div>
                    <div class="w-full md:w-1/2 lg:w-1/4 p-2">
                        <x-forms.input label="Fecha Finalización" type="date" required="true" />
                    </div>
                </div>
                <x-ui.button description="Crear" type="submit"/>
            </x-ui.grouper>
        </div>
    </div>
</x-app-layout>