@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'w-full rounded border border-gray-300 px-3 py-2 text-sm']) }}>
