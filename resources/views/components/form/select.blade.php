{{-- Usage: x-form.select name="gender" label="Gender" :options="['Male','Female']" :value="$donor?->gender" required class="col-md-4" />
     $options may be a plain list (value = label) or an array of value => label. --}}
@props(['name', 'label', 'options' => [], 'value' => null, 'required' => false, 'placeholder' => '-- Select --'])

@php($isList = array_is_list($options))

<div {{ $attributes->only('class') }}>
    <label for="{{ $name }}" class="form-label fw-semibold">
        {{ $label }} @if ($required)<span class="text-danger">*</span>@endif
    </label>
    <select
        id="{{ $name }}"
        name="{{ $name }}"
        class="form-select @error($name) is-invalid @enderror"
        @required($required)
        {{ $attributes->except('class') }}
    >
        <option value="">{{ $placeholder }}</option>
        @foreach ($options as $key => $text)
            @php($optionValue = $isList ? $text : $key)
            <option value="{{ $optionValue }}" @selected((string) old($name, $value) === (string) $optionValue)>{{ $text }}</option>
        @endforeach
    </select>
    @error($name)
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
