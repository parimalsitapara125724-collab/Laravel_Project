{{-- Usage: x-form.input name="full_name" label="Full Name" :value="$donor?->full_name" required class="col-md-6" /> --}}
@props(['name', 'label', 'type' => 'text', 'value' => null, 'required' => false, 'help' => null])

<div {{ $attributes->only('class') }}>
    <label for="{{ $name }}" class="form-label fw-semibold">
        {{ $label }} @if ($required)<span class="text-danger">*</span>@endif
    </label>
    <input
        type="{{ $type }}"
        id="{{ $name }}"
        name="{{ $name }}"
        value="{{ old($name, $value) }}"
        class="form-control @error($name) is-invalid @enderror"
        @required($required)
        {{ $attributes->except('class') }}
    >
    @error($name)
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
    @if ($help)
        <div class="form-text">{{ $help }}</div>
    @endif
</div>
