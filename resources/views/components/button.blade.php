@props([
'type' => 'button',
'variant' => 'primary'
])

<button type="{{ $type }}"
    {{ $attributes->merge(['class' => 'inline-flex cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700']) }}>

    {{ $slot }}

</button>