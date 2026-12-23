{{-- Map position and capacity fields. Used on the camp form and on the Camp Locations edit page. $camp may be null. --}}
<div class="row g-3">
    <div class="col-12"><div class="form-section-title mt-2">Map location &amp; capacity <span class="fw-normal text-muted small">(optional)</span></div></div>

    <div class="col-12 small text-muted">The full address is the "Camp Location" text. Add the city, area and PIN code so donors can search for the camp.
        Coordinates are optional: without them the camp is shown at the centre of its city. To find exact coordinates, right-click the place in Google Maps and copy the two numbers.</div>

    <x-form.input name="city" label="City" :value="$camp?->city" class="col-md-4" maxlength="80" placeholder="e.g. Rajkot" />
    <x-form.input name="area" label="Area" :value="$camp?->area" class="col-md-4" maxlength="100" />
    <x-form.input name="pin_code" label="PIN Code" :value="$camp?->pin_code" class="col-md-4" maxlength="6" inputmode="numeric" placeholder="6 digits" />
    <x-form.input name="latitude" label="Latitude" type="number" step="any" :value="$camp?->latitude" class="col-md-4" min="-90" max="90" placeholder="e.g. 22.3039" />
    <x-form.input name="longitude" label="Longitude" type="number" step="any" :value="$camp?->longitude" class="col-md-4" min="-180" max="180" placeholder="e.g. 70.8022" />
    <x-form.input name="capacity" label="Capacity (donors)" type="number" :value="$camp?->capacity ?? 100" class="col-md-4" min="{{ max(1, (int) ($camp?->taken_count ?? 0)) }}" max="5000"
                  :help="$camp && isset($camp->taken_count) ? $camp->taken_count . ' donor(s) already registered.' : 'How many donors can register.'" />
</div>
