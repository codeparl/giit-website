@props(['value'])

<label {{ $attributes->merge(['class' => 'block font-medium text-sm lg:text-3xl text-gray-700']) }}>
    {{ $value ?? $slot }}
</label>
