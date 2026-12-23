{{-- Shown inside a table when there are no rows. Usage: <x-empty-state :colspan="8" message="No donors found." /> --}}
@props(['colspan' => 1, 'message' => 'No records found.', 'icon' => 'bi-inbox'])

<tr>
    <td colspan="{{ $colspan }}" class="text-center text-muted py-5">
        <i class="bi {{ $icon }} fs-1 d-block mb-2"></i>
        {{ $message }}
        {{ $slot }}
    </td>
</tr>
