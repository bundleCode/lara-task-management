@props(['id', 'name', 'label' => null, 'value' => '', 'min' => null, 'max' => null])
<div class="mb-3">
    @if ($label)
        <label for="{{ $id }}" class="form-label">{{ $label }}</label>
    @endif
    <input type="date" class="form-control @error($name) border border-danger @enderror" id="{{ $id }}"
        name="{{ $name }}" value="{{ old($name, $value) }}" min="{{ $min }}" max="{{ $max }}">
    @error($name)
        <p class="mt-2 text-danger small">{{ $message }}</p>
    @enderror
</div>
