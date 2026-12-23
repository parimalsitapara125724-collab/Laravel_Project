{{-- Usage: x-delete-button :action="route('donors.destroy', $donor)" :name="$donor->full_name" />
     Clicking opens the shared confirmation modal; the real DELETE request is sent only after "Yes, delete". --}}
@props(['action', 'name' => 'this record', 'label' => false])

<button type="button"
        class="btn btn-sm btn-outline-danger js-delete"
        data-action="{{ $action }}"
        data-name="{{ $name }}"
        title="Delete">
    <i class="bi bi-trash"></i>@if ($label) <span class="ms-1">Delete</span>@endif
</button>
