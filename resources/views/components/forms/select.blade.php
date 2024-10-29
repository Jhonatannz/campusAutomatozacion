<div class="sm:col-span-3">
    <label for="{{ $id }}" class="block text-sm font-medium leading-6 text-gray-900">{{ $label }}</label>
    <div class="mt-2">
        <select @if ($id) id="{{ $id }}" @endif @if ($name) name="{{ $name }}" @endif  autocomplete="country-name"
                {{ $attributes->merge([
                    'class' => 'block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset 
                        focus:ring-indigo-600 sm:max-w-xs sm:text-sm sm:leading-6 w-64 px-2 py-1 border-b-2 focus:outline-none'
                ]) }} 
                @if ($wireModel) wire:model="{{ $wireModel }}" @endif
                @if ($wireChange) wire:change="{{ $wireChange }}" @endif
                @if ($onchange) onchange="{{ $onchange}}" @endif
                @if ($onfocus) onfocus="{{ $onfocus}}" @endif
                @if ($multiple) multiple @endif
                @if ($expressions) {{$expressions}} @endif
                @if ($required) required @endif
                @if ($disabled) disabled @endif
                @if ($readonly) readonly @endif>
            @if (!is_null($options))
                <option value="">Seleccione</option>
                @forelse ($options as $option)
                    <option value="{{ $option[$valueKey] }}">{{ $option[$labelKey] }}</option>
                @empty
                    
                @endforelse
            @endif
        </select>
    </div>
</div>