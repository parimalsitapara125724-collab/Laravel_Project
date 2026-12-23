{{-- Shared by create.blade.php and edit.blade.php. $camp is null when creating. --}}
<div class="row g-3">
    <div class="col-12"><div class="form-section-title">Camp details</div></div>

    <x-form.input name="camp_name" label="Camp Name" :value="$camp?->camp_name" required class="col-md-6"
                  placeholder="e.g. Civil Hospital Blood Camp" maxlength="150" />

    <x-form.input name="location" label="Camp Location" :value="$camp?->location" required class="col-md-6"
                  placeholder="Venue and city" maxlength="255" />

    <x-form.input name="camp_date" label="Camp Date" type="date" :value="$camp?->camp_date?->format('Y-m-d')"
                  required class="col-md-4" />

    {{-- Time columns are stored as HH:MM:SS, the time input needs HH:MM --}}
    <x-form.input name="start_time" label="Start Time" type="time"
                  :value="$camp ? substr($camp->start_time, 0, 5) : null" required class="col-md-4" />

    <x-form.input name="end_time" label="End Time" type="time"
                  :value="$camp ? substr($camp->end_time, 0, 5) : null" required class="col-md-4" />

    <div class="col-12"><div class="form-section-title mt-2">Organizer</div></div>

    <x-form.input name="organizer_name" label="Organizer Name" :value="$camp?->organizer_name" required class="col-md-4"
                  maxlength="100" />

    <x-form.input name="contact_number" label="Contact Number" type="tel" :value="$camp?->contact_number" required
                  class="col-md-4" inputmode="numeric" maxlength="10" data-digits placeholder="10-digit number" />

    <x-form.select name="status" label="Camp Status" :options="\App\Models\Camp::STATUSES"
                   :value="$camp?->status ?? 'Upcoming'" required class="col-md-4" />

    <x-form.textarea name="description" label="Camp Description" :value="$camp?->description" class="col-12" rows="3"
                     placeholder="Optional notes about the camp" />

    @if ($camp)
        <div class="col-12 text-muted small"><i class="bi bi-info-circle me-1"></i>Camp ID: <strong>{{ $camp->camp_code }}</strong></div>
    @endif
</div>

<div class="mt-3">@include('camps._location', ['camp' => $camp])</div>

<hr class="my-4">
<div class="d-flex gap-2">
    <button type="submit" class="btn btn-brand"><i class="bi bi-check-lg me-1"></i> {{ $camp ? 'Update Camp' : 'Save Camp' }}</button>
    <a href="{{ route('camps.index') }}" class="btn btn-outline-secondary">Cancel</a>
</div>
