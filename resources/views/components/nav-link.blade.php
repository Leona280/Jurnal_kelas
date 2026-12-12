@props(['active'])

@php
$classes = ($active ?? false)
    ? 'inline-flex items-center px-4 py-2 rounded-lg text-sm font-semibold text-blue-800 bg-blue-200 transition duration-200'
    : 'inline-flex items-center px-4 py-2 rounded-lg text-sm font-medium text-blue-400 hover:text-blue-800 hover:bg-blue-200 transition duration-200';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>