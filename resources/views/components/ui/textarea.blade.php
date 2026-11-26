@props(['disabled' => false])

<textarea @disabled($disabled) {{ $attributes->merge(['class' => 'w-full rounded border border-gray-300 px-3 py-2 text-sm', 'rows' => 4]) }}>{{ $slot }}</textarea>
