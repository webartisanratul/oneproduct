@props(['name'])

@php
$icons = [
    'package' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L4 7m5 4v6m4-6v6m4-6V9a2 2 0 00-2-2H9a2 2 0 00-2 2v6m8 0h2m-2 0h2" />',
    'shopping-cart' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4m0 0L7 13m0 0l-1.5 7.5M7 13l-1.5 7.5M7 13l-1.5 7.5M17 13l-1.5 7.5M17 13l-1.5 7.5M17 13l-1.5 7.5M16 13h2m-2 0h2m-2 0h2m-2 0h2" />',
    'clock' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />',
];
@endphp

<svg {{ $attributes->merge(['class' => 'w-6 h-6']) }} fill="none" stroke="currentColor" viewBox="0 0 24 24">
    {!! $icons[$name] ?? '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />' !!}
</svg>
