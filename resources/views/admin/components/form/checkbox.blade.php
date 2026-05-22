@props(['label', 'name', 'checked' => false])

<label class="flex items-center space-x-3 cursor-pointer">
    <input type="checkbox" name="{{ $name }}" value="1" {{ $checked ? 'checked' : '' }} class="w-5 h-5 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500">
    <span class="text-sm text-gray-700 dark:text-gray-300">{{ $label }}</span>
</label>
