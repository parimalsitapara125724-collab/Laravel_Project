{{-- Green success alert --}}
@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show js-autohide" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

{{-- Red error alert (for example: delete blocked) --}}
@if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

{{-- Red validation summary (each field also shows its own message under the input) --}}
@if ($errors->any())
    <div class="alert alert-danger" role="alert">
        <div class="fw-semibold mb-1">
            <i class="bi bi-exclamation-octagon-fill me-2"></i>Please fix the following {{ $errors->count() === 1 ? 'problem' : 'problems' }}:
        </div>
        <ul class="mb-0 ps-4">
            @foreach ($errors->all() as $message)
                <li>{{ $message }}</li>
            @endforeach
        </ul>
    </div>
@endif
