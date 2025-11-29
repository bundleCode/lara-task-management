{{-- this select component is used for create/edit/filters --}}
@props(['id', 'name', 'label' => null, 'value' => '', 'options' => [], 'useRequest' => false])
<div class="mb-2">
    @if ($label)
        <label class="form-label" for="{{ $id }}">{{ $label }}</label>
    @endif
    <select id="{{ $id }}" name="{{ $name }}"
        class="form-select @error($name) border border-danger @enderror">
        @php $selectedValue = $useRequest ? request($name) : old($name, $value);@endphp

        @foreach ($options as $optionValue => $optionLabel)
            <option value="{{ $optionValue }}" {{ $selectedValue == $optionValue ? 'selected' : '' }}>
                {{ $optionLabel }}</option>
        @endforeach
    </select>
    @error($name)
        <p class="mt-2 text-danger small">{{ $message }}</p>
    @enderror
</div>
