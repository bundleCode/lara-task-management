@props(['id', 'name', 'label' => null, 'type' => 'text', 'placeholder' => '', 'value' => ''])
<div class="mb-3">
    @if ($label)
        <label for="{{ $id }}" class="form-label">{{ $label }}</label>
    @endif
    <input type="{{ $type }}" class="form-control @error($name) border border-danger @enderror"
        id="{{ $id }}" name="{{ $name }}" placeholder="{{ $placeholder }}"
        value="{{ old($name, $value) }}">
    @error($name)
        <p class="mt-2 text-danger small">{{ $message }}</p>
    @enderror
</div>
