@props(['id', 'name', 'label' => null, 'required' => false])
<div class="mb-4">
    @if ($label)
        <label class="form-label" for="{{ $id }}">{{ $label }}</label>
    @endif
    <input id="{{ $id }}" type="file" name="{{ $name }}"
        class="form-control @error($name) border border-danger @enderror" {{ $required ? 'required' : '' }} />
    @error($name)
        <p class="text-danger small mt-1">{{ $message }}</p>
    @enderror
</div>
