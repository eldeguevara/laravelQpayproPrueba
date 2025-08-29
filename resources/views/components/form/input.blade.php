@props([
    'title' => '',
    'atributos' => []
])

<div class="w-full">
    <label class="block mb-1 text-sm font-medium text-slate-700">
        {!! $title !!}
    </label>
    <input
      {{ $attributes->merge($atributos) }}
      class="w-full px-4 py-2 bg-white/70 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-blue-400"
    />
</div>
