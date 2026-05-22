@props(['href', 'active' => false])

<a href="{{ $href }}" class="{{ $active ? 'text-indigo-600 dark:text-indigo-400 font-medium border-b-2 border-indigo-600' : 'text-gray-700 dark:text-gray-300 hover:text-indigo-600 dark:hover:text-indigo-400' }} px-3 py-2 text-sm transition-colors duration-200 flex items-center">
    {{ $slot }}
</a>
