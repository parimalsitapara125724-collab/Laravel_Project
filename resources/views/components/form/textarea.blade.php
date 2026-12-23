{{-- Usage: x-form.textarea name="address" label="Address" :value="$donor?->address" required class="col-12" /> --}}
@props(['name', 'label', 'value' => null, 'required' => false, 'rows' => 3])

<div {{ $attributes->only('class') }}>
    <label for="{{ $name }}" class="form-label fw-semibold">
        {{ $label }} @if ($required)<span class="text-danger">*</span>@endif
    </label>
    <textarea
        id="{{ $name }}"
        name="{{ $name }}"
        rows="{{ $rows }}"
        class="form-control @error($name) is-invalid @enderror"
        @required($required)
        {{ $attributes->except('class') }}
    >{{ old($name, $value) }}</textarea>
    @error($name)
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
