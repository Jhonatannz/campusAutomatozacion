<div>
    <div class="sm:col-span-3">
        <label for="first-name" class="block text-sm font-medium leading-6 text-gray-900">{{$label}}</label>
        <div class="mt-2">
            <input {{$attributes->merge([
                'class' => 'block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 
                        focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6 w-64 px-2 py-1 border-b-2 focus:outline-none'
            ])}} 
            autocomplete="given-name"
            type="{{$type}}"
            value="{{$value}}"
            @if ($name) name="{{ $name}}" @endif
            @if ($id) id="{{ $id}}" @endif
            @if ($maxlength) maxlength="{{ $maxlength}}" @endif
            @if ($minlength) minlength="{{ $minlength}}" @endif
            @if ($max) max="{{ $max}}" @endif
            @if ($min) min="{{ $min}}" @endif
            @if ($placeholder) placeholder="{{ $placeholder}}" @endif
            @if ($required) required={{$required}} @endif
            @if ($disabled) disabled @endif
            @if ($readonly) readonly @endif
            @if ($expressions) expressions="{{ $expressions}}" @endif
            @if ($onchange) onchange="{{ $onchange}}" @endif
            @if ($onclick) onclick="{{ $onclick}}" @endif
            @if ($oninput) oninput="{{ $oninput}}" @endif
            @if ($onkeypress) onkeypress="{{ $onkeypress}}" @endif
            @if ($accept) accept="{{ $accept}}" @endif
            @if ($checked) checked @endif
            @if ($wireModel) wire:model="{{$wireModel}}" @endif
            @if ($wireKeydown) wire:keydown="{{$wireKeydown}}" @endif
            @if ($wireChange) wire:change="{{$wireChange}}" @endif
            >
        </div>
    </div>
</div>