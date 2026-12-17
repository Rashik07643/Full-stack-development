@props(['name', 'label', 'type' => 'text', 'value' => ''])

<div class="mb-5">
    <label for="{{ $name }}"
           class="block mb-2 text-sm font-semibold text-gray-700">
        {{ $label }}
    </label>

    <input
        type="{{ $type }}"
        id="{{ $name }}"
        name="{{ $name }}"
        value="{{ $type === 'password' ? '' : old($name, $value) }}"
        {{ $attributes->class([
            'block w-full rounded-lg border bg-white px-4 py-3 text-gray-900 outline-none transition focus:ring-2',
            'border-gray-300 focus:border-blue-500 focus:ring-blue-200' => !$errors->has($name),
            'border-red-500 focus:ring-red-200' => $errors->has($name),
        ]) }}
    >

    @error($name)
        <p class="mt-1 text-sm text-red-600">
            {{ $message }}
        </p>
    @enderror
</div>