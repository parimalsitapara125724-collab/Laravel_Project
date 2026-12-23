<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Become a Blood Donor | Blood Donation Camp Portal</title>
    @include('partials.theme-init')
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body>
@include('partials.background')
@include('partials.theme-toggle', ['floating' => true])
<div class="login-page">
    <div class="card login-card public-card shadow my-3">
        <div class="card-body p-4 p-md-5">
            <div class="login-logo mb-3"><i class="bi bi-heart-pulse-fill"></i></div>
            <h1 class="h4 text-center fw-bold page-title mb-1">Become a Blood Donor</h1>
            <p class="text-center text-muted mb-4">Register your details. Our team will review and approve your registration.</p>

            @if (session('success'))
                <div class="alert alert-success"><i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">
                    <div class="fw-semibold mb-1"><i class="bi bi-exclamation-octagon-fill me-2"></i>Please fix the following:</div>
                    <ul class="mb-0 ps-4">
                        @foreach ($errors->all() as $message)
                            <li>{{ $message }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('public.donor.store') }}" novalidate>
                @csrf

                {{-- Honeypot: hidden from people, bots fill it in and get rejected --}}
                <div style="position:absolute; left:-9999px;" aria-hidden="true">
                    <label>Leave this empty <input type="text" name="website" tabindex="-1" autocomplete="off"></label>
                </div>

                <div class="row g-3">
                    <x-form.input name="full_name" label="Full Name" required class="col-md-6" maxlength="100" />
                    <x-form.input name="email" label="Email Address" type="email" required class="col-md-6" />
                    <x-form.input name="phone" label="Mobile Number" type="tel" required class="col-md-4"
                                  inputmode="numeric" maxlength="10" data-digits help="Starts with 6, 7, 8 or 9." />
                    <x-form.select name="gender" label="Gender" :options="\App\Models\Donor::GENDERS" required class="col-md-4" />
                    <x-form.input name="date_of_birth" label="Date of Birth" type="date" required class="col-md-4"
                                  :min="now()->subYears(65)->toDateString()" :max="now()->subYears(18)->toDateString()"
                                  help="Age 18 to 65." />
                    <x-form.select name="blood_group" label="Blood Group" :options="\App\Models\Donor::BLOOD_GROUPS" required class="col-md-4" />
                    <x-form.input name="city" label="City" required class="col-md-4" />
                    <x-form.input name="last_donation_date" label="Last Donation Date" type="date" class="col-md-4"
                                  :max="now()->toDateString()" help="Leave empty if never donated." />
                    <x-form.textarea name="address" label="Address" required class="col-12" rows="2" />

                    <div class="col-12">
                        <div class="form-check">
                            <input class="form-check-input @error('consent') is-invalid @enderror" type="checkbox" name="consent" id="consent" value="1" @checked(old('consent'))>
                            <label class="form-check-label" for="consent">
                                I confirm these details are correct and I agree to be contacted about blood donation camps.
                            </label>
                            @error('consent')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="alert alert-warning small mt-3 mb-3">
                    <i class="bi bi-info-circle-fill me-1"></i>
                    Registering does not mean you are medically fit to donate. Medical staff check every donor at the camp.
                </div>

                <button type="submit" class="btn btn-brand w-100 py-2"><i class="bi bi-send me-1"></i> Submit registration</button>
                <div class="text-center mt-3 small">
                    <a href="{{ route('public.blood.request') }}">Need blood? Send a request</a> &middot; <a href="{{ route('login') }}">Staff login</a>
                </div>
            </form>
        </div>
    </div>
</div>
<script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
