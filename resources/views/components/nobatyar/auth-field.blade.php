@props([
    'label',
    'name',
    'type' => 'text',
    'value' => null,
    'placeholder' => null,
    'required' => false,
    'autofocus' => false,
    'autocomplete' => null,
    'dir' => null,
])

<div {{ $attributes->merge(['class' => 'auth-field']) }}>
    <label for="{{ $name }}" class="mb-2 block text-sm font-medium text-gray-800">{{ $label }}</label>
    <input
        id="{{ $name }}"
        type="{{ $type }}"
        name="{{ $name }}"
        @if ($value !== null) value="{{ $value }}" @endif
        @if ($placeholder) placeholder="{{ $placeholder }}" @endif
        @if ($required) required @endif
        @if ($autofocus) autofocus @endif
        @if ($autocomplete) autocomplete="{{ $autocomplete }}" @endif
        @if ($dir) dir="{{ $dir }}" @endif
        class="w-full rounded-2xl border border-gray-200 bg-white px-4 py-3.5 text-base text-gray-900 outline-none transition focus:border-gray-400 focus:ring-2 focus:ring-black/10"
    >
    @error($name)
        <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
    @enderror
</div>