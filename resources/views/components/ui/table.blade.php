<div>
    <div class="overflow-x-auto">
        <table class="table-auto min-w-full divide-y divide-gray-200 {{ $class ?? '' }}">
            @if (!is_null($columns))
                <thead>
                    <tr class="bg-gray-50">
                        @forelse ($columns as $column)
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{$column}}</th>
                        @empty
                            No hay columnas para mostrar
                        @endforelse
                    </tr>
                </thead>
            @endif
            <tbody class="bg-white divide-y divide-gray-200">
                {{$slot}}
            </tbody>
        </table>
    </div>
</div>