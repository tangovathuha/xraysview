@props(["name", "label","type", "placeholder"])

<div class="flex flex-col flex-1">
    <label class="font-bold" for="{{ $name }}">{{ $label }}</label>
    <input 
        type={{ $type }}
        name={{ $name }}
        placeholder={{ $placeholder }}
        {{ $attributes->merge(["class"=>"border rounded-lg p-2"])}}
    >

    @error($name)
        <p class="text-red-600 text-sm mt-1">{{$message}}</p>
    @enderror
</div>