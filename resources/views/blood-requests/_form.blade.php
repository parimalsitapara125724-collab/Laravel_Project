<div class="row g-3">
    @include('blood-requests._fields')
</div>

<hr class="my-4">
<div class="d-flex gap-2">
    <button type="submit" class="btn btn-brand"><i class="bi bi-check-lg me-1"></i> {{ $bloodRequest ? 'Update Request' : 'Save Request' }}</button>
    <a href="{{ route('blood-requests.index') }}" class="btn btn-outline-secondary">Cancel</a>
</div>
