@props(['active', 'yes' => 'green', 'no' => 'gray'])

@php
$map = [
    'green' => 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200',
    'blue'  => 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200',
    'red'   => 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200',
    'gray'  => 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300',
];
@endphp

<span class="px-2.5 py-0.5 rounded-full text-xs font-medium {{ $active ? $map[$yes] : $map[$no] }}">
    {{ $active ? 'Yes' : 'No' }}
</span>
