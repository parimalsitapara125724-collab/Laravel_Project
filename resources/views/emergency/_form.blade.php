{{-- Shared by create and edit. $alert is null when creating. $source = BloodRequest being escalated (or null). --}}
@php
    $editing = (bool) $alert;
    $from = $source;
    $val = fn (string $field, $fallback = null) => $alert?->{$field} ?? $fallback;
@endphp
<div class="row g-3">
    <div class="col-12"><div class="form-section-title">Patient &amp; hospital</div></div>

    <x-form.input name="hospital_name" label="Hospital Name" :value="$val('hospital_name', $from?->hospital_name)" required class="col-md-6" maxlength="150" placeholder="e.g. Civil Hospital" />
    <x-form.input name="patient_name" label="Patient Name" :value="$val('patient_name', $from?->patient_name)" class="col-md-6" maxlength="100" help="Optional. Never shown to donors in e-mails." />

    @if ($editing)
        <div class="col-md-4"><label class="form-label fw-semibold">Blood Group</label><div><span class="badge badge-blood fs-6">{{ $alert->blood_group }}</span> <span class="small text-muted">cannot be changed</span></div></div>
    @else
        <x-form.select name="blood_group" label="Blood Group Needed" :options="\App\Models\Donor::BLOOD_GROUPS" :value="$from?->blood_group" required class="col-md-4" />
    @endif

    <x-form.input name="units_required" label="Units Required" type="number" :value="$val('units_required', $from?->units_needed ?? 1)" required class="col-md-4" min="1" max="20" />
    <x-form.select name="urgency" label="Urgency" :options="\App\Models\EmergencyAlert::URGENCIES" :value="$val('urgency', ($from?->urgency === 'Critical') ? 'Critical' : 'Urgent')" required class="col-md-4" />

    <div class="col-12">
        <input type="hidden" name="include_compatible" value="0">
        <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" role="switch" id="include_compatible" name="include_compatible" value="1"
                   @checked(old('include_compatible', $val('include_compatible', false)))>
            <label class="form-check-label" for="include_compatible">Also alert donors of compatible blood groups <span class="text-muted small">(for example O- and O+ for an A+ patient)</span></label>
        </div>
    </div>

    <div class="col-12"><div class="form-section-title mt-2">Where is the blood needed?</div></div>

    @if ($editing)
        <div class="col-12 text-muted small"><i class="bi bi-lock me-1"></i>The place is fixed after creation because donors were chosen from it:
            <strong>{{ $alert->location_line }}</strong></div>
    @else
        <x-form.input name="city" label="City" :value="$from?->city" required class="col-md-4" maxlength="80" />
        <x-form.input name="area" label="Area" class="col-md-4" maxlength="100" />
        <x-form.input name="pin_code" label="PIN Code" class="col-md-4" maxlength="6" inputmode="numeric" placeholder="6 digits" />
        <x-form.input name="latitude" label="Latitude" type="number" step="any" class="col-md-6" help="Optional. Gives exact distances instead of city-centre estimates." />
        <x-form.input name="longitude" label="Longitude" type="number" step="any" class="col-md-6" />
    @endif

    <div class="col-12"><div class="form-section-title mt-2">Contact &amp; timing</div></div>

    <x-form.input name="contact_name" label="Contact Person" :value="$val('contact_name', $from?->requester_name)" required class="col-md-4" maxlength="100" />
    <x-form.input name="contact_phone" label="Contact Mobile" type="tel" :value="$val('contact_phone', $from?->contact_phone)" required class="col-md-4" maxlength="10" inputmode="numeric" data-digits help="Shown to donors who agree to help." />
    <x-form.input name="needed_by" label="Needed By" type="datetime-local" :value="$alert?->needed_by?->format('Y-m-d\TH:i') ?? ($from?->required_by ? $from->required_by->format('Y-m-d') . 'T18:00' : null)" class="col-md-4" help="Optional." />
    <x-form.textarea name="notes" label="Notes for donors" :value="$val('notes', $from?->notes)" class="col-12" rows="2" maxlength="1000" />

    @if ($from)
        <input type="hidden" name="blood_request_id" value="{{ $from->id }}">
        <div class="col-12 small text-muted"><i class="bi bi-link-45deg me-1"></i>Created from blood request <strong>{{ $from->request_code }}</strong>.</div>
    @endif
</div>

<hr class="my-4">
<div class="d-flex gap-2">
    <button type="submit" class="btn btn-brand"><i class="bi bi-{{ $editing ? 'check-lg' : 'send' }} me-1"></i> {{ $editing ? 'Update Alert' : 'Create Alert & Notify Donors' }}</button>
    <a href="{{ $editing ? route('emergency-alerts.show', $alert) : route('emergency-alerts.index') }}" class="btn btn-outline-secondary">Cancel</a>
</div>
