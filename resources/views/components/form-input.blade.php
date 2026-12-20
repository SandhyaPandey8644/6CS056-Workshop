<div class="mb-4">
    <label for="{{ $name }}" class="mb-2 block text-sm font-medium text-gray-700">
        {{ $label }}
    </label>

    <input
        type="{{ $type ?? 'text' }}"
        id="{{ $name }}"
        name="{{ $name }}"
        value="{{ old($name, $value ?? '') }}"
        class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-gray-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200"
        {{ $required ?? false ? 'required' : '' }}
    >

    @error($name)
        <small class="mt-1 block text-sm text-red-600">{{ $message }}</small>
    @enderror
</div>
