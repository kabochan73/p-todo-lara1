<button {{ $attributes->merge(['type' => 'submit', 'class' => 'w-full rounded bg-gray-900 text-white text-sm font-medium py-2 hover:bg-gray-700']) }}>
    {{ $slot }}
</button>
