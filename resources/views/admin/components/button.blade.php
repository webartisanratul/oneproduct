@props(['href' => null, 'type' => 'button', 'color' => 'indigo'])

@php
$colors = [
    'indigo' => 'bg-indigo-600 hover:bg-indigo-700 text-white focus:ring-indigo-500',
    'gray' => 'bg-gray-300 hover:bg-gray-400 text-gray-800 dark:bg-gray-600 dark:hover:bg-gray-700 dark:text-gray-200 focus:ring-gray-500',
    'red' => 'bg-red-600 hover:bg-red-700 text-white focus:ring-red-500',
];
$base = 'inline-flex items-center justify-center px-5 py-2.5 rounded-lg font-medium text-sm transition focus:outline-none focus:ring-2 focus:ring-offset-2';
@endphp

@if($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => "$base {$colors[$color]}"]) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => "$base {$colors[$color]}"]) }}>
        {{ $slot }}
    </button>
@endif
