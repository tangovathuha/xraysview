@props(['type' => 'submit'])

<button
    {{ $attributes->merge([
        'type' => $type,
        'class' => 'border rounded-lg p-3 mt-4 text-white bg-blue-400 hover:bg-blue-700 duration-300 cursor-pointer',
    ]) }}>

    {{ $slot }}
</button>
