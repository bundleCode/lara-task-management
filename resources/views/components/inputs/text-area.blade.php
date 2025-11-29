@props(['id', 'name', 'label', 'placeholder' => '', 'value' => ''])
<div class="mb-3">
    @if ($label)
        <label for="{{ $id }}" class="form-label">{{ $label }}</label>
    @endif
    <textarea class="form-control @error($name) border border-danger @enderror" id="{{ $id }}"
        name="{{ $name }}" rows="5" placeholder="{{ $placeholder }}">{{ old($name, $value) }}</textarea>
    @error($name)
        <p class="mt-2 text-danger small">{{ $message }}</p>
    @enderror
</div>
