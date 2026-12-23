{{-- Shared by create.blade.php and edit.blade.php. $donor is null when creating. --}}
<div class="row g-3">
    <div class="col-12"><div class="form-section-title">Personal details</div></div>

    <x-form.input name="full_name" label="Full Name" :value="$donor?->full_name" required class="col-md-6"
                  placeholder="e.g. Aarav Patel" maxlength="100" />

    <x-form.input name="email" label="Email Address" type="email" :value="$donor?->email" required class="col-md-6"
                  placeholder="name@example.com" />

    <x-form.input name="phone" label="Mobile Number" type="tel" :value="$donor?->phone" required class="col-md-4"
                  placeholder="10-digit number" inputmode="numeric" maxlength="10" data-digits
                  help="Starts with 6, 7, 8 or 9." />

    <x-form.select name="gender" label="Gender" :options="\App\Models\Donor::GENDERS" :value="$donor?->gender"
                   required class="col-md-4" />

    <x-form.input name="date_of_birth" label="Date of Birth" type="date" :value="$donor?->date_of_birth?->format('Y-m-d')"
                  required class="col-md-4" :min="now()->subYears(65)->toDateString()" :max="now()->subYears(18)->toDateString()"
                  help="Donors must be between 18 and 65 years old." />

    <div class="col-12"><div class="form-section-title mt-2">Blood &amp; address</div></div>

    <x-form.select name="blood_group" label="Blood Group" :options="\App\Models\Donor::BLOOD_GROUPS"
                   :value="$donor?->blood_group" required class="col-md-4" />

    <x-form.input name="city" label="City" :value="$donor?->city" required class="col-md-4" placeholder="e.g. Rajkot" />

    <x-form.input name="last_donation_date" label="Last Donation Date" type="date"
                  :value="$donor?->last_donation_date?->format('Y-m-d')" class="col-md-4" :max="now()->toDateString()"
                  help="Leave empty if the donor has never donated." />

    <x-form.textarea name="address" label="Address" :value="$donor?->address" required class="col-12" rows="2"
                     placeholder="House / street / area" />

    <div class="col-12"><div class="form-section-title mt-2">Location for smart matching <span class="fw-normal text-muted small">(optional)</span></div></div>
    <x-form.input name="area" label="Area" :value="$donor?->area" class="col-md-4" maxlength="100" />
    <x-form.input name="pin_code" label="PIN Code" :value="$donor?->pin_code" class="col-md-4" maxlength="6" inputmode="numeric" placeholder="6 digits" />
    <div class="col-md-4"></div>
    <x-form.input name="latitude" label="Latitude" type="number" step="any" :value="$donor?->latitude" class="col-md-4" min="-90" max="90"
                  help="Optional. Without it the centre of the city is used." />
    <x-form.input name="longitude" label="Longitude" type="number" step="any" :value="$donor?->longitude" class="col-md-4" min="-180" max="180" />

    @if ($donor)
        <div class="col-12 text-muted small">
            <i class="bi bi-info-circle me-1"></i>Donor ID: <strong>{{ $donor->donor_code }}</strong> &middot;
            Registered on {{ $donor->created_at->format('d M Y') }}
        </div>
    @endif
</div>

<hr class="my-4">
<div class="d-flex gap-2">
    <button type="submit" class="btn btn-brand"><i class="bi bi-check-lg me-1"></i> {{ $donor ? 'Update Donor' : 'Save Donor' }}</button>
    <a href="{{ route('donors.index') }}" class="btn btn-outline-secondary">Cancel</a>
</div>
