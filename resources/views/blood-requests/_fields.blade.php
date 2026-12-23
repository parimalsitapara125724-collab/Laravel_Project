{{-- The input fields only. Used by the admin form and by the public request page. $bloodRequest is null when creating. --}}
<div class="col-12"><div class="form-section-title">Who needs the blood</div></div>

<x-form.select name="requester_type" label="Request made by" :options="\App\Models\BloodRequest::TYPES"
               :value="$bloodRequest?->requester_type" required class="col-md-4" />
<x-form.input name="requester_name" label="Contact Person / Organisation" :value="$bloodRequest?->requester_name" required class="col-md-4" maxlength="100" />
<x-form.input name="patient_name" label="Patient Name" :value="$bloodRequest?->patient_name" class="col-md-4" maxlength="100"
              help="Required for a patient request." />
<x-form.input name="hospital_name" label="Hospital Name" :value="$bloodRequest?->hospital_name" class="col-md-6" maxlength="150"
              help="Required for a hospital request." />
<x-form.input name="city" label="City" :value="$bloodRequest?->city" required class="col-md-6" maxlength="80" />

<div class="col-12"><div class="form-section-title mt-2">Blood needed</div></div>

<x-form.select name="blood_group" label="Blood Group" :options="\App\Models\Donor::BLOOD_GROUPS" :value="$bloodRequest?->blood_group" required class="col-md-3" />
<x-form.input name="units_needed" label="Units Needed" type="number" :value="$bloodRequest?->units_needed" required class="col-md-3" min="1" max="20" />
<x-form.select name="urgency" label="Urgency" :options="\App\Models\BloodRequest::URGENCIES" :value="$bloodRequest?->urgency ?? 'Normal'" required class="col-md-3" />
<x-form.input name="required_by" label="Needed By" type="date" :value="$bloodRequest?->required_by?->format('Y-m-d')" required class="col-md-3"
              :min="$bloodRequest ? null : now()->toDateString()" />

<div class="col-12"><div class="form-section-title mt-2">How to reach you</div></div>

<x-form.input name="contact_phone" label="Mobile Number" type="tel" :value="$bloodRequest?->contact_phone" required class="col-md-4"
              inputmode="numeric" maxlength="10" data-digits help="Starts with 6, 7, 8 or 9." />
<x-form.input name="contact_email" label="Email (optional)" type="email" :value="$bloodRequest?->contact_email" class="col-md-8" maxlength="255" />
<x-form.textarea name="notes" label="Notes" :value="$bloodRequest?->notes" class="col-12" rows="2" placeholder="Ward, doctor's name, anything the team should know" />
