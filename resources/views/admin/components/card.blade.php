@props(['title' => null])

<div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 {{ $attributes->get('class') }}">
    @if($title)
        <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-4">{{ $title }}</h2>
    @endif
    {{ $slot }}
</div>
