<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg mb-6">
                <x-ui.card title="Gestionar Periodo Académico" description="Aquí puedes gestionar y configurar los periodos académicos para los diferentes ciclos de estudio. Usa la siguiente opción para comenzar.">
                    <a href="{{ url('academic') }}" class="inline-block bg-blue-600 hover:bg-yellow-400 text-white font-bold py-2 px-4 rounded transition-colors duration-300">
                        Ir
                    </a>
                </x-ui.card>
            </div>
            
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg mb-6">
                <x-ui.card title="Gestionar Cursos" description="Gestiona los cursos y asignaturas del periodo académico actual. Selecciona la opción a continuación para continuar.">
                    <a href="{{ url('courses') }}" class="inline-block bg-blue-600 hover:bg-yellow-400 text-white font-bold py-2 px-4 rounded transition-colors duration-300">
                        Ir
                    </a>
                </x-ui.card>
            </div>
        </div>
    </div>
</x-app-layout>
