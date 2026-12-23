@props([
    'label',
    'name',
    'type' => 'text',
    'value' => '',
])

<div class="mb-5">

    <label
        for="{{ $name }}"
        class="mb-2 block text-sm font-semibold text-gray-700"
    >
        {{ $label }}:
    </label>

    <input
        type="{{ $type }}"
        id="{{ $name }}"
        name="{{ $name }}"
        value="{{ old($name, $value) }}"
        class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 shadow-sm outline-none transition placeholder:text-gray-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
    >

    @error($name)
        <p class="mt-1.5 text-sm text-red-600">
            {{ $message }}
        </p>
    @enderror

</div>
