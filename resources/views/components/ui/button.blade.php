<div>
    <div class="mt-6 flex items-center justify-end gap-x-6">
        <button type="{{$type}}" {{$attributes->merge([
            'class' => 'rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600'
        ])}}
        @if ($id) id="{{ $id}}" @endif
        @if ($onclick) onclick="{{ $onclick}}" @endif
        @if ($disabled) disabled @endif
        @if ($expressions) expressions="{{ $expressions}}" @endif
        @if ($wireClick) wire:click="{{ $wireClick}}" @endif
        >{{$description}}</button>
    </div>
</div>