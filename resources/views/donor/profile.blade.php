@extends('layouts.donor')

@section('title', 'My Profile')

@section('content')
    <x-page-header title="My Profile" icon="bi-person-fill-gear">
        <a href="{{ route('donor.preferences') }}" class="btn btn-outline-secondary"><i class="bi bi-bell me-1"></i> Notifications &amp; privacy</a>
    </x-page-header>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header">Contact and location details</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('donor.profile.update') }}" novalidate>
                        @csrf @method('PUT')
                        <div class="row g-3">
                            <x-form.input name="full_name" label="Full Name" :value="$donor->full_name" required class="col-md-6" maxlength="100" />
                            <x-form.input name="phone" label="Mobile Number" type="tel" :value="$donor->phone" required class="col-md-6"
                                          inputmode="numeric" maxlength="10" data-digits help="Starts with 6, 7, 8 or 9." />
                            <x-form.input name="city" label="City" :value="$donor->city" required class="col-md-4" maxlength="80" />
                            <x-form.input name="area" label="Area / locality" :value="$donor->area" class="col-md-4" maxlength="100" help="Helps us find you for nearby requests." />
                            <x-form.input name="pin_code" label="PIN code" :value="$donor->pin_code" class="col-md-4" inputmode="numeric" maxlength="6" help="6 digits." />
                            <x-form.textarea name="address" label="Address" :value="$donor->address" required class="col-12" rows="2" />
                            <x-form.input name="latitude" label="Latitude (optional)" :value="$donor->latitude" class="col-md-6" inputmode="decimal" help="For exact distance. Right-click your place in Google Maps and copy the numbers." />
                            <x-form.input name="longitude" label="Longitude (optional)" :value="$donor->longitude" class="col-md-6" inputmode="decimal" />
                            <div class="col-12">
                                <button type="button" class="btn btn-sm btn-outline-brand" id="useMyLocation"><i class="bi bi-crosshair me-1"></i>Use my current location</button>
                                <span class="small text-muted ms-2" id="locationNote"></span>
                            </div>
                        </div>
                        <hr class="my-4">
                        <button type="submit" class="btn btn-brand"><i class="bi bi-check-lg me-1"></i> Save changes</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow-sm mb-4">
                <div class="card-header">Fixed details</div>
                <div class="card-body">
                    <dl class="row detail-list mb-2">
                        <dt class="col-5">Donor ID</dt><dd class="col-7">{{ $donor->donor_code }}</dd>
                        <dt class="col-5">Blood group</dt><dd class="col-7"><span class="badge badge-blood">{{ $donor->blood_group }}</span></dd>
                        <dt class="col-5">Gender</dt><dd class="col-7">{{ $donor->gender }}</dd>
                        <dt class="col-5">Birth date</dt><dd class="col-7">{{ $donor->date_of_birth->format('d M Y') }}</dd>
                        <dt class="col-5">E-mail</dt><dd class="col-7 text-break">{{ $donor->email }}</dd>
                    </dl>
                    <div class="small text-muted"><i class="bi bi-lock me-1"></i>Medical and identity details can only be changed by the blood camp team. Contact them if something is wrong.</div>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-header"><i class="bi bi-key-fill me-2 text-danger"></i>Change password</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('donor.profile.password') }}" novalidate>
                        @csrf @method('PUT')
                        <div class="mb-3">
                            <label for="current_password" class="form-label fw-semibold">Current password</label>
                            <input type="password" id="current_password" name="current_password" autocomplete="current-password" class="form-control @error('current_password') is-invalid @enderror" required>
                            @error('current_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label fw-semibold">New password</label>
                            <input type="password" id="password" name="password" autocomplete="new-password" class="form-control @error('password') is-invalid @enderror" required>
                            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            <div class="form-text">At least 8 characters with letters and numbers.</div>
                        </div>
                        <div class="mb-3">
                            <label for="password_confirmation" class="form-label fw-semibold">Repeat new password</label>
                            <input type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-outline-brand"><i class="bi bi-shield-lock me-1"></i>Change password</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (function () {
            var button = document.getElementById('useMyLocation');
            if (!button) return;
            var note = document.getElementById('locationNote');
            button.addEventListener('click', function () {
                if (!navigator.geolocation) { note.textContent = 'Your browser cannot share a location.'; return; }
                note.textContent = 'Asking your browser...';
                navigator.geolocation.getCurrentPosition(function (pos) {
                    document.getElementById('latitude').value = pos.coords.latitude.toFixed(6);
                    document.getElementById('longitude').value = pos.coords.longitude.toFixed(6);
                    note.textContent = 'Location filled in. Press "Save changes".';
                }, function () { note.textContent = 'Location was not shared. You can type the numbers by hand.'; }, { timeout: 10000 });
            });
        })();
    </script>
@endpush
