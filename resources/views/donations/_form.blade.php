{{-- Shared by create.blade.php and edit.blade.php. $donation is null when creating. --}}
@php
    $selectedDonor = old('donor_id', $donation?->donor_id);
    $selectedCamp = old('camp_id', $donation?->camp_id);
@endphp

<div class="row g-3">
    <div class="col-12"><div class="form-section-title">Donation details</div></div>

    <div class="col-md-6">
        <label for="donor_id" class="form-label fw-semibold">Donor <span class="text-danger">*</span></label>
        <select id="donor_id" name="donor_id" class="form-select @error('donor_id') is-invalid @enderror">
            <option value="">-- Select donor --</option>
            @foreach ($donors as $donor)
                <option value="{{ $donor->id }}" data-group="{{ $donor->blood_group }}"
                        @selected((string) $selectedDonor === (string) $donor->id)>
                    {{ $donor->full_name }} ({{ $donor->blood_group }}) &ndash; {{ $donor->phone }}
                </option>
            @endforeach
        </select>
        @error('donor_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="camp_id" class="form-label fw-semibold">Donation Camp <span class="text-danger">*</span></label>
        <select id="camp_id" name="camp_id" class="form-select @error('camp_id') is-invalid @enderror">
            <option value="">-- Select camp --</option>
            @foreach ($camps as $camp)
                <option value="{{ $camp->id }}" @selected((string) $selectedCamp === (string) $camp->id)>
                    {{ $camp->camp_name }} &ndash; {{ $camp->camp_date->format('d M Y') }}@if ($camp->status === 'Cancelled') (Cancelled)@endif
                </option>
            @endforeach
        </select>
        @error('camp_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <x-form.input name="donation_date" label="Donation Date" type="date"
                  :value="$donation?->donation_date?->format('Y-m-d') ?? now()->toDateString()"
                  required class="col-md-4" :max="now()->toDateString()" />

    <div class="col-md-4">
        <label for="blood_group" class="form-label fw-semibold">Blood Group <span class="text-danger">*</span></label>
        {{-- Filled automatically from the selected donor (JavaScript). The server re-checks it. --}}
        <input type="text" id="blood_group" name="blood_group" value="{{ old('blood_group', $donation?->blood_group) }}"
               class="form-control @error('blood_group') is-invalid @enderror" readonly data-from-donor
               placeholder="Select a donor first">
        @error('blood_group')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
        <div class="form-text">Taken from the donor's registered blood group.</div>
    </div>

    <x-form.input name="units_collected" label="Blood Units Collected" type="number"
                  :value="$donation?->units_collected ?? 1" required class="col-md-4" min="1" max="2" step="1"
                  help="Usually 1 unit (about 350-450 ml) per donation." />

    <div class="col-12"><div class="form-section-title mt-2">Medical screening</div></div>

    <x-form.select name="screening_status" label="Medical Screening Status" :options="\App\Models\Donation::SCREENING_STATUSES"
                   :value="$donation?->screening_status ?? 'pending'" required class="col-md-6" />

    <div class="col-md-6">
        <div class="alert alert-warning small mb-0 h-100">
            <i class="bi bi-info-circle-fill me-1"></i>
            Enter the status <strong>exactly as reported by the medical officer</strong>. The system never decides
            medical eligibility on its own &mdash; use <em>Pending</em> until the screening report is available.
        </div>
    </div>

    <x-form.textarea name="remarks" label="Remarks" :value="$donation?->remarks" class="col-12" rows="3"
                     placeholder="Optional notes (e.g. reason for deferral)" />

    @if ($donation)
        <div class="col-12 text-muted small"><i class="bi bi-info-circle me-1"></i>Donation ID: <strong>{{ $donation->donation_code }}</strong></div>
    @endif
</div>

<hr class="my-4">
<div class="d-flex gap-2">
    <button type="submit" class="btn btn-brand"><i class="bi bi-check-lg me-1"></i> {{ $donation ? 'Update Record' : 'Save Record' }}</button>
    <a href="{{ route('donations.index') }}" class="btn btn-outline-secondary">Cancel</a>
</div>
