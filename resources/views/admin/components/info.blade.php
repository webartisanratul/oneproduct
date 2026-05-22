@props(['label', 'value'])

<div class="flex justify-between py-2 border-b border-gray-100 dark:border-gray-700 last:border-0">
    <span class="text-gray-600 dark:text-gray-400">{{ $label }}:</span>
    <span class="font-medium text-gray-900 dark:text-white">{!! $value ?? '&mdash;' !!}</span>
</div>
