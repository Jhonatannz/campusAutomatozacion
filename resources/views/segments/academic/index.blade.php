<x-app-layout>
    <x-slot name="header">
        <a href="{{url('dashboard')}}" class="inline-block bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
            Atras
        </a>  

        <div class="inline-block float-right">
            <a href="{{ url('academic/create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                Nuevo registro
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <x-ui.table :columns="$columns">
                @forelse ($filas as $fila)
                    <tr>
                        <td>{{$fila[0]}}</td>
                        <td>{{$fila[1]}}</td>
                        <td>{{$fila[2]}}</td>
                        <td>{{$fila[3]}}</td>
                        <td><a href="{{url('edit')}}">Editar</a></td>
                    </tr>
                @empty
                    
                @endforelse
            </x-ui.table>
        </div>
    </div>
</x-app-layout>