<div>
    {{-- <div {{$attributes->merge([
        'class' => 'max-w-md mx-auto bg-white rounded-xl shadow-md border-2 border-gray-500 overflow-hidden md:max-w-2xl hover:shadow-lg'
        ])}}>
        <div class="p-8">
            <div class="uppercase tracking-wide text-sm text-indigo-500 font-semibold">{{$title}}</div>
            <div class="mt-2 text-gray-500">{{$slot}}</div>
        </div>
    </div> --}}
    <div class="p-6 bg-white rounded-lg shadow-md">
        <div class="mb-4">
            <h2 class="text-2xl font-bold text-blue-600">{{$title}}</h2>
        </div>
        <p class="text-gray-600 mb-6">
            {{$description}}
        </p>

        {{$slot}}
        {{-- <a href="{{ url('academic') }}" class="inline-block bg-blue-600 hover:bg-yellow-400 text-white font-bold py-2 px-4 rounded transition-colors duration-300">
            Ir
        </a> --}}
    </div>
</div>