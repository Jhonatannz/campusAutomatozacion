<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Tarjeta para crear programas -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg mb-6">
                <x-ui.card 
                    
                    title="Crear programas" 
                    description="Gestiona los programas del periodo académico. "
                >
                    <a href="{{ url('course') }}" class="inline-block bg-blue-600 hover:bg-yellow-400 text-white font-bold py-2 px-4 rounded transition-colors duration-300">
                        Ir
                    </a>
                </x-ui.card>
            </div>

            <!-- Tarjeta para gestionar semestres -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg mb-6">
                <x-ui.card 
                    title="Gestionar semestres" 
                    description="Gestiona los semestres, asignando el número de semestres a cada programa. "
                >
                    <a href="{{ url('semester') }}" class="inline-block bg-blue-600 hover:bg-yellow-400 text-white font-bold py-2 px-4 rounded transition-colors duration-300">
                        Ir
                    </a>
                </x-ui.card>
            </div>

            <!-- Tarjeta para gestionar materias -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg mb-6">
                <x-ui.card 
                    title="Gestionar materias" 
                    description="Gestiona las materias, configurando las materias al respectivo programa. "
                >
                    <a href="{{ url('subject') }}" class="inline-block bg-blue-600 hover:bg-yellow-400 text-white font-bold py-2 px-4 rounded transition-colors duration-300">
                        Ir
                    </a>
                </x-ui.card>
            </div>

            <!-- Tarjeta para gestionar docentes -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg mb-6">
                <x-ui.card 
                    title="Gestionar Docentes" 
                    description="Aquí puedes gestionar y configurar los docentes. "
                >
                    <a href="{{ url('docent') }}" class="inline-block bg-blue-600 hover:bg-yellow-400 text-white font-bold py-2 px-4 rounded transition-colors duration-300">
                        Ir
                    </a>
                </x-ui.card>
            </div>

            <!-- Tarjeta para gestionar horarios -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg mb-6">
                <x-ui.card 
                    title="Gestionar Horarios" 
                    description="Aquí puedes gestionar y configurar los horarios."
                >
                    <a href="{{ url('schedule') }}" class="inline-block bg-blue-600 hover:bg-yellow-400 text-white font-bold py-2 px-4 rounded transition-colors duration-300">
                        Ir
                    </a>
                </x-ui.card>
            </div>

            <!-- Tarjeta para gestionar salones -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg mb-6">
                <x-ui.card 
                    title="Gestionar Salones" 
                    description="Aquí puedes gestionar y configurar los respectivos salones. "
                >
                    <a href="{{ url('classrooms') }}" class="inline-block bg-blue-600 hover:bg-yellow-400 text-white font-bold py-2 px-4 rounded transition-colors duration-300">
                        Ir
                    </a>
                </x-ui.card>
            </div>

            <!-- Tarjeta para gestionar la asignacion de horarios -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg mb-6">
                <x-ui.card 
                    title="Asignar Horarios" 
                    description="Aquí puedes asignar los horarios. "
                >
                    <a href="{{ url('assignment') }}" class="inline-block bg-blue-600 hover:bg-yellow-400 text-white font-bold py-2 px-4 rounded transition-colors duration-300">
                        Ir
                    </a>
                </x-ui.card>
            </div>

        </div>
    </div>
    
</x-app-layout>

