@props([
    'title' => '',
    'classAdd' => '',
    'atributos' => []
])

<button class="px-5 py-2 rounded-lg cursor-pointer text-white bg-[#0047ba] {{ $classAdd }}" {{ $attributes->merge($atributos) }}>
    {!! $title !!}
</button>