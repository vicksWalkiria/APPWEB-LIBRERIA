@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-none bg-gray-50 dark:bg-gray-900 dark:text-gray-300 focus:ring-2 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-lg sm:rounded-xl shadow-sm text-sm py-2 sm:py-3 px-3 sm:px-4']) }}>
